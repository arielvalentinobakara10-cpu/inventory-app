@extends('layouts.app')

@section('content')
<div class="space-y-5 min-w-0">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-xl font-bold text-slate-900">Modul 7: Data Supplier</h1>
        <button type="button" onclick="openModal('addSupplierModal')"
                class="px-4 py-2 text-xs font-semibold bg-[#23538a] text-white rounded hover:bg-[#1c4370]">
            + Tambah Supplier
        </button>
    </div>

    <div class="bg-white border border-slate-200 rounded-md p-5 min-w-0">
        <form method="GET" action="{{ route('suppliers.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 mb-4">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari kode, nama, telepon, email..."
                   class="border border-slate-300 rounded px-3 py-2 text-xs focus:outline-none focus:border-[#23538a]">

            <select name="status" class="border border-slate-300 rounded px-3 py-2 text-xs focus:outline-none focus:border-[#23538a]">
                <option value="">Semua Status</option>
                <option value="Aktif" @selected(request('status') === 'Aktif')>Aktif</option>
                <option value="Nonaktif" @selected(request('status') === 'Nonaktif')>Nonaktif</option>
            </select>

            <div class="flex items-center gap-2 sm:col-span-2">
                <button type="submit" class="px-4 py-2 text-xs font-medium bg-[#23538a] text-white rounded hover:bg-[#1c4370]">
                    Filter
                </button>
                <a href="{{ route('suppliers.index') }}" class="px-4 py-2 text-xs border border-slate-300 text-slate-700 rounded hover:bg-slate-50">
                    Reset
                </a>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left border-collapse">
                <thead>
                    <tr class="bg-[#f1f5f9] text-slate-700 border-b border-slate-200">
                        <th class="py-2.5 px-3 font-semibold">No</th>
                        <th class="py-2.5 px-3 font-semibold">Kode</th>
                        <th class="py-2.5 px-3 font-semibold">Nama Supplier</th>
                        <th class="py-2.5 px-3 font-semibold">Telepon</th>
                        <th class="py-2.5 px-3 font-semibold">Email</th>
                        <th class="py-2.5 px-3 font-semibold">Alamat</th>
                        <th class="py-2.5 px-3 font-semibold">Status</th>
                        <th class="py-2.5 px-3 font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($suppliers as $index => $sup)
                        <tr>
                            <td class="py-2.5 px-3">{{ $index + 1 }}</td>
                            <td class="py-2.5 px-3 font-medium">{{ $sup->code }}</td>
                            <td class="py-2.5 px-3 text-slate-900 font-medium">{{ $sup->name }}</td>
                            <td class="py-2.5 px-3">{{ $sup->phone ?? '-' }}</td>
                            <td class="py-2.5 px-3">{{ $sup->email ?? '-' }}</td>
                            <td class="py-2.5 px-3">{{ $sup->address ?? '-' }}</td>
                            <td class="py-2.5 px-3">
                                <span class="px-2 py-0.5 rounded text-[11px] font-medium {{ ($sup->status ?? 'Aktif') === 'Aktif' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' }}">
                                    {{ $sup->status ?? 'Aktif' }}
                                </span>
                            </td>
                            <td class="py-2.5 px-3 space-x-2 whitespace-nowrap">
                                <button type="button"
                                        data-id="{{ $sup->id }}"
                                        data-code="{{ $sup->code }}"
                                        data-name="{{ $sup->name }}"
                                        data-phone="{{ $sup->phone }}"
                                        data-email="{{ $sup->email }}"
                                        data-address="{{ $sup->address }}"
                                        data-status="{{ $sup->status ?? 'Aktif' }}"
                                        onclick="openEditSupplierModal(this)"
                                        class="text-[#23538a] hover:underline font-medium">
                                    Edit
                                </button>
                                <button type="button"
                                        data-id="{{ $sup->id }}"
                                        data-name="{{ $sup->name }}"
                                        onclick="openDeleteSupplierModal(this)"
                                        class="text-rose-600 hover:underline font-medium">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-4 px-3 text-center text-slate-500">Belum ada data supplier.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Tambah Supplier --}}
