@extends('layouts.app')

@section('title', 'Tutor Courses — Tutora')

@section('content')
<div class="tu-page-shell tutor-courses-index">
    @include('tutor.partials.sidebar')

    <main class="tu-main-shell">
        <div class="tu-topbar tu-in tu-d-1">
            <div class="tu-header-group">
                <button id="tu-drawer-open"
                        class="w-11 h-11 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-[var(--color-sidebar-navy)] hover:bg-slate-50 hover:border-slate-300 transition shadow-sm shrink-0"
                        aria-label="Open menu">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>

                <div class="min-w-0">
                    <h1 class="tu-title">My Tutored Courses</h1>
                    <p class="tu-subtitle">These are the courses where you currently have accepted tutoring relationships.</p>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('tutor.dashboard') }}"
                   class="tu-btn-soft tu-btn-soft-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Back
                </a>

                <a href="{{ route('logout') }}"
                   class="tu-btn-soft tu-btn-soft-logout-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i> Logout
                </a>
            </div>
        </div>

        @if(session('success') || $errors->any())
            <div class="tu-inline-alerts">
                @if(session('success'))
                    <div class="tu-in tu-alert-success rounded-xl px-4 py-2.5 text-sm font-medium flex items-center gap-2">
                        <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="tu-in tu-alert-error rounded-xl px-4 py-2.5">
                        <ul class="list-disc list-inside text-xs space-y-0.5">
                            @foreach($errors->all() as $e)
                                <li>{{ $e }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        @endif

        <div class="tu-card tu-stat-card tu-blue-stat-border tu-courses-stat-banner tu-in tu-d-2">
            <span class="tu-section-icon tu-bg-blue-50">
                <i data-lucide="book-open" class="w-4 h-4 tu-text-blue"></i>
            </span>
            <div class="tu-stat-copy">
                <p>Total Courses</p>
                <p>{{ $courses->count() }}</p>
            </div>

            <div class="tu-course-search-wrap">
                <label class="sr-only" for="tu-course-search">Search courses</label>
                <div class="tu-course-search-field">
                    <i data-lucide="search" class="tu-course-search-icon"></i>
                    <input type="search"
                           id="tu-course-search"
                           class="tu-course-search-input"
                           placeholder="Search by name, code, or department…"
                           autocomplete="off">
                </div>
            </div>
        </div>

        <div class="tu-card tu-courses-list-card tu-in tu-d-6 p-4">
            <div class="rounded-lg border border-slate-200 p-4">
                <div class="tu-courses-list" id="tu-courses-grid">
                    @forelse ($courses->sortBy(fn ($course) => mb_strtolower(trim(($course->title ?? '') . ' ' . ($course->code ?? '')))) as $course)
                        @php
                            $needle = mb_strtolower(
                                trim(
                                    ($course->title ?? '') . ' '
                                    . ($course->code ?? '') . ' '
                                    . ($course->department->name ?? '')
                                )
                            );
                        @endphp
                        @php
                            $courseStudents = $studentsByCourseId->get($course->id, collect());
                            $hasStudents = $courseStudents->isNotEmpty();
                            $studentsModalPayload = $courseStudents
                                ->sortBy(fn ($student) => mb_strtolower(trim(($student->name ?? '') . ' ' . ($student->last_name ?? ''))))
                                ->map(fn ($student) => [
                                'first_name' => $student->name ?? '',
                                'last_name' => $student->last_name ?? '',
                                'url' => route('tutor.workspace.students.show', [$student, $course]),
                            ])->values();
                            $studentsModalB64 = base64_encode($studentsModalPayload->toJson(JSON_UNESCAPED_UNICODE));
                        @endphp
                        <div class="tu-card tu-course-card tu-course-grid-item tu-in tu-d-6"
                             data-course-search="{{ e($needle) }}">
                            <div class="tu-course-card-main">
                                <div class="tu-course-title">{{ $course->title }}</div>
                                <div class="space-y-1">
                                    @if($course->code)
                                        <div class="tu-course-meta font-semibold text-[var(--color-sidebar-navy,#0f172a)]">{{ $course->code }}</div>
                                    @endif
                                    @if($course->department)
                                        <div class="tu-course-meta">{{ $course->department->name }}</div>
                                    @else
                                        <div class="tu-course-meta">Department information unavailable</div>
                                    @endif
                                </div>
                            </div>

                            <div class="tu-course-actions-scroll">
                                <div class="tu-course-quick-actions" role="toolbar" aria-label="Course actions">
                                    <div class="tu-course-icon-wrap">
                                        <button type="button"
                                                class="tu-course-icon-btn tu-course-icon-btn--students"
                                                data-tu-open-students
                                                data-tu-students-b64="{{ $studentsModalB64 }}"
                                                aria-haspopup="dialog"
                                                aria-label="Students">
                                            <i data-lucide="users" class="w-[18px] h-[18px]"></i>
                                        </button>
                                        <span class="tu-course-icon-tip" aria-hidden="true">Students</span>
                                    </div>
                                    <div class="tu-course-icon-wrap">
                                        @if($hasStudents)
                                            <a href="{{ route('tutor.workspace.courses.materials.index', $course) }}"
                                            class="tu-course-icon-btn tu-course-icon-btn--materials"
                                            aria-label="Materials">
                                                <i data-lucide="files" class="w-[18px] h-[18px]"></i>
                                            </a>
                                        @else
                                            <button type="button"
                                                    class="tu-course-icon-btn tu-course-icon-btn--materials"
                                                    disabled
                                                    aria-label="Materials disabled">
                                                <i data-lucide="files" class="w-[18px] h-[18px]"></i>
                                            </button>
                                        @endif
                                        <span class="tu-course-icon-tip" aria-hidden="true">
                                            {{ $hasStudents ? 'Materials' : 'No students yet' }}
                                        </span>
                                    </div>

                                    <div class="tu-course-icon-wrap">
                                        @if($hasStudents)
                                            <a href="{{ route('tutor.workspace.courses.assignments.index', $course) }}"
                                            class="tu-course-icon-btn tu-course-icon-btn--assignments"
                                            aria-label="Assignments">
                                                <i data-lucide="clipboard-list" class="w-[18px] h-[18px]"></i>
                                            </a>
                                        @else
                                            <button type="button"
                                                    class="tu-course-icon-btn tu-course-icon-btn--assignments"
                                                    disabled
                                                    aria-label="Assignments disabled">
                                                <i data-lucide="clipboard-list" class="w-[18px] h-[18px]"></i>
                                            </button>
                                        @endif
                                        <span class="tu-course-icon-tip" aria-hidden="true">
                                            {{ $hasStudents ? 'Assignments' : 'No students yet' }}
                                        </span>
                                    </div>

                                    <div class="tu-course-icon-wrap">
                                        @if($hasStudents)
                                            <a href="{{ route('tutor.workspace.courses.announcements.index', $course) }}"
                                            class="tu-course-icon-btn tu-course-icon-btn--announcements"
                                            aria-label="Announcements">
                                                <i data-lucide="megaphone" class="w-[18px] h-[18px]"></i>
                                            </a>
                                        @else
                                            <button type="button"
                                                    class="tu-course-icon-btn tu-course-icon-btn--announcements"
                                                    disabled
                                                    aria-label="Announcements disabled">
                                                <i data-lucide="megaphone" class="w-[18px] h-[18px]"></i>
                                            </button>
                                        @endif
                                        <span class="tu-course-icon-tip" aria-hidden="true">
                                            {{ $hasStudents ? 'Announcements' : 'No students yet' }}
                                        </span>
                                    </div>

                                    @php
                                        $courseTutorRow = $courseTutorByCourseId->get($course->id);
                                    @endphp
                                    @if ($courseTutorRow)
                                        @php
                                            $teachingModeValue = old('teaching_mode', $courseTutorRow->teaching_mode ?? 'hybrid');
                                        @endphp
                                        <div class="tu-course-teaching-wrap">
                                            <form method="POST"
                                                  action="{{ route('tutor.courses.teachingMode', $course) }}"
                                                  class="tu-course-teaching-form">
                                                @csrf
                                                @method('PATCH')
                                                <label class="sr-only" for="tu-teaching-mode-{{ $course->id }}">Teaching mode for {{ $course->title }}</label>
                                                <select id="tu-teaching-mode-{{ $course->id }}"
                                                        name="teaching_mode"
                                                        class="tu-course-teaching-select"
                                                        title="How you offer this course for tutoring requests: online, in person, or hybrid."
                                                        onchange="this.form.submit()">
                                                    <option value="online_only" @selected($teachingModeValue === 'online_only')>Online only</option>
                                                    <option value="in_person_only" @selected($teachingModeValue === 'in_person_only')>In person only</option>
                                                    <option value="hybrid" @selected($teachingModeValue === 'hybrid')>Hybrid</option>
                                                </select>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="w-full">
                            <div class="tu-card tu-empty-state border-0 shadow-none">
                                <span class="w-16 h-16 rounded-2xl tu-bg-blue-50 flex items-center justify-center mb-3 mx-auto">
                                    <i data-lucide="book-x" class="w-7 h-7 tu-text-blue"></i>
                                </span>
                                <p>You do not currently have any accepted tutored courses yet.</p>
                                <p>Once a tutoring relationship is accepted, the course will appear here.</p>
                            </div>
                        </div>
                    @endforelse

                    @if($courses->isNotEmpty())
                        <div id="tu-course-filter-empty" class="w-full hidden">
                            <div class="tu-empty-state py-8">
                                <p>No courses match your search.</p>
                                <p>Try a different name, course code, or department.</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </main>
</div>

<div id="tu-course-students-modal" class="hidden" role="dialog" aria-modal="true" aria-labelledby="tu-course-students-modal-title">
    <div class="tu-course-students-modal-backdrop" data-tu-modal-close tabindex="-1"></div>
    <div class="tu-course-students-modal-panel">
        <div class="tu-course-students-modal-header">
            <h2 id="tu-course-students-modal-title">Students</h2>
            <button type="button" class="tu-course-students-modal-close" data-tu-modal-close aria-label="Close">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div class="tu-course-students-modal-body">
            <ul id="tu-course-students-modal-list" class="tu-course-students-modal-list"></ul>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
(function () {
    var input = document.getElementById('tu-course-search');
    if (!input) return;

    var items = document.querySelectorAll('#tu-courses-grid .tu-course-grid-item');
    var emptyEl = document.getElementById('tu-course-filter-empty');

    function apply() {
        var q = (input.value || '').trim().toLowerCase();
        var visible = 0;

        items.forEach(function (el) {
            var hay = (el.getAttribute('data-course-search') || '').toLowerCase();
            var show = !q || hay.indexOf(q) !== -1;
            el.classList.toggle('hidden', !show);
            if (show) {
                visible++;
            }
        });

        if (emptyEl) {
            emptyEl.classList.toggle('hidden', visible !== 0 || items.length === 0);
        }
    }

    input.addEventListener('input', apply);
    input.addEventListener('search', apply);
    apply();
})();

(function () {
    var modal = document.getElementById('tu-course-students-modal');
    if (!modal) return;

    var titleEl = document.getElementById('tu-course-students-modal-title');
    var listEl = document.getElementById('tu-course-students-modal-list');

    function closeModal() {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
    }

    function openModal(students) {
        if (titleEl) {
            titleEl.textContent = 'Students';
        }
        if (!listEl) return;
        listEl.innerHTML = '';

        if (!students || !students.length) {
            var emptyLi = document.createElement('li');
            emptyLi.className = 'tu-course-students-empty';
            emptyLi.textContent = 'No students are registered in this course through Tutora yet.';
            listEl.appendChild(emptyLi);
        } else {
            students.forEach(function (row) {
                var first = String(row.first_name != null ? row.first_name : '').trim();
                var last = String(row.last_name != null ? row.last_name : '').trim();
                var parts = [];
                if (first) {
                    parts.push(first);
                }
                if (last) {
                    parts.push(last);
                }
                var label = parts.join(' ').trim() || 'Student';

                var li = document.createElement('li');
                var a = document.createElement('a');
                a.href = row.url || '#';
                a.textContent = label;
                li.appendChild(a);
                listEl.appendChild(li);
            });
        }

        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    document.querySelectorAll('[data-tu-open-students]').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            var b64 = btn.getAttribute('data-tu-students-b64') || '';
            var students = [];
            try {
                if (b64) {
                    var json = atob(b64);
                    students = JSON.parse(json);
                    if (!Array.isArray(students)) students = [];
                }
            } catch (err) {
                students = [];
            }
            openModal(students);
        });
    });

    modal.querySelectorAll('[data-tu-modal-close]').forEach(function (el) {
        el.addEventListener('click', function () {
            closeModal();
        });
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });
})();
</script>
@endsection
