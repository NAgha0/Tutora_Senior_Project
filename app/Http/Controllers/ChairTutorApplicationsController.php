<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseTutor;
use App\Models\TutorApplication;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ChairTutorApplicationsController extends Controller
{
    public function departmentIndex()
    {
        session(['chair_pending_applications_last_seen_at' => now()->toDateTimeString()]);

        $applications = TutorApplication::with(['student', 'tutorRequest.course'])
            ->whereHas('tutorRequest.course.department', function ($q) {
                $q->where('chair_user_id', Auth::id());
            })
            ->latest()
            ->get();

        return view('chair.tutor_applications.department_index', compact('applications'));
    }

    public function index(Course $course)
    {
        // chairCourse middleware already validated ownership of this course
        session(['chair_pending_applications_last_seen_at' => now()->toDateTimeString()]);

        $applications = TutorApplication::with(['student', 'tutorRequest.course'])
            ->whereHas('tutorRequest', function ($q) use ($course) {
                $q->where('course_id', $course->id);
            })
            ->latest()
            ->get();

        return view('chair.tutor_applications.index', compact('course', 'applications'));
    }

    public function approve(TutorApplication $application)
    {
        $application->loadMissing('tutorRequest.course.department');

        // ownership check
        if ((int) $application->tutorRequest->course->department->chair_user_id !== (int) Auth::id()) {
            abort(403, 'Unauthorized access');
        }

        if ($application->status !== TutorApplication::STATUS_PENDING) {
            return back()->with('error', 'This application is already decided.');
        }

        DB::transaction(function () use ($application) {
            $application->update([
                'status' => TutorApplication::STATUS_APPROVED,
                'decided_by_user_id' => Auth::id(),
                'decided_at' => now(),
            ]);

            $courseTutor = CourseTutor::firstOrNew([
                'course_id' => $application->tutorRequest->course_id,
                'tutor_user_id' => $application->student_user_id,
            ]);
            $isNew = !$courseTutor->exists;
            $courseTutor->approved_by_user_id = Auth::id();
            $courseTutor->approved_at = now();
            if ($isNew) {
                $courseTutor->teaching_mode = CourseTutor::TEACHING_HYBRID;
            }
            $courseTutor->save();
        });

        return back()->with('success', 'Application approved and tutor added to course.');
    }

    public function reject(TutorApplication $application)
    {
        $application->loadMissing('tutorRequest.course.department');

        if ((int) $application->tutorRequest->course->department->chair_user_id !== (int) Auth::id()) {
            abort(403, 'Unauthorized access');
        }

        if ($application->status !== TutorApplication::STATUS_PENDING) {
            return back()->with('error', 'This application is already decided.');
        }

        DB::transaction(function () use ($application) {
            $application->update([
                'status' => TutorApplication::STATUS_REJECTED,
                'decided_by_user_id' => Auth::id(),
                'decided_at' => now(),
            ]);

            // optional: ensure removed if exists
            DB::table('course_tutors')
                ->where('course_id', $application->tutorRequest->course_id)
                ->where('tutor_user_id', $application->student_user_id)
                ->delete();
        });

        return back()->with('success', 'Application rejected.');
    }

    public function showTranscript(User $student)
    {
        $chair = Auth::user();
        abort_unless($chair && $chair->isChair(), 403);

        $chairId = (int) $chair->id;

        $ownsByMajor = (int) DB::table('users')
            ->leftJoin('majors', 'majors.id', '=', 'users.major_id')
            ->leftJoin('departments', 'departments.id', '=', 'majors.department_id')
            ->where('users.id', $student->id)
            ->value('departments.chair_user_id') === $chairId;

        $ownsByTranscript = DB::table('transcripts')
            ->join('courses', 'courses.id', '=', 'transcripts.course_id')
            ->join('departments', 'departments.id', '=', 'courses.department_id')
            ->where('transcripts.student_user_id', $student->id)
            ->where('departments.chair_user_id', $chairId)
            ->exists();

        abort_unless($ownsByMajor || $ownsByTranscript, 403, 'Unauthorized access');

        $transcripts = $student->transcripts()->with('course')->get();

        return view('chair.students.transcript', compact('student', 'transcripts'));
    }
}