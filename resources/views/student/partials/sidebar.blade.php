@php
    $sidebarData = $data ?? [];
    $canSwitchTutor = $canSwitchTutor ?? (auth()->check() ? auth()->user()->tutoredCourses()->exists() : false);
    $unreadMessagesCount = $sidebarData['unreadMessagesCount'] ?? 0;
    if (auth()->check() && \Illuminate\Support\Facades\Schema::hasColumns('messages', ['conversation_id', 'read_at'])) {
        $unreadMessagesCount = \App\Models\Message::query()
            ->where('student_user_id', auth()->id())
            ->where('sender_user_id', '!=', auth()->id())
            ->whereNull('read_at')
            ->count();
    }
    $nav = [
        ['icon' => 'layout-grid', 'label' => 'Dashboard', 'route' => route('student.dashboard'), 'active' => request()->routeIs('student.dashboard'), 'badge' => null],
        ['icon' => 'search', 'label' => 'Openings', 'route' => route('student.tutorOpenings.index'), 'active' => request()->routeIs('student.tutorOpenings.*'), 'badge' => $sidebarData['tutorOpeningsCount'] ?? 0],
        ['icon' => 'book-open', 'label' => 'Courses', 'route' => route('student.courses.index'), 'active' => request()->routeIs('student.courses.*'), 'badge' => null],
        ['icon' => 'folder-open', 'label' => 'Sessions', 'route' => route('student.workspace.courses.index'), 'active' => request()->routeIs('student.workspace.courses.*'), 'badge' => null],
        ['icon' => 'list-checks', 'label' => 'Requests', 'route' => route('student.tutoringRequests.index'), 'active' => request()->routeIs('student.tutoringRequests.*'), 'badge' => $sidebarData['myRequestsCount'] ?? 0],
        ['icon' => 'triangle-alert', 'label' => 'Complaints', 'route' => route('student.complaints.index'), 'active' => request()->routeIs('student.complaints.*'), 'badge' => null],
        ['icon' => 'users', 'label' => 'Tutors', 'route' => route('student.workspace.tutors.index'), 'active' => request()->routeIs('student.workspace.tutors.*'), 'badge' => null],
        ['icon' => 'messages-square', 'label' => 'Messages', 'route' => route('messages.index', ['role' => 'student']), 'active' => request()->routeIs('messages.*') && request()->query('role', 'student') === 'student', 'badge' => $unreadMessagesCount],
        ['icon' => 'star', 'label' => 'Evaluations', 'route' => route('student.tutor-evaluations.index'), 'active' => request()->routeIs('student.tutor-evaluations.*'), 'badge' => $sidebarData['pendingEvaluations'] ?? 0],
        ['icon' => 'sparkles', 'label' => 'Tutora AI', 'route' => route('ai.exams.create', ['ctx' => 'student']), 'active' => request()->routeIs('ai.exams.*'), 'badge' => null],
    ];
@endphp

<div id="tu-drawer-backdrop" class="tu-sidebar-backdrop"></div>
<aside id="tu-drawer" class="tu-sidebar">
    <div class="flex items-center justify-between mb-5">
        <a href="{{ route('student.dashboard') }}" class="flex items-center gap-2.5">
            <img src="{{ asset('images/logo.svg') }}" alt="Tutora" class="w-14 h-14">
            <span class="text-white font-semibold">Tutora</span>
        </a>
        <button id="tu-drawer-close" type="button" class="text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-white/5 transition">
            <i data-lucide="x" class="w-4 h-4"></i>
        </button>
    </div>

    <nav class="flex flex-col gap-1">
        @foreach($nav as $i => $item)
            <a href="{{ $item['route'] }}" class="tu-sidebar-nav tu-in tu-d-{{ $i + 1 }} relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium {{ $item['active'] ? 'bg-white/10 text-white' : 'text-slate-400' }}">
                @if($item['active'])<span class="tu-nav-rail absolute left-0 top-1/2 -translate-y-1/2 h-5 w-1 rounded-r-full tu-bg-blue"></span>@endif
                <i data-lucide="{{ $item['icon'] }}" class="tu-nav-icon w-4 h-4"></i>
                <span class="flex-1">{{ $item['label'] }}</span>
                @if(!empty($item['badge']))<span class="text-[10px] font-semibold px-1.5 py-0.5 rounded-full tu-bg-blue text-white">{{ $item['badge'] }}</span>@endif
            </a>
        @endforeach
    </nav>

    <div class="mt-auto flex flex-col gap-3">
        <a href="{{ route('logout') }}" class="tu-sidebar-nav tu-in relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium mt-auto text-slate-300">
            <i data-lucide="log-out" class="w-4 h-4"></i>
            <span class="flex-1 text-left">Logout</span>
        </a>
    </div>
</aside>
