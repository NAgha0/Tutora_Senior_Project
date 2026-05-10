@extends('layouts.app')

@section('title', 'New Complaint — Tutora')

@section('content')
<style>
    .student-complaints-create {
        font-family: "Plus Jakarta Sans", sans-serif;
    }
</style>

<div class="tu-page-shell bg-[#f3f4f6] student-complaints-create">
    @include('student.partials.sidebar')

    <div class="tu-main-shell lg:pl-[270px]">
        <header class="tu-topbar">
            <div class="tu-header-group">
                <button id="tu-drawer-open" class="w-11 h-11 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-[var(--color-sidebar-navy)]">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <div>
                    <h1 class="tu-title">New Complaint</h1>
                    <p class="tu-subtitle">Share your concern safely with your department chair.</p>
                </div>
            </div>
        </header>

        <div class="tu-card p-6 max-w-3xl">
            <form action="{{ route('student.complaints.store') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="title" class="block text-sm font-semibold text-slate-800">Title</label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" maxlength="120"
                        class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-200">
                    @error('title')<p class="text-xs text-blue-700 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="content" class="block text-sm font-semibold text-slate-800">Complaint Details</label>
                    <textarea id="content" name="content" rows="6" maxlength="2000"
                        class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-200">{{ old('content') }}</textarea>
                    @error('content')<p class="text-xs text-blue-700 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <p class="block text-sm font-semibold text-slate-800 mb-2">Visibility</p>
                    <label class="flex items-center gap-2 text-sm text-slate-700 mb-2">
                        <input type="radio" name="is_anonymous" value="0" {{ old('is_anonymous', '0') === '0' ? 'checked' : '' }}>
                        Show my name
                    </label>
                    <label class="flex items-center gap-2 text-sm text-slate-700">
                        <input type="radio" name="is_anonymous" value="1" {{ old('is_anonymous') === '1' ? 'checked' : '' }}>
                        Submit anonymously
                    </label>
                    <p class="mt-2 text-xs text-slate-500">Anonymous complaints hide your name from the chair view, but the system may still keep the record internally for safety and misuse prevention.</p>
                    @error('is_anonymous')<p class="text-xs text-blue-700 mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="flex items-center gap-3">
                    <button type="submit" class="tu-btn-soft tu-btn-soft-blue h-10 px-5 inline-flex items-center text-sm font-semibold">Submit Complaint</button>
                    <a href="{{ route('student.complaints.index') }}" class="tu-btn-ghost h-10 px-5 inline-flex items-center text-sm font-semibold">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

