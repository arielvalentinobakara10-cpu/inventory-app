@extends('layouts.app')

@section('content')
<div class="space-y-5 min-w-0">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-xl font-bold text-slate-900">Modul 11: Manajemen Stok</h1>
    </div>

    {{-- Ringkasan Kondisi Stok --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white border border-slate-200 rounded-md p-4">
            <div class="text-xs text-slate-500">Total Jenis Barang</div>
            <div class="text-2xl font-bold text-slate-900 mt-1">{{ $totalItems }}</div>
        </div>
        <div class="bg-white border border-slate-200 rounded-md p-4">
            <div class="text-xs text-slate-500">Stok Menipis (&le; Minimum)</div>
            <div class="text-2xl font-bold text-amber-600 mt-1">{{ $lowStockCount }}</div>
        </div>
        <div class="bg-white border border-slate-200 rounded-md p-4">
            <div class="text-xs text-slate-500">Stok Habis (0)</div>
            <div class="text-2xl font-bold text-rose-600 mt-1">{{ $outOfStockCount }}</div>
        </div>
    </div>

    {{-- Daftar Stok Barang & Penyesuaian --}}
    <div class="bg-white border border-slate-200 rounded-md p-5 min-w-0">
        <form method="GET" action="{{ route('stock.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 mb-4">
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

            <select name="stock_status" class="border border-slate-300 rounded px-3 py-2 text-xs focus:outline-none focus:border-[#23538a]">
                <option value="">Semua Status Stok</option>
                <option value="aman" @selected(request('stock_status') === 'aman')>Aman</option>
                <option value="menipis" @selected(request('stock_status') === 'menipis')>Menipis</option>
                <option value="habis" @selected(request('stock_status') === 'habis')>Habis</option>
            </select>

            <div class="flex items-center gap-2">
                <button type="submit" class="px-4 py-2 text-xs font-medium bg-[#23538a] text-white rounded hover:bg-[#1c4370]">
                    Filter
                </button>
                <a href="{{ route('stock.index') }}" class="px-4 py-2 text-xs border border-slate-300 text-slate-700 rounded hover:bg-slate-50">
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
                        <th class="py-2.5 px-3 font-semibold">Stok Saat Ini</th>
                        <th class="py-2.5 px-3 font-semibold">Stok Min</th>
                        <th class="py-2.5 px-3 font-semibold">Status Stok</th>
                        <th class="py-2.5 px-3 font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($items as $index => $item)
                        @php
                            $stock = (int) ($item->stock ?? 0);
                            $minStock = (int) ($item->min_stock ?? 0);
                            if ($stock <= 0) {
                                $badgeClass = 'bg-rose-100 text-rose-800';
                                $badgeText = 'Habis';
                            } elseif ($stock <= $minStock) {
                                $badgeClass = 'bg-amber-100 text-amber-800';
                                $badgeText = 'Menipis';
                            } else {
                                $badgeClass = 'bg-emerald-100 text-emerald-800';
                                $badgeText = 'Aman';
                            }
                        @endphp
                        <tr>
                            <td class="py-2.5 px-3">{{ $index + 1 }}</td>
                            <td class="py-2.5 px-3 font-medium">{{ $item->code }}</td>
                            <td class="py-2.5 px-3 font-medium text-slate-900">{{ $item->name }}</td>
                            <td class="py-2.5 px-3">{{ $item->category?->name ?? '-' }}</td>
                            <td class="py-2.5 px-3 font-bold text-slate-900">{{ $stock }} {{ $item->unit?->symbol ?? '' }}</td>
                            <td class="py-2.5 px-3">{{ $minStock }}</td>
                            <td class="py-2.5 px-3">
                                <span class="px-2 py-0.5 rounded text-[11px] font-medium {{ $badgeClass }}">
                                    {{ $badgeText }}
                                </span>
                            </td>
                            <td class="py-2.5 px-3 whitespace-nowrap">
                                <button type="button"
                                        data-id="{{ $item->id }}"
                                        data-name="{{ $item->name }}"
                                        data-stock="{{ $stock }}"
                                        onclick="openAdjustStockModal(this)"
                                        class="text-[#23538a] hover:underline font-medium">
                                    Sesuaikan Stok
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-4 px-3 text-center text-slate-500">Tidak ada data stok yang sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Mutasi Stok Terbaru --}}
    <div class="bg-white border border-slate-200 rounded-md p-5 min-w-0">
        <h2 class="text-sm font-bold text-slate-900 mb-3">Mutasi Stok Terbaru (Barang Masuk &amp; Keluar)</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left border-collapse">
                <thead>
                    <tr class="bg-[#f1f5f9] text-slate-700 border-b border-slate-200">
                        <th class="py-2 px-3 font-semibold">Tanggal</th>
                        <th class="py-2 px-3 font-semibold">Kode</th>
                        <th class="py-2 px-3 font-semibold">Jenis</th>
                        <th class="py-2 px-3 font-semibold">Barang</th>
                        <th class="py-2 px-3 font-semibold">Perubahan</th>
                        <th class="py-2 px-3 font-semibold">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentMutations as $mut)
                        <tr>
                            <td class="py-2 px-3">{{ $mut->date }}</td>
                            <td class="py-2 px-3 font-medium">{{ $mut->code }}</td>
                            <td class="py-2 px-3">
                                <span class="px-2 py-0.5 rounded text-[11px] font-medium {{ $mut->type === 'Masuk' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                    {{ $mut->type }}
                                </span>
                            </td>
                            <td class="py-2 px-3">{{ $mut->item }}</td>
                            <td class="py-2 px-3 font-semibold {{ $mut->type === 'Masuk' ? 'text-emerald-700' : 'text-rose-700' }}">
                                {{ $mut->qty }}
                            </td>
                            <td class="py-2 px-3">{{ $mut->notes ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-3 px-3 text-center text-slate-500">Belum ada mutasi transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Penyesuaian Stok --}}
<div id="adjustStockModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4">
    <div class="bg-white rounded-md shadow-lg border border-slate-200 w-full max-w-md p-6">
        <h3 class="text-base font-bold text-slate-900 mb-1">Penyesuaian Stok</h3>
        <p class="text-xs text-slate-600 mb-4">
            Barang: <span id="adjustItemName" class="font-semibold text-slate-900"></span>
            (Stok saat ini: <span id="adjustCurrentStock" class="font-semibold text-slate-900"></span>)
        </p>
        <form id="adjustStockForm" method="POST" action="" class="space-y-3 text-xs">
            @csrf
            <div>
                <label class="block text-slate-600 mb-1">Jenis Penyesuaian</label>
                <select name="adjustment_type" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
                    <option value="set">Tetapkan Stok Menjadi (Set)</option>
                    <option value="add">Tambah Stok (+)</option>
                    <option value="subtract">Kurangi Stok (-)</option>
                </select>
            </div>
            <div>
                <label class="block text-slate-600 mb-1">Jumlah</label>
                <input type="number" name="quantity" min="0" value="0" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-slate-600 mb-1">Alasan / Catatan</label>
                <input type="text" name="notes" placeholder="Contoh: Koreksi pencatatan awal" class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
            </div>
            <div class="pt-3 flex justify-end gap-2">
                <button type="button" onclick="closeModal('adjustStockModal')" class="px-4 py-2 border border-slate-300 rounded text-slate-700">Batal</button>
                <button type="submit" class="px-4 py-2 bg-[#23538a] text-white rounded font-medium">Simpan Penyesuaian</button>
            </div>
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
    function openAdjustStockModal(btn) {
        document.getElementById('adjustStockForm').action = `/stock/${btn.dataset.id}/adjust`;
        document.getElementById('adjustItemName').textContent = btn.dataset.name || '';
        document.getElementById('adjustCurrentStock').textContent = btn.dataset.stock || 0;
        openModal('adjustStockModal');
    }
</script>
@endsection