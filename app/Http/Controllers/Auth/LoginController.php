<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user()->role);
        }

        return view('auth.login');
    }

    // Proses login
    public function login(Request $request)
    {
        $role = $request->input('role');

        if ($role === 'owner') {

            $credentials = $request->validate([
                'username' => ['required', 'string'],
                'password' => ['required', 'string'],
            ]);

        } elseif (in_array($role, ['admin', 'kasir'])) {

            $credentials = $request->validate([
                'employee_id' => ['required', 'string'],
                'password' => ['required', 'string'],
            ]);

        } else {
            return back()->withErrors([
                'role' => 'Role tidak valid.',
            ]);
        }

        $credentials['role'] = $role;
        $credentials['is_active'] = true;

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            return $this->redirectByRole(Auth::user()->role);
        }

        return back()
            ->withErrors([
                'login' => 'Username atau ID karyawan dan password salah, atau akun tidak aktif.',
            ])
            ->onlyInput('role');
    }

    // Redirect berdasarkan role
    private function redirectByRole($role)
    {
        switch ($role) {

            case 'owner':
                return redirect()->route('owner.dashboard');

            case 'admin':
                return redirect()->route('admin.dashboard');

            case 'kasir':
                return redirect()->route('kasir.dashboard');

            default:
                Auth::logout();

                return redirect()->route('login')
                    ->withErrors([
                        'login' => 'Role pengguna tidak valid.',
                    ]);
        }
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda berhasil logout.');
    }
}
