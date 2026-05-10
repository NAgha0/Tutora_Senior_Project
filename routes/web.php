<?php

use App\Http\Controllers\AiGeneratedExamController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\ChairApprovedTutorsController;
use App\Http\Controllers\ChairAnalyticsController;
use App\Http\Controllers\ChairComplaintController;
use App\Http\Controllers\ChairGradeAnalyticsController;
use App\Http\Controllers\ChairTutorApplicationsController;
use App\Http\Controllers\ChairTutorFeedbackController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DashboardTodoController;
use App\Http\Controllers\MessageCancellationController;
use App\Http\Controllers\MessagingController;
use App\Http\Controllers\ProfileAwardsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentCourseGradeController;
use App\Http\Controllers\StudentTutorEvaluationController;
use App\Http\Controllers\StudentTutoringRequestController;
use App\Http\Controllers\StudentTutorOpeningsController;
use App\Http\Controllers\StudentWorkspaceController;
use App\Http\Controllers\TutorAvailabilityController;
use App\Http\Controllers\TutorCourseContentController;
use App\Http\Controllers\TutorFeedbackController;
use App\Http\Controllers\TutorTutoringRequestController;
use App\Http\Controllers\TutorWorkspaceController;
use App\Http\Controllers\WorkspaceMessageController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginPage'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('loginAction');
});

Route::middleware('auth')->group(function () {

    // Logout
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::post('/profile/equip-frame', [ProfileController::class, 'equipProfileFrame'])
        ->name('profile.equipFrame');

    Route::get('/profile/awards', [ProfileAwardsController::class, 'show'])->name('profile.awards');
    Route::post('/profile/awards/{tutorBadge}/feature', [ProfileAwardsController::class, 'toggleFeatured'])
        ->name('profile.awards.feature');

    Route::post('/messages/{message}/cancellation/accept', [MessageCancellationController::class, 'accept'])
        ->name('messages.cancellation.accept');

    Route::post('/messages/{message}/cancellation/dismiss', [MessageCancellationController::class, 'dismiss'])
        ->name('messages.cancellation.dismiss');

    Route::get('/messages', [MessagingController::class, 'index'])
        ->name('messages.index');
    Route::get('/messages/{conversation}', [MessagingController::class, 'show'])
        ->name('messages.show');
    Route::post('/messages/{conversation}', [MessagingController::class, 'store'])
        ->name('messages.store');

    // Personal dashboard checklist (chairs & tutors only; enforced in controller)
    Route::post('/dashboard/todos', [DashboardTodoController::class, 'store'])
        ->name('dashboard.todos.store');
    Route::patch('/dashboard/todos/{dashboardTodo}', [DashboardTodoController::class, 'update'])
        ->name('dashboard.todos.update');
    Route::delete('/dashboard/todos/{dashboardTodo}', [DashboardTodoController::class, 'destroy'])
        ->name('dashboard.todos.destroy');

    Route::post('/sessions/{session}/no-show', [CalendarController::class, 'markNoShow'])
        ->name('sessions.no-show');
    Route::post('/sessions/{session}/no-show-warning-seen', [CalendarController::class, 'markNoShowWarningSeen'])
        ->name('sessions.no-show.warning-seen');
});

