@extends('layouts.app')

@section('title', 'Tutor Dashboard — Tutora')

@section('content')
<div class="tu-dashboard-shell tutor-dashboard-page h-screen overflow-hidden flex">

  {{-- SIDEBAR --}}
  <aside class="tu-sidebar tu-dashboard-sidebar bg-[#0b1220] text-white flex flex-col p-5">
    <div class="tu-sidebar-brand flex items-center gap-2 mb-8 tu-in cursor-default">
      <div class="w-14 h-14 rounded-lg flex items-center justify-center">
        <img src="{{ asset('images/logo.svg') }}" alt="Tutora" class="w-14 h-14">
      </div>
      <span class="text-white font-semibold">Tutora</span>
    </div><br>

    <nav class="flex flex-col gap-1 flex-1">
      @php
        $unreadMessagesCount = 0;
        if (\Illuminate\Support\Facades\Schema::hasColumns('messages', ['conversation_id', 'read_at'])) {
          $unreadMessagesCount = \App\Models\Message::query()
            ->where('tutor_user_id', auth()->id())
            ->where('sender_user_id', '!=', auth()->id())
            ->whereNull('read_at')
            ->count();
        }

        $nav = [
          ['icon'=>'layout-grid','label'=>'Dashboard','route'=>route('tutor.dashboard'),'active'=>request()->routeIs('tutor.dashboard'),'badge'=>null],
          ['icon'=>'book-open','label'=>'Courses','route'=>route('tutor.workspace.courses.index'),'active'=>request()->routeIs('tutor.workspace.courses.*'),'badge'=>null],
          ['icon'=>'users','label'=>'Students','route'=>route('tutor.workspace.students.index'),'active'=>request()->routeIs('tutor.workspace.students.*'),'badge'=>null],
          ['icon'=>'messages-square','label'=>'Messages','route'=>route('messages.index', ['role' => 'tutor']),'active'=>request()->routeIs('messages.*') && request()->query('role', auth()->check() && auth()->user()->isTutor() ? 'tutor' : 'student') === 'tutor','badge'=>$unreadMessagesCount],
          ['icon'=>'inbox','label'=>'Requests','route'=>route('tutor.requests.index'),'active'=>request()->routeIs('tutor.requests.*'),'badge'=>$data['incomingRequestsCount'] ?? 0],
          ['icon'=>'clock','label'=>'Availability','route'=>route('tutor.availability.index'),'active'=>request()->routeIs('tutor.availability.index'),'badge'=>null],
          ['icon'=>'star-half','label'=>'Feedback','route'=>route('tutor.feedback.courses'),'active'=>request()->routeIs('tutor.feedback.courses'),'badge'=>null],
          ['icon'=>'sparkles','label'=>'Tutora AI','route'=>route('ai.exams.create', ['ctx' => 'tutor']),'active'=>request()->routeIs('ai.exams.*'),'badge'=>null],
        ];
      @endphp
      @foreach($nav as $i => $item)
        <a href="{{ $item['route'] }}" class="tu-sidebar-nav tu-in tu-d-{{ $i+1 }} relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium {{ $item['active'] ? 'bg-white/10 text-white' : 'text-slate-400' }}">
          @if($item['active'])<span class="tu-nav-rail absolute left-0 top-1/2 -translate-y-1/2 h-5 w-1 rounded-r-full tu-bg-blue"></span>@endif
          <i data-lucide="{{ $item['icon'] }}" class="tu-nav-icon w-4 h-4"></i>
          <span class="flex-1">{{ $item['label'] }}</span>
          @if(!empty($item['badge']))<span class="text-[10px] font-semibold px-1.5 py-0.5 rounded-full tu-bg-blue text-white">{{ $item['badge'] }}</span>@endif
        </a>
      @endforeach
    </nav>

    <br>
    <a href="{{ route('logout')}}"
      class="tu-sidebar-nav tu-in relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium">
      <i data-lucide="log-out" class="tu-nav-icon w-4 h-4"></i>
      <span class="flex-1 text-left">Logout</span>
    </a>
  </aside>

  {{-- MAIN --}}
  <main class="tu-dashboard-main flex-1 overflow-hidden p-6">
    @if (! empty($chestReveal))
      <div class="mb-4">
        @include('profile.partials.chest-reveal', ['reveal' => $chestReveal])
      </div>
    @endif

    @if(session('success'))
      <div class="mb-3 text-xs font-medium text-emerald-700 bg-emerald-50 border border-emerald-200 px-3 py-2 rounded-xl">
        {{ session('success') }}
      </div>
    @endif

    <div class="h-full grid grid-cols-12 gap-5 min-h-0 overflow-hidden">

      {{-- LEFT: To-Do + Progress (top), Activity (fills height below) --}}
      <div class="col-span-8 flex flex-col gap-5 min-h-0 overflow-hidden">

        <div class="grid grid-cols-2 gap-5 shrink-0 min-h-0" style="height: var(--tu-top-row-h);">

          {{-- TO-DO --}}
          @php
            $todoBundle = $data['dashboardTodos'] ?? ['items' => collect(), 'counts' => ['todo' => 0, 'in_progress' => 0, 'done' => 0]];
            $todoItems = $todoBundle['items'];
            $todoCounts = $todoBundle['counts'];
          @endphp
          <div class="tu-card tu-in tu-d-1 p-4 flex flex-col min-h-0 overflow-hidden">
            <div class="flex items-center gap-2 mb-1 shrink-0">
              <i data-lucide="list-checks" class="w-4 h-4 tu-text-blue"></i>
              <h3 class="text-sm font-semibold text-[var(--ink)]">To-Do</h3>
            </div>
            <div id="tu-todo-filters" class="flex flex-wrap items-center gap-x-1 gap-y-1.5 mb-3 shrink-0 text-[11px] text-slate-400">
              <button type="button" class="tu-todo-filter is-on text-slate-500 font-medium" data-todo-filter="all" title="Show all tasks">All</button>
              <span class="text-slate-300 select-none" aria-hidden="true">·</span>
              <button type="button" class="tu-todo-filter font-medium text-slate-500" data-todo-filter="done" title="Show done only">
                <span class="font-semibold text-emerald-700">{{ $todoCounts['done'] }}</span> done
              </button>
              <span class="text-slate-300 select-none" aria-hidden="true">·</span>
              <button type="button" class="tu-todo-filter font-medium text-slate-500" data-todo-filter="in_progress" title="Show in progress only">
                <span class="font-semibold text-yellow-700">{{ $todoCounts['in_progress'] }}</span> in progress
              </button>
              <span class="text-slate-300 select-none" aria-hidden="true">·</span>
              <button type="button" class="tu-todo-filter font-medium text-slate-500" data-todo-filter="todo" title="Show to do only">
                <span class="font-semibold text-slate-700">{{ $todoCounts['todo'] }}</span> to do
              </button>
            </div>

            <div id="tu-todo-list" class="tu-scroll flex-1 min-h-0 overflow-y-auto flex flex-col gap-1.5 pr-1">
              @forelse($todoItems as $t)
                <div class="tu-row tu-todo-row flex items-center gap-2 p-2" data-todo-lane="{{ $t['lane'] }}">
                  @if($t['lane'] === 'done')
                    <span class="tu-check is-done shrink-0 mt-0.5">
                      <svg width="10" height="10" viewBox="0 0 10 10" fill="none"><path d="M2 5l2 2 4-4" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                  @elseif($t['lane'] === 'in_progress')
                    <span class="shrink-0 w-[18px] h-[18px] flex items-center justify-center rounded-md bg-yellow-50 mt-0.5">
                      <i data-lucide="clock" class="w-3.5 h-3.5 text-yellow-700"></i>
                    </span>
                  @else
                    <span class="w-[18px] h-[18px] rounded-md border-[1.5px] border-slate-300 bg-white shrink-0 mt-0.5"></span>
                  @endif
                  <div class="flex-1 min-w-0">
                    <form method="POST" action="{{ route('dashboard.todos.update', $t['id']) }}" class="min-w-0">
                      @csrf
                      @method('PATCH')
                      <label class="sr-only" for="todo-title-{{ $t['id'] }}">Task title</label>
                      <input id="todo-title-{{ $t['id'] }}" type="text" name="title" value="{{ $t['title'] }}" maxlength="255" required
                        data-orig="{{ $t['title'] }}"
                        title="Edit task title"
                        class="tu-todo-title-input text-xs font-semibold truncate rounded-md px-1.5 py-0.5 -mx-0.5 border border-transparent bg-transparent w-full text-[var(--ink)] focus:outline-none focus:ring-2 focus:ring-blue-200 focus:border-blue-400 {{ $t['lane'] === 'done' ? 'is-done-lane' : '' }}"
                        onkeydown="if(event.key==='Enter'){event.preventDefault();this.blur();}"
                        onblur="(function(el){var v=el.value.trim(),o=el.getAttribute('data-orig')||'';if(!v){el.value=o;return;}if(v!==o){el.setAttribute('data-orig',v);el.form.requestSubmit();}})(this)">
                    </form>
                    <p class="text-[11px] text-slate-400 truncate">
                      @if($t['lane'] === 'todo')<span class="text-[9px] font-semibold uppercase tracking-wide text-slate-700 bg-slate-100 px-1 rounded mr-1">To do</span>@endif
                      @if($t['lane'] === 'in_progress')<span class="text-[9px] font-semibold uppercase tracking-wide text-yellow-700 bg-yellow-50 px-1 rounded mr-1">In progress</span>@endif
                      @if($t['lane'] === 'done')<span class="text-[9px] font-semibold uppercase tracking-wide text-emerald-700 bg-emerald-100 px-1 rounded mr-1">Done</span>@endif
                      {{ $t['meta'] }}
                    </p>
                  </div>
                  <form method="POST" action="{{ route('dashboard.todos.update', $t['id']) }}" class="shrink-0">
                    @csrf
                    @method('PATCH')
                    <label class="sr-only" for="todo-status-{{ $t['id'] }}">Status</label>
                    <select id="todo-status-{{ $t['id'] }}" name="status" onchange="this.form.submit()" class="text-[10px] font-medium border border-slate-200 rounded-md px-1.5 py-1 bg-white text-[var(--ink)] max-w-[7.5rem]">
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
                    <button type="submit" class="tu-icon-btn p-1 rounded-md text-slate-400 hover:text-rose-700" title="Delete task" aria-label="Delete task">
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
              <input type="text" name="title" value="{{ old('title') }}" placeholder="Add a task…" maxlength="255" required
                class="flex-1 min-w-0 text-xs rounded-lg border border-slate-200 px-2.5 py-1.5 bg-white focus:outline-none focus:ring-2 focus:ring-blue-200">
              <button type="submit" class="shrink-0 text-xs font-semibold tu-bg-blue text-white px-2.5 py-1.5 rounded-lg hover:opacity-95">Add</button>
            </form>
            @error('title')
              <p class="text-[10px] text-rose-700 mt-1">{{ $message }}</p>
            @enderror
          </div>

          {{-- PROGRESS --}}
          @php
            $bars = $data['weeklySessionBars'] ?? [
              ['label' => 'Scheduled', 'value' => 0, 'color' => '#2563eb'],
              ['label' => 'Done', 'value' => 0, 'color' => '#10b981'],
              ['label' => 'Cancelled', 'value' => 0, 'color' => '#f43f5e'],
            ];
            $chairPalette = [
              'scheduled' => '#2563eb',
              'done' => '#10b981',
              'cancelled' => '#f43f5e',
            ];
            $bars = array_map(function ($bar) use ($chairPalette) {
              $labelKey = strtolower(trim((string) ($bar['label'] ?? '')));
              if (isset($chairPalette[$labelKey])) {
                $bar['color'] = $chairPalette[$labelKey];
              }
              return $bar;
            }, $bars);
            $barValues = array_column($bars, 'value');
            $max = max($barValues) ?: 1;
            $total = array_sum($barValues);
            $wow = $data['weekOverWeekPct'] ?? 0;
          @endphp
          <div class="tu-card tu-in tu-d-2 p-4 flex flex-col min-h-0 overflow-hidden">
            <div class="flex items-center justify-between mb-2 shrink-0">
              <div class="flex items-center gap-2">
                <i data-lucide="bar-chart-3" class="w-4 h-4 tu-text-blue"></i>
                <h3 class="text-sm font-semibold text-[var(--ink)]">Weekly Progress</h3>
              </div>
            </div>

            <div class="flex items-end justify-around gap-2 flex-1 min-h-0 px-1 mb-2">
              @foreach($bars as $b)
                @php $h = round(($b['value'] / $max) * 72); @endphp
                <div class="flex-1 flex flex-col items-center h-full justify-end">
                  <div class="tu-bar w-full" style="--bar-h: {{ $h }}px; background: {{ $b['color'] }};">
                    <span class="tu-bar-value">{{ $b['value'] }}</span>
                  </div>
                </div>
              @endforeach
            </div>

            <div class="flex items-center justify-around gap-2 mb-2 shrink-0">
              @foreach($bars as $b)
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
                <p class="text-[10px] font-medium text-slate-400 uppercase tracking-wide">Weekly total</p>
                <p class="text-lg font-bold text-[var(--ink)] leading-tight">
                  {{ $total }}
                  <span class="text-xs font-medium text-slate-400">sessions</span>
                </p>
              </div>
              <div class="inline-flex items-center gap-1 text-[10px] font-semibold tu-text-blue tu-bg-blue-50 px-2 py-1 rounded-full">
                @if($wow >= 0)
                  <i data-lucide="arrow-up-right" class="w-3 h-3"></i>
                @else
                  <i data-lucide="arrow-down-right" class="w-3 h-3"></i>
                @endif
                {{ $wow >= 0 ? '+' : '' }}{{ $wow }}% vs last week
              </div>
            </div>
          </div>
        </div>

        {{-- ACTIVITY --}}
        @php $activities = $data['activityFeed'] ?? collect(); @endphp
        <div class="tu-card tu-in tu-d-3 p-5 flex-1 min-h-0 flex flex-col overflow-hidden">
          <div class="flex items-center justify-between mb-3 shrink-0">
            <div class="flex items-center gap-2">
              <i data-lucide="activity" class="w-4 h-4 tu-text-blue"></i>
              <h3 class="text-sm font-semibold text-[var(--ink)]">Activity</h3>
            </div>

            <div id="tu-activity-filters" class="flex items-center gap-1 flex-wrap justify-end">
              <button type="button" class="tu-chip is-active text-[10px] font-medium px-2 py-1 rounded-md" data-activity-filter="all">All</button>
              <button type="button" class="tu-chip text-[10px] font-medium text-slate-500 px-2 py-1 rounded-md" data-activity-filter="requests">Requests</button>
              <button type="button" class="tu-chip text-[10px] font-medium text-slate-500 px-2 py-1 rounded-md" data-activity-filter="sessions">Sessions</button>
              <button type="button" class="tu-chip text-[10px] font-medium text-slate-500 px-2 py-1 rounded-md" data-activity-filter="grades">Grades</button>
            </div>
          </div>

          <div id="tu-activity-scroll" class="tu-scroll flex-1 min-h-0 overflow-y-auto flex flex-col gap-1 pr-1">
            @forelse($activities as $a)
              @php
                $activityCat = $a['activity_category'] ?? 'messages';
                $bg = 'bg-blue-100';
                $tx = 'text-blue-600';
                $btn = 'bg-blue-100 text-blue-600 border border-blue-200/80 hover:bg-blue-200/70';

                $activityText = strtolower(($a['title'] ?? '') . ' ' . ($a['meta'] ?? '') . ' ' . ($a['action_label'] ?? '') . ' ' . ($a['icon'] ?? ''));

                if (str_contains($activityText, 'completed') || str_contains($activityText, 'done') || str_contains($activityText, 'accepted') || str_contains($activityText, 'approved') || str_contains($activityText, 'active') || str_contains($activityText, 'open')) {
                  $bg = 'bg-emerald-100';
                  $tx = 'text-emerald-600';
                  $btn = 'bg-emerald-100 text-emerald-600 border border-emerald-200/80 hover:bg-emerald-200/70';
                } elseif (str_contains($activityText, 'cancelled') || str_contains($activityText, 'canceled') || str_contains($activityText, 'rejected') || str_contains($activityText, 'closed') || str_contains($activityText, 'inactive') || str_contains($activityText, 'no-show')) {
                  $bg = 'bg-rose-100';
                  $tx = 'text-rose-600';
                  $btn = 'bg-rose-100 text-rose-600 border border-rose-200/80 hover:bg-rose-200/70';
                } elseif (str_contains($activityText, 'pending') || str_contains($activityText, 'in progress') || str_contains($activityText, 'waiting') || str_contains($activityText, 'review')) {
                  $bg = 'bg-yellow-50';
                  $tx = 'text-yellow-600';
                  $btn = 'bg-amber-100 text-amber-600 border border-amber-200/80 hover:bg-amber-200/70';
                } elseif (str_contains($activityText, 'message')) {
                  $bg = 'bg-slate-100';
                  $tx = 'text-slate-500';
                  $btn = 'bg-slate-200 text-slate-600 border border-slate-300/70 hover:bg-slate-300/80';
                }
              @endphp

              <div class="tu-row tu-activity-row flex items-center gap-3 p-2.5"
                  data-activity-category="{{ $activityCat }}">
                <div class="relative shrink-0">
                  <div class="tu-avatar w-9 h-9 rounded-full tu-bg-blue-100 flex items-center justify-center text-[11px] font-bold tu-text-blue">
                    {{ $a['initials'] }}
                  </div>
                  <div class="absolute -bottom-0.5 -right-0.5 w-4 h-4 rounded-full {{ $bg }} flex items-center justify-center ring-2 ring-white">
                    <i data-lucide="{{ $a['icon'] ?? 'bell' }}" class="w-2.5 h-2.5 {{ $tx }}"></i>
                  </div>
                </div>

                <div class="flex-1 min-w-0">
                  <p class="text-xs text-[var(--ink)] truncate">
                    <span class="font-semibold">{{ $a['actor'] ?? $a['student'] }}</span>
                    <span class="text-slate-500">{{ $a['title'] }}</span>
                  </p>
                  <p class="text-[11px] text-slate-400 truncate">{{ $a['meta'] }}</p>
                </div>

                <a href="{{ $a['action_url'] ?? '#' }}" class="tu-cta activity-feed-cta {{ $btn }} text-[10px] font-semibold px-2.5 py-1 rounded-lg shrink-0">
                  {{ $a['action_label'] }}
                </a>
              </div>
            @empty
              <p id="tu-activity-empty-initial" class="text-xs text-slate-400 italic px-2 py-3">No recent activity yet.</p>
            @endforelse

            <p id="tu-activity-empty-requests" class="hidden text-xs text-slate-400 italic px-2 py-3">No booking requests yet.</p>
            <p id="tu-activity-empty-sessions" class="hidden text-xs text-slate-400 italic px-2 py-3">No sessions yet.</p>
            <p id="tu-activity-empty-grades" class="hidden text-xs text-slate-400 italic px-2 py-3">No grade updates yet.</p>
          </div>
        </div>
      </div>

      {{-- RIGHT --}}
      <div class="col-span-4 min-h-0 overflow-hidden">
        <div class="tu-card tu-in tu-d-4 h-full p-5 flex flex-col overflow-hidden min-h-0">

          {{-- PROFILE --}}
          <div class="tu-profile-rail">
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
              <div class="min-w-0 flex-1">
                <div class="flex items-center gap-2">
                  <p class="text-sm font-semibold text-[var(--ink)] truncate">{{ $user->display_name }}</p>
                  <a href="{{ route('student.dashboard') }}" id="tu-switch-student" class="tu-sidebar-switch-btn shrink-0 text-[10px] font-semibold text-[#0b1220] bg-white border border-slate-200 px-2 py-1 rounded-md inline-flex items-center gap-1">
                    Student <i data-lucide="arrow-right" class="w-3 h-3"></i>
                  </a>
                </div>
                <p class="text-[11px] text-slate-400">Tutor · Lvl {{ $data['tutorLevel'] ?? 1 }} · {{ number_format($data['tutorXp'] ?? 0) }} XP</p>
              </div>
            </div>

            <div class="tu-profile-metrics grid grid-cols-3 gap-2">
              <div class="p-2 text-center rounded-lg bg-slate-50">
                <p class="text-sm font-bold text-[var(--ink)] leading-none">{{ $data['studentCount'] ?? 0 }}</p>
                <p class="text-[10px] text-slate-400 mt-1">Students</p>
              </div>
              <div class="p-2 text-center rounded-lg bg-slate-50">
                <p class="text-sm font-bold text-[var(--ink)] leading-none">{{ $data['courseCount'] ?? 0 }}</p>
                <p class="text-[10px] text-slate-400 mt-1">Courses</p>
              </div>
              <div class="p-2 text-center rounded-lg bg-slate-50">
                <p class="text-sm font-bold text-[var(--ink)] leading-none">{{ $data['sessionsDone'] ?? 0 }}</p>
                <p class="text-[10px] text-slate-400 mt-1">Sessions Done</p>
              </div>
            </div>
          </div>

          {{-- SCHEDULE --}}
          @php
            $sched = $data['scheduleWeek'] ?? ['days' => [], 'week_label' => '', 'prev_week' => '', 'next_week' => ''];
            $schedDays = $sched['days'] ?? [];
          @endphp
          <div class="shrink-0">
            <div class="flex items-center justify-between mb-3">
              <div class="flex items-center gap-2">
                <i data-lucide="calendar" class="w-4 h-4 tu-text-blue"></i>
                <a href="{{ route('tutor.calendar') }}" class="text-sm font-semibold text-[var(--ink)]">Schedule</a>
              </div>
              <div class="flex items-center gap-1">
                <span class="tu-icon-btn text-slate-400 p-1 rounded-md"></span>
                <span class="text-[11px] font-medium text-slate-600">{{ $sched['week_label'] }}</span>
                <span class="tu-icon-btn text-slate-400 p-1 rounded-md"></span>
              </div>
            </div>

            <div class="grid grid-cols-7 gap-1.5">
              @foreach($schedDays as $d)
                <a class="tu-day {{ !empty($d['is_today']) ? 'is-active' : 'text-slate-700' }} {{ !empty($d['has_meeting']) ? 'has-meeting' : '' }}">
                  <span class="tu-day-dow">{{ $d['dow'] }}</span>
                  <span class="tu-day-num">{{ $d['num'] }}</span>
                  <span class="tu-day-dot" aria-hidden="true"></span>
                </a>
              @endforeach
            </div>
          </div>

          {{-- LEADERBOARD --}}
          @php
            $leaderboardTutors = $data['leaderboardTutors'] ?? collect();
          @endphp

          <div class="flex-1 min-h-0 flex flex-col">
            <div class="flex items-center justify-between mb-3 shrink-0">
              <div class="flex items-center gap-2">
                <i data-lucide="trophy" class="w-4 h-4 tu-text-blue"></i>
                <h3 class="text-sm font-semibold text-[var(--ink)]">Leaderboard</h3>
              </div>
              <span class="text-[10px] font-medium text-slate-500 tu-bg-blue-50 px-2 py-0.5 rounded-full">Top 3 Tutors</span>
            </div>

            <div class="tu-scroll flex-1 min-h-0 overflow-y-auto flex flex-col gap-2 pr-1">
              @forelse($leaderboardTutors as $index => $tutor)
                <div class="tu-row flex items-center gap-3 p-2.5 bg-slate-50 rounded-xl">
                  <div class="w-8 h-8 rounded-full tu-bg-blue-50 flex items-center justify-center text-xs font-bold tu-text-blue shrink-0">
                    #{{ $index + 1 }}
                  </div>

                  <div class="flex-1 min-w-0">
                    <p class="text-xs font-semibold text-[var(--ink)] truncate">
                      @if((int) $tutor->id === (int) $user->id)
                        You
                      @else
                        {{ $tutor->name }} {{ $tutor->last_name ?? '' }}
                      @endif
                    </p>
                    <p class="text-[11px] text-slate-400">
                      {{ number_format($tutor->xp ?? 0) }} XP
                    </p>
                  </div>

                  <i data-lucide="medal" class="w-4 h-4 tu-text-blue shrink-0"></i>
                </div>
              @empty
                <div class="flex-1 min-h-0 border border-dashed border-[var(--line)] rounded-xl flex items-center justify-center p-4 bg-slate-50/50">
                  <div class="text-center">
                    <div class="w-10 h-10 rounded-xl tu-bg-blue-50 flex items-center justify-center mx-auto mb-2">
                      <i data-lucide="medal" class="w-5 h-5 tu-text-blue"></i>
                    </div>
                    <p class="text-xs font-semibold text-[var(--ink)]">No rankings yet</p>
                    <p class="text-[11px] text-slate-400 mt-1">Tutors will appear once they earn XP.</p>
                  </div>
                </div>
              @endforelse
            </div>
          </div>
          </div>
        </div>
      </div>
    </div>
  </main>
