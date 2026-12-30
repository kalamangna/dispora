<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::query()
            ->orderByRaw('CASE WHEN role = ? THEN 0 ELSE 1 END', [User::ROLE_SUPER_ADMIN])
            ->orderBy('name')
            ->get();

        return view('admin.users.index', [
            'users' => $users,
        ]);
    }

    public function create(): View
    {
        return view('admin.users.form', [
            'account' => new User(['role' => User::ROLE_ADMIN]),
            'roles' => User::ROLES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateUser($request);

        $account = User::create([
            'name' => $data['name'],
            'username' => $data['username'],
            'role' => $data['role'],
            'password' => $data['password'],
        ]);

        $label = "{$account->name} ({$account->username})";
        AuditLog::record(
            AuditLog::MODULE_USERS,
            AuditLog::ACTION_CREATED,
            "Menambahkan akun {$label} sebagai {$account->roleLabel()}.",
            $account,
            $label,
        );

        return redirect()->route('admin.users.index')
            ->with('success', 'Akun admin berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.form', [
            'account' => $user,
            'roles' => User::ROLES,
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $this->validateUser($request, $user);

        if ($user->isSuperAdmin() && $data['role'] !== User::ROLE_SUPER_ADMIN && $this->isLastSuperAdmin($user)) {
            return back()
                ->withErrors(['role' => 'Tidak dapat menurunkan peran Super Admin terakhir.'])
                ->withInput();
        }

        $payload = [
            'name' => $data['name'],
            'username' => $data['username'],
            'role' => $data['role'],
        ];

        if (! empty($data['password'])) {
            $payload['password'] = $data['password'];
        }

        $user->update($payload);

        $label = "{$user->name} ({$user->username})";
        AuditLog::record(
            AuditLog::MODULE_USERS,
            AuditLog::ACTION_UPDATED,
            "Mengubah akun {$label} ({$user->roleLabel()}).",
            $user,
            $label,
        );

        return redirect()->route('admin.users.index')
            ->with('success', 'Akun admin berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($request->user()?->id === $user->id) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        if ($user->isSuperAdmin() && $this->isLastSuperAdmin($user)) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Tidak dapat menghapus Super Admin terakhir.');
        }

        $label = "{$user->name} ({$user->username})";
        $user->delete();

        AuditLog::record(
            AuditLog::MODULE_USERS,
            AuditLog::ACTION_DELETED,
            "Menghapus akun {$label}.",
            $user,
            $label,
        );

        return redirect()->route('admin.users.index')
            ->with('success', 'Akun admin berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    protected function validateUser(Request $request, ?User $user = null): array
    {
        $passwordRules = $user === null
            ? ['required', 'string', 'min:8', 'confirmed']
            : ['nullable', 'string', 'min:8', 'confirmed'];

        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => [
                'required',
                'string',
                'max:64',
                'regex:/^[a-zA-Z0-9._-]+$/',
                Rule::unique('users', 'username')->ignore($user?->id),
            ],
            'role' => ['required', 'string', Rule::in(array_keys(User::ROLES))],
            'password' => $passwordRules,
        ], [
            'name.required' => 'Nama wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.regex' => 'Username hanya boleh huruf, angka, titik, garis bawah, atau tanda hubung.',
            'username.unique' => 'Username sudah digunakan.',
            'role.in' => 'Peran tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);
    }

    protected function isLastSuperAdmin(User $user): bool
    {
        return User::query()
            ->where('role', User::ROLE_SUPER_ADMIN)
            ->where('id', '!=', $user->id)
            ->doesntExist();
    }
}