Route::middleware(['auth', 'chairCourse'])->group(function () {

    // Chair Dashboard
    Route::get('/chair/dashboard', [DashboardController::class, 'chair'])
        ->name('chair.dashboard');

    // Chair: aggregated tutor evaluation summaries (no individual reviews)
    Route::get('/chair/feedback/courses', [ChairTutorFeedbackController::class, 'coursesIndex'])
        ->name('chair.feedback.courses.index');

    Route::get('/chair/feedback/courses/{course}', [ChairTutorFeedbackController::class, 'courseTutors'])
        ->name('chair.feedback.courses.show');

    // Chair: view courses in their department
    Route::get('/chair/courses', [CourseController::class, 'chairIndex'])
        ->name('chair.courses.index');

    Route::get('/chair/courses/{course}', [CourseController::class, 'chairShow'])
        ->name('chair.courses.show');

    // Chair: request tutors for a course
    Route::post('/chair/courses/{course}/request-tutors', [CourseController::class, 'requestTutors'])
        ->name('chair.courses.requestTutors');

    // Chair: stop requesting tutors
    Route::delete('/chair/courses/{course}/request-tutors', [CourseController::class, 'stopRequestTutors'])
        ->name('chair.courses.stopRequestTutors');

    // Chair: department-wide pending tutor applications
    Route::get('/chair/tutor-applications', [ChairTutorApplicationsController::class, 'departmentIndex'])
        ->name('chair.tutorApplications.departmentIndex');

    // Chair: view applications for a course
    Route::get('/chair/courses/{course}/tutor-applications', [ChairTutorApplicationsController::class, 'index'])
        ->name('chair.tutorApplications.index');

    // Chair: approve/reject applications
    Route::post('/chair/tutor-applications/{application}/approve', [ChairTutorApplicationsController::class, 'approve'])
        ->name('chair.tutorApplications.approve');

    Route::post('/chair/tutor-applications/{application}/reject', [ChairTutorApplicationsController::class, 'reject'])
        ->name('chair.tutorApplications.reject');

    Route::get('/chair/students/{student}/transcript', [ChairTutorApplicationsController::class, 'showTranscript'])
        ->name('chair.students.transcript');

    // Chair: approved tutors management
    Route::get('/chair/approved-tutors', [ChairApprovedTutorsController::class, 'index'])
        ->name('chair.approvedTutors.index');

    Route::post('/chair/approved-tutors/{courseTutor}/remove', [ChairApprovedTutorsController::class, 'remove'])
        ->name('chair.approvedTutors.remove');

    Route::post('/chair/approved-tutors/remove-selected', [ChairApprovedTutorsController::class, 'bulkRemove'])
        ->name('chair.approvedTutors.bulkRemove');

    Route::get('/chair/courses/{course}/uploaded-materials', [ChairApprovedTutorsController::class, 'viewUploadedMaterials'])
        ->name('chair.uploadedMaterials');

    Route::get('/chair/grade-analytics', [ChairGradeAnalyticsController::class, 'index'])
        ->name('chair.gradeAnalytics.index');

    Route::get('/chair/grade-analytics/courses/{course}', [ChairGradeAnalyticsController::class, 'course'])
        ->name('chair.gradeAnalytics.course');

    Route::get('/chair/analytics', [ChairAnalyticsController::class, 'index'])
        ->name('chair.analytics.index');

    Route::get('/chair/analytics/overview', [ChairAnalyticsController::class, 'hub'])
        ->name('chair.analytics.hub');

    Route::get('/chair/analytics/courses', [ChairAnalyticsController::class, 'courses'])
        ->name('chair.analytics.courses');

    Route::get('/chair/analytics/tutors', [ChairAnalyticsController::class, 'tutors'])
        ->name('chair.analytics.tutors');

    Route::get('/chair/analytics/sessions', [ChairAnalyticsController::class, 'sessions'])
        ->name('chair.analytics.sessions');

    Route::get('/chair/complaints', [ChairComplaintController::class, 'index'])
        ->name('chair.complaints.index');

    Route::get('/chair/complaints/{complaint}', [ChairComplaintController::class, 'show'])
        ->name('chair.complaints.show');

    Route::patch('/chair/complaints/{complaint}/status', [ChairComplaintController::class, 'updateStatus'])
        ->name('chair.complaints.update-status');
});

