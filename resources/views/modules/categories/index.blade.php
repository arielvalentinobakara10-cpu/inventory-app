@extends('layouts.app')

@section('content')
<div class="space-y-5 min-w-0">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-xl font-bold text-slate-900">Modul 5: Kategori Barang</h1>
        <button type="button" onclick="openModal('addCategoryModal')"
                class="px-4 py-2 text-xs font-semibold bg-[#23538a] text-white rounded hover:bg-[#1c4370]">
            + Tambah Kategori
        </button>
    </div>

    <div class="bg-white border border-slate-200 rounded-md p-5 min-w-0">
        <form method="GET" action="{{ route('categories.index') }}" class="flex flex-wrap gap-2 mb-4">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari kode atau nama kategori..."
                   class="border border-slate-300 rounded px-3 py-2 text-xs w-64 focus:outline-none focus:border-[#23538a]">
            <button type="submit" class="px-4 py-2 text-xs font-medium bg-[#23538a] text-white rounded hover:bg-[#1c4370]">Cari</button>
            <a href="{{ route('categories.index') }}" class="px-4 py-2 text-xs border border-slate-300 text-slate-700 rounded hover:bg-slate-50">Reset</a>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left border-collapse">
                <thead>
                    <tr class="bg-[#f1f5f9] text-slate-700 border-b border-slate-200">
                        <th class="py-2.5 px-3 font-semibold">No</th>
                        <th class="py-2.5 px-3 font-semibold">Kode</th>
                        <th class="py-2.5 px-3 font-semibold">Nama Kategori</th>
                        <th class="py-2.5 px-3 font-semibold">Keterangan</th>
                        <th class="py-2.5 px-3 font-semibold">Jumlah Barang</th>
                        <th class="py-2.5 px-3 font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($categories as $index => $cat)
                        <tr>
                            <td class="py-2.5 px-3">{{ $index + 1 }}</td>
                            <td class="py-2.5 px-3 font-medium">{{ $cat->code }}</td>
                            <td class="py-2.5 px-3 text-slate-900 font-medium">{{ $cat->name }}</td>
                            <td class="py-2.5 px-3">{{ $cat->description ?? '-' }}</td>
                            <td class="py-2.5 px-3">{{ $cat->items_count }}</td>
                            <td class="py-2.5 px-3 space-x-2 whitespace-nowrap">
                                <button type="button"
                                        data-id="{{ $cat->id }}"
                                        data-code="{{ $cat->code }}"
                                        data-name="{{ $cat->name }}"
                                        data-description="{{ $cat->description }}"
                                        onclick="openEditCategoryModal(this)"
                                        class="text-[#23538a] hover:underline font-medium">
                                    Edit
                                </button>
                                <button type="button"
                                        data-id="{{ $cat->id }}"
                                        data-name="{{ $cat->name }}"
                                        onclick="openDeleteCategoryModal(this)"
                                        class="text-rose-600 hover:underline font-medium">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-4 px-3 text-center text-slate-500">Belum ada data kategori.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="addCategoryModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4">
    <div class="bg-white rounded-md shadow-lg border border-slate-200 w-full max-w-md p-6">
        <h3 class="text-base font-bold text-slate-900 mb-4">Tambah Kategori</h3>
        <form method="POST" action="{{ route('categories.store') }}" class="space-y-3 text-xs">
            @csrf
            <div>
                <label class="block text-slate-600 mb-1">Kode Kategori</label>
                <input type="text" name="code" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-slate-600 mb-1">Nama Kategori</label>
                <input type="text" name="name" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-slate-600 mb-1">Keterangan</label>
                <input type="text" name="description" class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
            </div>
            <div class="pt-3 flex justify-end gap-2">
                <button type="button" onclick="closeModal('addCategoryModal')" class="px-4 py-2 border border-slate-300 rounded text-slate-700">Batal</button>
                <button type="submit" class="px-4 py-2 bg-[#23538a] text-white rounded font-medium">Simpan</button>
            </div>
        </form>
    </div>
</div>

<div id="editCategoryModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4">
    <div class="bg-white rounded-md shadow-lg border border-slate-200 w-full max-w-md p-6">
        <h3 class="text-base font-bold text-slate-900 mb-4">Edit Kategori</h3>
        <form id="editCategoryForm" method="POST" action="" class="space-y-3 text-xs">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-slate-600 mb-1">Kode Kategori</label>
                <input type="text" id="edit_cat_code" name="code" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-slate-600 mb-1">Nama Kategori</label>
                <input type="text" id="edit_cat_name" name="name" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-slate-600 mb-1">Keterangan</label>
                <input type="text" id="edit_cat_description" name="description" class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
            </div>
            <div class="pt-3 flex justify-end gap-2">
                <button type="button" onclick="closeModal('editCategoryModal')" class="px-4 py-2 border border-slate-300 rounded text-slate-700">Batal</button>
                <button type="submit" class="px-4 py-2 bg-[#23538a] text-white rounded font-medium">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<div id="deleteCategoryModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4">
    <div class="bg-white rounded-md shadow-lg border border-slate-200 w-full max-w-md p-6">
        <h3 class="text-base font-bold text-slate-900">Konfirmasi Hapus Kategori</h3>
        <p class="mt-2 text-sm text-slate-600">
            Hapus kategori <span id="deleteCategoryName" class="font-semibold text-slate-900"></span>?
        </p>
        <form id="deleteCategoryForm" method="POST" action="" class="mt-6 flex justify-end gap-3">
            @csrf
            @method('DELETE')
            <button type="button" onclick="closeModal('deleteCategoryModal')" class="px-4 py-2 text-sm border border-slate-300 rounded text-slate-700">Batal</button>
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
    function openEditCategoryModal(btn) {
        document.getElementById('editCategoryForm').action = `/categories/${btn.dataset.id}`;
        document.getElementById('edit_cat_code').value = btn.dataset.code || '';
        document.getElementById('edit_cat_name').value = btn.dataset.name || '';
        document.getElementById('edit_cat_description').value = btn.dataset.description || '';
        openModal('editCategoryModal');
    }
    function openDeleteCategoryModal(btn) {
        document.getElementById('deleteCategoryForm').action = `/categories/${btn.dataset.id}`;
        document.getElementById('deleteCategoryName').textContent = btn.dataset.name || '';
        openModal('deleteCategoryModal');
    }
</script>
@endsection