<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    public function showLogin()
    {
        if (Session::has('admin_id')) {
            return redirect('/dashboard');
        }
        return view('login');
    }

    public function actionLogin(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);

        $admin = Admin::where('email', $request->email)->first();

        if ($admin && Hash::check($request->password, $admin->password)) {

            // ✅ SIMPAN SEMUA DATA YANG DIPERLUKAN
            Session::put('admin_id', $admin->id_admin);
            Session::put('admin_nama', $admin->nama); // 🔥 INI PENTING
            Session::put('admin_username', $admin->username);

            return redirect('/dashboard')->with('success', 'Login berhasil');
        }

        return back()->with('error', 'Email / Password salah');
    }

    public function logout()
    {
        Session::flush();
        return redirect('/login')->with('success', 'Logout berhasil');
    }
}