<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_CHAIR = '0';

    public const ROLE_STUDENT = '1';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'ndu_no',
        'name',
        'father_name',
        'last_name',
        'username',
        'role',
        'major_id',
        'bio',
        'profile_photo_path',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isChair(): bool
    {
        return (string) $this->role === self::ROLE_CHAIR;
    }

    public function isStudent(): bool
    {
        return (string) $this->role === self::ROLE_STUDENT;
    }

    public function isTutor(): bool
    {
        return $this->isStudent() && $this->tutoredCourses()->exists();
    }

    protected function profileRoleLabel(): Attribute
    {
        return Attribute::get(function () {
            if ($this->isChair()) {
                return 'Chair';
            }

            if ($this->isTutor()) {
                return 'Tutor';
            }

            return 'Student';
        });
    }

    protected function displayName(): Attribute
    {
        return Attribute::get(fn () => trim($this->name.' '.(string) $this->last_name));
    }

    protected function profileInitials(): Attribute
    {
        return Attribute::get(function () {
            $first = mb_substr(trim((string) $this->name) ?: 'U', 0, 1);
            $lastSource = trim((string) $this->last_name) !== ''
                ? $this->last_name
                : (string) $this->father_name;
            $last = mb_substr(trim($lastSource) ?: ' ', 0, 1);

            return mb_strtoupper($first.$last);
        });
    }

    protected function profilePhotoUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            if (! $this->profile_photo_path) {
                return null;
            }

            $path = ltrim(str_replace('\\', '/', $this->profile_photo_path), '/');
            if (str_contains($path, '..')) {
                return null;
            }

            $base = '';
            if (! app()->runningInConsole() || app()->runningUnitTests()) {
                try {
                    $req = request();
                    if ($req) {
                        $base = rtrim($req->getBasePath(), '/');
                    }
                } catch (\Throwable) {
                    // request() unavailable
                }
            }

            if ($base !== '') {
                return $base.'/storage/'.$path;
            }

            if (app()->runningInConsole() && ! app()->runningUnitTests()) {
                return Storage::disk('public')->url($path);
            }

            // Same-origin URL so the browser always loads from the host you opened (fixes wrong APP_URL).
            return '/storage/'.$path;
        });
    }

    public function chairedDepartments(): HasMany
    {
        return $this->hasMany(Department::class, 'chair_user_id');
    }

    public function tutoredCourses()
    {
        return $this->belongsToMany(Course::class, 'course_tutors', 'tutor_user_id', 'course_id')
            ->withPivot(['approved_by_user_id', 'approved_at', 'teaching_mode'])
            ->withTimestamps();
    }

    public function transcripts()
    {
        return $this->hasMany(Transcript::class, 'student_user_id');
    }

    public function major()
    {
        return $this->belongsTo(Major::class);
    }

    public function tutorEvaluationsGiven(): HasMany
    {
        return $this->hasMany(TutorEvaluation::class, 'student_user_id');
    }

    public function tutorEvaluationsReceived(): HasMany
    {
        return $this->hasMany(TutorEvaluation::class, 'tutor_user_id');
    }

    public function sentMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_user_id');
    }

    public function tutorMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'tutor_user_id');
    }

    public function studentMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'student_user_id');
    }

    public function tutorConversations(): HasMany
    {
        return $this->hasMany(Conversation::class, 'tutor_user_id');
    }

    public function studentConversations(): HasMany
    {
        return $this->hasMany(Conversation::class, 'student_user_id');
    }

    public function courseAssignmentSubmissions(): HasMany
    {
        return $this->hasMany(CourseAssignmentSubmission::class, 'student_user_id');
    }

    public function tutorProfile(): HasOne
    {
        return $this->hasOne(TutorProfile::class);
    }

    public function dashboardTodos(): HasMany
    {
        return $this->hasMany(DashboardTodo::class);
    }

    public function tutorXpLogs(): HasMany
    {
        return $this->hasMany(TutorXpLog::class);
    }

    public function tutorBadges(): HasMany
    {
        return $this->hasMany(TutorBadge::class);
    }

    public function tutorChests(): HasMany
    {
        return $this->hasMany(TutorChest::class, 'tutor_user_id');
    }

    public function tutorCollectibleStacks(): HasMany
    {
        return $this->hasMany(TutorCollectibleCard::class);
    }

    public function tutorOwnedProfileFrames(): HasMany
    {
        return $this->hasMany(TutorProfileFrame::class);
    }

    public function studentCourseGrades(): HasMany
    {
        return $this->hasMany(StudentCourseGrade::class, 'student_user_id');
    }

    public function aiGeneratedExams(): HasMany
    {
        return $this->hasMany(AiGeneratedExam::class);
    }
}