<div id="addSupplierModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4">
    <div class="bg-white rounded-md shadow-lg border border-slate-200 w-full max-w-md p-6">
        <h3 class="text-base font-bold text-slate-900 mb-4">Tambah Supplier</h3>
        <form method="POST" action="{{ route('suppliers.store') }}" class="space-y-3 text-xs">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-slate-600 mb-1">Kode Supplier</label>
                    <input type="text" name="code" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-slate-600 mb-1">Status</label>
                    <select name="status" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
                        <option value="Aktif">Aktif</option>
                        <option value="Nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-slate-600 mb-1">Nama Supplier</label>
                <input type="text" name="name" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-slate-600 mb-1">Telepon</label>
                    <input type="text" name="phone" class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-slate-600 mb-1">Email</label>
                    <input type="email" name="email" class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-slate-600 mb-1">Alamat</label>
                <input type="text" name="address" class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
            </div>
            <div class="pt-3 flex justify-end gap-2">
                <button type="button" onclick="closeModal('addSupplierModal')" class="px-4 py-2 border border-slate-300 rounded text-slate-700">Batal</button>
                <button type="submit" class="px-4 py-2 bg-[#23538a] text-white rounded font-medium">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit Supplier --}}
<div id="editSupplierModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4">
    <div class="bg-white rounded-md shadow-lg border border-slate-200 w-full max-w-md p-6">
        <h3 class="text-base font-bold text-slate-900 mb-4">Edit Supplier</h3>
        <form id="editSupplierForm" method="POST" action="" class="space-y-3 text-xs">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-slate-600 mb-1">Kode Supplier</label>
                    <input type="text" id="edit_sup_code" name="code" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-slate-600 mb-1">Status</label>
                    <select id="edit_sup_status" name="status" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
                        <option value="Aktif">Aktif</option>
                        <option value="Nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-slate-600 mb-1">Nama Supplier</label>
                <input type="text" id="edit_sup_name" name="name" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-slate-600 mb-1">Telepon</label>
                    <input type="text" id="edit_sup_phone" name="phone" class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-slate-600 mb-1">Email</label>
                    <input type="email" id="edit_sup_email" name="email" class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-slate-600 mb-1">Alamat</label>
                <input type="text" id="edit_sup_address" name="address" class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
            </div>
            <div class="pt-3 flex justify-end gap-2">
                <button type="button" onclick="closeModal('editSupplierModal')" class="px-4 py-2 border border-slate-300 rounded text-slate-700">Batal</button>
                <button type="submit" class="px-4 py-2 bg-[#23538a] text-white rounded font-medium">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Hapus Supplier --}}
<div id="deleteSupplierModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4">
    <div class="bg-white rounded-md shadow-lg border border-slate-200 w-full max-w-md p-6">
        <h3 class="text-base font-bold text-slate-900">Konfirmasi Hapus Supplier</h3>
        <p class="mt-2 text-sm text-slate-600">
            Hapus supplier <span id="deleteSupplierName" class="font-semibold text-slate-900"></span>?
        </p>
        <form id="deleteSupplierForm" method="POST" action="" class="mt-6 flex justify-end gap-3">
            @csrf
            @method('DELETE')
            <button type="button" onclick="closeModal('deleteSupplierModal')" class="px-4 py-2 text-sm border border-slate-300 rounded text-slate-700">Batal</button>
            <button type="submit" class="px-4 py-2 text-sm bg-rose-600 text-white rounded font-medium hover:bg-rose-700">Ya, Hapus</button>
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
    function openEditSupplierModal(btn) {
        document.getElementById('editSupplierForm').action = `/suppliers/${btn.dataset.id}`;
        document.getElementById('edit_sup_code').value = btn.dataset.code || '';
        document.getElementById('edit_sup_name').value = btn.dataset.name || '';
        document.getElementById('edit_sup_phone').value = btn.dataset.phone || '';
        document.getElementById('edit_sup_email').value = btn.dataset.email || '';
        document.getElementById('edit_sup_address').value = btn.dataset.address || '';
        document.getElementById('edit_sup_status').value = btn.dataset.status || 'Aktif';
        openModal('editSupplierModal');
    }
    function openDeleteSupplierModal(btn) {
        document.getElementById('deleteSupplierForm').action = `/suppliers/${btn.dataset.id}`;
        document.getElementById('deleteSupplierName').textContent = btn.dataset.name || '';
        openModal('deleteSupplierModal');
    }
</script>
@endsection