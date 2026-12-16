@extends('layouts.app')

@section('content')
<div class="space-y-5 min-w-0">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-xl font-bold text-slate-900">Modul 8: Data Lokasi/Gudang</h1>
        <button type="button" onclick="openModal('addLocationModal')"
                class="px-4 py-2 text-xs font-semibold bg-[#23538a] text-white rounded hover:bg-[#1c4370]">
            + Tambah Lokasi
        </button>
    </div>

    <div class="bg-white border border-slate-200 rounded-md p-5 min-w-0">
        <form method="GET" action="{{ route('locations.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 mb-4">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari kode atau nama lokasi/gudang..."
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
                <a href="{{ route('locations.index') }}" class="px-4 py-2 text-xs border border-slate-300 text-slate-700 rounded hover:bg-slate-50">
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
                        <th class="py-2.5 px-3 font-semibold">Nama Lokasi/Gudang</th>
                        <th class="py-2.5 px-3 font-semibold">Keterangan</th>
                        <th class="py-2.5 px-3 font-semibold">Status</th>
                        <th class="py-2.5 px-3 font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($locations as $index => $loc)
                        <tr>
                            <td class="py-2.5 px-3">{{ $index + 1 }}</td>
                            <td class="py-2.5 px-3 font-medium">{{ $loc->code }}</td>
                            <td class="py-2.5 px-3 text-slate-900 font-medium">{{ $loc->name }}</td>
                            <td class="py-2.5 px-3">{{ $loc->description ?? '-' }}</td>
                            <td class="py-2.5 px-3">
                                <span class="px-2 py-0.5 rounded text-[11px] font-medium {{ ($loc->status ?? 'Aktif') === 'Aktif' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' }}">
                                    {{ $loc->status ?? 'Aktif' }}
                                </span>
                            </td>
                            <td class="py-2.5 px-3 space-x-2 whitespace-nowrap">
                                <button type="button"
                                        data-id="{{ $loc->id }}"
                                        data-code="{{ $loc->code }}"
                                        data-name="{{ $loc->name }}"
                                        data-description="{{ $loc->description }}"
                                        data-status="{{ $loc->status ?? 'Aktif' }}"
                                        onclick="openEditLocationModal(this)"
                                        class="text-[#23538a] hover:underline font-medium">
                                    Edit
                                </button>
                                <button type="button"
                                        data-id="{{ $loc->id }}"
                                        data-name="{{ $loc->name }}"
                                        onclick="openDeleteLocationModal(this)"
                                        class="text-rose-600 hover:underline font-medium">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-4 px-3 text-center text-slate-500">Belum ada data lokasi/gudang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Tambah Lokasi --}}
<div id="addLocationModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4">
    <div class="bg-white rounded-md shadow-lg border border-slate-200 w-full max-w-md p-6">
        <h3 class="text-base font-bold text-slate-900 mb-4">Tambah Lokasi/Gudang</h3>
        <form method="POST" action="{{ route('locations.store') }}" class="space-y-3 text-xs">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-slate-600 mb-1">Kode Lokasi</label>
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
                <label class="block text-slate-600 mb-1">Nama Lokasi/Gudang</label>
                <input type="text" name="name" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-slate-600 mb-1">Keterangan</label>
                <input type="text" name="description" class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
            </div>
            <div class="pt-3 flex justify-end gap-2">
                <button type="button" onclick="closeModal('addLocationModal')" class="px-4 py-2 border border-slate-300 rounded text-slate-700">Batal</button>
                <button type="submit" class="px-4 py-2 bg-[#23538a] text-white rounded font-medium">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit Lokasi --}}
<div id="editLocationModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4">
    <div class="bg-white rounded-md shadow-lg border border-slate-200 w-full max-w-md p-6">
        <h3 class="text-base font-bold text-slate-900 mb-4">Edit Lokasi/Gudang</h3>
        <form id="editLocationForm" method="POST" action="" class="space-y-3 text-xs">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-slate-600 mb-1">Kode Lokasi</label>
                    <input type="text" id="edit_loc_code" name="code" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-slate-600 mb-1">Status</label>
                    <select id="edit_loc_status" name="status" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
                        <option value="Aktif">Aktif</option>
                        <option value="Nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-slate-600 mb-1">Nama Lokasi/Gudang</label>
                <input type="text" id="edit_loc_name" name="name" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-slate-600 mb-1">Keterangan</label>
                <input type="text" id="edit_loc_description" name="description" class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
            </div>
            <div class="pt-3 flex justify-end gap-2">
                <button type="button" onclick="closeModal('editLocationModal')" class="px-4 py-2 border border-slate-300 rounded text-slate-700">Batal</button>
                <button type="submit" class="px-4 py-2 bg-[#23538a] text-white rounded font-medium">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Hapus Lokasi --}}
<div id="deleteLocationModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4">
    <div class="bg-white rounded-md shadow-lg border border-slate-200 w-full max-w-md p-6">
        <h3 class="text-base font-bold text-slate-900">Konfirmasi Hapus Lokasi</h3>
        <p class="mt-2 text-sm text-slate-600">
            Hapus lokasi <span id="deleteLocationName" class="font-semibold text-slate-900"></span>?
        </p>
        <form id="deleteLocationForm" method="POST" action="" class="mt-6 flex justify-end gap-3">
            @csrf
            @method('DELETE')
            <button type="button" onclick="closeModal('deleteLocationModal')" class="px-4 py-2 text-sm border border-slate-300 rounded text-slate-700">Batal</button>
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
    function openEditLocationModal(btn) {
        document.getElementById('editLocationForm').action = `/locations/${btn.dataset.id}`;
        document.getElementById('edit_loc_code').value = btn.dataset.code || '';
        document.getElementById('edit_loc_name').value = btn.dataset.name || '';
        document.getElementById('edit_loc_description').value = btn.dataset.description || '';
        document.getElementById('edit_loc_status').value = btn.dataset.status || 'Aktif';
        openModal('editLocationModal');
    }
    function openDeleteLocationModal(btn) {
        document.getElementById('deleteLocationForm').action = `/locations/${btn.dataset.id}`;
        document.getElementById('deleteLocationName').textContent = btn.dataset.name || '';
        openModal('deleteLocationModal');
    }
</script>
@endsection