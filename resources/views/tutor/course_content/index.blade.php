@extends('layouts.app')

@php
    $isStudentSpecific = isset($student) && $student;
    $uploadMaxBytes = \Illuminate\Http\UploadedFile::getMaxFilesize();
    $uploadMaxLabel = $uploadMaxBytes >= 1048576
        ? (string) max(1, (int) round($uploadMaxBytes / 1048576)) . ' MB'
        : (string) max(1, (int) round($uploadMaxBytes / 1024)) . ' KB';
    $sectionMeta = [
        'materials' => [
            'title' => 'Materials',
            'headline' => 'Course materials',
            'icon' => 'files',
            'chip' => 'Course content',
            'chipClass' => 'tu-workspace-chip-blue',
        ],
        'announcements' => [
            'title' => 'Announcements',
            'headline' => 'Announcements',
            'icon' => 'megaphone',
            'chip' => 'Updates',
            'chipClass' => 'tu-workspace-chip-muted',
        ],
        'assignments' => [
            'title' => 'Assignments',
            'headline' => 'Assignments',
            'icon' => 'clipboard-list',
            'chip' => 'Assessment',
            'chipClass' => 'tu-workspace-chip-blue',
        ],
    ];
    $meta = $sectionMeta[$section] ?? $sectionMeta['materials'];
@endphp

@section('title', 'Tutor — ' . $meta['title'])

@section('content')
@php
$backUrl = $isStudentSpecific
        ? route('tutor.workspace.students.index', [$student, $course])
        : route('tutor.workspace.courses.index', $course);
@endphp

