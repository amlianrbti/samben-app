<?php

namespace App\Http\Controllers;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function showLogin()
    {
        return view('auth.login');
    }
    public function register(RegisterRequest $request)
    {
        $data = $request->validated();

        $user = User::create([
            'nama'     => $data['nama'],
            'no_wa'    => $data['no_wa'],
            'password' => $data['password'],
            'role'     => $data['role'],      // sudah lolos in:pencari,pemilik
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return $this->redirectByRole($user);
    }

    public function login(Request $request)
    {
        $cred = $request->validate([
            'no_wa'    => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);
        $cred['no_wa'] = User::normalizeWa($cred['no_wa']);

        if (! Auth::attempt($cred, $request->boolean('remember'))) {
            return back()
                ->withErrors(['no_wa' => 'Nomor WhatsApp atau kata sandi salah.'])
                ->onlyInput('no_wa');
        }

        $request->session()->regenerate();
        return $this->redirectByRole($request->user());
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
        // Jika pengguna adalah pemilik usaha
        if ($user->role === 'pemilik') {
            session()->forget('url.intended');

            return redirect()->route('pemilik.dashboard');
        }

        // Jika pengguna adalah pencari kerja
        session()->forget('url.intended');

        return redirect()->route('pencari.dashboard');
    }
}
