@extends('layouts.app')

@section('content')
<div class="space-y-5 min-w-0">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-xl font-bold text-slate-900">Modul 4: Master Data Barang</h1>
        <button type="button" onclick="openModal('addItemModal')"
                class="px-4 py-2 text-xs font-semibold bg-[#23538a] text-white rounded hover:bg-[#1c4370]">
            + Tambah Barang
        </button>
    </div>

    <div class="bg-white border border-slate-200 rounded-md p-5 min-w-0">
        <form method="GET" action="{{ route('items.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 mb-4">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari kode atau nama barang..."
                   class="border border-slate-300 rounded px-3 py-2 text-xs focus:outline-none focus:border-[#23538a]">

            <select name="category_id" class="border border-slate-300 rounded px-3 py-2 text-xs focus:outline-none focus:border-[#23538a]">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected((string) request('category_id') === (string) $cat->id)>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>

            <select name="unit_id" class="border border-slate-300 rounded px-3 py-2 text-xs focus:outline-none focus:border-[#23538a]">
                <option value="">Semua Satuan</option>
                @foreach($units as $unit)
                    <option value="{{ $unit->id }}" @selected((string) request('unit_id') === (string) $unit->id)>
                        {{ $unit->name }}
                    </option>
                @endforeach
            </select>

            <div class="flex items-center gap-2">
                <button type="submit" class="px-4 py-2 text-xs font-medium bg-[#23538a] text-white rounded hover:bg-[#1c4370]">
                    Filter
                </button>
                <a href="{{ route('items.index') }}" class="px-4 py-2 text-xs border border-slate-300 text-slate-700 rounded hover:bg-slate-50">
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
                        <th class="py-2.5 px-3 font-semibold">Nama Barang</th>
                        <th class="py-2.5 px-3 font-semibold">Kategori</th>
                        <th class="py-2.5 px-3 font-semibold">Satuan</th>
                        <th class="py-2.5 px-3 font-semibold">Stok</th>
                        <th class="py-2.5 px-3 font-semibold">Stok Min</th>
                        <th class="py-2.5 px-3 font-semibold">Status</th>
                        <th class="py-2.5 px-3 font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($items as $index => $item)
                        <tr>
                            <td class="py-2.5 px-3">{{ $index + 1 }}</td>
                            <td class="py-2.5 px-3 font-medium">{{ $item->code }}</td>
                            <td class="py-2.5 px-3 text-slate-900 font-medium">{{ $item->name }}</td>
                            <td class="py-2.5 px-3">{{ $item->category?->name ?? '-' }}</td>
                            <td class="py-2.5 px-3">{{ $item->unit?->name ?? '-' }}</td>
                            <td class="py-2.5 px-3">{{ $item->stock ?? 0 }}</td>
                            <td class="py-2.5 px-3">{{ $item->min_stock ?? 0 }}</td>
                            <td class="py-2.5 px-3">
                                <span class="px-2 py-0.5 rounded text-[11px] font-medium {{ ($item->status ?? 'Aktif') === 'Aktif' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' }}">
                                    {{ $item->status ?? 'Aktif' }}
                                </span>
                            </td>
                            <td class="py-2.5 px-3 space-x-2 whitespace-nowrap">
                                <button type="button"
                                        data-id="{{ $item->id }}"
                                        data-code="{{ $item->code }}"
                                        data-name="{{ $item->name }}"
                                        data-category-id="{{ $item->category_id }}"
                                        data-unit-id="{{ $item->unit_id }}"
                                        data-min-stock="{{ $item->min_stock ?? 0 }}"
                                        data-status="{{ $item->status ?? 'Aktif' }}"
                                        onclick="openEditItemModal(this)"
                                        class="text-[#23538a] hover:underline font-medium">
                                    Edit
                                </button>
                                <button type="button"
                                        data-id="{{ $item->id }}"
                                        data-name="{{ $item->name }}"
                                        onclick="openDeleteItemModal(this)"
                                        class="text-rose-600 hover:underline font-medium">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-4 px-3 text-center text-slate-500">
                                Belum ada data barang.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Tambah Barang --}}
