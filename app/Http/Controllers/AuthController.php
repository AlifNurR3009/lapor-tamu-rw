<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login_id' => 'required|string',
            'password' => 'required|string',
        ]);

        // Mendukung login via Email ATAU Nomor WhatsApp
        $user = User::where('email', $request->login_id)
            ->orWhere('phone_number', $request->login_id)
            ->first();

        if ($user && Hash::check($request->password, $user->password)) {
            Auth::login($user);
            $request->session()->regenerate();
            return $this->redirectByRole($user);
        }

        return back()->withErrors(['login_id' => 'Email/Nomor WhatsApp atau Password tidak sesuai.'])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    private function redirectByRole(User $user)
    {
        return match ($user->role) {
            'Admin' => redirect()->route('admin.dashboard'),
            'Security' => redirect()->route('security.dashboard'),
            default => redirect()->route('resident.report.create'),
        };
    }
}