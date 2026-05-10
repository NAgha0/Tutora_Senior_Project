<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseTutor;
use App\Models\TutorAvailability;
use App\Services\GamificationService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class TutorAvailabilityController extends Controller
{
    public function index(): View
    {
        $availabilities = TutorAvailability::where('tutor_user_id', Auth::id())
            ->orderByRaw("
                CASE
                    WHEN type = 'weekly' THEN 0
                    ELSE 1
                END
            ")
            ->orderBy('day_of_week')
            ->orderBy('available_date')
            ->orderBy('start_time')
            ->get();

        $tz = config('app.timezone');
        $today = now()->format('Y-m-d');

        $availabilities = $availabilities->filter(function (TutorAvailability $a) use ($tz, $today) {
            if ($a->type !== 'specific' || empty($a->available_date)) {
                return true;
            }

            $d = Carbon::parse($a->available_date)->format('Y-m-d');

            if ($d < $today) {
                return false;
            }

            if ($d > $today) {
                return true;
            }

            $end = Carbon::parse($d.' '.$a->end_time, $tz);

            return $end->gt(now());
        })->values();

        $daysOfWeek = [
            0 => 'Sunday',
            1 => 'Monday',
            2 => 'Tuesday',
            3 => 'Wednesday',
            4 => 'Thursday',
            5 => 'Friday',
            6 => 'Saturday',
        ];

        return view('tutor.availability.index', compact('availabilities', 'daysOfWeek'));
    }

    public function updateTeachingMode(Request $request, Course $course): RedirectResponse
    {
        $courseTutor = CourseTutor::query()
            ->where('tutor_user_id', Auth::id())
            ->where('course_id', $course->id)
            ->whereNotNull('approved_at')
            ->firstOrFail();

        $validated = $request->validate([
            'teaching_mode' => ['required', 'in:online_only,in_person_only,hybrid'],
        ]);

        $courseTutor->update(['teaching_mode' => $validated['teaching_mode']]);

        return back()->with('success', 'Teaching mode updated.');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:specific,weekly'],
            'available_date' => ['nullable', 'date'],
            'day_of_week' => ['nullable', 'array'],
            'day_of_week.*' => ['integer', 'between:0,6'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
        ]);

        if ($validated['type'] === 'specific' && empty($validated['available_date'])) {
            return back()
                ->withInput()
                ->withErrors([
                    'available_date' => 'The date field is required for a specific date slot.',
                ]);
        }

        if ($validated['type'] === 'weekly' && empty($validated['day_of_week'])) {
            return back()
                ->withInput()
                ->withErrors([
                    'day_of_week' => 'Please select at least one day for a weekly slot.',
                ]);
        }

        $start = Carbon::createFromFormat('H:i', $validated['start_time']);
        $end = Carbon::createFromFormat('H:i', $validated['end_time']);

        if ($start->hour < 6) {
            return back()
                ->withInput()
                ->withErrors([
                    'start_time' => 'Availability cannot start between 12:00 AM and 6:00 AM (Beirut time).',
                ]);
        }

        if (! in_array($start->minute, [0, 15, 30, 45], true)) {
            return back()
                ->withInput()
                ->withErrors([
                    'start_time' => 'Start time must use minutes 00, 15, 30, or 45.',
                ]);
        }

        if (! in_array($end->minute, [0, 15, 30, 45], true)) {
            return back()
                ->withInput()
                ->withErrors([
                    'end_time' => 'End time must use minutes 00, 15, 30, or 45.',
                ]);
        }

        $startMinutesFromMidnight = $start->hour * 60 + $start->minute;
        $endMinutesFromMidnight = $end->hour * 60 + $end->minute;

        if ($startMinutesFromMidnight % 30 !== $endMinutesFromMidnight % 30) {
            return back()
                ->withInput()
                ->withErrors([
                    'end_time' => 'Start and end times must align to the same 30-minute boundary (e.g. both :00/:30 or both :15/:45).',
                ]);
        }

        if ($start->diffInMinutes($end) < 30) {
            return back()
                ->withInput()
                ->withErrors([
                    'end_time' => 'The availability window must be at least 30 minutes.',
                ]);
        }

        if ($validated['type'] === 'specific') {
            $tz = config('app.timezone');
            $now = now($tz);

            $startDateTime = Carbon::createFromFormat(
                'Y-m-d H:i',
                $validated['available_date'].' '.$validated['start_time'],
                $tz
            );

            if ($startDateTime->lte($now)) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'start_time' => 'Start time must be in the future for a specific date slot (Beirut time).',
                    ]);
            }

            $endDateTime = Carbon::createFromFormat(
                'Y-m-d H:i',
                $validated['available_date'].' '.$validated['end_time'],
                $tz
            );

            if ($endDateTime->lte($now)) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'end_time' => 'End time must be in the future for a specific date slot (Beirut time).',
                    ]);
            }

            $hasConflict = TutorAvailability::where('tutor_user_id', Auth::id())
                ->where('type', 'specific')
                ->where('available_date', $validated['available_date'])
                ->where('start_time', '<', $validated['end_time'])
                ->where('end_time', '>', $validated['start_time'])
                ->exists();

            if ($hasConflict) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'start_time' => 'This availability slot overlaps with an existing slot.',
                    ]);
            }

            TutorAvailability::create([
                'tutor_user_id' => Auth::id(),
                'type' => 'specific',
                'available_date' => $validated['available_date'],
                'day_of_week' => null,
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],
            ]);

            $slots = (int) ($start->diffInMinutes($end) / 30);
            app(GamificationService::class)->rewardAvailabilitySlots(Auth::user(), $slots);
        } else {
            $selectedDays = array_unique($validated['day_of_week']);
            $conflictingDays = [];

            foreach ($selectedDays as $day) {
                $hasConflict = TutorAvailability::where('tutor_user_id', Auth::id())
                    ->where('type', 'weekly')
                    ->where('day_of_week', $day)
                    ->where('start_time', '<', $validated['end_time'])
                    ->where('end_time', '>', $validated['start_time'])
                    ->exists();

                if ($hasConflict) {
                    $conflictingDays[] = $day;
                }
            }

            if (! empty($conflictingDays)) {
                $daysOfWeek = [
                    0 => 'Sunday',
                    1 => 'Monday',
                    2 => 'Tuesday',
                    3 => 'Wednesday',
                    4 => 'Thursday',
                    5 => 'Friday',
                    6 => 'Saturday',
                ];

                $conflictLabels = array_map(fn ($day) => $daysOfWeek[$day] ?? $day, $conflictingDays);

                return back()
                    ->withInput()
                    ->withErrors([
                        'day_of_week' => 'These days conflict with existing slots: '.implode(', ', $conflictLabels).'.',
                    ]);
            }

            $slots = (int) ($start->diffInMinutes($end) / 30);

            foreach ($selectedDays as $day) {
                TutorAvailability::create([
                    'tutor_user_id' => Auth::id(),
                    'type' => 'weekly',
                    'available_date' => null,
                    'day_of_week' => $day,
                    'start_time' => $validated['start_time'],
                    'end_time' => $validated['end_time'],
                ]);

                app(GamificationService::class)->rewardAvailabilitySlots(Auth::user(), $slots);
            }
        }

        return redirect()
            ->route('tutor.availability.index')
            ->with('success', 'Availability slot added successfully.');
    }

    public function update(Request $request, TutorAvailability $availability): RedirectResponse
    {
        if ((int) $availability->tutor_user_id !== (int) Auth::id()) {
            abort(403, 'Unauthorized access');
        }

        $validator = Validator::make($request->all(), [
            'edit_start_time' => ['required', 'date_format:H:i'],
            'edit_end_time' => ['required', 'date_format:H:i', 'after:edit_start_time'],
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('editing_availability_id', $availability->id);
        }

        $validated = $validator->validated();
        $startTime = $validated['edit_start_time'];
        $endTime = $validated['edit_end_time'];

        $start = Carbon::createFromFormat('H:i', $startTime);
        $end = Carbon::createFromFormat('H:i', $endTime);

        if ($start->hour < 6) {
            return back()
                ->withInput()
                ->with('editing_availability_id', $availability->id)
                ->withErrors([
                    'edit_start_time' => 'Availability cannot start between 12:00 AM and 6:00 AM (Beirut time).',
                ]);
        }

        if (! in_array($start->minute, [0, 15, 30, 45], true)) {
            return back()
                ->withInput()
                ->with('editing_availability_id', $availability->id)
                ->withErrors([
                    'edit_start_time' => 'Start time must use minutes 00, 15, 30, or 45.',
                ]);
        }

        if (! in_array($end->minute, [0, 15, 30, 45], true)) {
            return back()
                ->withInput()
                ->with('editing_availability_id', $availability->id)
                ->withErrors([
                    'edit_end_time' => 'End time must use minutes 00, 15, 30, or 45.',
                ]);
        }

        $startMinutesFromMidnight = $start->hour * 60 + $start->minute;
        $endMinutesFromMidnight = $end->hour * 60 + $end->minute;

        if ($startMinutesFromMidnight % 30 !== $endMinutesFromMidnight % 30) {
            return back()
                ->withInput()
                ->with('editing_availability_id', $availability->id)
                ->withErrors([
                    'edit_end_time' => 'Start and end times must align to the same 30-minute boundary (e.g. both :00/:30 or both :15/:45).',
                ]);
        }

        if ($start->diffInMinutes($end) < 30) {
            return back()
                ->withInput()
                ->with('editing_availability_id', $availability->id)
                ->withErrors([
                    'edit_end_time' => 'The availability window must be at least 30 minutes.',
                ]);
        }

        if ($availability->type === 'specific') {
            $tz = config('app.timezone');
            $now = now($tz);

            $startDateTime = Carbon::createFromFormat(
                'Y-m-d H:i',
                $availability->available_date.' '.$startTime,
                $tz
            );

            if ($startDateTime->lte($now)) {
                return back()
                    ->withInput()
                    ->with('editing_availability_id', $availability->id)
                    ->withErrors([
                        'edit_start_time' => 'Start time must be in the future for a specific date slot (Beirut time).',
                    ]);
            }

            $endDateTime = Carbon::createFromFormat(
                'Y-m-d H:i',
                $availability->available_date.' '.$endTime,
                $tz
            );

            if ($endDateTime->lte($now)) {
                return back()
                    ->withInput()
                    ->with('editing_availability_id', $availability->id)
                    ->withErrors([
                        'edit_end_time' => 'End time must be in the future for a specific date slot (Beirut time).',
                    ]);
            }

            $hasConflict = TutorAvailability::where('tutor_user_id', Auth::id())
                ->where('type', 'specific')
                ->where('available_date', $availability->available_date)
                ->where('id', '!=', $availability->id)
                ->where('start_time', '<', $endTime)
                ->where('end_time', '>', $startTime)
                ->exists();

            if ($hasConflict) {
                return back()
                    ->withInput()
                    ->with('editing_availability_id', $availability->id)
                    ->withErrors([
                        'edit_start_time' => 'This availability slot overlaps with an existing slot.',
                    ]);
            }
        } else {
            $hasConflict = TutorAvailability::where('tutor_user_id', Auth::id())
                ->where('type', 'weekly')
                ->where('day_of_week', $availability->day_of_week)
                ->where('id', '!=', $availability->id)
                ->where('start_time', '<', $endTime)
                ->where('end_time', '>', $startTime)
                ->exists();

            if ($hasConflict) {
                return back()
                    ->withInput()
                    ->with('editing_availability_id', $availability->id)
                    ->withErrors([
                        'edit_start_time' => 'This availability slot overlaps with an existing slot.',
                    ]);
            }
        }

        $availability->update([
            'start_time' => $startTime,
            'end_time' => $endTime,
        ]);

        return redirect()
            ->route('tutor.availability.index')
            ->with('success', 'Availability slot updated successfully.');
    }

    public function destroy(TutorAvailability $availability): RedirectResponse
    {
        if ((int) $availability->tutor_user_id !== (int) Auth::id()) {
            abort(403, 'Unauthorized access');
        }

        $availability->delete();

        return redirect()
            ->route('tutor.availability.index')
            ->with('success', 'Availability slot deleted successfully.');
    }
}
