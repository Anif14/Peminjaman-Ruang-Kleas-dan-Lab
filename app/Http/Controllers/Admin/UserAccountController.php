<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserAccountController extends Controller
{
    public function index(Request $request): View
    {
        $roleFilter = $request->query('role', 'all');
        $search = trim((string) $request->query('q', ''));

        $users = User::whereIn('role', [User::ROLE_MAHASISWA, User::ROLE_DOSEN])
            ->withCount('bookings')
            ->when(in_array($roleFilter, [User::ROLE_MAHASISWA, User::ROLE_DOSEN], true), fn ($q) => $q->where('role', $roleFilter))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('nim', 'like', "%{$search}%")
                        ->orWhere('nidn_nip', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%")
                        ->orWhere('department', 'like', "%{$search}%");
                });
            })
            ->orderBy('role')
            ->orderBy('name')
            ->get();

        return view('admin.users.index', compact('users', 'roleFilter', 'search'));
    }

    public function store(Request $request): RedirectResponse
    {
        $role = $request->input('role');

        $rules = [
            'role' => ['required', Rule::in([User::ROLE_MAHASISWA, User::ROLE_DOSEN])],
            'name' => ['required', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:150', 'unique:users,email'],
            'department' => ['nullable', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:6'],
            'confirmation_note' => ['required', 'string', 'max:300'],
        ];

        if ($role === User::ROLE_MAHASISWA) {
            $rules['nim'] = ['required', 'string', 'max:30', 'unique:users,nim', 'unique:users,username'];
        } else {
            $rules['nidn_nip'] = ['required', 'string', 'max:30', 'unique:users,nidn_nip', 'unique:users,username'];
        }

        $data = $request->validate($rules, [
            'nim.required' => 'Kolom NIM wajib diisi untuk akun Mahasiswa.',
            'nim.unique' => 'NIM tersebut sudah terdaftar di sistem.',
            'nidn_nip.required' => 'Kolom NIDN / NIP wajib diisi untuk akun Dosen.',
            'nidn_nip.unique' => 'NIDN / NIP tersebut sudah terdaftar di sistem.',
            'confirmation_note.required' => 'Keterangan pembuatan akun wajib diisi.',
        ]);

        $identity = $role === User::ROLE_MAHASISWA ? trim($data['nim']) : trim($data['nidn_nip']);

        $user = User::create([
            'name' => trim($data['name']),
            'username' => $identity,
            'email' => $data['email'] ?? null,
            'nim' => $role === User::ROLE_MAHASISWA ? $identity : null,
            'nidn_nip' => $role === User::ROLE_DOSEN ? $identity : null,
            'role' => $role,
            'department' => $data['department'] ?? null,
            'phone' => $data['phone'] ?? null,
            'is_active' => true,
            'password' => Hash::make($data['password']),
        ]);

        ActivityLog::record(
            Auth::id(),
            'Buat Akun ' . $user->roleLabel() . ' (' . $user->name . ' - ' . $identity . ')',
            'user',
            $user->id,
            $data['confirmation_note']
        );

        return redirect()->route('admin.users.index')
            ->with('success', 'Akun ' . $user->roleLabel() . ' atas nama "' . $user->name . '" berhasil dibuat.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        if (!$user->isBorrower()) {
            abort(403, 'Hanya akun Mahasiswa dan Dosen yang dapat dikelola pada menu ini.');
        }

        $role = $request->input('role', $user->role);

        $rules = [
            'role' => ['required', Rule::in([User::ROLE_MAHASISWA, User::ROLE_DOSEN])],
            'name' => ['required', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'department' => ['nullable', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['nullable', 'string', 'min:6'],
            'is_active' => ['nullable', 'boolean'],
            'confirmation_note' => ['required', 'string', 'max:300'],
        ];

        if ($role === User::ROLE_MAHASISWA) {
            $rules['nim'] = [
                'required', 'string', 'max:30',
                Rule::unique('users', 'nim')->ignore($user->id),
                Rule::unique('users', 'username')->ignore($user->id),
            ];
        } else {
            $rules['nidn_nip'] = [
                'required', 'string', 'max:30',
                Rule::unique('users', 'nidn_nip')->ignore($user->id),
                Rule::unique('users', 'username')->ignore($user->id),
            ];
        }

        $data = $request->validate($rules);

        $identity = $role === User::ROLE_MAHASISWA ? trim($data['nim']) : trim($data['nidn_nip']);

        $payload = [
            'name' => trim($data['name']),
            'username' => $identity,
            'email' => $data['email'] ?? null,
            'nim' => $role === User::ROLE_MAHASISWA ? $identity : null,
            'nidn_nip' => $role === User::ROLE_DOSEN ? $identity : null,
            'role' => $role,
            'department' => $data['department'] ?? null,
            'phone' => $data['phone'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ];

        if (!empty($data['password'])) {
            $payload['password'] = Hash::make($data['password']);
        }

        $user->update($payload);

        ActivityLog::record(
            Auth::id(),
            'Ubah Akun ' . $user->roleLabel() . ' (' . $user->name . ')',
            'user',
            $user->id,
            $data['confirmation_note']
        );

        return redirect()->route('admin.users.index')
            ->with('success', 'Data akun "' . $user->name . '" berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if (!$user->isBorrower()) {
            abort(403);
        }

        $data = $request->validate([
            'confirmation_note' => ['required', 'string', 'max:300'],
        ]);

        $label = $user->roleLabel() . ' ' . $user->name . ' (' . $user->identityValue() . ')';
        $userId = $user->id;
        $user->delete();

        ActivityLog::record(
            Auth::id(),
            'Hapus Akun ' . $label,
            'user',
            $userId,
            $data['confirmation_note']
        );

        return redirect()->route('admin.users.index')
            ->with('success', 'Akun ' . $label . ' berhasil dihapus.');
    }
}
