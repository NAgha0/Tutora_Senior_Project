<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseTutor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ChairApprovedTutorsController extends Controller
{
    public function index()
    {
        $rows = DB::table('course_tutors')
            ->join('courses', 'course_tutors.course_id', '=', 'courses.id')
            ->join('departments', 'courses.department_id', '=', 'departments.id')
            ->join('users', 'course_tutors.tutor_user_id', '=', 'users.id')
            ->where('departments.chair_user_id', Auth::id())
            ->select(
                'course_tutors.id',
                'course_tutors.course_id',
                'course_tutors.tutor_user_id',
                'course_tutors.approved_by_user_id',
                'course_tutors.approved_at',
                'courses.code',
                'courses.title',
                'users.name as tutor_name',
                'users.last_name as tutor_last_name',
                'users.ndu_no'
            )
            ->orderBy('users.name')
            ->orderBy('users.last_name')
            ->orderBy('courses.code')
            ->get();

        $approvedTutors = $rows
            ->groupBy('tutor_user_id')
            ->map(function ($group) {
                $first = $group->first();

                return (object) [
                    'tutor_user_id' => $first->tutor_user_id,
                    'tutor_name' => $first->tutor_name,
                    'tutor_last_name' => $first->tutor_last_name,
                    'ndu_no' => $first->ndu_no,
                    'approved_at' => $group
                        ->pluck('approved_at')
                        ->filter()
                        ->sort()
                        ->first(),
                    'courses' => $group->map(function ($row) {
                        return (object) [
                            'course_tutor_id' => $row->id,
                            'code' => $row->code,
                            'title' => $row->title,
                        ];
                    })->values(),
                ];
            })
            ->sortBy(function ($tutor) {
                return trim(($tutor->tutor_name ?? '').' '.($tutor->tutor_last_name ?? ''));
            }, SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        return view('chair.approved_tutors.index', compact('approvedTutors'));
    }

    public function remove($courseTutor)
    {
        $record = DB::table('course_tutors')
            ->join('courses', 'course_tutors.course_id', '=', 'courses.id')
            ->join('departments', 'courses.department_id', '=', 'departments.id')
            ->where('course_tutors.id', $courseTutor)
            ->where('departments.chair_user_id', Auth::id())
            ->select('course_tutors.id')
            ->first();

        if (! $record) {
            abort(404, 'Approved tutor record not found.');
        }

        DB::table('course_tutors')
            ->where('id', $courseTutor)
            ->delete();

        return back()->with('success', 'Tutor removed successfully.');
    }

    public function bulkRemove(Request $request)
    {
        $validated = $request->validate([
            'selected_course_tutors' => ['required', 'array', 'min:1'],
            'selected_course_tutors.*' => ['integer'],
        ]);

        $ownedCourseTutorIds = DB::table('course_tutors')
            ->join('courses', 'course_tutors.course_id', '=', 'courses.id')
            ->join('departments', 'courses.department_id', '=', 'departments.id')
            ->whereIn('course_tutors.id', $validated['selected_course_tutors'])
            ->where('departments.chair_user_id', Auth::id())
            ->pluck('course_tutors.id')
            ->toArray();

        if (empty($ownedCourseTutorIds)) {
            return back()->with('error', 'No valid tutor-course assignments were selected.');
        }

        DB::table('course_tutors')->whereIn('id', $ownedCourseTutorIds)->delete();

        return back()->with('success', count($ownedCourseTutorIds).' tutor-course assignment(s) removed successfully.');
    }

    public function viewUploadedMaterials(Course $course)
    {
        // chairCourse middleware already validated ownership of this course

        $hasApprovedTutor = CourseTutor::query()
            ->where('course_id', $course->id)
            ->whereNotNull('approved_at')
            ->exists();

        if (! $hasApprovedTutor) {
            return redirect()
                ->route('chair.courses.index')
                ->with('error', 'Uploaded materials are available once at least one tutor is approved for this course.');
        }

        $materials = DB::table('course_materials')
            ->join('users', 'course_materials.tutor_user_id', '=', 'users.id')
            ->where('course_materials.course_id', $course->id)
            ->whereNotNull('course_materials.tutor_user_id') // optional but clean
            ->select(
                'course_materials.id',
                'course_materials.title',
                'course_materials.description',
                'course_materials.attachment_path',
                'course_materials.attachment_name',
                'users.name as tutor_name',
                'users.last_name as tutor_last_name',
                'users.ndu_no as tutor_ndu_no'
            )
            ->orderBy('users.name')
            ->get();

        return view('chair.courses.uploaded_materials', compact('course', 'materials'));
    }
}
