<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterProdiRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\Prodi;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * FR-01: Registrasi & Login.
 */
class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('email', 'password');

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau kata sandi salah.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended($this->homeFor($request->user()));
    }

    public function showRegister(): View
    {
        $prodis = Prodi::orderBy('nama')->get();

        return view('auth.register', compact('prodis'));
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        // Role SELALU mahasiswa saat registrasi mandiri; input role dari form diabaikan.
        $user = User::create([
            'prodi_id' => $request->validated('prodi_id'),
            'name' => $request->validated('name'),
            'nim_nip' => $request->validated('nim_nip'),
            'email' => $request->validated('email'),
            'password' => $request->validated('password'), // di-hash otomatis (cast 'hashed' = bcrypt)
            'role' => User::ROLE_MAHASISWA,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('mahasiswa.facilities.index')
            ->with('success', 'Registrasi berhasil. Selamat datang di RuangKampus!');
    }

    public function showRegisterProdi(): View
    {
        return view('auth.register-prodi');
    }

    public function registerProdi(RegisterProdiRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = DB::transaction(function () use ($validated): User {
            $prodi = Prodi::create([
                'nama' => trim($validated['nama_prodi']),
                'fakultas' => trim($validated['fakultas']),
                'kode' => strtoupper(trim($validated['kode_prodi'])),
            ]);

            return User::create([
                'prodi_id' => $prodi->id,
                'name' => trim($validated['name']),
                'nim_nip' => $validated['nim_nip'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => User::ROLE_ADMIN,
            ]);
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('admin.facilities.index')
            ->with('success', 'Program studi dan akun admin berhasil didaftarkan. Selamat datang di RuangKampus!');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar.');
    }

    private function homeFor(User $user): string
    {
        return $user->isAdmin() ? route('admin.dashboard') : route('mahasiswa.facilities.index');
    }
}
