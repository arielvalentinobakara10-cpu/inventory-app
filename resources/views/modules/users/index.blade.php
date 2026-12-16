@extends('layouts.app')

@section('content')
<div class="space-y-5 min-w-0">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-xl font-bold text-slate-900">Modul 3: Manajemen Pengguna</h1>
        <button type="button" onclick="openAddUserModal()"
                class="px-4 py-2 text-xs font-semibold bg-[#23538a] text-white rounded hover:bg-[#1c4370]">
            + Tambah Pengguna
        </button>
    </div>

    {{-- Filter & Pencarian Pengguna --}}
    <div class="bg-white border border-slate-200 rounded-md p-5 min-w-0">
        <form method="GET" action="{{ route('users.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 mb-4">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari nama, username, atau email..."
                   class="border border-slate-300 rounded px-3 py-2 text-xs focus:outline-none focus:border-[#23538a]">

            <select name="role_id" class="border border-slate-300 rounded px-3 py-2 text-xs focus:outline-none focus:border-[#23538a]">
                <option value="">Semua Role</option>
                @foreach($roles as $role)
                    <option value="{{ $role->id }}" @selected((string) request('role_id') === (string) $role->id)>
                        {{ $role->name }}
                    </option>
                @endforeach
            </select>

            <select name="status" class="border border-slate-300 rounded px-3 py-2 text-xs focus:outline-none focus:border-[#23538a]">
                <option value="">Semua Status</option>
                <option value="Aktif" @selected(request('status') === 'Aktif')>Aktif</option>
                <option value="Nonaktif" @selected(request('status') === 'Nonaktif')>Nonaktif</option>
            </select>

            <div class="flex items-center gap-2">
                <button type="submit" class="px-4 py-2 text-xs font-medium bg-[#23538a] text-white rounded hover:bg-[#1c4370]">
                    Filter
                </button>
                <a href="{{ route('users.index') }}" class="px-4 py-2 text-xs border border-slate-300 text-slate-700 rounded hover:bg-slate-50">
                    Reset
                </a>
            </div>
        </form>

        {{-- Tabel Daftar Pengguna --}}
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left border-collapse">
                <thead>
                    <tr class="bg-[#f1f5f9] text-slate-700 border-b border-slate-200">
                        <th class="py-2.5 px-3 font-semibold">No</th>
                        <th class="py-2.5 px-3 font-semibold">Nama Lengkap</th>
                        <th class="py-2.5 px-3 font-semibold">Username</th>
                        <th class="py-2.5 px-3 font-semibold">Email</th>
                        <th class="py-2.5 px-3 font-semibold">Role</th>
                        <th class="py-2.5 px-3 font-semibold">Status</th>
                        <th class="py-2.5 px-3 font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($users as $index => $u)
                        <tr>
                            <td class="py-2.5 px-3">{{ $index + 1 }}</td>
                            <td class="py-2.5 px-3 font-medium text-slate-900">{{ $u->name }}</td>
                            <td class="py-2.5 px-3">{{ $u->username }}</td>
                            <td class="py-2.5 px-3">{{ $u->email }}</td>
                            <td class="py-2.5 px-3">{{ $u->role?->name ?? '-' }}</td>
                            <td class="py-2.5 px-3">
                                <span class="px-2 py-0.5 rounded text-[11px] font-medium {{ $u->status === 'Aktif' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' }}">
                                    {{ $u->status }}
                                </span>
                            </td>
                            <td class="py-2.5 px-3 space-x-2 whitespace-nowrap">
                                <button type="button"
                                        data-id="{{ $u->id }}"
                                        data-name="{{ $u->name }}"
                                        data-username="{{ $u->username }}"
                                        data-email="{{ $u->email }}"
                                        data-role-id="{{ $u->role_id }}"
                                        data-status="{{ $u->status }}"
                                        onclick="openEditUserModalFromBtn(this)"
                                        class="text-[#23538a] hover:underline font-medium">
                                    Edit
                                </button>
                                <button type="button"
                                        data-id="{{ $u->id }}"
                                        data-name="{{ $u->name }}"
                                        onclick="openDeleteUserModalFromBtn(this)"
                                        class="text-rose-600 hover:underline font-medium">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-4 px-3 text-center text-slate-500">
                                Tidak ada data pengguna yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pengaturan Hak Akses (Role & Permission Matrix) --}}
    <div class="bg-white border border-slate-200 rounded-md p-5 min-w-0">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Pengaturan Hak Akses per Role</h2>
                <p class="text-xs text-slate-500">Atur izin Lihat, Tambah, Ubah, dan Hapus untuk setiap modul.</p>
            </div>

            <form method="GET" action="{{ route('users.index') }}" class="flex items-center gap-2">
                <label class="text-xs text-slate-600">Pilih Role:</label>
                <select name="permission_role_id" onchange="this.form.submit()"
                        class="border border-slate-300 rounded px-3 py-1.5 text-xs focus:outline-none focus:border-[#23538a]">
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" @selected($selectedRole?->id === $role->id)>
                            {{ $role->name }}
                        </option>
                    @endforeach
                </select>
            </form>
        </div>

        @if($selectedRole)
            <form method="POST" action="{{ route('users.permissions.update') }}">
                @csrf
                <input type="hidden" name="role_id" value="{{ $selectedRole->id }}">

                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left border-collapse">
                        <thead>
                            <tr class="bg-[#f1f5f9] text-slate-700 border-b border-slate-200">
                                <th class="py-2.5 px-3 font-semibold">Modul</th>
                                <th class="py-2.5 px-3 font-semibold text-center">Lihat</th>
                                <th class="py-2.5 px-3 font-semibold text-center">Tambah</th>
                                <th class="py-2.5 px-3 font-semibold text-center">Ubah</th>
                                <th class="py-2.5 px-3 font-semibold text-center">Hapus</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($permissionMatrix as $perm)
                                <tr>
                                    <td class="py-2 px-3 font-medium text-slate-800">{{ $perm->module_label }}</td>
                                    <td class="py-2 px-3 text-center">
                                        <input type="checkbox" name="permissions[{{ $perm->module_key }}][view]" value="1"
                                               @checked($perm->can_view) class="rounded border-slate-300">
                                    </td>
                                    <td class="py-2 px-3 text-center">
                                        <input type="checkbox" name="permissions[{{ $perm->module_key }}][create]" value="1"
                                               @checked($perm->can_create) class="rounded border-slate-300">
                                    </td>
                                    <td class="py-2 px-3 text-center">
                                        <input type="checkbox" name="permissions[{{ $perm->module_key }}][update]" value="1"
                                               @checked($perm->can_update) class="rounded border-slate-300">
                                    </td>
                                    <td class="py-2 px-3 text-center">
                                        <input type="checkbox" name="permissions[{{ $perm->module_key }}][delete]" value="1"
                                               @checked($perm->can_delete) class="rounded border-slate-300">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 flex justify-end">
                    <button type="submit"
                            class="px-5 py-2 text-xs font-semibold bg-[#23538a] text-white rounded hover:bg-[#1c4370]">
                        Simpan Hak Akses ({{ $selectedRole->name }})
                    </button>
                </div>
            </form>
        @endif
    </div>
