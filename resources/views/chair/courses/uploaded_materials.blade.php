@extends('layouts.app')
@php use Illuminate\Support\Facades\Storage; @endphp

@section('title', 'Uploaded Materials · Tutora')

@section('content')
<style>
  .chair-uploaded-materials.tu-page-shell { background: #f3f4f6; }
  .chair-uploaded-materials .tu-main-shell { background: #f3f4f6; border-radius: 16px; }
  .chair-uploaded-materials .tu-btn-soft-logout-blue { background: #2563eb; color: #ffffff; border: 1px solid #1d4ed8; }
  .chair-uploaded-materials .tu-btn-soft-logout-blue:hover { background: #1d4ed8; color: #fff; box-shadow: 0 8px 18px -12px rgba(30, 58, 138, 0.45); }
  .chair-uploaded-materials .tu-overview-stat.tu-stat-card { width: 100%; margin-bottom: 12px; border: 3px solid var(--blue-300); }
  .chair-uploaded-materials .tu-course-code { color: var(--blue-600); }
  .chair-uploaded-materials .tu-course-meta { font-size: 12px; color: var(--ink-2); line-height: 1.45; }
  .chair-uploaded-materials .tu-table-wrap { border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden; }
  .chair-uploaded-materials .tu-table td.tu-name { font-weight: 700; color: var(--ink); }
  .chair-uploaded-materials .tu-material-title { font-weight: 700; color: var(--ink); font-size: 13px; line-height: 1.35; margin-bottom: 3px; }
  .chair-uploaded-materials .tu-material-description { color: var(--ink-2); font-size: 12px; line-height: 1.45; margin: 0; }
  .chair-uploaded-materials .tu-attachment-name { color: var(--ink-2); font-size: 12px; line-height: 1.4; word-break: break-word; }
  .chair-uploaded-materials .tu-attachment-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    min-height: 33px;
    border-radius: 999px;
    border: 1px solid #c4dbff;
    background: #f0f7ff;
    color: #1d4ed8;
    padding: 0 12px;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    transition: all .16s ease;
  }
  .chair-uploaded-materials .tu-attachment-pill:hover { background: #dbeafe; border-color: #93c5fd; color: #1d4ed8; transform: translateY(-1px); }
</style>

<div class="tu-page-shell chair-uploaded-materials">
  @include('chair.partials.sidebar')

  <main class="tu-main-shell">
    <div class="tu-topbar tu-in tu-d-1">
      <div class="tu-header-group">
        <button id="tu-drawer-open" class="w-11 h-11 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-[var(--color-sidebar-navy)] hover:bg-slate-50 hover:border-slate-300 transition shadow-sm shrink-0" aria-label="Open menu">
          <i data-lucide="menu" class="w-5 h-5"></i>
        </button>
        <div class="min-w-0">
          <h1 class="tu-title">Uploaded Materials</h1>
          <p class="tu-subtitle">View tutor-published course materials available for this course.</p>
        </div>
      </div>

      <div class="flex items-center gap-2 shrink-0">
        <a href="{{ route('chair.courses.index') }}" class="tu-btn-soft tu-btn-soft-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
          <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Back to Courses
        </a>
        <a href="{{ route('logout') }}" class="tu-btn-soft tu-btn-soft-logout-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
          <i data-lucide="log-out" class="w-3.5 h-3.5"></i> Logout
        </a>
      </div>
    </div>

    <div class="tu-card tu-stat-card tu-overview-stat tu-in tu-d-2">
      <span class="tu-section-icon tu-bg-blue-50">
        <i data-lucide="folder-open" class="w-4 h-4 tu-text-blue"></i>
      </span>
      <div class="tu-stat-copy min-w-0">
        <p>Course</p>
        <p><span class="tu-course-code">{{ $course->code }}</span> — {{ $course->title }}</p>
        <p class="tu-course-meta">Published material list shared by approved tutors for this course.</p>
      </div>
    </div>

    <div class="tu-card tu-in tu-d-3 p-4">
      <div class="tu-card-header mb-3">
        <div class="tu-card-header-left">
          <span class="tu-section-icon tu-bg-blue-50">
            <i data-lucide="file-text" class="w-4 h-4 tu-text-blue"></i>
          </span>
          <div class="tu-card-copy">
            <h2>Tutor Published Materials</h2>
            <p>All materials published by tutors for this course.</p>
          </div>
        </div>
      </div>

      <div class="tu-table-wrap">
        <div class="overflow-auto tu-scroll">
          <table class="tu-table">
            <thead>
              <tr>
                <th style="width: 220px;">Tutor</th>
                <th style="width: 120px;">NDU #</th>
                <th style="width: 220px;">Material</th>
                <th>Description</th>
                <th style="width: 230px;">Attachment</th>
                <th style="width: 120px;">Action</th>
              </tr>
            </thead>
            <tbody>
              @forelse($materials as $material)
                <tr>
                  <td class="tu-name">{{ trim(($material->tutor_name ?? '') . ' ' . ($material->tutor_last_name ?? '')) }}</td>
                  <td>{{ $material->tutor_ndu_no ?: '—' }}</td>
                  <td>
                    <p class="tu-material-title">{{ $material->title }}</p>
                  </td>
                  <td>
                    <p class="tu-material-description">{{ $material->description ?: 'No description provided.' }}</p>
                  </td>
                  <td>
                    @if ($material->attachment_path)
                      <p class="tu-attachment-name">{{ $material->attachment_name ?? 'Attachment' }}</p>
                    @else
                      <span class="text-slate-400 text-xs font-semibold">No file</span>
                    @endif
                  </td>
                  <td>
                    @if ($material->attachment_path)
                      <a href="{{ Storage::url($material->attachment_path) }}" target="_blank" class="tu-attachment-pill">
                        <i data-lucide="external-link" class="w-3.5 h-3.5"></i> Open
                      </a>
                    @else
                      <span class="text-slate-400">—</span>
                    @endif
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="6">
                    <div class="tu-empty-state py-10">
                      <span class="w-16 h-16 rounded-2xl tu-bg-blue-50 inline-flex items-center justify-center mb-3">
                        <i data-lucide="folder-open" class="w-7 h-7 tu-text-blue"></i>
                      </span>
                      <p>No tutor-published materials found for this course.</p>
                      <p>Materials will appear here once tutors publish content.</p>
                    </div>
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </main>
</div>
@endsection

@section('scripts')
<script>
(function () {
  var drawer = document.getElementById('tu-drawer');
  var backdrop = document.getElementById('tu-drawer-backdrop');
  var openBtn = document.getElementById('tu-drawer-open');
  var closeBtn = document.getElementById('tu-drawer-close');
  if (!drawer || !backdrop || !openBtn || !closeBtn) return;

  function setDrawer(open) {
    drawer.classList.toggle('is-open', open);
    backdrop.classList.toggle('is-open', open);
  }

  openBtn.addEventListener('click', function () { setDrawer(true); });
  closeBtn.addEventListener('click', function () { setDrawer(false); });
  backdrop.addEventListener('click', function () { setDrawer(false); });
})();
</script>
@endsection
