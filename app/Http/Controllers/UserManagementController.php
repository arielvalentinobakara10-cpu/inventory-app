<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    private array $defaultModules = [
        'dashboard'     => 'Dashboard',
        'users'         => 'Manajemen Pengguna',
        'items'         => 'Master Data Barang',
        'categories'    => 'Kategori Barang',
        'units'         => 'Satuan Barang',
        'suppliers'     => 'Data Supplier',
        'locations'     => 'Data Lokasi/Gudang',
        'stock_in'      => 'Barang Masuk',
        'stock_out'     => 'Barang Keluar',
        'stock'         => 'Manajemen Stok',
        'opname'        => 'Stock Opname',
        'reports'       => 'Laporan',
        'notifications' => 'Notifikasi',
        'settings'      => 'Pengaturan Sistem',
        'audit_logs'    => 'Audit Log',
    ];

    public function index(Request $request)
    {
        $query = User::with('role')->orderBy('id');

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role_id')) {
            $query->where('role_id', $request->input('role_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $users = $query->get();
        $roles = Role::with('permissions')->orderBy('id')->get();

        $selectedRoleId = $request->input('permission_role_id', $roles->firstWhere('slug', 'staf-gudang')?->id ?? $roles->first()?->id);
        $selectedRole = $roles->firstWhere('id', (int) $selectedRoleId);

        $permissionMatrix = collect($this->defaultModules)->map(function ($label, $key) use ($selectedRole) {
            $perm = $selectedRole?->permissions->firstWhere('module_key', $key);
            return (object) [
                'module_key'   => $key,
                'module_label' => $label,
                'can_view'     => (bool) ($perm?->can_view ?? false),
                'can_create'   => (bool) ($perm?->can_create ?? false),
                'can_update'   => (bool) ($perm?->can_update ?? false),
                'can_delete'   => (bool) ($perm?->can_delete ?? false),
            ];
        })->values();

        return view('modules.users.index', [
            'title'            => 'Modul 3 - Manajemen Pengguna',
            'breadcrumb'       => 'Beranda / Modul 3 - Manajemen Pengguna',
            'users'            => $users,
            'roles'            => $roles,
            'selectedRole'     => $selectedRole,
            'permissionMatrix' => $permissionMatrix,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:150'],
            'username' => ['required', 'string', 'max:100', 'unique:users,username'],
            'email'    => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role_id'  => ['required', 'exists:roles,id'],
            'status'   => ['required', Rule::in(['Aktif', 'Nonaktif'])],
        ], [
            'username.unique' => 'Username sudah digunakan pengguna lain.',
            'email.unique'    => 'Email sudah terdaftar.',
            'password.min'    => 'Kata sandi minimal 8 karakter.',
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'username' => $validated['username'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role_id'  => $validated['role_id'],
            'status'   => $validated['status'],
        ]);

        AuditLogger::record(
            'Manajemen Pengguna',
            'Tambah',
            "Menambahkan pengguna baru {$user->name} ({$user->username}).",
            null,
            $request,
            null,
            $user->only(['id', 'name', 'username', 'email', 'role_id', 'status'])
        );

        return redirect()->route('users.index')->with('success', "Pengguna {$user->name} berhasil ditambahkan.");
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:150'],
            'username' => ['required', 'string', 'max:100', Rule::unique('users', 'username')->ignore($user->id)],
            'email'    => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8'],
            'role_id'  => ['required', 'exists:roles,id'],
            'status'   => ['required', Rule::in(['Aktif', 'Nonaktif'])],
        ], [
            'username.unique' => 'Username sudah digunakan pengguna lain.',
            'email.unique'    => 'Email sudah terdaftar.',
            'password.min'    => 'Kata sandi minimal 8 karakter.',
        ]);

        $before = $user->only(['name', 'username', 'email', 'role_id', 'status']);

        $updateData = [
            'name'     => $validated['name'],
            'username' => $validated['username'],
            'email'    => $validated['email'],
            'role_id'  => $validated['role_id'],
            'status'   => $validated['status'],
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);

        AuditLogger::record(
            'Manajemen Pengguna',
            'Ubah',
            "Memperbarui data pengguna {$user->name} ({$user->username}).",
            null,
            $request,
            $before,
            $user->only(['name', 'username', 'email', 'role_id', 'status'])
        );

        return redirect()->route('users.index')->with('success', "Data pengguna {$user->name} berhasil diperbarui.");
    }

    public function destroy(Request $request, User $user)
    {
        if (auth()->id() === $user->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan login.');
        }

        if ($user->role?->slug === 'administrator') {
            $adminCount = User::whereHas('role', fn ($q) => $q->where('slug', 'administrator'))->count();
            if ($adminCount <= 1) {
                return back()->with('error', 'Administrator terakhir tidak dapat dihapus.');
            }
        }

        $snapshot = $user->only(['id', 'name', 'username', 'email', 'role_id', 'status']);
        $nama = $user->name;
        $user->delete();

        AuditLogger::record(
            'Manajemen Pengguna',
            'Hapus',
            "Menghapus pengguna {$nama} ({$snapshot['username']}).",
            null,
            $request,
            $snapshot,
            null
        );

        return redirect()->route('users.index')->with('success', "Pengguna {$nama} berhasil dihapus.");
    }

    public function updatePermissions(Request $request)
    {
        $request->validate([
            'role_id'     => ['required', 'exists:roles,id'],
            'permissions' => ['nullable', 'array'],
        ]);

        $role = Role::findOrFail($request->input('role_id'));
        $submitted = $request->input('permissions', []);
        $permissionIds = [];

        foreach ($this->defaultModules as $key => $label) {
            $flags = $submitted[$key] ?? [];
            $canView   = !empty($flags['view']);
            $canCreate = !empty($flags['create']);
            $canUpdate = !empty($flags['update']);
            $canDelete = !empty($flags['delete']);

            if ($canView || $canCreate || $canUpdate || $canDelete) {
                $exactPerm = Permission::firstOrCreate([
                    'module_key'   => $key,
                    'module_label' => $label,
                    'can_view'     => $canView,
                    'can_create'   => $canCreate,
                    'can_update'   => $canUpdate,
                    'can_delete'   => $canDelete,
                ]);

                $permissionIds[] = $exactPerm->id;
            }
        }

        $role->permissions()->sync($permissionIds);

        AuditLogger::record(
            'Pengaturan Hak Akses',
            'Ubah',
            "Memperbarui hak akses untuk role {$role->name}.",
            null,
            $request
        );

        return redirect()
            ->route('users.index', ['permission_role_id' => $role->id])
            ->with('success', "Hak akses untuk role {$role->name} berhasil disimpan.");
    }
}