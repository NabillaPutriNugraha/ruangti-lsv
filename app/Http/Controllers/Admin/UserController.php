<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * FR-12: Kelola akun pengguna (CRUD, termasuk ubah peran) oleh admin_prodi.
 *
 * View dibuat Nabilla: admin/users/index, create, edit.
 */
class UserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::query()
            ->where('prodi_id', $request->user()->prodi_id)
            ->withCount('bookings')
            ->when($request->filled('search'), fn ($q) => $q->where(function ($w) use ($request) {
                $w->where('name', 'like', '%'.$request->input('search').'%')
                    ->orWhere('nim_nip', 'like', '%'.$request->input('search').'%')
                    ->orWhere('email', 'like', '%'.$request->input('search').'%');
            }))
            ->when($request->filled('role'), fn ($q) => $q->where('role', $request->input('role')))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create(): View
    {
        return view('admin.users.create');
    }

    public function store(UserRequest $request): RedirectResponse
    {
        User::create($request->validated() + [
            'prodi_id' => $request->user()->prodi_id,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Akun berhasil ditambahkan.');
    }

    public function edit(Request $request, User $user): View
    {
        $this->ensureSameProdi($request, $user);

        return view('admin.users.edit', compact('user'));
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $this->ensureSameProdi($request, $user);

        $data = $request->validated();

        if (empty($data['password'])) {
            unset($data['password']);
        }

        // Admin tidak boleh menurunkan perannya sendiri (agar tidak terkunci dari panel admin).
        if ($user->is($request->user()) && $data['role'] !== User::ROLE_ADMIN) {
            return back()->withInput()->withErrors(['role' => 'Anda tidak dapat mengubah peran akun Anda sendiri.']);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'Akun berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        $this->ensureSameProdi($request, $user);

        if ($user->is($request->user())) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if ($user->hasHistory()) {
            return back()->with('error', "Akun \"{$user->name}\" memiliki riwayat pengajuan/verifikasi sehingga tidak dapat dihapus.");
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Akun berhasil dihapus.');
    }

    private function ensureSameProdi(Request $request, User $user): void
    {
        if ((int) $user->prodi_id !== (int) $request->user()->prodi_id) {
            abort(403, 'Anda tidak memiliki akses ke data pengguna program studi lain.');
        }
    }
}
