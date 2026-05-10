<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ChairComplaintController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();

        if (! $user || ! $user->isChair()) {
            abort(403);
        }

        session(['chair_complaints_last_seen_at' => now()->toDateTimeString()]);

        $statusFilter = $request->query('status');
        $allowedStatuses = ['open', 'reviewed', 'closed'];
        if (! in_array($statusFilter, $allowedStatuses, true)) {
            $statusFilter = null;
        }

        $baseQuery = Complaint::query()
            ->with('student')
            ->where('chair_user_id', $user->id);

        $allComplaints = (clone $baseQuery)->get();
        $complaints = (clone $baseQuery)
            ->when($statusFilter, fn ($query) => $query->where('status', $statusFilter))
            ->latest()
            ->get();

        $counts = [
            'open' => $allComplaints->where('status', 'open')->count(),
            'reviewed' => $allComplaints->where('status', 'reviewed')->count(),
            'closed' => $allComplaints->where('status', 'closed')->count(),
        ];

        return view('chair.complaints.index', [
            'complaints' => $complaints,
            'counts' => $counts,
            'activeStatus' => $statusFilter,
        ]);
    }

    public function show(Complaint $complaint): View
    {
        $user = Auth::user();

        if (! $user || ! $user->isChair()) {
            abort(403);
        }

        if (! $this->canAccessComplaint($complaint, (int) $user->id)) {
            abort(403);
        }

        session(['chair_complaints_last_seen_at' => now()->toDateTimeString()]);

        $complaint->load('student');

        return view('chair.complaints.show', [
            'complaint' => $complaint,
        ]);
    }

    public function updateStatus(Request $request, Complaint $complaint): RedirectResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->isChair()) {
            abort(403);
        }

        if (! $this->canAccessComplaint($complaint, (int) $user->id)) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => ['required', 'in:open,reviewed,closed'],
        ]);

        $complaint->update([
            'status' => $validated['status'],
            'chair_user_id' => $complaint->chair_user_id ?? $user->id,
        ]);

        return redirect()
            ->back()
            ->with('success', 'Complaint status updated.');
    }

    private function canAccessComplaint(Complaint $complaint, int $chairUserId): bool
    {
        return (int) $complaint->chair_user_id === $chairUserId;
    }
}