Route::middleware(['auth', 'studentOnly'])->group(function () {

    // Student Dashboard
    Route::get('/student/dashboard', [DashboardController::class, 'student'])
        ->name('student.dashboard');

    Route::get('/student/calendar', [CalendarController::class, 'student'])
        ->name('student.calendar');

    Route::get('/student/complaints', [ComplaintController::class, 'index'])
        ->name('student.complaints.index');

    Route::get('/student/complaints/create', [ComplaintController::class, 'create'])
        ->name('student.complaints.create');

    Route::post('/student/complaints', [ComplaintController::class, 'store'])
        ->name('student.complaints.store');

    // Student: list tutor openings
    Route::get('/student/tutor-openings', [StudentTutorOpeningsController::class, 'index'])
        ->name('student.tutorOpenings.index');

    // Student: apply to tutor request
    Route::post('/student/tutor-openings/{tutorRequest}/apply', [StudentTutorOpeningsController::class, 'apply'])
        ->name('student.tutorOpenings.apply');

    // Student: browse courses
    Route::get('/student/courses', [StudentTutoringRequestController::class, 'courses'])
        ->name('student.courses.index');

    // Student: view tutors for a course
    Route::get('/student/courses/{course}/tutors', [StudentTutoringRequestController::class, 'tutors'])
        ->name('student.courses.tutors');

    // Student: view selected tutor schedule for a course
    Route::get('/student/courses/{course}/tutors/{tutor}', [StudentTutoringRequestController::class, 'showTutorSchedule'])
        ->name('student.courses.tutorSchedule');

    // Student: submit tutoring request
    Route::post('/student/tutoring-requests', [StudentTutoringRequestController::class, 'store'])
        ->name('student.tutoringRequests.store');

    // Student: update request
    Route::match(['put', 'patch'], '/student/tutoring-requests/{tutoringRequest}', [StudentTutoringRequestController::class, 'update'])
        ->name('student.tutoringRequests.update');

    // Student: cancel request
    Route::delete('/student/tutoring-requests/{tutoringRequest}', [StudentTutoringRequestController::class, 'destroy'])
        ->name('student.tutoringRequests.destroy');

    // Student: cancel accepted session
    Route::post('/student/tutoring-requests/{tutoringRequest}/cancel-accepted', [StudentTutoringRequestController::class, 'cancelAccepted'])
        ->name('student.tutoringRequests.cancelAccepted');

    // Student: list requests
    Route::get('/student/requests', [StudentTutoringRequestController::class, 'indexRequests'])
        ->name('student.tutoringRequests.index');

    // Student workspace - Phase 1 structure
    Route::get('/student/workspace/courses', [StudentWorkspaceController::class, 'coursesIndex'])
        ->name('student.workspace.courses.index');

    Route::get('/student/workspace/courses/{course}', [StudentWorkspaceController::class, 'courseShow'])
        ->name('student.workspace.courses.show');

    Route::put('/student/workspace/courses/{course}/grades', [StudentCourseGradeController::class, 'update'])
        ->name('student.workspace.courses.grades.update');

    Route::post('/student/workspace/assignments/{assignment}/submit', [StudentWorkspaceController::class, 'submitAssignment'])
        ->name('student.workspace.assignments.submit');

    Route::get('/student/workspace/tutors', [StudentWorkspaceController::class, 'tutorsIndex'])
        ->name('student.workspace.tutors.index');

    Route::get('/student/workspace/tutors/{tutor}', [StudentWorkspaceController::class, 'tutorShow'])
        ->name('student.workspace.tutors.show');

    Route::get('/student/tutor-evaluations', [StudentTutorEvaluationController::class, 'index'])
        ->name('student.tutor-evaluations.index');

    Route::get('/student/tutor-evaluations/course/{course}/tutor/{tutor}/create', [StudentTutorEvaluationController::class, 'create'])
        ->name('student.tutor-evaluations.create');

    Route::post('/student/tutor-evaluations/course/{course}/tutor/{tutor}', [StudentTutorEvaluationController::class, 'store'])
        ->name('student.tutor-evaluations.store');

    Route::get('/student/workspace/tutors/{tutor}/chat', [WorkspaceMessageController::class, 'studentShow'])
        ->name('student.workspace.tutors.chat.show');

    Route::post('/student/workspace/tutors/{tutor}/chat', [WorkspaceMessageController::class, 'studentStore'])
        ->name('student.workspace.tutors.chat.store');

    Route::get('/student/workspace/tutors/{tutor}/chat/{course}', [WorkspaceMessageController::class, 'legacyStudentChatRedirect'])
        ->name('student.workspace.tutors.chat.legacy');
});

