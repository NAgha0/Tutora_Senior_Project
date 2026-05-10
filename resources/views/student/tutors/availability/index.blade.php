<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tutor – Availability · Tutora</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy:    #07112a;
            --blue:    #1a56db;
            --brand-accent: #2563eb;
            --bg:      #f0f4fc;
            --surface: #ffffff;
            --border:  #f3f4f6;
            --text:    #0f172a;
            --muted:   #64748b;
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        /* ---------- TOPBAR ---------- */
        .topbar {
            background: linear-gradient(130deg, var(--navy) 0%, #0d2044 100%);
            padding: 14px 0;
            box-shadow: 0 2px 20px rgba(7,17,42,0.4);
        }

        .brand {
            font-size: 18px;
            font-weight: 800;
            color: #fff;
        }

        .brand span { color: var(--brand-accent); }

        .sub {
            font-size: 12px;
            color: rgba(255,255,255,0.45);
        }

        .btn-topbar-logout {
            font-size: 12px;
            font-weight: 600;
            color: rgba(255,255,255,0.7);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 100px;
            padding: 5px 14px;
            text-decoration: none;
            background: transparent;
        }

        .btn-topbar-logout:hover {
            background: rgba(255,255,255,0.1);
            color: #fff;
        }

        /* ---------- LAYOUT ---------- */
        .page-wrap {
            max-width: 1100px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }

        .page-header {
            margin-bottom: 1.5rem;
        }

        .page-header h1 {
            font-size: 22px;
            font-weight: 800;
            margin: 0 0 2px;
        }

        .page-header p {
            font-size: 13px;
            color: var(--muted);
            margin: 0;
        }

        .btn-back {
            font-size: 13px;
            font-weight: 600;
            color: var(--muted);
            border: 1px solid var(--border);
            background: var(--surface);
            border-radius: 100px;
            padding: 7px 18px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        /* ---------- ALERTS ---------- */
        .alert-custom {
            border-radius: 12px;
            font-size: 13px;
            padding: 12px 16px;
            margin-bottom: 1.2rem;
        }

        .alert-success-c {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .alert-danger-c {
            background: #fee2e2;
            color: #9f1239;
            border: 1px solid #fecdd3;
        }

        /* ---------- CARD ---------- */
        .main-card {
            background: var(--surface);
            border-radius: 18px;
            border: 1px solid var(--border);
            box-shadow: 0 2px 12px rgba(15,23,42,0.05);
        }

        /* ---------- FORM ---------- */
        .form-label {
            font-size: 12.5px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .form-control, .form-select {
            border-radius: 12px;
            border: 1px solid var(--border);
            font-size: 13px;
        }

        .btn-action {
            height: 38px;
            border-radius: 100px;
            padding: 0 16px;
            font-size: 12px;
            font-weight: 700;
            border: none;
        }

        .btn-primary-soft {
            background: #ffffff;
            color: var(--blue);
            border: 1px solid #bfdbfe !important;
        }

        .btn-primary-soft:hover {
            background: #dbeafe;
        }

        .btn-danger-soft {
            background: #fff1f2;
            color: #be123c;
            border: 1px solid #fecdd3 !important;
        }

        .btn-danger-soft:hover {
            background: #ffe4e6;
        }

        /* ---------- TABLE ---------- */
        .table thead th {
            font-size: 11px;
            text-transform: uppercase;
            color: var(--muted);
            background: #f8faff;
            border-bottom: 1px solid var(--border);
            text-align: center;
        }

        .table tbody tr:hover {
            background: #f3f4f6;
        }

        .table tbody td {
            text-align: center;
        }

        .badge-status {
            font-size: 10px;
            font-weight: 700;
            padding: 4px 11px;
            border-radius: 100px;
        }

        .badge-available {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .badge-booked {
            background: #e2e8f0;
            color: #475569;
            border: 1px solid #e2e8f0;
        }

        .empty {
            padding: 2rem;
            text-align: center;
            color: var(--muted);
        }
    </style>
</head>

<body>

<header class="topbar">
    <div class="container d-flex justify-content-between align-items-center">
        <div>
            <div class="brand">Tutor<span>a</span></div>
            <div class="sub">Manage your tutoring availability slots</div>
        </div>

        <div class="d-flex align-items-center gap-3">
            <span style="font-size:13px;color:rgba(255,255,255,0.65);">
                {{ auth()->user()->name }}
            </span>
            <a href="{{ route('logout') }}" class="btn-topbar-logout">Logout</a>
        </div>
    </div>
</header>

<div class="page-wrap">

    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h1>My Availability</h1>
            <p>Set when you are available for tutoring sessions.</p>
        </div>

        <a href="{{ route('home') }}" class="btn-back">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    @if(session('success'))
        <div class="alert-custom alert-success-c">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-custom alert-danger-c">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- ADD SLOT -->
    <div class="main-card p-4 mb-4">
        <h6 class="mb-3 fw-bold">Add New Availability Slot</h6>

        <form method="POST" action="{{ route('tutor.availability.store') }}">
            @csrf

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Course</label>
                    <select name="course_id" class="form-select" required>
                        <option value="">Select course</option>
                        @foreach($courses->sortBy(fn ($course) => mb_strtolower(trim(($course->course_name ?? '') . ' ' . ($course->code ?? '')))) as $course)
                            <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                {{ $course->course_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Start Time</label>
                    <input type="datetime-local" name="start_time" class="form-control" value="{{ old('start_time') }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">End Time</label>
                    <input type="datetime-local" name="end_time" class="form-control" value="{{ old('end_time') }}" required>
                </div>
            </div>

            <div class="mt-3">
                <button class="btn-action btn-primary-soft">
                    <i class="bi bi-plus-circle"></i> Add Slot
                </button>
            </div>
        </form>
    </div>

    <!-- TABLE -->
    <div class="main-card">
        @if($availabilities->isEmpty())
            <div class="empty">
                No availability slots added yet.
            </div>
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Course</th>
                            <th>Start</th>
                            <th>End</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($availabilities as $availability)
                            <tr>
                                <td>{{ $availability->course->course_name }}</td>
                                <td>{{ $availability->start_time->format('M d, Y h:i A') }}</td>
                                <td>{{ $availability->end_time->format('M d, Y h:i A') }}</td>
                                <td>
                                    @if($availability->is_booked)
                                        <span class="badge-status badge-booked">Booked</span>
                                    @else
                                        <span class="badge-status badge-available">Available</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    @if(!$availability->is_booked)
                                        <form method="POST" action="{{ route('tutor.availability.destroy', $availability) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn-action btn-danger-soft">
                                                <i class="bi bi-trash"></i> Delete
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-muted small">Locked</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</div>

</body>
</html>
