<?php

namespace App\Http\Controllers;

use App\Models\TutorApplication;
use App\Models\TutorRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StudentTutorOpeningsController extends Controller
{
    public function index()
    {
        $student = Auth::user();
        session(['student_tutor_openings_last_seen_at' => now()->toDateTimeString()]);

        $takenCourseIds = $student->transcripts()
            ->where(function ($query) {
                $query->where('year', '<', 2026)
                    ->orWhere(function ($query) {
                        $query->where('year', 2026)
                                ->where('sem', '!=', 'Spring');
                    });
            })
            ->pluck('course_id');

        $openings = TutorRequest::with(['course.department'])
            ->whereHas('course')
            ->where('is_active', true)
            ->whereIn('course_id', $takenCourseIds)
            ->latest()
            ->get();

        $myApplications = TutorApplication::where('student_user_id', $student->id)
            ->get()
            ->keyBy('tutor_request_id');

        return view('student.tutor_openings.index', compact('openings', 'myApplications'));
    }

    public function apply(Request $request, TutorRequest $tutorRequest)
    {
        $request->validate([
            'message' => 'nullable|string|max:1000',
        ]);

        if (!$tutorRequest->is_active) {
            return back()->with('error', 'This course is not accepting tutor applications right now.');
        }

        $hasTakenBeforeSpring2026 = Auth::user()->transcripts()
            ->where('course_id', $tutorRequest->course_id)
            ->where(function ($query) {
                $query->where('year', '<', 2026)
                    ->orWhere(function ($query) {
                        $query->where('year', 2026)
                                ->whereIn('sem', ['Fall']); // adjust if needed
                    });
            })
            ->exists();

        if (!$hasTakenBeforeSpring2026) {
            return back()->with('error', 'You can only apply for courses completed before Spring 2026.');
        }

        $alreadyTutor = DB::table('course_tutors')
            ->where('course_id', $tutorRequest->course_id)
            ->where('tutor_user_id', Auth::id())
            ->exists();

        if ($alreadyTutor) {
            return back()->with('error', 'You are already an approved tutor for this course.');
        }

        $exists = TutorApplication::where('tutor_request_id', $tutorRequest->id)
            ->where('student_user_id', Auth::id())
            ->where('status', TutorApplication::STATUS_PENDING)
            ->exists();

        if ($exists) {
            return back()->with('error', 'You already applied for this course.');
        }

        TutorApplication::create([
            'tutor_request_id' => $tutorRequest->id,
            'student_user_id' => Auth::id(),
            'message' => $request->message,
            'status' => TutorApplication::STATUS_PENDING,
        ]);

        return back()->with('success', 'Your tutor application was submitted.');
    }
}