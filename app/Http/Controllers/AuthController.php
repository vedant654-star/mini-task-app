<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if ($user && Hash::info($user->getAuthPassword())['algoName'] !== 'bcrypt') {
            return redirect()->route('login')
                ->withErrors(['email' => 'This account password must be reset before you can sign in.'])
                ->withInput($request->only('email'));
        }

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'));
        }

        return redirect()->route('login')
            ->withErrors(['email' => 'The provided credentials do not match our records.'])
            ->withInput($request->only('email'));
    }

    public function dashboardPage()
    {
        if (Auth::check()) {
            return view('dashboard', [
                'totalTasks' => Task::count(),
                'pendingTasks' => Task::where('status', 'pending')->count(),
                'completedTasks' => Task::where('status', 'completed')->count(),
            ]);
        }else{
            return redirect()->route('login');
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