<div id="addItemModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4">
    <div class="bg-white rounded-md shadow-lg border border-slate-200 w-full max-w-md p-6">
        <h3 class="text-base font-bold text-slate-900 mb-4">Tambah Barang</h3>
        <form method="POST" action="{{ route('items.store') }}" class="space-y-3 text-xs">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-slate-600 mb-1">Kode Barang</label>
                    <input type="text" name="code" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-slate-600 mb-1">Stok Minimum</label>
                    <input type="number" name="min_stock" min="0" value="0" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-slate-600 mb-1">Nama Barang</label>
                <input type="text" name="name" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-slate-600 mb-1">Kategori</label>
                    <select name="category_id" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-slate-600 mb-1">Satuan</label>
                    <select name="unit_id" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
                        @foreach($units as $unit)
                            <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-slate-600 mb-1">Stok Awal</label>
                    <input type="number" name="stock" min="0" value="0" class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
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
                <button type="button" onclick="closeModal('addItemModal')" class="px-4 py-2 border border-slate-300 rounded text-slate-700">Batal</button>
                <button type="submit" class="px-4 py-2 bg-[#23538a] text-white rounded font-medium">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit Barang --}}
<div id="editItemModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4">
    <div class="bg-white rounded-md shadow-lg border border-slate-200 w-full max-w-md p-6">
        <h3 class="text-base font-bold text-slate-900 mb-4">Edit Barang</h3>
        <form id="editItemForm" method="POST" action="" class="space-y-3 text-xs">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-slate-600 mb-1">Kode Barang</label>
                    <input type="text" id="edit_item_code" name="code" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-slate-600 mb-1">Stok Minimum</label>
                    <input type="number" id="edit_item_min_stock" name="min_stock" min="0" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-slate-600 mb-1">Nama Barang</label>
                <input type="text" id="edit_item_name" name="name" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-slate-600 mb-1">Kategori</label>
                    <select id="edit_item_category_id" name="category_id" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-slate-600 mb-1">Satuan</label>
                    <select id="edit_item_unit_id" name="unit_id" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
                        @foreach($units as $unit)
                            <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-slate-600 mb-1">Status</label>
                <select id="edit_item_status" name="status" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
                    <option value="Aktif">Aktif</option>
                    <option value="Nonaktif">Nonaktif</option>
                </select>
            </div>
            <div class="pt-3 flex justify-end gap-2">
                <button type="button" onclick="closeModal('editItemModal')" class="px-4 py-2 border border-slate-300 rounded text-slate-700">Batal</button>
                <button type="submit" class="px-4 py-2 bg-[#23538a] text-white rounded font-medium">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Hapus Barang --}}
<div id="deleteItemModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4">
    <div class="bg-white rounded-md shadow-lg border border-slate-200 w-full max-w-md p-6">
        <h3 class="text-base font-bold text-slate-900">Konfirmasi Hapus Barang</h3>
        <p class="mt-2 text-sm text-slate-600">
            Hapus barang <span id="deleteItemName" class="font-semibold text-slate-900"></span>?
        </p>
        <form id="deleteItemForm" method="POST" action="" class="mt-6 flex justify-end gap-3">
            @csrf
            @method('DELETE')
            <button type="button" onclick="closeModal('deleteItemModal')" class="px-4 py-2 text-sm border border-slate-300 rounded text-slate-700">Batal</button>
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
    function openEditItemModal(btn) {
        document.getElementById('editItemForm').action = `/items/${btn.dataset.id}`;
        document.getElementById('edit_item_code').value = btn.dataset.code || '';
        document.getElementById('edit_item_name').value = btn.dataset.name || '';
        document.getElementById('edit_item_category_id').value = btn.dataset.categoryId || '';
        document.getElementById('edit_item_unit_id').value = btn.dataset.unitId || '';
        document.getElementById('edit_item_min_stock').value = btn.dataset.minStock || 0;
        document.getElementById('edit_item_status').value = btn.dataset.status || 'Aktif';
        openModal('editItemModal');
    }
    function openDeleteItemModal(btn) {
        document.getElementById('deleteItemForm').action = `/items/${btn.dataset.id}`;
        document.getElementById('deleteItemName').textContent = btn.dataset.name || '';
        openModal('deleteItemModal');
    }
</script>
@endsection