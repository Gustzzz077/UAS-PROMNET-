<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use App\Models\User;

class AuthController extends Controller
{
    // --- VIEW USER ---
    public function showLogin() {
        // Mengarah ke resources/views/user/login.blade.php
        return view('user.login'); 
    }

    public function showRegister() {
        // Mengarah ke resources/views/user/register.blade.php
        return view('user.register');
    }

    // --- VIEW ADMIN ---
    public function showAdminLogin() {
        /**
         * PERBAIKAN: Berdasarkan struktur folder Anda, 
         * filenya ada di resources/views/admin/login_admin.blade.php
         */
        return view('admin.login_admin'); 
    }

//LOGIN USERS
    public function login(Request $request)
    {
        // validasi input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // proses login
        if (Auth::attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();

            $user = Auth::user();//untuk ambiluser yang login

            session(['name' => $user->name]);//agar simpen username login untuk di navbar

            return redirect('/dashboard_user')->with('success','Welcome');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah',
        ]);
    }

//LOGIN ADMINS
    public function admins(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::guard('admins')->attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();

            $admin = Auth::guard('admins')->user();//untuk ambiluser yang login

            session(['name' => $admin->name]);//agar simpen username login untuk di navbar

            return redirect('/dashboard_admin');
        }

        return back()->withErrors(['email' => 'Login admin gagal']);
    }
    // --- REGISTER USER ---
    public function register(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect('/login')->with('success', 'Akun berhasil dibuat, silakan login');
    }

    // --- LOGOUT ---
    public function logout(Request $request) {
        if(Auth::guard('admin')->check()){
            Auth::guard('admin')->logout();
        } else {
            Auth::guard('web')->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}