<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\UserRole;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/home';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $cred = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);

            return $this->sendLockoutResponse($request);
        }

        if (Auth::attempt($cred, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $ur = UserRole::with('role')
                ->where('user_id', Auth::id())
                ->first();

            $role = $ur?->role?->nama_role;

            // Memeriksa hak akses pengguna
            if (!in_array($role, ['admin', 'customer', 'nailist'], true)) {
                Auth::logout();

                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Akun belum memiliki hak akses.'
                ]);
            }

            // Memeriksa akun Nailist
            if ($role === 'nailist') {
                $nailist = Auth::user()->nailist;

                if (!$nailist || !$nailist->status_aktif) {
                    Auth::logout();

                    $request->session()->invalidate();
                    $request->session()->regenerateToken();

                    return back()->withErrors([
                        'email' => 'Akun Nailist tidak aktif atau belum terhubung dengan data Nailist.'
                    ]);
                }
            }

            session([
                'user_role' => $role
            ]);

            $this->clearLoginAttempts($request);

            // Nailist diarahkan ke dashboard
            if ($role === 'nailist') {
                $request->session()->forget('url.intended');

                return redirect()->route('home')
                    ->with('success', 'Login berhasil!');
            }

            return redirect()->intended('/home')
                ->with('success', 'Login berhasil!');
        }

        $this->incrementLoginAttempts($request);

        return back()->withErrors([
            'email' => 'Email atau password salah.'
        ])->withInput($request->only('email'));
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')
            ->with('success', 'Anda telah logout.');
    }
}
