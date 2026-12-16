@extends('layouts.app')

@section('content')
<div class="space-y-5 min-w-0">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-xl font-bold text-slate-900">Modul 6: Satuan Barang</h1>
        <button type="button" onclick="openModal('addUnitModal')"
                class="px-4 py-2 text-xs font-semibold bg-[#23538a] text-white rounded hover:bg-[#1c4370]">
            + Tambah Satuan
        </button>
    </div>

    <div class="bg-white border border-slate-200 rounded-md p-5 min-w-0">
        <form method="GET" action="{{ route('units.index') }}" class="flex flex-wrap gap-2 mb-4">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari nama atau simbol satuan..."
                   class="border border-slate-300 rounded px-3 py-2 text-xs w-64 focus:outline-none focus:border-[#23538a]">
            <button type="submit" class="px-4 py-2 text-xs font-medium bg-[#23538a] text-white rounded hover:bg-[#1c4370]">Cari</button>
            <a href="{{ route('units.index') }}" class="px-4 py-2 text-xs border border-slate-300 text-slate-700 rounded hover:bg-slate-50">Reset</a>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left border-collapse">
                <thead>
                    <tr class="bg-[#f1f5f9] text-slate-700 border-b border-slate-200">
                        <th class="py-2.5 px-3 font-semibold">No</th>
                        <th class="py-2.5 px-3 font-semibold">Nama Satuan</th>
                        <th class="py-2.5 px-3 font-semibold">Simbol</th>
                        <th class="py-2.5 px-3 font-semibold">Keterangan</th>
                        <th class="py-2.5 px-3 font-semibold">Jumlah Barang</th>
                        <th class="py-2.5 px-3 font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($units as $index => $unit)
                        <tr>
                            <td class="py-2.5 px-3">{{ $index + 1 }}</td>
                            <td class="py-2.5 px-3 text-slate-900 font-medium">{{ $unit->name }}</td>
                            <td class="py-2.5 px-3">{{ $unit->symbol }}</td>
                            <td class="py-2.5 px-3">{{ $unit->description ?? '-' }}</td>
                            <td class="py-2.5 px-3">{{ $unit->items_count }}</td>
                            <td class="py-2.5 px-3 space-x-2 whitespace-nowrap">
                                <button type="button"
                                        data-id="{{ $unit->id }}"
                                        data-name="{{ $unit->name }}"
                                        data-symbol="{{ $unit->symbol }}"
                                        data-description="{{ $unit->description }}"
                                        onclick="openEditUnitModal(this)"
                                        class="text-[#23538a] hover:underline font-medium">
                                    Edit
                                </button>
                                <button type="button"
                                        data-id="{{ $unit->id }}"
                                        data-name="{{ $unit->name }}"
                                        onclick="openDeleteUnitModal(this)"
                                        class="text-rose-600 hover:underline font-medium">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-4 px-3 text-center text-slate-500">Belum ada data satuan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="addUnitModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4">
    <div class="bg-white rounded-md shadow-lg border border-slate-200 w-full max-w-md p-6">
        <h3 class="text-base font-bold text-slate-900 mb-4">Tambah Satuan</h3>
        <form method="POST" action="{{ route('units.store') }}" class="space-y-3 text-xs">
            @csrf
            <div>
                <label class="block text-slate-600 mb-1">Nama Satuan</label>
                <input type="text" name="name" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-slate-600 mb-1">Simbol</label>
                <input type="text" name="symbol" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-slate-600 mb-1">Keterangan</label>
                <input type="text" name="description" class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
            </div>
            <div class="pt-3 flex justify-end gap-2">
                <button type="button" onclick="closeModal('addUnitModal')" class="px-4 py-2 border border-slate-300 rounded text-slate-700">Batal</button>
                <button type="submit" class="px-4 py-2 bg-[#23538a] text-white rounded font-medium">Simpan</button>
            </div>
        </form>
    </div>
</div>

<div id="editUnitModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4">
    <div class="bg-white rounded-md shadow-lg border border-slate-200 w-full max-w-md p-6">
        <h3 class="text-base font-bold text-slate-900 mb-4">Edit Satuan</h3>
        <form id="editUnitForm" method="POST" action="" class="space-y-3 text-xs">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-slate-600 mb-1">Nama Satuan</label>
                <input type="text" id="edit_unit_name" name="name" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-slate-600 mb-1">Simbol</label>
                <input type="text" id="edit_unit_symbol" name="symbol" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-slate-600 mb-1">Keterangan</label>
                <input type="text" id="edit_unit_description" name="description" class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
            </div>
            <div class="pt-3 flex justify-end gap-2">
                <button type="button" onclick="closeModal('editUnitModal')" class="px-4 py-2 border border-slate-300 rounded text-slate-700">Batal</button>
                <button type="submit" class="px-4 py-2 bg-[#23538a] text-white rounded font-medium">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<div id="deleteUnitModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4">
    <div class="bg-white rounded-md shadow-lg border border-slate-200 w-full max-w-md p-6">
        <h3 class="text-base font-bold text-slate-900">Konfirmasi Hapus Satuan</h3>
        <p class="mt-2 text-sm text-slate-600">
            Hapus satuan <span id="deleteUnitName" class="font-semibold text-slate-900"></span>?
        </p>
        <form id="deleteUnitForm" method="POST" action="" class="mt-6 flex justify-end gap-3">
            @csrf
            @method('DELETE')
            <button type="button" onclick="closeModal('deleteUnitModal')" class="px-4 py-2 text-sm border border-slate-300 rounded text-slate-700">Batal</button>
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
    function openEditUnitModal(btn) {
        document.getElementById('editUnitForm').action = `/units/${btn.dataset.id}`;
        document.getElementById('edit_unit_name').value = btn.dataset.name || '';
        document.getElementById('edit_unit_symbol').value = btn.dataset.symbol || '';
        document.getElementById('edit_unit_description').value = btn.dataset.description || '';
        openModal('editUnitModal');
    }
    function openDeleteUnitModal(btn) {
        document.getElementById('deleteUnitForm').action = `/units/${btn.dataset.id}`;
        document.getElementById('deleteUnitName').textContent = btn.dataset.name || '';
        openModal('deleteUnitModal');
    }
</script>
@endsection