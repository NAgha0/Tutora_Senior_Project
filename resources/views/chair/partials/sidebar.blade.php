@php
    $sidebarData = $data ?? [];
    $nav = [
        ['icon' => 'layout-grid', 'label' => 'Dashboard', 'route' => route('chair.dashboard'), 'active' => request()->routeIs('chair.dashboard'), 'badge' => null],
        ['icon' => 'book-open', 'label' => 'Courses', 'route' => route('chair.courses.index'), 'active' => request()->routeIs('chair.courses.*'), 'badge' => null],
        ['icon' => 'inbox', 'label' => 'Applications', 'route' => route('chair.tutorApplications.departmentIndex'), 'active' => request()->routeIs('chair.tutorApplications.*'), 'badge' => $sidebarData['pendingApplicationsCount'] ?? null],
        ['icon' => 'users', 'label' => 'Approved Tutors', 'route' => route('chair.approvedTutors.index'), 'active' => request()->routeIs('chair.approvedTutors.*'), 'badge' => null],
        ['icon' => 'star-half', 'label' => 'Feedback', 'route' => route('chair.feedback.courses.index'), 'active' => request()->routeIs('chair.feedback.courses.*'), 'badge' => null],
        ['icon' => 'triangle-alert', 'label' => 'Complaints', 'route' => route('chair.complaints.index'), 'active' => request()->routeIs('chair.complaints.*'), 'badge' => $sidebarData['pendingComplaintsCount'] ?? null],
        ['icon' => 'bar-chart-3', 'label' => 'Analytics', 'route' => route('chair.analytics.index'), 'active' => request()->routeIs('chair.analytics.*') || request()->routeIs('chair.gradeAnalytics.*'), 'badge' => null],
    ];
@endphp

<div id="tu-drawer-backdrop" class="tu-sidebar-backdrop"></div>
<aside id="tu-drawer" class="tu-sidebar">
    <div class="flex items-center justify-between mb-5">
        <a href="{{ route('chair.dashboard') }}" class="flex items-center gap-2.5">
            <img src="{{ asset('images/logo.svg') }}" alt="Tutora" class="w-14 h-14">
            <span class="text-white font-semibold">Tutora</span>
        </a>
        <button id="tu-drawer-close" type="button" class="text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-white/5 transition">
            <i data-lucide="x" class="w-4 h-4"></i>
        </button>
    </div>

    <nav class="flex flex-col gap-1">
        @foreach($nav as $i => $item)
            <a href="{{ $item['route'] }}" class="tu-sidebar-nav tutora-sidebar-transition tu-in tu-d-{{ $i + 1 }} relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium {{ $item['active'] ? 'bg-white/10 text-white' : 'text-slate-400' }}">
                @if($item['active'])<span class="tu-nav-rail absolute left-0 top-1/2 -translate-y-1/2 h-5 w-1 rounded-r-full tu-bg-blue"></span>@endif
                <i data-lucide="{{ $item['icon'] }}" class="tu-nav-icon w-4 h-4"></i>
                <span class="flex-1">{{ $item['label'] }}</span>
                @if(!empty($item['badge']))<span class="text-[10px] font-semibold px-1.5 py-0.5 rounded-full tu-bg-blue text-white">{{ $item['badge'] }}</span>@endif
            </a>
        @endforeach
    </nav>

    <a href="{{ route('logout') }}" class="tu-sidebar-nav relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium mt-auto text-slate-400">
        <i data-lucide="log-out" class="tu-nav-icon w-4 h-4"></i>
        <span class="flex-1 text-left">Logout</span>
    </a>
</aside>