Route::middleware(['auth', 'tutorOnly'])->group(function () {

    // Tutor Dashboard
    Route::get('/tutor/dashboard', [DashboardController::class, 'tutor'])
        ->name('tutor.dashboard');

    Route::get('/tutor/calendar', [CalendarController::class, 'tutor'])
        ->name('tutor.calendar');

    Route::patch('/tutor/calendar/sessions/{tutoringSession}', [CalendarController::class, 'updateSession'])
        ->name('tutor.calendar.sessions.update');

    // Tutor: view requests
    Route::get('/tutor/requests', [TutorTutoringRequestController::class, 'index'])
        ->name('tutor.requests.index');

    // Tutor: accept request
    Route::post('/tutor/requests/{tutoringRequest}/accept', [TutorTutoringRequestController::class, 'accept'])
        ->name('tutor.requests.accept');

    // Tutor: reject request
    Route::post('/tutor/requests/{tutoringRequest}/reject', [TutorTutoringRequestController::class, 'reject'])
        ->name('tutor.requests.reject');

    // Tutor: cancel accepted session
    Route::post('/tutor/requests/{tutoringRequest}/cancel-accepted', [TutorTutoringRequestController::class, 'cancelAccepted'])
        ->name('tutor.requests.cancelAccepted');

    // Tutor: availability management
    Route::get('/tutor/availability', [TutorAvailabilityController::class, 'index'])
        ->name('tutor.availability.index');

    Route::post('/tutor/availability', [TutorAvailabilityController::class, 'store'])
        ->name('tutor.availability.store');

    Route::delete('/tutor/availability/{availability}', [TutorAvailabilityController::class, 'destroy'])
        ->name('tutor.availability.destroy');

    Route::patch('/tutor/availability/{availability}', [TutorAvailabilityController::class, 'update'])
        ->name('tutor.availability.update');

    Route::patch('/tutor/courses/{course}/teaching-mode', [TutorAvailabilityController::class, 'updateTeachingMode'])
        ->name('tutor.courses.teachingMode');

    // Tutor workspace - Phase 1 structure
    Route::get('/tutor/workspace/courses', [TutorWorkspaceController::class, 'coursesIndex'])
        ->name('tutor.workspace.courses.index');

    Route::get('/tutor/workspace/courses/{course}', [TutorWorkspaceController::class, 'courseShow'])
        ->name('tutor.workspace.courses.show');

    Route::get('/tutor/workspace/students', [TutorWorkspaceController::class, 'studentsIndex'])
        ->name('tutor.workspace.students.index');

    Route::get('/tutor/workspace/students/{student}/chat', [WorkspaceMessageController::class, 'tutorShow'])
        ->name('tutor.workspace.students.chat.show');

    Route::post('/tutor/workspace/students/{student}/chat', [WorkspaceMessageController::class, 'tutorStore'])
        ->name('tutor.workspace.students.chat.store');

    Route::get('/tutor/workspace/students/{student}/chat/{course}', [WorkspaceMessageController::class, 'legacyTutorChatRedirect'])
        ->name('tutor.workspace.students.chat.legacy');

    Route::get('/tutor/workspace/students/{student}/{course?}', [TutorWorkspaceController::class, 'studentShow'])
        ->name('tutor.workspace.students.show');

    /*
    |--------------------------------------------------------------------------
    | Tutor workspace - Phase 2 content publishing (course-wide)
    |--------------------------------------------------------------------------
    */

    Route::prefix('/tutor/workspace/courses/{course}')->name('tutor.workspace.courses.')->group(function () {
        // Materials
        Route::get('/materials', [TutorCourseContentController::class, 'materialsIndex'])
            ->name('materials.index');

        Route::get('/materials/create', [TutorCourseContentController::class, 'materialsCreate'])
            ->name('materials.create');

        Route::post('/materials', [TutorCourseContentController::class, 'materialsStore'])
            ->name('materials.store');

        Route::get('/materials/{material}/edit', [TutorCourseContentController::class, 'materialsEdit'])
            ->name('materials.edit');

        Route::put('/materials/{material}', [TutorCourseContentController::class, 'materialsUpdate'])
            ->name('materials.update');

        Route::delete('/materials/{material}', [TutorCourseContentController::class, 'materialsDestroy'])
            ->name('materials.destroy');

        // Announcements
        Route::get('/announcements', [TutorCourseContentController::class, 'announcementsIndex'])
            ->name('announcements.index');

        Route::get('/announcements/create', [TutorCourseContentController::class, 'announcementsCreate'])
            ->name('announcements.create');

        Route::post('/announcements', [TutorCourseContentController::class, 'announcementsStore'])
            ->name('announcements.store');

        Route::get('/announcements/{announcement}/edit', [TutorCourseContentController::class, 'announcementsEdit'])
            ->name('announcements.edit');

        Route::put('/announcements/{announcement}', [TutorCourseContentController::class, 'announcementsUpdate'])
            ->name('announcements.update');

        Route::delete('/announcements/{announcement}', [TutorCourseContentController::class, 'announcementsDestroy'])
            ->name('announcements.destroy');

        // Assignments
        Route::get('/assignments', [TutorCourseContentController::class, 'assignmentsIndex'])
            ->name('assignments.index');

        Route::get('/assignments/create', [TutorCourseContentController::class, 'assignmentsCreate'])
            ->name('assignments.create');

        Route::post('/assignments', [TutorCourseContentController::class, 'assignmentsStore'])
            ->name('assignments.store');

        Route::get('/assignments/{assignment}/edit', [TutorCourseContentController::class, 'assignmentsEdit'])
            ->name('assignments.edit');

        Route::put('/assignments/{assignment}', [TutorCourseContentController::class, 'assignmentsUpdate'])
            ->name('assignments.update');

        Route::delete('/assignments/{assignment}', [TutorCourseContentController::class, 'assignmentsDestroy'])
            ->name('assignments.destroy');
    });

    /*
    |--------------------------------------------------------------------------
    | Tutor workspace - Phase 2 content publishing (student-specific)
    |--------------------------------------------------------------------------
    */

    Route::prefix('/tutor/workspace/students/{student}/courses/{course}')
        ->name('tutor.workspace.students.courses.')
        ->group(function () {
            // Materials
            Route::get('/materials', [TutorCourseContentController::class, 'studentMaterialsIndex'])
                ->name('materials.index');

            Route::get('/materials/create', [TutorCourseContentController::class, 'studentMaterialsCreate'])
                ->name('materials.create');

            Route::post('/materials', [TutorCourseContentController::class, 'studentMaterialsStore'])
                ->name('materials.store');

            Route::get('/materials/{material}/edit', [TutorCourseContentController::class, 'studentMaterialsEdit'])
                ->name('materials.edit');

            Route::put('/materials/{material}', [TutorCourseContentController::class, 'studentMaterialsUpdate'])
                ->name('materials.update');

            Route::delete('/materials/{material}', [TutorCourseContentController::class, 'studentMaterialsDestroy'])
                ->name('materials.destroy');

            // Announcements
            Route::get('/announcements', [TutorCourseContentController::class, 'studentAnnouncementsIndex'])
                ->name('announcements.index');

            Route::get('/announcements/create', [TutorCourseContentController::class, 'studentAnnouncementsCreate'])
                ->name('announcements.create');

            Route::post('/announcements', [TutorCourseContentController::class, 'studentAnnouncementsStore'])
                ->name('announcements.store');

            Route::get('/announcements/{announcement}/edit', [TutorCourseContentController::class, 'studentAnnouncementsEdit'])
                ->name('announcements.edit');

            Route::put('/announcements/{announcement}', [TutorCourseContentController::class, 'studentAnnouncementsUpdate'])
                ->name('announcements.update');

            Route::delete('/announcements/{announcement}', [TutorCourseContentController::class, 'studentAnnouncementsDestroy'])
                ->name('announcements.destroy');

            // Assignments
            Route::get('/assignments', [TutorCourseContentController::class, 'studentAssignmentsIndex'])
                ->name('assignments.index');

            Route::get('/assignments/create', [TutorCourseContentController::class, 'studentAssignmentsCreate'])
                ->name('assignments.create');

            Route::post('/assignments', [TutorCourseContentController::class, 'studentAssignmentsStore'])
                ->name('assignments.store');

            Route::get('/assignments/{assignment}/edit', [TutorCourseContentController::class, 'studentAssignmentsEdit'])
                ->name('assignments.edit');

            Route::put('/assignments/{assignment}', [TutorCourseContentController::class, 'studentAssignmentsUpdate'])
                ->name('assignments.update');

            Route::delete('/assignments/{assignment}', [TutorCourseContentController::class, 'studentAssignmentsDestroy'])
                ->name('assignments.destroy');

            Route::patch('/submissions/{submission}', [TutorWorkspaceController::class, 'updateSubmissionReview'])
                ->name('submissions.update');
        });

    Route::get('/tutor/feedback', [TutorFeedbackController::class, 'coursesIndex'])
        ->name('tutor.feedback.courses');

    Route::get('/tutor/feedback/courses/{course}', [TutorFeedbackController::class, 'courseReviews'])
        ->name('tutor.feedback.course');
});

Route::middleware(['auth', 'studentOnly'])->group(function () {
    Route::get('/ai/exams', [AiGeneratedExamController::class, 'index'])->name('ai.exams.index');
    Route::get('/ai/exams/create', [AiGeneratedExamController::class, 'create'])->name('ai.exams.create');
    Route::post('/ai/exams', [AiGeneratedExamController::class, 'store'])->name('ai.exams.store');
    Route::get('/ai/exams/{aiGeneratedExam}', [AiGeneratedExamController::class, 'show'])->name('ai.exams.show');
});
