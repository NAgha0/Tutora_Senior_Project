<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function loginPage() {
        return view('auth.login');
    }

    public function login(Request $request) {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('username', $request->username)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            Auth::login($user);
            return redirect()->route($this->redirectTo($user));
        }

        return redirect()->back()->with(['error' => 'Wrong credentials']);
    }

    private function redirectTo(User $user): string
    {
        if ($user->isChair()) {
            return 'chair.dashboard';
        }

        if ($user->isTutor()) {
            return 'tutor.dashboard';
        }

        return 'student.dashboard';
    }

    public function logout() {
        Auth::logout();
        return redirect()->route('login');
    }
}