<div class="tu-page-shell tutor-course-content">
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
                    <h1 class="tu-title">{{ $meta['headline'] }}</h1>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ $backUrl }}"
                    class="tu-btn-soft tu-btn-soft-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Back
                </a>

                <a href="{{ route('logout') }}"
                    class="tu-btn-soft tu-btn-soft-logout-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i> Logout
                </a>
            </div>
        </div>

        @if (session('success') || $errors->any())
            <div class="tu-inline-alerts">
                @if (session('success'))
                    <div class="tu-in tu-alert-success rounded-xl px-4 py-2.5 text-sm font-medium flex items-center gap-2">
                        <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="tu-in tu-alert-error rounded-xl px-4 py-2.5">
                        <ul class="list-disc list-inside text-xs space-y-0.5">
                            @foreach ($errors->all() as $e)
                                <li>{{ $e }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        @endif

        <div class="tu-card tu-cc-top-bordered tu-in tu-d-2 p-4 sm:p-5 mb-4">
            <div class="min-w-0">
                <span class="tu-workspace-chip {{ $meta['chipClass'] }} mb-2">{{ $meta['chip'] }}</span>
                <p class="text-sm font-semibold text-[var(--ink)] m-0">{{ $course->title }}</p>
                <p class="text-xs text-[var(--ink-2)] m-0 mt-1">
                    {{ $isStudentSpecific ? 'Student-specific content' : 'Course-wide content' }}
                    @if ($isStudentSpecific)
                        · {{ $student->display_name ?? $student->name }}
                    @endif
                </p>
            </div>
        </div>

        @if ($section === 'materials')
            <div class="tu-card tu-in tu-d-3 p-4 sm:p-5 mb-4">
                <div class="tu-card-header">
                    <div class="tu-card-header-left">
                        <span class="tu-section-icon-lg border border-blue-100 tu-bg-blue-50 text-blue-700" aria-hidden="true">
                            <i data-lucide="upload-cloud"></i>
                        </span>
                        <div class="tu-card-copy">
                            <h2>Publish material</h2>
                        </div>
                    </div>
                </div>

                <form method="POST"
                    action="{{ $isStudentSpecific
                        ? route('tutor.workspace.students.courses.materials.store', [$student, $course])
                        : route('tutor.workspace.courses.materials.store', $course) }}"
                    enctype="multipart/form-data" class="space-y-3 mt-4">
                    @csrf

                    <div>
                        <label class="tu-form-label" for="material-title">Title</label>
                        <input id="material-title" name="title" class="tu-field" placeholder="Title" required
                            value="{{ old('title') }}">
                    </div>
                    <div>
                        <label class="tu-form-label" for="material-desc">Description <span
                                class="font-normal normal-case text-slate-400">(optional)</span></label>
                        <textarea id="material-desc" name="description" class="tu-textarea" rows="4">{{ old('description') }}</textarea>
                    </div>
                    <div>
                        <label class="tu-form-label" for="material-file">Attachment</label>
                        <input id="material-file" type="file" name="attachment" class="tu-file-input @error('attachment') tu-file-input--error @enderror" required>
                        @error('attachment')
                            <div class="mt-2 space-y-1">
                                <p class="text-xs text-rose-700 m-0">{{ $message }}</p>
                                <p class="text-xs text-[var(--ink-3)] m-0">Maximum upload size on this server: {{ $uploadMaxLabel }}. Typical lecture PDFs exceed the default PHP limit (often 2&nbsp;MB); run <span class="font-mono text-[11px]">composer run dev</span> for local development or raise upload limits in php.ini.</p>
                            </div>
                        @enderror
                    </div>

                    <button type="submit" class="tu-cta text-white inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold">
                        <i data-lucide="send" class="w-[18px] h-[18px]" stroke-width="2.25"></i> Publish
                    </button>
                </form>
            </div>

            <div class="tu-card tu-in tu-d-4 p-4 sm:p-5">
                <div class="tu-card-header">
                    <div class="tu-card-header-left">
                        <span class="tu-section-icon-lg border border-blue-100 tu-bg-blue-50 text-blue-700" aria-hidden="true">
                            <i data-lucide="library"></i>
                        </span>
                        <div class="tu-card-copy">
                            <h2>Uploaded materials</h2>
                        </div>
                    </div>
                    <button
                        type="button"
                        class="tu-btn-soft tu-btn-soft-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs"
                        data-tu-collapsible-toggle
                        data-tu-collapsible-toggle-default="hidden"
                    >
                        Show
                    </button>
                </div>

                <div class="mt-4 hidden" data-tu-collapsible-body>
                    @forelse ($materials as $material)
                        <div class="tu-content-item flex gap-3">
                            <span class="tu-item-icon mt-0.5" aria-hidden="true"><i data-lucide="file-text"></i></span>
                            <div class="min-w-0 flex-1">
                            <div class="tu-item-title">{{ $material->title }}</div>

                            @if ($material->description)
                                <p class="tu-item-body m-0">{{ $material->description }}</p>
                            @endif

                            <div class="flex flex-wrap items-center gap-2 mt-3">
                                @if ($material->attachment_path)
                                    <a href="{{ Storage::url($material->attachment_path) }}" target="_blank" rel="noopener"
                                        class="tu-btn-soft tu-btn-soft-blue inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold">
                                        <i data-lucide="download" class="w-4 h-4" stroke-width="2.25"></i>
                                        {{ $material->attachment_name ?? 'Download' }}
                                    </a>
                                @endif

                                <form method="POST" class="inline"
                                    action="{{ $isStudentSpecific
                                        ? route('tutor.workspace.students.courses.materials.destroy', [$student, $course, $material])
                                        : route('tutor.workspace.courses.materials.destroy', [$course, $material]) }}"
                                    data-confirm="Delete this material?"
                                    data-confirm-title="Delete material"
                                    data-confirm-variant="danger"
                                    data-confirm-text="Delete">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold border border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-50 transition">
                                        <i data-lucide="trash-2" class="w-4 h-4" stroke-width="2.25"></i> Delete
                                    </button>
                                </form>
                            </div>
                            </div>
                        </div>
                    @empty
                        <div class="tu-empty-state">
                            <span class="w-14 h-14 rounded-2xl tu-bg-blue-50 border border-blue-100 inline-flex items-center justify-center mb-2 tu-empty-icon text-blue-700">
                                <i data-lucide="folder-open"></i>
                            </span>
                            <p class="text-sm font-semibold text-[var(--ink)] m-0">No materials yet</p>
                            <p class="text-xs text-[var(--ink-2)] m-0 mt-1">Use the form above to publish your first file.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        @endif

        @if ($section === 'announcements')
            <div class="tu-card tu-in tu-d-3 p-4 sm:p-5 mb-4">
                <div class="tu-card-header">
                    <div class="tu-card-header-left">
                        <span class="tu-section-icon-lg border border-blue-100 tu-bg-blue-50 text-blue-700" aria-hidden="true">
                            <i data-lucide="pen-line"></i>
                        </span>
                        <div class="tu-card-copy">
                            <h2>Publish announcement</h2>
                        </div>
                    </div>
                </div>

                <form method="POST"
                    action="{{ $isStudentSpecific
                        ? route('tutor.workspace.students.courses.announcements.store', [$student, $course])
                        : route('tutor.workspace.courses.announcements.store', $course) }}"
                    class="space-y-3 mt-4">
                    @csrf

                    <div>
                        <label class="tu-form-label" for="announcement-title">Title</label>
                        <input id="announcement-title" name="title" class="tu-field" placeholder="Title" required
                            value="{{ old('title') }}">
                    </div>
                    <div>
                        <label class="tu-form-label" for="announcement-body">Message</label>
                        <textarea id="announcement-body" name="body" class="tu-textarea" rows="5" required>{{ old('body') }}</textarea>
                    </div>

                    <button type="submit" class="tu-cta text-white inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold">
                        <i data-lucide="send" class="w-[18px] h-[18px]" stroke-width="2.25"></i> Publish
                    </button>
                </form>
            </div>

            <div class="tu-card tu-in tu-d-4 p-4 sm:p-5">
                <div class="tu-card-header">
                    <div class="tu-card-header-left">
                        <span class="tu-section-icon-lg border border-blue-100 tu-bg-blue-50 text-blue-700" aria-hidden="true">
                            <i data-lucide="megaphone"></i>
                        </span>
                        <div class="tu-card-copy">
                            <h2>Uploaded announcements</h2>
                        </div>
                    </div>
                    <button
                        type="button"
                        class="tu-btn-soft tu-btn-soft-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs"
                        data-tu-collapsible-toggle
                        data-tu-collapsible-toggle-default="hidden"
                    >
                        Show
                    </button>
                </div>

                <div class="mt-4 hidden" data-tu-collapsible-body>
                    @forelse ($announcements as $a)
                        <div class="tu-content-item flex gap-3">
                            <span class="tu-item-icon mt-0.5" aria-hidden="true"><i data-lucide="bell"></i></span>
                            <div class="min-w-0 flex-1">
                            <div class="tu-item-title">{{ $a->title }}</div>
                            <p class="tu-item-body m-0">{{ $a->body }}</p>

                            <form method="POST" class="mt-3"
                                action="{{ $isStudentSpecific
                                    ? route('tutor.workspace.students.courses.announcements.destroy', [$student, $course, $a])
                                    : route('tutor.workspace.courses.announcements.destroy', [$course, $a]) }}"
                                data-confirm="Delete this announcement?"
                                data-confirm-title="Delete announcement"
                                data-confirm-variant="danger"
                                data-confirm-text="Delete">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold border border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-50 transition">
                                    <i data-lucide="trash-2" class="w-4 h-4" stroke-width="2.25"></i> Delete
                                </button>
                            </form>
                            </div>
                        </div>
                    @empty
                        <div class="tu-empty-state">
                            <span class="w-14 h-14 rounded-2xl tu-bg-blue-50 border border-blue-100 inline-flex items-center justify-center mb-2 tu-empty-icon text-blue-700">
                                <i data-lucide="bell-off"></i>
                            </span>
                            <p class="text-sm font-semibold text-[var(--ink)] m-0">No announcements yet</p>
                            <p class="text-xs text-[var(--ink-2)] m-0 mt-1">Publish an update using the form above.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        @endif

        @if ($section === 'assignments')
            <div class="tu-card tu-in tu-d-3 p-4 sm:p-5 mb-4">
                <div class="tu-card-header">
                    <div class="tu-card-header-left">
                        <span class="tu-section-icon-lg border border-blue-100 tu-bg-blue-50 text-blue-700" aria-hidden="true">
                            <i data-lucide="clipboard-plus"></i>
                        </span>
                        <div class="tu-card-copy">
                            <h2>Publish assignment</h2>
                        </div>
                    </div>
                </div>

                <form method="POST"
                    action="{{ $isStudentSpecific
                        ? route('tutor.workspace.students.courses.assignments.store', [$student, $course])
                        : route('tutor.workspace.courses.assignments.store', $course) }}"
                    enctype="multipart/form-data" class="space-y-3 mt-4">
                    @csrf

                    <div>
                        <label class="tu-form-label" for="assignment-title">Title</label>
                        <input id="assignment-title" name="title" class="tu-field" placeholder="Title" required
                            value="{{ old('title') }}">
                    </div>
                    <div>
                        <label class="tu-form-label" for="assignment-instructions">Instructions</label>
                        <textarea id="assignment-instructions" name="instructions" class="tu-textarea" rows="5" placeholder="Instructions"
                            required>{{ old('instructions') }}</textarea>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="tu-form-label" for="assignment-due">Due date</label>
                            <input id="assignment-due" type="datetime-local" name="due_date" class="tu-field"
                                value="{{ old('due_date') }}">
                        </div>
                        <div>
                            <label class="tu-form-label" for="assignment-marks">Marks</label>
                            <input id="assignment-marks" type="number" name="marks" class="tu-field" placeholder="Marks"
                                value="{{ old('marks') }}">
                        </div>
                    </div>
                    <div>
                        <label class="tu-form-label" for="assignment-file">Attachment</label>
                        <input id="assignment-file" type="file" name="attachment" class="tu-file-input @error('attachment') tu-file-input--error @enderror" required>
                        @error('attachment')
                            <div class="mt-2 space-y-1">
                                <p class="text-xs text-rose-700 m-0">{{ $message }}</p>
                                <p class="text-xs text-[var(--ink-3)] m-0">Maximum upload size on this server: {{ $uploadMaxLabel }}. Typical lecture PDFs exceed the default PHP limit (often 2&nbsp;MB); run <span class="font-mono text-[11px]">composer run dev</span> for local development or raise upload limits in php.ini.</p>
                            </div>
                        @enderror
                    </div>

                    <button type="submit" class="tu-cta text-white inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold">
                        <i data-lucide="send" class="w-[18px] h-[18px]" stroke-width="2.25"></i> Publish
                    </button>
                </form>
            </div>

            <div class="tu-card tu-in tu-d-4 p-4 sm:p-5">
                <div class="tu-card-header">
                    <div class="tu-card-header-left">
                        <span class="tu-section-icon-lg border border-blue-100 tu-bg-blue-50 text-blue-700" aria-hidden="true">
                            <i data-lucide="list-checks"></i>
                        </span>
                        <div class="tu-card-copy">
                            <h2>Uploaded assignments</h2>
                        </div>
                    </div>
                    <button
                        type="button"
                        class="tu-btn-soft tu-btn-soft-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs"
                        data-tu-collapsible-toggle
                        data-tu-collapsible-toggle-default="hidden"
                    >
                        Show
                    </button>
                </div>

                <div class="mt-4 hidden" data-tu-collapsible-body>
                    @forelse ($assignments as $a)
                        <div class="tu-content-item flex gap-3">
                            <span class="tu-item-icon mt-0.5" aria-hidden="true"><i data-lucide="clipboard-list"></i></span>
                            <div class="min-w-0 flex-1">
                            <div class="tu-item-title">{{ $a->title }}</div>
                            <p class="tu-item-body m-0">{{ $a->instructions }}</p>

                            @if ($a->due_date)
                                <p class="tu-item-meta m-0 inline-flex items-center gap-1.5">
                                    <i data-lucide="calendar-clock" class="w-3.5 h-3.5 shrink-0 text-slate-400" stroke-width="2.25"></i>
                                    Due {{ \Carbon\Carbon::parse($a->due_date)->format('M j, Y \a\t g:i A') }}
                                </p>
                            @endif

                            @if (!is_null($a->marks))
                                <p class="tu-item-meta m-0 inline-flex items-center gap-1.5">
                                    <i data-lucide="award" class="w-3.5 h-3.5 shrink-0 text-slate-400" stroke-width="2.25"></i>
                                    Marks: {{ $a->marks }}
                                </p>
                            @endif

                            <div class="flex flex-wrap items-center gap-2 mt-3">
                                @if ($a->attachment_path)
                                    <a href="{{ Storage::url($a->attachment_path) }}" target="_blank" rel="noopener"
                                        class="tu-btn-soft tu-btn-soft-blue inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold">
                                        <i data-lucide="download" class="w-4 h-4" stroke-width="2.25"></i>
                                        {{ $a->attachment_name ?? 'Attachment' }}
                                    </a>
                                @endif

                                <form method="POST" class="inline"
                                    action="{{ $isStudentSpecific
                                        ? route('tutor.workspace.students.courses.assignments.destroy', [$student, $course, $a])
                                        : route('tutor.workspace.courses.assignments.destroy', [$course, $a]) }}"
                                    data-confirm="Delete this assignment?"
                                    data-confirm-title="Delete assignment"
                                    data-confirm-variant="danger"
                                    data-confirm-text="Delete">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold border border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-50 transition">
                                        <i data-lucide="trash-2" class="w-4 h-4" stroke-width="2.25"></i> Delete
                                    </button>
                                </form>
                            </div>
                            </div>
                        </div>
                    @empty
                        <div class="tu-empty-state">
                            <span class="w-14 h-14 rounded-2xl tu-bg-blue-50 border border-blue-100 inline-flex items-center justify-center mb-2 tu-empty-icon text-blue-700">
                                <i data-lucide="clipboard-x"></i>
                            </span>
                            <p class="text-sm font-semibold text-[var(--ink)] m-0">No assignments yet</p>
                            <p class="text-xs text-[var(--ink-2)] m-0 mt-1">Create the first assignment using the form above.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        @endif
    </main>
</div>
@endsection

@section('scripts')
<script>
    (function () {
        function initCollapsibles() {
            var toggles = document.querySelectorAll('[data-tu-collapsible-toggle]');
            toggles.forEach(function (toggle) {
                var header = toggle.closest('.tu-card-header');
                if (!header) return;
                var body = header.parentElement && header.parentElement.querySelector('[data-tu-collapsible-body]');
                if (!body) return;

                // Prevent double-binding
                if (toggle.dataset.tuCollapsibleBound === '1') return;
                toggle.dataset.tuCollapsibleBound = '1';

                var shouldHide = (toggle.getAttribute('data-tu-collapsible-toggle-default') || 'hidden') === 'hidden';
                if (shouldHide) {
                    body.classList.add('hidden');
                    toggle.textContent = 'Show';
                }

                toggle.addEventListener('click', function () {
                    var isHidden = body.classList.contains('hidden');
                    body.classList.toggle('hidden', !isHidden);
                    toggle.textContent = isHidden ? 'Hide' : 'Show';
                });
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initCollapsibles);
        } else {
            initCollapsibles();
        }
    })();
</script>
@endsection