</div>

<div id="tu-mode-overlay" class="tu-mode-overlay" aria-hidden="true" style="display:none">
  <div class="tu-mode-overlay__panel"></div>
  <div class="tu-mode-overlay__inner">
    <div class="tu-mode-overlay__cap">
      <div class="tu-mode-overlay__wordmark" aria-label="Tutora">
        Tutor<span class="tu-mode-overlay__pink">a</span>
      </div>
    </div>
    <p class="text-lg font-semibold tracking-tight">Student mode</p>
    <p class="text-sm text-white/80 max-w-xs">Opening your student portal…</p>
  </div>
</div>
@endsection

@section('scripts')
<script>
(function () {
  var filterWrap = document.getElementById('tu-activity-filters');
  if (!filterWrap) return;

  var buttons = filterWrap.querySelectorAll('[data-activity-filter]');
  var rows = document.querySelectorAll('.tu-activity-row');
  var initialEl = document.getElementById('tu-activity-empty-initial');
  var emptyReq = document.getElementById('tu-activity-empty-requests');
  var emptySess = document.getElementById('tu-activity-empty-sessions');
  var emptyGrades = document.getElementById('tu-activity-empty-grades');

  function applyTutorActivityFilter(filter) {
    filter = filter || 'all';
    var visible = 0;

    rows.forEach(function (row) {
      var cat = row.getAttribute('data-activity-category') || '';
      var show;
      if (filter === 'all') {
        show = true;
      } else if (cat === 'messages') {
        show = false;
      } else {
        show = cat === filter;
      }
      row.classList.toggle('hidden', !show);
      if (show) {
        visible++;
      }
    });

    buttons.forEach(function (btn) {
      var isActive = btn.getAttribute('data-activity-filter') === filter;
      btn.classList.toggle('is-active', isActive);
      btn.classList.toggle('text-slate-500', !isActive);
    });

    if (initialEl) {
      initialEl.classList.toggle('hidden', filter !== 'all');
    }
    if (emptyReq) {
      emptyReq.classList.toggle('hidden', !(filter === 'requests' && visible === 0));
    }
    if (emptySess) {
      emptySess.classList.toggle('hidden', !(filter === 'sessions' && visible === 0));
    }
    if (emptyGrades) {
      emptyGrades.classList.toggle('hidden', !(filter === 'grades' && visible === 0));
    }
  }

  buttons.forEach(function (button) {
    button.addEventListener('click', function () {
      applyTutorActivityFilter(button.getAttribute('data-activity-filter') || 'all');
    });
  });

  applyTutorActivityFilter('all');
})();
</script>
@endsection
