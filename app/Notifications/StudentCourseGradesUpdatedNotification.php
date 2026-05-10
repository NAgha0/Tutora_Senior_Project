<?php

namespace App\Notifications;

use App\Models\Course;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class StudentCourseGradesUpdatedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public User $student,
        public Course $course
    ) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $studentLabel = $this->student->display_name ?: $this->student->name;

        return [
            'title' => 'Grade update',
            'body' => $studentLabel.' updated progress for '.$this->course->code.'.',
            'student_id' => $this->student->id,
            'course_id' => $this->course->id,
            'url' => route('tutor.workspace.students.show', [$this->student, $this->course]),
        ];
    }
}
