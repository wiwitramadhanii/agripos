<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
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
                'login' => 'Role tidak valid.'
            ]);
        }

        $credentials['role'] = $role;
        $credentials['is_active'] = true;

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return $this->redirectByRole(Auth::user());
        }

        return back()->withErrors([
            'login' => 'Username atau ID karyawan dan password salah, atau akun tidak aktif.',
        ])->onlyInput('role');
    }

    private function redirectByRole($user)
    {
        switch ($user->role) {

            case 'owner':
                session()->forget([
                    'active_branch',
                    'active_branch_name'
                ]);

                return redirect()->route('owner.dashboard');

            case 'admin':

                $branch = Branch::where('id', $user->branch_id)
                    ->where('status', 'aktif')
                    ->first();

                if (!$branch) {
                    Auth::logout();

                    return redirect()->route('login')
                        ->withErrors([
                            'login' => 'Cabang akun Admin tidak ditemukan atau tidak aktif.'
                        ]);
                }

                session([
                    'active_branch' => $branch->id,
                    'active_branch_name' => $branch->branch_name,
                ]);

                return redirect()->route('admin.dashboard');

            case 'kasir':

                $branch = Branch::where('id', $user->branch_id)
                    ->where('status', 'aktif')
                    ->first();

                if (!$branch) {
                    Auth::logout();

                    return redirect()->route('login')
                        ->withErrors([
                            'login' => 'Cabang akun Kasir tidak ditemukan atau tidak aktif.'
                        ]);
                }

                return redirect()->route('kasir.dashboard');

            default:
                Auth::logout();

                return redirect()->route('login')
                    ->withErrors([
                        'login' => 'Role pengguna tidak valid.'
                    ]);
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda berhasil logout.');
    }
}
