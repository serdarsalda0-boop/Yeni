<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|unique:users|min:3|max:50',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::create([
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'badge' => 'Beginner',
        ]);

        Auth::login($user);

        return redirect('/')->with('success', 'Hesap başarıyla oluşturuldu!');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect('/')->with('success', 'Başarıyla giriş yaptınız!');
        }

        return back()->withErrors(['email' => 'Email veya şifre hatalı.'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Başarıyla çıkış yaptınız!');
    }

    public function profile($username)
    {
        $user = User::where('username', $username)
            ->with(['questions' => function ($q) {
                $q->orderBy('created_at', 'desc')->limit(10);
            }])
            ->firstOrFail();

        $stats = [
            'questions' => $user->questions()->count(),
            'answers' => $user->answers()->count(),
            'comments' => $user->comments()->count(),
        ];

        return view('profile.show', compact('user', 'stats'));
    }
}