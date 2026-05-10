<?php

namespace App\Http\Controllers;

use App\Models\DashboardTodo;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardTodoController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $this->ensureEligible($user);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'notes' => 'nullable|string|max:2000',
            'status' => 'nullable|in:'.implode(',', DashboardTodo::statuses()),
        ]);

        $nextOrder = (int) DashboardTodo::query()
            ->where('user_id', $user->id)
            ->max('sort_order') + 1;

        DashboardTodo::query()->create([
            'user_id' => $user->id,
            'title' => $validated['title'],
            'notes' => $validated['notes'] ?? null,
            'status' => $validated['status'] ?? DashboardTodo::STATUS_TODO,
            'sort_order' => $nextOrder,
        ]);

        return back()->with('success', 'Task added.');
    }

    public function update(Request $request, DashboardTodo $dashboardTodo): RedirectResponse
    {
        $user = Auth::user();
        $this->ensureEligible($user);
        $this->ensureOwner($user, $dashboardTodo);

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'notes' => 'nullable|string|max:2000',
            'status' => 'sometimes|in:'.implode(',', DashboardTodo::statuses()),
        ]);

        $dashboardTodo->fill($validated);
        $dashboardTodo->save();

        return back()->with('success', 'Task updated.');
    }

    public function destroy(DashboardTodo $dashboardTodo): RedirectResponse
    {
        $user = Auth::user();
        $this->ensureEligible($user);
        $this->ensureOwner($user, $dashboardTodo);

        $dashboardTodo->delete();

        return back()->with('success', 'Task removed.');
    }

    private function ensureEligible(?User $user): void
    {
        if (! $user || (! $user->isChair() && ! $user->isTutor())) {
            abort(403);
        }
    }

    private function ensureOwner(User $user, DashboardTodo $todo): void
    {
        if ((int) $todo->user_id !== (int) $user->id) {
            abort(403);
        }
    }
}