</div>

{{-- Modal Tambah Pengguna --}}
<div id="addUserModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4">
    <div class="bg-white rounded-md shadow-lg border border-slate-200 w-full max-w-md p-6">
        <h3 class="text-base font-bold text-slate-900 mb-4">Tambah Pengguna Baru</h3>
        <form method="POST" action="{{ route('users.store') }}" class="space-y-3 text-xs">
            @csrf
            <div>
                <label class="block text-slate-600 mb-1">Nama Lengkap</label>
                <input type="text" name="name" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-slate-600 mb-1">Username</label>
                <input type="text" name="username" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-slate-600 mb-1">Email</label>
                <input type="email" name="email" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-slate-600 mb-1">Kata Sandi (min. 8 karakter)</label>
                <input type="password" name="password" required minlength="8" class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-slate-600 mb-1">Role</label>
                    <select name="role_id" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}">{{ $role->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-slate-600 mb-1">Status</label>
                    <select name="status" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
                        <option value="Aktif">Aktif</option>
                        <option value="Nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>
            <div class="pt-3 flex justify-end gap-2">
                <button type="button" onclick="closeModal('addUserModal')" class="px-4 py-2 border border-slate-300 rounded text-slate-700">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2 bg-[#23538a] text-white rounded font-medium">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit Pengguna --}}
<div id="editUserModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4">
    <div class="bg-white rounded-md shadow-lg border border-slate-200 w-full max-w-md p-6">
        <h3 class="text-base font-bold text-slate-900 mb-4">Edit Pengguna</h3>
        <form id="editUserForm" method="POST" action="" class="space-y-3 text-xs">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-slate-600 mb-1">Nama Lengkap</label>
                <input type="text" id="edit_name" name="name" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-slate-600 mb-1">Username</label>
                <input type="text" id="edit_username" name="username" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-slate-600 mb-1">Email</label>
                <input type="email" id="edit_email" name="email" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-slate-600 mb-1">Kata Sandi Baru (kosongkan jika tidak diubah)</label>
                <input type="password" name="password" minlength="8" class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-slate-600 mb-1">Role</label>
                    <select id="edit_role_id" name="role_id" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}">{{ $role->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-slate-600 mb-1">Status</label>
                    <select id="edit_status" name="status" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
                        <option value="Aktif">Aktif</option>
                        <option value="Nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>
            <div class="pt-3 flex justify-end gap-2">
                <button type="button" onclick="closeModal('editUserModal')" class="px-4 py-2 border border-slate-300 rounded text-slate-700">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2 bg-[#23538a] text-white rounded font-medium">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Dialog Konfirmasi Hapus Pengguna --}}
<div id="deleteUserModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4">
    <div class="bg-white rounded-md shadow-lg border border-slate-200 w-full max-w-md p-6">
        <h3 class="text-base font-bold text-slate-900">Konfirmasi Hapus Pengguna</h3>
        <p class="mt-2 text-sm text-slate-600">
            Apakah Anda yakin ingin menghapus pengguna <span id="deleteUserName" class="font-semibold text-slate-900"></span>?
        </p>
        <form id="deleteUserForm" method="POST" action="" class="mt-6 flex justify-end gap-3">
            @csrf
            @method('DELETE')
            <button type="button" onclick="closeModal('deleteUserModal')"
                    class="px-4 py-2 text-sm border border-slate-300 rounded text-slate-700 hover:bg-slate-50">
                Batal
            </button>
            <button type="submit"
                    class="px-4 py-2 text-sm bg-rose-600 text-white rounded font-medium hover:bg-rose-700">
                Ya, Hapus
            </button>
        </form>
    </div>
</div>

<script>
    function openModal(id) {
        const el = document.getElementById(id);
        el.classList.remove('hidden');
        el.classList.add('flex');
    }
    function closeModal(id) {
        const el = document.getElementById(id);
        el.classList.add('hidden');
        el.classList.remove('flex');
    }
    function openAddUserModal() {
        openModal('addUserModal');
    }
    function openEditUserModalFromBtn(btn) {
        document.getElementById('editUserForm').action = `/users/${btn.dataset.id}`;
        document.getElementById('edit_name').value = btn.dataset.name || '';
        document.getElementById('edit_username').value = btn.dataset.username || '';
        document.getElementById('edit_email').value = btn.dataset.email || '';
        document.getElementById('edit_role_id').value = btn.dataset.roleId || '';
        document.getElementById('edit_status').value = btn.dataset.status || 'Aktif';
        openModal('editUserModal');
    }
    function openDeleteUserModalFromBtn(btn) {
        document.getElementById('deleteUserForm').action = `/users/${btn.dataset.id}`;
        document.getElementById('deleteUserName').textContent = btn.dataset.name || '';
        openModal('deleteUserModal');
    }
</script>
@endsection