@php
    $sidebarData = $data ?? [];
    $unreadMessagesCount = $sidebarData['unreadMessagesCount'] ?? 0;
    if (auth()->check() && \Illuminate\Support\Facades\Schema::hasColumns('messages', ['conversation_id', 'read_at'])) {
        $unreadMessagesCount = \App\Models\Message::query()
            ->where('tutor_user_id', auth()->id())
            ->where('sender_user_id', '!=', auth()->id())
            ->whereNull('read_at')
            ->count();
    }
    $nav = [
        ['icon' => 'layout-grid', 'label' => 'Dashboard', 'route' => route('tutor.dashboard'), 'active' => request()->routeIs('tutor.dashboard'), 'badge' => null],
        ['icon' => 'book-open', 'label' => 'Courses', 'route' => route('tutor.workspace.courses.index'), 'active' => request()->routeIs('tutor.workspace.courses.*'), 'badge' => null],
        ['icon' => 'users', 'label' => 'Students', 'route' => route('tutor.workspace.students.index'), 'active' => request()->routeIs('tutor.workspace.students.*'), 'badge' => null],
        ['icon' => 'messages-square', 'label' => 'Messages', 'route' => route('messages.index', ['role' => 'tutor']), 'active' => request()->routeIs('messages.*') && request()->query('role', auth()->check() && auth()->user()->isTutor() ? 'tutor' : 'student') === 'tutor', 'badge' => $unreadMessagesCount],
        ['icon' => 'inbox', 'label' => 'Requests', 'route' => route('tutor.requests.index'), 'active' => request()->routeIs('tutor.requests.*'), 'badge' => $sidebarData['incomingRequestsCount'] ?? null],
        ['icon' => 'clock', 'label' => 'Availability', 'route' => route('tutor.availability.index'), 'active' => request()->routeIs('tutor.availability.*'), 'badge' => null],
        ['icon' => 'star-half', 'label' => 'Feedback', 'route' => route('tutor.feedback.courses'), 'active' => request()->routeIs('tutor.feedback.*'), 'badge' => null],
        ['icon' => 'sparkles', 'label' => 'Tutora AI', 'route' => route('ai.exams.create', ['ctx' => 'tutor']), 'active' => request()->routeIs('ai.exams.*'), 'badge' => null],
    ];

    if (\Illuminate\Support\Facades\Route::has('tutor.complaints.index')) {
        array_splice($nav, 6, 0, [[
            'icon' => 'triangle-alert',
            'label' => 'Complaints',
            'route' => route('tutor.complaints.index'),
            'active' => request()->routeIs('tutor.complaints.*'),
            'badge' => null,
        ]]);
    }
@endphp

<div id="tu-drawer-backdrop" class="tu-sidebar-backdrop"></div>
<aside id="tu-drawer" class="tu-sidebar">
    <div class="flex items-center justify-between mb-5">
        <a href="{{ route('tutor.dashboard') }}" class="flex items-center gap-2.5">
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

    <a href="{{ route('logout') }}" class="tu-sidebar-nav tu-in relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium mt-auto text-slate-400">
        <i data-lucide="log-out" class="tu-nav-icon w-4 h-4"></i>
        <span class="flex-1 text-left">Logout</span>
    </a>
</aside>
