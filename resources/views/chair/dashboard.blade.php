@extends('layouts.app')

@section('title', 'Chair Dashboard — Tutora')

@section('content')
<style>
  :root { --tu-top-row-h: 340px; }
  .tu-dashboard-shell { min-height: 100vh; background: #f3f4f6; }
  .tu-dashboard-sidebar { position: fixed !important; top: 0; left: 0; bottom: 0; width: 240px; transform: none !important; z-index: 40; transition: all .3s ease-out; }
  .tu-dashboard-main { margin-left: 240px; width: calc(100% - 240px); }
  @media (max-width: 1024px) {
    .tu-dashboard-sidebar { transform: translateX(-100%) !important; }
    .tu-dashboard-sidebar.is-open { transform: translateX(0) !important; }
    .tu-dashboard-main { margin-left: 0; width: 100%; }
  }
  @keyframes tu-fade-up { from { opacity:0; transform: translateY(10px);} to { opacity:1; transform:none;} }
  @keyframes tu-bar-grow { from { height: 0; } to { height: var(--bar-h); } }
  @keyframes tu-ring-reveal { from { --pending-pct: 0; } to { --pending-pct: var(--pending-target); } }
  .tu-bar { height: 0; animation: tu-bar-grow 1.1s cubic-bezier(.2,.7,.2,1) .3s forwards; border-radius: 8px 8px 2px 2px; position: relative; }
  .tu-bar-value { position: absolute; top: -18px; left: 50%; transform: translateX(-50%); font-size: 11px; font-weight: 700; color: var(--ink); opacity: 0; animation: tu-fade-up .5s ease 1.2s forwards; }
  .tu-pending-ring {
    --pending-pct: 0;
    width: 132px;
    height: 132px;
    border-radius: 9999px;
    display: grid;
    place-items: center;
    background: conic-gradient(
      #eab308 0 calc(var(--pending-pct) * 1%),
      #10b981 calc(var(--pending-pct) * 1%) 100%
    );
    animation: tu-ring-reveal 1s ease .2s forwards;
  }
  .tu-pending-ring__inner {
    width: 96px;
    height: 96px;
    border-radius: 9999px;
    background: #fff;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    box-shadow: inset 0 0 0 1px #e5edff;
  }
  .tu-row { transition: background-color .25s ease, transform .3s cubic-bezier(.2,.7,.2,1); border-radius: 12px; }
  .tu-row:hover { background: #fafafa; transform: translateX(3px); }
  .tu-avatar { transition: transform .3s cubic-bezier(.2,.7,.2,1); }
  .tu-row:hover .tu-avatar { transform: scale(1.08) rotate(-2deg); }
  .tu-icon-btn { transition: color .2s ease, background-color .2s ease, transform .3s cubic-bezier(.3,1.4,.6,1); }
  .tu-icon-btn:hover { transform: rotate(-10deg) scale(1.12); color: var(--blue); background: var(--blue-50); }
  .tu-cta { transition: transform .25s ease, background-color .25s ease, box-shadow .3s ease, color .2s ease; }
  .tu-cta:hover { transform: translateY(-1.5px); box-shadow: 0 10px 22px -12px rgba(37,99,235,.5); }
  .activity-feed-cta:hover { box-shadow: 0 8px 20px -14px rgba(15, 23, 42, 0.14); }
  .tu-chip { transition: background-color .2s ease, color .2s ease, transform .2s ease; }
  .tu-chip:hover { background: var(--blue-50); color: var(--blue); transform: translateY(-1px); }
  .tu-chip.is-active { background: var(--blue-100); color: var(--blue); }
  .tu-day { transition: background-color .2s ease, color .2s ease, transform .25s cubic-bezier(.3,1.4,.6,1); border-radius: 9999px; height: 56px; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 2px; text-decoration: none; }
  .tu-day:hover { background: var(--blue-50); color: var(--blue); transform: scale(1.05); }
  .tu-day.is-active { background: var(--blue); color: #fff; box-shadow: 0 8px 18px -8px rgba(37,99,235,.55); }
  .tu-day .tu-day-dow { font-size: 10px; font-weight: 600; opacity: .7; }
  .tu-day .tu-day-num { font-size: 14px; font-weight: 700; }
  .tu-sidebar .tu-sidebar-switch-btn { transition: transform .22s ease, background-color .22s ease, color .22s ease, box-shadow .25s ease; }
  .tu-sidebar .tu-sidebar-switch-btn:hover { background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%) !important; color: #2563eb !important; transform: translateY(-1px); box-shadow: 0 12px 28px -14px rgba(37, 99, 235, 0.65); }
  .tu-todo-filter { cursor: pointer; transition: color .2s ease, background-color .2s ease; border-radius: 6px; padding: 1px 4px; margin: -1px -4px; }
  .tu-todo-filter:hover { background: var(--blue-50); color: var(--blue) !important; }
  .tu-todo-filter.is-on { background: var(--blue-100); color: var(--blue) !important; font-weight: 700; }
  .tu-todo-row.is-hidden { display: none !important; }
  .tu-todo-title-input { width: 100%; }
  .tu-todo-title-input.is-done-lane { color: rgb(148 163 184); text-decoration: line-through; }
  .tu-todo-title-input.is-done-lane:focus { color: var(--ink); text-decoration: none; }
  .tu-divider { height: 1px; background: var(--line); }
</style>

@php
  $todoBundle = $data['dashboardTodos'] ?? ['items' => collect(), 'counts' => ['todo' => 0, 'in_progress' => 0, 'done' => 0]];
  $todoItems = $todoBundle['items'];
  $todoCounts = $todoBundle['counts'];
  $recentApplications = $data['recentApplications'] ?? collect();
  $progressBars = [
    ['label' => 'Courses', 'value' => (int) ($data['departmentCoursesCount'] ?? 0), 'color' => 'var(--blue)'],
    ['label' => 'Active', 'value' => (int) ($data['activeCoursesCount'] ?? 0), 'color' => '#10b981'],
    ['label' => 'Inactive', 'value' => (int) ($data['inactiveCoursesCount'] ?? 0), 'color' => '#f43f5e'],
  ];
  $barValues = array_column($progressBars, 'value');
  $maxBar = max($barValues) ?: 1;
  $pendingApplicationsTotal = (int) ($data['pendingApplicationsTotal'] ?? 0);
  $approvedApplicationsTotal = (int) ($data['approvedApplicationsTotal'] ?? 0);
  $totalApplications = $pendingApplicationsTotal + $approvedApplicationsTotal;
  $pendingPct = $totalApplications > 0 ? round(($pendingApplicationsTotal / $totalApplications) * 100) : 0;
  $approvedPct = $totalApplications > 0 ? 100 - $pendingPct : 0;
@endphp

<div class="tu-dashboard-shell h-screen overflow-hidden flex">
  <aside class="tu-sidebar tu-dashboard-sidebar bg-[#0b1220] text-white flex flex-col p-5">
    <div class="flex items-center gap-2 mb-8 cursor-default">
      <div class="w-14 h-14 rounded-lg flex items-center justify-center">
        <img src="{{ asset('images/logo.svg') }}" alt="Tutora" class="w-14 h-14">
      </div>
      <span class="text-white font-semibold">Tutora</span>
    </div><br>

    <nav class="flex flex-col gap-1 flex-1">
      @php
        $nav = [
          ['icon' => 'layout-grid', 'label' => 'Dashboard', 'route' => route('chair.dashboard'), 'active' => request()->routeIs('chair.dashboard'), 'badge' => null],
          ['icon' => 'book-open', 'label' => 'Courses', 'route' => route('chair.courses.index'), 'active' => request()->routeIs('chair.courses.*'), 'badge' => null],
          ['icon' => 'inbox', 'label' => 'Applications', 'route' => route('chair.tutorApplications.departmentIndex'), 'active' => request()->routeIs('chair.tutorApplications.*'), 'badge' => $data['pendingApplicationsCount'] ?? 0],
          ['icon' => 'users', 'label' => 'Approved Tutors', 'route' => route('chair.approvedTutors.index'), 'active' => request()->routeIs('chair.approvedTutors.*'), 'badge' => null],
          ['icon' => 'star-half', 'label' => 'Feedback', 'route' => route('chair.feedback.courses.index'), 'active' => request()->routeIs('chair.feedback.courses.*'), 'badge' => null],
          ['icon' => 'triangle-alert', 'label' => 'Complaints', 'route' => route('chair.complaints.index'), 'active' => request()->routeIs('chair.complaints.*'), 'badge' => null],
          ['icon' => 'bar-chart-3', 'label' => 'Analytics', 'route' => route('chair.analytics.index'), 'active' => request()->routeIs('chair.analytics.index') || request()->routeIs('chair.gradeAnalytics.*'), 'badge' => null],
        ];
      @endphp
      @foreach($nav as $item)
        <a href="{{ $item['route'] }}" class="tu-sidebar-nav tutora-sidebar-transition relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium {{ $item['active'] ? 'bg-white/10 text-white' : 'text-slate-400' }}">
          @if($item['active'])<span class="tu-nav-rail absolute left-0 top-1/2 -translate-y-1/2 h-5 w-1 rounded-r-full tu-bg-blue"></span>@endif
          <i data-lucide="{{ $item['icon'] }}" class="tu-nav-icon w-4 h-4"></i>
          <span class="flex-1">{{ $item['label'] }}</span>
          @if(!empty($item['badge']))<span class="text-[10px] font-semibold px-1.5 py-0.5 rounded-full tu-bg-blue text-white">{{ $item['badge'] }}</span>@endif
        </a>
      @endforeach
    </nav>

    <a href="{{ route('logout') }}" class="tu-sidebar-nav relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-400">
      <i data-lucide="log-out" class="tu-nav-icon w-4 h-4"></i>
      <span class="flex-1 text-left">Logout</span>
    </a>
  </aside>

  <main class="tu-dashboard-main flex-1 overflow-hidden p-6">
    @if(session('error'))
      <div class="mb-3 text-xs font-medium text-rose-700 bg-rose-50 border border-rose-200 px-3 py-2 rounded-xl">
        {{ session('error') }}
      </div>
    @endif
    @if(session('success'))
      <div class="mb-3 text-xs font-medium text-emerald-700 bg-emerald-50 border border-emerald-200 px-3 py-2 rounded-xl">
        {{ session('success') }}
      </div>
    @endif

    <div class="h-full grid grid-cols-12 gap-5 min-h-0 overflow-hidden">
      <div class="col-span-8 flex flex-col gap-5 min-h-0 overflow-hidden">
        <div class="grid grid-cols-2 gap-5 shrink-0 min-h-0" style="height: var(--tu-top-row-h);">
          <div class="tu-card p-4 flex flex-col min-h-0 overflow-hidden">
            <div class="flex items-center gap-2 mb-1 shrink-0">
              <i data-lucide="list-checks" class="w-4 h-4 tu-text-blue"></i>
              <h3 class="text-sm font-semibold text-[var(--ink)]">To-Do</h3>
            </div>
            <div id="tu-todo-filters" class="flex flex-wrap items-center gap-x-1 gap-y-1.5 mb-3 shrink-0 text-[11px] text-slate-400">
              <button type="button" class="tu-todo-filter is-on text-slate-500 font-medium" data-todo-filter="all">All</button>
              <span class="text-slate-300">·</span>
              <button type="button" class="tu-todo-filter font-medium text-slate-500" data-todo-filter="done"><span class="font-semibold text-emerald-700">{{ $todoCounts['done'] }}</span> done</button>
              <span class="text-slate-300">·</span>
              <button type="button" class="tu-todo-filter font-medium text-slate-500" data-todo-filter="in_progress"><span class="font-semibold text-yellow-700">{{ $todoCounts['in_progress'] }}</span> in progress</button>
              <span class="text-slate-300">·</span>
              <button type="button" class="tu-todo-filter font-medium text-slate-500" data-todo-filter="todo"><span class="font-semibold text-slate-700">{{ $todoCounts['todo'] }}</span> to do</button>
            </div>

            <div id="tu-todo-list" class="tu-scroll flex-1 min-h-0 overflow-y-auto flex flex-col gap-1.5 pr-1">
              @forelse($todoItems as $t)
                <div class="tu-row tu-todo-row flex items-center gap-2 p-2" data-todo-lane="{{ $t['lane'] }}">
                  <span class="w-[18px] h-[18px] rounded-md border-[1.5px] border-slate-300 bg-white shrink-0 mt-0.5"></span>
                  <div class="flex-1 min-w-0">
                    <form method="POST" action="{{ route('dashboard.todos.update', $t['id']) }}" class="min-w-0">
                      @csrf
                      @method('PATCH')
                      <input type="text" name="title" value="{{ $t['title'] }}" maxlength="255" required data-orig="{{ $t['title'] }}"
                        class="tu-todo-title-input text-xs font-semibold truncate rounded-md px-1.5 py-0.5 -mx-0.5 border border-transparent bg-transparent w-full text-[var(--ink)] focus:outline-none focus:ring-2 focus:ring-blue-200 focus:border-blue-300 {{ $t['lane'] === 'done' ? 'is-done-lane' : '' }}"
                        onkeydown="if(event.key==='Enter'){event.preventDefault();this.blur();}"
                        onblur="(function(el){var v=el.value.trim(),o=el.getAttribute('data-orig')||'';if(!v){el.value=o;return;}if(v!==o){el.setAttribute('data-orig',v);el.form.requestSubmit();}})(this)">
                    </form>
                    <p class="text-[11px] text-slate-400 truncate">{{ $t['meta'] }}</p>
                  </div>
                  <form method="POST" action="{{ route('dashboard.todos.update', $t['id']) }}" class="shrink-0">
                    @csrf
                    @method('PATCH')
                    <select name="status" onchange="this.form.submit()" class="text-[10px] font-medium border border-slate-200 rounded-md px-1.5 py-1 bg-white text-[var(--ink)] max-w-[7.5rem]">
                      <option value="todo" @selected($t['lane'] === 'todo')>To do</option>
                      <option value="in_progress" @selected($t['lane'] === 'in_progress')>In progress</option>
                      <option value="completed" @selected($t['lane'] === 'done')>Done</option>
                    </select>
                  </form>
                  <form method="POST" action="{{ route('dashboard.todos.destroy', $t['id']) }}" class="shrink-0"
                    data-confirm="Delete this task?"
                    data-confirm-title="Delete task"
                    data-confirm-variant="danger"
                    data-confirm-text="Delete">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="tu-icon-btn p-1 rounded-md text-slate-400 hover:text-rose-700" title="Delete task">
                      <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                    </button>
                  </form>
                </div>
              @empty
                <p class="text-xs text-slate-400 italic px-2 py-3">No tasks yet. Add one below.</p>
              @endforelse
            </div>
            <form method="POST" action="{{ route('dashboard.todos.store') }}" class="mt-2 pt-2 border-t border-[var(--line)] flex gap-2 shrink-0">
              @csrf
              <input type="text" name="title" value="{{ old('title') }}" placeholder="Add a task..." maxlength="255" required class="flex-1 min-w-0 text-xs rounded-lg border border-slate-200 px-2.5 py-1.5 bg-white focus:outline-none focus:ring-2 focus:ring-blue-200">
              <button type="submit" class="shrink-0 text-xs font-semibold tu-bg-blue text-white px-2.5 py-1.5 rounded-lg transition-colors duration-200 active:scale-[0.98] hover:opacity-95">Add</button>
            </form>
          </div>

          <div class="tu-card p-4 flex flex-col min-h-0 overflow-hidden">
            <div class="flex items-center justify-between mb-2 shrink-0">
              <div class="flex items-center gap-2">
                <i data-lucide="bar-chart-3" class="w-4 h-4 tu-text-blue"></i>
                <h3 class="text-sm font-semibold text-[var(--ink)]">Progress</h3>
              </div>
              <span class="text-[10px] font-medium text-slate-500 tu-bg-blue-50 px-2 py-0.5 rounded-full">Department</span>
            </div>
            <div class="flex items-end justify-around gap-2 flex-1 min-h-0 px-1 mb-2">
              @foreach($progressBars as $b)
                @php $h = round(($b['value'] / $maxBar) * 72); @endphp
                <div class="flex-1 flex flex-col items-center h-full justify-end">
                  <div class="tu-bar w-full" style="--bar-h: {{ $h }}px; background: {{ $b['color'] }};">
                    <span class="tu-bar-value">{{ $b['value'] }}</span>
                  </div>
                </div>
              @endforeach
            </div>
            <div class="flex items-center justify-around gap-2 mb-2 shrink-0">
              @foreach($progressBars as $b)
                <div class="flex-1 text-center">
                  <div class="flex items-center justify-center gap-1.5">
                    <span class="w-2 h-2 rounded-sm" style="background: {{ $b['color'] }};"></span>
                    <p class="text-[10px] font-medium text-slate-500">{{ $b['label'] }}</p>
                  </div>
                </div>
              @endforeach
            </div>
            <div class="pt-2 border-t border-[var(--line)] flex items-center justify-between shrink-0">
              <div>
                <p class="text-[10px] font-medium text-slate-400 uppercase tracking-wide">Tutor applications</p>
                <p class="text-lg font-bold text-[var(--ink)] leading-tight">{{ $totalApplications }} <span class="text-xs font-medium text-slate-400">total</span></p>
              </div>
              <div class="inline-flex items-center gap-1 text-[10px] font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-1 rounded-full">
                <i data-lucide="check" class="w-3 h-3"></i> {{ $approvedApplicationsTotal }} approved
              </div>
            </div>
          </div>
        </div>

        <div class="tu-card p-5 flex-1 min-h-0 flex flex-col overflow-hidden">
          <div class="flex items-center justify-between mb-3 shrink-0">
            <div class="flex items-center gap-2">
              <i data-lucide="activity" class="w-4 h-4 tu-text-blue"></i>
              <h3 class="text-sm font-semibold text-[var(--ink)]">Activity</h3>
            </div>
            <div class="flex items-center gap-1 flex-wrap justify-end">
              <button type="button" class="tu-chip is-active text-[10px] font-medium px-2 py-1 rounded-md">Applications</button>
            </div>
          </div>

          <div class="tu-scroll flex-1 min-h-0 overflow-y-auto flex flex-col gap-1 pr-1">
            @forelse($recentApplications as $app)
              @php
                $isPending = $app->status === 'pending';
                $accent = $isPending ? 'bg-yellow-50 text-yellow-600' : 'bg-emerald-50 text-emerald-600';
                $btn = $isPending
                    ? 'bg-amber-100 text-amber-700 border border-amber-200/80 hover:bg-amber-200/70'
                    : 'bg-emerald-100 text-emerald-700 border border-emerald-200/80 hover:bg-emerald-200/70';
                $courseCode = $app->tutorRequest->course->code ?? $app->tutorRequest->course->course_code ?? 'N/A';
                $courseTitle = $app->tutorRequest->course->title ?? $app->tutorRequest->course->course_name ?? 'Untitled course';
                $studentName = $app->student->display_name ?: 'Unknown student';
                $studentInitials = strtoupper(substr($studentName, 0, 1));
              @endphp
              <div class="tu-row flex items-center gap-3 p-2.5">
                <div class="relative shrink-0">
                  <div class="tu-avatar w-9 h-9 rounded-full tu-bg-blue-100 flex items-center justify-center text-[11px] font-bold tu-text-blue">{{ $studentInitials }}</div>
                  <div class="absolute -bottom-0.5 -right-0.5 w-4 h-4 rounded-full {{ $accent }} flex items-center justify-center ring-2 ring-white">
                    <i data-lucide="{{ $isPending ? 'clock-3' : 'check' }}" class="w-2.5 h-2.5"></i>
                  </div>
                </div>
                <div class="flex-1 min-w-0">
                  <p class="text-xs text-[var(--ink)] truncate"><span class="font-semibold">{{ $studentName }}</span> <span class="text-slate-500">applied for {{ $courseCode }}</span></p>
                  <p class="text-[11px] text-slate-400 truncate">{{ $courseTitle }} - {{ $app->created_at->format('d M Y') }}</p>
                </div>
                <a href="{{ route('chair.tutorApplications.departmentIndex') }}" class="tu-cta activity-feed-cta {{ $btn }} text-[10px] font-semibold px-2.5 py-1 rounded-lg shrink-0">
                  {{ $isPending ? 'Review' : 'View' }}
                </a>
              </div>
            @empty
              <p class="text-xs text-slate-400 italic px-2 py-3">No recent applications yet.</p>
            @endforelse
          </div>
        </div>
      </div>

      <div class="col-span-4 min-h-0 overflow-hidden">
        <div class="tu-card h-full p-5 flex flex-col overflow-hidden min-h-0">
          <div class="shrink-0">
            <div class="flex items-center justify-between mb-4">
              <h3 class="text-sm font-semibold text-[var(--ink)]">Profile</h3>
              <a class="tu-icon-btn text-slate-400 p-1 rounded-md" href="{{ route('profile.show') }}"><i data-lucide="settings" class="w-3.5 h-3.5"></i></a>
            </div>
            <div class="flex items-center gap-3 mb-4">
              <div class="relative shrink-0">
                <div class="tu-avatar w-12 h-12 rounded-full tu-bg-blue flex items-center justify-center text-white font-bold">{{ $user->profile_initials }}</div>
                <span class="absolute bottom-0 right-0 w-3 h-3 rounded-full bg-emerald-500 ring-2 ring-white"></span>
              </div>
              <div class="min-w-0">
                <p class="text-sm font-semibold text-[var(--ink)] truncate">{{ $user->display_name ?? $user->name }}</p>
                <p class="text-[11px] text-slate-400">Chair · {{ $data['department']->name ?? 'Department' }}</p>
              </div>
            </div>
          </div>

          <div class="tu-divider my-5 shrink-0"></div>

          <div class="shrink-0">
            <div class="flex items-center justify-between mb-3">
              <div class="flex items-center gap-2">
                <i data-lucide="calendar" class="w-4 h-4 tu-text-blue"></i>
              </div>
              <span class="text-[11px] font-medium text-slate-600">{{ now()->format('M Y') }}</span>
            </div>
            <div class="grid grid-cols-7 gap-1.5">
              @foreach(range(0, 6) as $offset)
                @php
                  $day = now()->startOfWeek()->addDays($offset);
                  $isToday = $day->isToday();
                @endphp
                <a class="tu-day {{ $isToday ? 'is-active' : 'text-slate-700' }}">
                  <span class="tu-day-dow">{{ strtoupper($day->format('D')) }}</span>
                  <span class="tu-day-num">{{ $day->format('d') }}</span>
                </a>
              @endforeach
            </div>
          </div>

          <div class="tu-divider my-5 shrink-0"></div>

          <div class="flex-1 min-h-0 flex flex-col">
            <div class="flex items-center justify-between mb-3 shrink-0">
              <div class="flex items-center gap-2">
                <i data-lucide="pie-chart" class="w-4 h-4 tu-text-blue"></i>
                <h3 class="text-sm font-semibold text-[var(--ink)]">Tutor Applications</h3>
              </div>
              <a href="{{ route('chair.tutorApplications.departmentIndex') }}" class="text-[10px] font-semibold text-emerald-700 border border-emerald-300 bg-white px-2 py-1 rounded-full">Open Queue</a>
            </div>
            <div class="flex-1 min-h-0 border border-dashed border-[var(--line)] rounded-xl p-4 bg-slate-50/50 flex flex-col items-center justify-center gap-4">
              <div class="tu-pending-ring" style="--pending-target: {{ $pendingPct }};">
                <div class="tu-pending-ring__inner">
                  <p class="text-2xl font-bold text-[var(--ink)] leading-none">{{ $pendingApplicationsTotal }}</p>
                  <p class="text-[10px] font-medium text-slate-500 mt-1">pending</p>
                </div>
              </div>
              <p class="text-xs text-slate-500 text-center">Pending {{ $pendingPct }}% · Approved {{ $approvedPct }}% of all applications.</p>
              <div class="w-full grid grid-cols-2 gap-2 text-center">
                <div class="rounded-lg bg-white border border-yellow-200 p-2">
                  <p class="text-[10px] text-yellow-700 font-medium uppercase tracking-wide">Pending</p>
                  <p class="text-sm font-bold text-slate-900">{{ $pendingApplicationsTotal }}</p>
                </div>
                <div class="rounded-lg bg-white border border-slate-200 p-2">
                  <p class="text-[10px] text-emerald-700 font-medium uppercase tracking-wide">Approved</p>
                  <p class="text-sm font-bold text-slate-900">{{ $approvedApplicationsTotal }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>
</div>
@endsection

@section('scripts')
<script>
  (() => {
    const filters = document.querySelectorAll('[data-todo-filter]');
    const rows = document.querySelectorAll('.tu-todo-row');
    filters.forEach((btn) => {
      btn.addEventListener('click', () => {
        const lane = btn.dataset.todoFilter;
        filters.forEach((b) => b.classList.remove('is-on'));
        btn.classList.add('is-on');
        rows.forEach((row) => {
          const rowLane = row.dataset.todoLane;
          const visible = lane === 'all' || rowLane === lane;
          row.classList.toggle('is-hidden', !visible);
        });
      });
    });
  })();
</script>
@endsection