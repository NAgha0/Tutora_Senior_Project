<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseAnnouncement;
use App\Models\CourseAssignment;
use App\Models\CourseMaterial;
use App\Models\Message;
use App\Models\TutoringRequest;
use App\Models\User;
use App\Services\GamificationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TutorCourseContentController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    private function authorizeTutorCourse(Course $course): void
    {
        $tutorId = Auth::id();

        $hasAccess = TutoringRequest::query()
            ->where('tutor_user_id', $tutorId)
            ->where('course_id', $course->id)
            ->whereIn('status', TutoringRequest::workspaceThreadStatuses())
            ->exists();

        if (! $hasAccess) {
            abort(403, 'Unauthorized access');
        }
    }

    private function authorizeTutorStudentCourse(User $student, Course $course): void
    {
        $this->authorizeTutorCourse($course);

        $hasAccess = TutoringRequest::query()
            ->where('tutor_user_id', Auth::id())
            ->where('student_user_id', $student->id)
            ->where('course_id', $course->id)
            ->whereIn('status', TutoringRequest::workspaceThreadStatuses())
            ->exists();

        if (! $hasAccess) {
            abort(403, 'Unauthorized access');
        }
    }

    private function ensureCourseWideMaterial(Course $course, CourseMaterial $material): void
    {
        if (
            (int) $material->course_id !== (int) $course->id ||
            $material->student_user_id !== null ||
            (int) $material->tutor_user_id !== (int) Auth::id()
        ) {
            abort(403, 'Unauthorized access');
        }
    }

    private function ensureStudentMaterial(User $student, Course $course, CourseMaterial $material): void
    {
        if (
            (int) $material->course_id !== (int) $course->id ||
            (int) $material->student_user_id !== (int) $student->id ||
            (int) $material->tutor_user_id !== (int) Auth::id()
        ) {
            abort(403, 'Unauthorized access');
        }
    }

    private function ensureCourseWideAnnouncement(Course $course, CourseAnnouncement $announcement): void
    {
        if (
            (int) $announcement->course_id !== (int) $course->id ||
            $announcement->student_user_id !== null ||
            (int) $announcement->tutor_user_id !== (int) Auth::id()
        ) {
            abort(403, 'Unauthorized access');
        }
    }

    private function ensureStudentAnnouncement(User $student, Course $course, CourseAnnouncement $announcement): void
    {
        if (
            (int) $announcement->course_id !== (int) $course->id ||
            (int) $announcement->student_user_id !== (int) $student->id ||
            (int) $announcement->tutor_user_id !== (int) Auth::id()
        ) {
            abort(403, 'Unauthorized access');
        }
    }

    private function ensureCourseWideAssignment(Course $course, CourseAssignment $assignment): void
    {
        if (
            (int) $assignment->course_id !== (int) $course->id ||
            $assignment->student_user_id !== null ||
            (int) $assignment->tutor_user_id !== (int) Auth::id()
        ) {
            abort(403, 'Unauthorized access');
        }
    }

    private function ensureStudentAssignment(User $student, Course $course, CourseAssignment $assignment): void
    {
        if (
            (int) $assignment->course_id !== (int) $course->id ||
            (int) $assignment->student_user_id !== (int) $student->id ||
            (int) $assignment->tutor_user_id !== (int) Auth::id()
        ) {
            abort(403, 'Unauthorized access');
        }
    }

    /**
     * @return array{incomingRequestsCount: int}
     */
    private function tutorNavData(): array
    {
        $lastSeen = session('tutor_incoming_requests_last_seen_at');
        $lastSeenAt = now();
        if (is_string($lastSeen) && trim($lastSeen) !== '') {
            try {
                $lastSeenAt = Carbon::parse($lastSeen);
            } catch (\Throwable) {
            }
        }

        return [
            'incomingRequestsCount' => TutoringRequest::query()
                ->where('tutor_user_id', Auth::id())
                ->where('student_user_id', '!=', Auth::id())
                ->where('status', TutoringRequest::STATUS_PENDING)
                ->where('created_at', '>', $lastSeenAt)
                ->count()
                + Message::query()
                    ->where('tutor_user_id', Auth::id())
                    ->where('message_type', Message::TYPE_SESSION_CANCELLATION)
                    ->where('cancellation_status', Message::CANCELLATION_PENDING)
                    ->where('cancellation_requested_by_user_id', '!=', Auth::id())
                    ->where('created_at', '>', $lastSeenAt)
                    ->count(),
        ];
    }

    private function materialIndexView(Course $course, ?User $student = null)
    {
        $materials = CourseMaterial::query()
            ->where('course_id', $course->id)
            ->where('tutor_user_id', Auth::id())
            ->when(
                $student,
                fn ($query) => $query->where('student_user_id', $student->id),
                fn ($query) => $query->whereNull('student_user_id')
            )
            ->latest()
            ->get();

        return view('tutor.course_content.index', [
            'course' => $course,
            'student' => $student,
            'section' => 'materials',
            'materials' => $materials,
            'announcements' => collect(),
            'assignments' => collect(),
            'data' => $this->tutorNavData(),
        ]);
    }

    private function announcementIndexView(Course $course, ?User $student = null)
    {
        $announcements = CourseAnnouncement::query()
            ->where('course_id', $course->id)
            ->where('tutor_user_id', Auth::id())
            ->when(
                $student,
                fn ($query) => $query->where('student_user_id', $student->id),
                fn ($query) => $query->whereNull('student_user_id')
            )
            ->latest()
            ->get();

        return view('tutor.course_content.index', [
            'course' => $course,
            'student' => $student,
            'section' => 'announcements',
            'materials' => collect(),
            'announcements' => $announcements,
            'assignments' => collect(),
            'data' => $this->tutorNavData(),
        ]);
    }

    private function assignmentIndexView(Course $course, ?User $student = null)
    {
        $assignments = CourseAssignment::query()
            ->where('course_id', $course->id)
            ->where('tutor_user_id', Auth::id())
            ->when(
                $student,
                fn ($query) => $query->where('student_user_id', $student->id),
                fn ($query) => $query->whereNull('student_user_id')
            )
            ->latest()
            ->get();

        return view('tutor.course_content.index', [
            'course' => $course,
            'student' => $student,
            'section' => 'assignments',
            'materials' => collect(),
            'announcements' => collect(),
            'assignments' => $assignments,
            'data' => $this->tutorNavData(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | MATERIALS - COURSE WIDE
    |--------------------------------------------------------------------------
    */

    public function materialsIndex(Course $course)
    {
        $this->authorizeTutorCourse($course);

        return $this->materialIndexView($course);
    }

    public function materialsCreate(Course $course)
    {
        $this->authorizeTutorCourse($course);

        return $this->materialIndexView($course);
    }

    public function materialsStore(Request $request, Course $course)
    {
        $this->authorizeTutorCourse($course);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'attachment' => ['required', 'file', 'max:65536'],
        ]);

        $path = null;
        $name = null;

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $path = $file->store('course-content/materials', 'public');
            $name = $file->getClientOriginalName();
        }

        $material = CourseMaterial::create([
            'course_id' => $course->id,
            'student_user_id' => null,
            'tutor_user_id' => Auth::id(),
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'attachment_path' => $path,
            'attachment_name' => $name,
        ]);

        app(GamificationService::class)->rewardUpload(Auth::user(), $material);

        return redirect()
            ->route('tutor.workspace.courses.materials.index', $course)
            ->with('success', 'Material published successfully.');
    }

    public function materialsEdit(Course $course, CourseMaterial $material)
    {
        $this->authorizeTutorCourse($course);
        $this->ensureCourseWideMaterial($course, $material);

        return $this->materialIndexView($course);
    }

    public function materialsUpdate(Request $request, Course $course, CourseMaterial $material)
    {
        $this->authorizeTutorCourse($course);
        $this->ensureCourseWideMaterial($course, $material);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'attachment' => ['nullable', 'file', 'max:65536'],
        ]);

        $data = [
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
        ];

        if ($request->hasFile('attachment')) {
            if ($material->attachment_path) {
                Storage::disk('public')->delete($material->attachment_path);
            }

            $file = $request->file('attachment');
            $data['attachment_path'] = $file->store('course-content/materials', 'public');
            $data['attachment_name'] = $file->getClientOriginalName();
        }

        $material->update($data);

        return redirect()
            ->route('tutor.workspace.courses.materials.index', $course)
            ->with('success', 'Material updated successfully.');
    }

    public function materialsDestroy(Course $course, CourseMaterial $material)
    {
        $this->authorizeTutorCourse($course);
        $this->ensureCourseWideMaterial($course, $material);

        if ($material->attachment_path) {
            Storage::disk('public')->delete($material->attachment_path);
        }

        $material->delete();

        return redirect()
            ->route('tutor.workspace.courses.materials.index', $course)
            ->with('success', 'Material deleted successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | MATERIALS - STUDENT SPECIFIC
    |--------------------------------------------------------------------------
    */

    public function studentMaterialsIndex(User $student, Course $course)
    {
        $this->authorizeTutorStudentCourse($student, $course);

        return $this->materialIndexView($course, $student);
    }

    public function studentMaterialsCreate(User $student, Course $course)
    {
        $this->authorizeTutorStudentCourse($student, $course);

        return $this->materialIndexView($course, $student);
    }

    public function studentMaterialsStore(Request $request, User $student, Course $course)
    {
        $this->authorizeTutorStudentCourse($student, $course);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'attachment' => ['required', 'file', 'max:65536'],
        ]);

        $path = null;
        $name = null;

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $path = $file->store('course-content/materials', 'public');
            $name = $file->getClientOriginalName();
        }

        $material = CourseMaterial::create([
            'course_id' => $course->id,
            'student_user_id' => $student->id,
            'tutor_user_id' => Auth::id(),
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'attachment_path' => $path,
            'attachment_name' => $name,
        ]);

        app(GamificationService::class)->rewardUpload(Auth::user(), $material);

        return redirect()
            ->route('tutor.workspace.students.courses.materials.index', [$student, $course])
            ->with('success', 'Material created successfully.');
    }

    public function studentMaterialsEdit(User $student, Course $course, CourseMaterial $material)
    {
        $this->authorizeTutorStudentCourse($student, $course);
        $this->ensureStudentMaterial($student, $course, $material);

        return $this->materialIndexView($course, $student);
    }

    public function studentMaterialsUpdate(Request $request, User $student, Course $course, CourseMaterial $material)
    {
        $this->authorizeTutorStudentCourse($student, $course);
        $this->ensureStudentMaterial($student, $course, $material);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'attachment' => ['nullable', 'file', 'max:65536'],
        ]);

        $data = [
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
        ];

        if ($request->hasFile('attachment')) {
            if ($material->attachment_path) {
                Storage::disk('public')->delete($material->attachment_path);
            }

            $file = $request->file('attachment');
            $data['attachment_path'] = $file->store('course-content/materials', 'public');
            $data['attachment_name'] = $file->getClientOriginalName();
        }

        $material->update($data);

        return redirect()
            ->route('tutor.workspace.students.courses.materials.index', [$student, $course])
            ->with('success', 'Material updated successfully.');
    }

    public function studentMaterialsDestroy(User $student, Course $course, CourseMaterial $material)
    {
        $this->authorizeTutorStudentCourse($student, $course);
        $this->ensureStudentMaterial($student, $course, $material);

        if ($material->attachment_path) {
            Storage::disk('public')->delete($material->attachment_path);
        }

        $material->delete();

        return redirect()
            ->route('tutor.workspace.students.courses.materials.index', [$student, $course])
            ->with('success', 'Material deleted successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | ANNOUNCEMENTS - COURSE WIDE
    |--------------------------------------------------------------------------
    */

    public function announcementsIndex(Course $course)
    {
        $this->authorizeTutorCourse($course);

        return $this->announcementIndexView($course);
    }

    public function announcementsCreate(Course $course)
    {
        $this->authorizeTutorCourse($course);

        return $this->announcementIndexView($course);
    }

    public function announcementsStore(Request $request, Course $course)
    {
        $this->authorizeTutorCourse($course);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
        ]);

        CourseAnnouncement::create([
            'course_id' => $course->id,
            'student_user_id' => null,
            'tutor_user_id' => Auth::id(),
            'title' => $validated['title'],
            'body' => $validated['body'],
        ]);

        return redirect()
            ->route('tutor.workspace.courses.announcements.index', $course)
            ->with('success', 'Announcement published successfully.');
    }

    public function announcementsEdit(Course $course, CourseAnnouncement $announcement)
    {
        $this->authorizeTutorCourse($course);
        $this->ensureCourseWideAnnouncement($course, $announcement);

        return $this->announcementIndexView($course);
    }

    public function announcementsUpdate(Request $request, Course $course, CourseAnnouncement $announcement)
    {
        $this->authorizeTutorCourse($course);
        $this->ensureCourseWideAnnouncement($course, $announcement);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
        ]);

        $announcement->update([
            'title' => $validated['title'],
            'body' => $validated['body'],
        ]);

        return redirect()
            ->route('tutor.workspace.courses.announcements.index', $course)
            ->with('success', 'Announcement updated successfully.');
    }

    public function announcementsDestroy(Course $course, CourseAnnouncement $announcement)
    {
        $this->authorizeTutorCourse($course);
        $this->ensureCourseWideAnnouncement($course, $announcement);

        $announcement->delete();

        return redirect()
            ->route('tutor.workspace.courses.announcements.index', $course)
            ->with('success', 'Announcement deleted successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | ANNOUNCEMENTS - STUDENT SPECIFIC
    |--------------------------------------------------------------------------
    */

    public function studentAnnouncementsIndex(User $student, Course $course)
    {
        $this->authorizeTutorStudentCourse($student, $course);

        return $this->announcementIndexView($course, $student);
    }

    public function studentAnnouncementsCreate(User $student, Course $course)
    {
        $this->authorizeTutorStudentCourse($student, $course);

        return $this->announcementIndexView($course, $student);
    }

    public function studentAnnouncementsStore(Request $request, User $student, Course $course)
    {
        $this->authorizeTutorStudentCourse($student, $course);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
        ]);

        CourseAnnouncement::create([
            'course_id' => $course->id,
            'student_user_id' => $student->id,
            'tutor_user_id' => Auth::id(),
            'title' => $validated['title'],
            'body' => $validated['body'],
        ]);

        return redirect()
            ->route('tutor.workspace.students.courses.announcements.index', [$student, $course])
            ->with('success', 'Announcement created successfully.');
    }

    public function studentAnnouncementsEdit(User $student, Course $course, CourseAnnouncement $announcement)
    {
        $this->authorizeTutorStudentCourse($student, $course);
        $this->ensureStudentAnnouncement($student, $course, $announcement);

        return $this->announcementIndexView($course, $student);
    }

    public function studentAnnouncementsUpdate(Request $request, User $student, Course $course, CourseAnnouncement $announcement)
    {
        $this->authorizeTutorStudentCourse($student, $course);
        $this->ensureStudentAnnouncement($student, $course, $announcement);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
        ]);

        $announcement->update([
            'title' => $validated['title'],
            'body' => $validated['body'],
        ]);

        return redirect()
            ->route('tutor.workspace.students.courses.announcements.index', [$student, $course])
            ->with('success', 'Announcement updated successfully.');
    }

    public function studentAnnouncementsDestroy(User $student, Course $course, CourseAnnouncement $announcement)
    {
        $this->authorizeTutorStudentCourse($student, $course);
        $this->ensureStudentAnnouncement($student, $course, $announcement);

        $announcement->delete();

        return redirect()
            ->route('tutor.workspace.students.courses.announcements.index', [$student, $course])
            ->with('success', 'Announcement deleted successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | ASSIGNMENTS - COURSE WIDE
    |--------------------------------------------------------------------------
    */

    public function assignmentsIndex(Course $course)
    {
        $this->authorizeTutorCourse($course);

        return $this->assignmentIndexView($course);
    }

    public function assignmentsCreate(Course $course)
    {
        $this->authorizeTutorCourse($course);

        return $this->assignmentIndexView($course);
    }

    public function assignmentsStore(Request $request, Course $course)
    {
        $this->authorizeTutorCourse($course);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'instructions' => ['required', 'string'],
            'due_date' => ['nullable', 'date'],
            'marks' => ['nullable', 'integer', 'min:0'],
            'attachment' => ['required', 'file', 'max:65536'],
        ]);

        $path = null;
        $name = null;

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $path = $file->store('course-content/assignments', 'public');
            $name = $file->getClientOriginalName();
        }

        $assignment = CourseAssignment::create([
            'course_id' => $course->id,
            'student_user_id' => null,
            'tutor_user_id' => Auth::id(),
            'title' => $validated['title'],
            'instructions' => $validated['instructions'],
            'due_date' => $validated['due_date'] ?? null,
            'marks' => $validated['marks'] ?? null,
            'attachment_path' => $path,
            'attachment_name' => $name,
        ]);

        app(GamificationService::class)->rewardUpload(Auth::user(), $assignment);

        return redirect()
            ->route('tutor.workspace.courses.assignments.index', $course)
            ->with('success', 'Assignment published successfully.');
    }

    public function assignmentsEdit(Course $course, CourseAssignment $assignment)
    {
        $this->authorizeTutorCourse($course);
        $this->ensureCourseWideAssignment($course, $assignment);

        return $this->assignmentIndexView($course);
    }

    public function assignmentsUpdate(Request $request, Course $course, CourseAssignment $assignment)
    {
        $this->authorizeTutorCourse($course);
        $this->ensureCourseWideAssignment($course, $assignment);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'instructions' => ['required', 'string'],
            'due_date' => ['nullable', 'date'],
            'marks' => ['nullable', 'integer', 'min:0'],
        ]);

        $assignment->update([
            'title' => $validated['title'],
            'instructions' => $validated['instructions'],
            'due_date' => $validated['due_date'] ?? null,
            'marks' => $validated['marks'] ?? null,
        ]);

        return redirect()
            ->route('tutor.workspace.courses.assignments.index', $course)
            ->with('success', 'Assignment updated successfully.');
    }

    public function assignmentsDestroy(Course $course, CourseAssignment $assignment)
    {
        $this->authorizeTutorCourse($course);
        $this->ensureCourseWideAssignment($course, $assignment);

        $assignment->delete();

        return redirect()
            ->route('tutor.workspace.courses.assignments.index', $course)
            ->with('success', 'Assignment deleted successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | ASSIGNMENTS - STUDENT SPECIFIC
    |--------------------------------------------------------------------------
    */

    public function studentAssignmentsIndex(User $student, Course $course)
    {
        $this->authorizeTutorStudentCourse($student, $course);

        return $this->assignmentIndexView($course, $student);
    }

    public function studentAssignmentsCreate(User $student, Course $course)
    {
        $this->authorizeTutorStudentCourse($student, $course);

        return $this->assignmentIndexView($course, $student);
    }

    public function studentAssignmentsStore(Request $request, User $student, Course $course)
    {
        $this->authorizeTutorStudentCourse($student, $course);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'instructions' => ['required', 'string'],
            'due_date' => ['nullable', 'date'],
            'marks' => ['nullable', 'integer', 'min:0'],
            'attachment' => ['required', 'file', 'max:65536'],
        ]);

        $path = null;
        $name = null;

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $path = $file->store('course-content/assignments', 'public');
            $name = $file->getClientOriginalName();
        }

        $assignment = CourseAssignment::create([
            'course_id' => $course->id,
            'student_user_id' => $student->id,
            'tutor_user_id' => Auth::id(),
            'title' => $validated['title'],
            'instructions' => $validated['instructions'],
            'due_date' => $validated['due_date'] ?? null,
            'marks' => $validated['marks'] ?? null,
            'attachment_path' => $path,
            'attachment_name' => $name,
        ]);

        app(GamificationService::class)->rewardUpload(Auth::user(), $assignment);

        return redirect()
            ->route('tutor.workspace.students.courses.assignments.index', [$student, $course])
            ->with('success', 'Assignment created successfully.');
    }

    public function studentAssignmentsEdit(User $student, Course $course, CourseAssignment $assignment)
    {
        $this->authorizeTutorStudentCourse($student, $course);
        $this->ensureStudentAssignment($student, $course, $assignment);

        return $this->assignmentIndexView($course, $student);
    }

    public function studentAssignmentsUpdate(Request $request, User $student, Course $course, CourseAssignment $assignment)
    {
        $this->authorizeTutorStudentCourse($student, $course);
        $this->ensureStudentAssignment($student, $course, $assignment);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'instructions' => ['required', 'string'],
            'due_date' => ['nullable', 'date'],
            'marks' => ['nullable', 'integer', 'min:0'],
        ]);

        $assignment->update([
            'title' => $validated['title'],
            'instructions' => $validated['instructions'],
            'due_date' => $validated['due_date'] ?? null,
            'marks' => $validated['marks'] ?? null,
        ]);

        return redirect()
            ->route('tutor.workspace.students.courses.assignments.index', [$student, $course])
            ->with('success', 'Assignment updated successfully.');
    }

    public function studentAssignmentsDestroy(User $student, Course $course, CourseAssignment $assignment)
    {
        $this->authorizeTutorStudentCourse($student, $course);
        $this->ensureStudentAssignment($student, $course, $assignment);

        $assignment->delete();

        return redirect()
            ->route('tutor.workspace.students.courses.assignments.index', [$student, $course])
            ->with('success', 'Assignment deleted successfully.');
    }
}
