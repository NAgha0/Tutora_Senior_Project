<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        if (! $user || ! $user->isStudent()) {
            abort(403);
        }

        $complaints = Complaint::query()
            ->where('student_user_id', $user->id)
            ->latest()
            ->get();

        return view('student.complaints.index', [
            'complaints' => $complaints,
        ]);
    }

    public function create(): View
    {
        $user = Auth::user();

        if (! $user || ! $user->isStudent()) {
            abort(403);
        }

        return view('student.complaints.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->isStudent()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'content' => ['required', 'string', 'min:10', 'max:2000'],
            'is_anonymous' => ['nullable', 'boolean'],
        ]);

        Complaint::query()->create([
            'student_user_id' => $user->id,
            'chair_user_id' => $this->resolveChairUserId($user->id),
            'title' => $validated['title'],
            'content' => $validated['content'],
            'is_anonymous' => $request->boolean('is_anonymous'),
            'status' => 'open',
        ]);

        return redirect()
            ->route('student.complaints.index')
            ->with('success', 'Complaint submitted successfully.');
    }

    private function resolveChairUserId(int $studentUserId): ?int
    {
        $majorChairId = DB::table('users')
            ->leftJoin('majors', 'majors.id', '=', 'users.major_id')
            ->leftJoin('departments', 'departments.id', '=', 'majors.department_id')
            ->where('users.id', $studentUserId)
            ->value('departments.chair_user_id');

        if (! empty($majorChairId)) {
            return (int) $majorChairId;
        }

        $transcriptChairId = DB::table('transcripts')
            ->join('courses', 'courses.id', '=', 'transcripts.course_id')
            ->join('departments', 'departments.id', '=', 'courses.department_id')
            ->where('transcripts.student_user_id', $studentUserId)
            ->whereNotNull('departments.chair_user_id')
            ->orderByDesc('transcripts.year')
            ->orderByDesc('transcripts.sem')
            ->value('departments.chair_user_id');

        return $transcriptChairId ? (int) $transcriptChairId : null;
    }
}
