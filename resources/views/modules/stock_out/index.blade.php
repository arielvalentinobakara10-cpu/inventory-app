@extends('layouts.app')

@section('content')
<div class="space-y-5 min-w-0">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-xl font-bold text-slate-900">Modul 10: Transaksi Barang Keluar</h1>
        <button type="button" onclick="openModal('addStockOutModal')"
                class="px-4 py-2 text-xs font-semibold bg-[#23538a] text-white rounded hover:bg-[#1c4370]">
            + Catat Barang Keluar
        </button>
    </div>

    <div class="bg-white border border-slate-200 rounded-md p-5 min-w-0">
        <form method="GET" action="{{ route('stock-out.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 mb-4">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari no. transaksi, barang, penerima..."
                   class="border border-slate-300 rounded px-3 py-2 text-xs focus:outline-none focus:border-[#23538a]">

            <select name="item_id" class="border border-slate-300 rounded px-3 py-2 text-xs focus:outline-none focus:border-[#23538a]">
                <option value="">Semua Barang</option>
                @foreach($items as $it)
                    <option value="{{ $it->id }}" @selected((string) request('item_id') === (string) $it->id)>
                        {{ $it->code }} - {{ $it->name }}
                    </option>
                @endforeach
            </select>

            <div class="flex items-center gap-2 sm:col-span-2">
                <button type="submit" class="px-4 py-2 text-xs font-medium bg-[#23538a] text-white rounded hover:bg-[#1c4370]">
                    Filter
                </button>
                <a href="{{ route('stock-out.index') }}" class="px-4 py-2 text-xs border border-slate-300 text-slate-700 rounded hover:bg-slate-50">
                    Reset
                </a>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left border-collapse">
                <thead>
                    <tr class="bg-[#f1f5f9] text-slate-700 border-b border-slate-200">
                        <th class="py-2.5 px-3 font-semibold">No</th>
                        <th class="py-2.5 px-3 font-semibold">Kode Transaksi</th>
                        <th class="py-2.5 px-3 font-semibold">Tanggal</th>
                        <th class="py-2.5 px-3 font-semibold">Barang</th>
                        <th class="py-2.5 px-3 font-semibold">Penerima/Divisi</th>
                        <th class="py-2.5 px-3 font-semibold">Lokasi</th>
                        <th class="py-2.5 px-3 font-semibold">Jumlah</th>
                        <th class="py-2.5 px-3 font-semibold">Keterangan</th>
                        <th class="py-2.5 px-3 font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($stockOuts as $index => $trx)
                        <tr>
                            <td class="py-2.5 px-3">{{ $index + 1 }}</td>
                            <td class="py-2.5 px-3 font-medium text-slate-900">{{ $trx->code }}</td>
                            <td class="py-2.5 px-3">{{ $trx->transaction_date }}</td>
                            <td class="py-2.5 px-3">{{ $trx->item?->name ?? '-' }}</td>
                            <td class="py-2.5 px-3">{{ $trx->recipient ?? '-' }}</td>
                            <td class="py-2.5 px-3">{{ $trx->location?->name ?? '-' }}</td>
                            <td class="py-2.5 px-3 font-semibold text-rose-700">-{{ $trx->quantity }}</td>
                            <td class="py-2.5 px-3">{{ $trx->notes ?? '-' }}</td>
                            <td class="py-2.5 px-3 whitespace-nowrap">
                                <button type="button"
                                        data-id="{{ $trx->id }}"
                                        data-code="{{ $trx->code }}"
                                        onclick="openDeleteStockOutModal(this)"
                                        class="text-rose-600 hover:underline font-medium">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-4 px-3 text-center text-slate-500">Belum ada transaksi barang keluar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Catat Barang Keluar --}}
<div id="addStockOutModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4">
    <div class="bg-white rounded-md shadow-lg border border-slate-200 w-full max-w-md p-6">
        <h3 class="text-base font-bold text-slate-900 mb-4">Catat Barang Keluar</h3>
        <form method="POST" action="{{ route('stock-out.store') }}" class="space-y-3 text-xs">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-slate-600 mb-1">No. Transaksi</label>
                    <input type="text" name="code" value="KLR-{{ date('YmdHis') }}" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-slate-600 mb-1">Tanggal</label>
                    <input type="date" name="transaction_date" value="{{ date('Y-m-d') }}" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-slate-600 mb-1">Barang</label>
                <select name="item_id" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
                    @foreach($items as $it)
                        <option value="{{ $it->id }}">{{ $it->code }} - {{ $it->name }} (Stok: {{ $it->stock ?? 0 }})</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-slate-600 mb-1">Penerima / Divisi</label>
                    <input type="text" name="recipient" class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-slate-600 mb-1">Lokasi/Gudang</label>
                    <select name="location_id" class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
                        <option value="">-- Opsional --</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}">{{ $loc->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-slate-600 mb-1">Jumlah Keluar</label>
                <input type="number" name="quantity" min="1" value="1" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-slate-600 mb-1">Keterangan</label>
                <input type="text" name="notes" class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
            </div>
            <div class="pt-3 flex justify-end gap-2">
                <button type="button" onclick="closeModal('addStockOutModal')" class="px-4 py-2 border border-slate-300 rounded text-slate-700">Batal</button>
                <button type="submit" class="px-4 py-2 bg-[#23538a] text-white rounded font-medium">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Hapus Barang Keluar --}}
<div id="deleteStockOutModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4">
    <div class="bg-white rounded-md shadow-lg border border-slate-200 w-full max-w-md p-6">
        <h3 class="text-base font-bold text-slate-900">Konfirmasi Hapus Transaksi</h3>
        <p class="mt-2 text-sm text-slate-600">
            Hapus transaksi <span id="deleteStockOutCode" class="font-semibold text-slate-900"></span>? Stok barang akan dikembalikan sesuai jumlah transaksi ini.
        </p>
        <form id="deleteStockOutForm" method="POST" action="" class="mt-6 flex justify-end gap-3">
            @csrf
            @method('DELETE')
            <button type="button" onclick="closeModal('deleteStockOutModal')" class="px-4 py-2 text-sm border border-slate-300 rounded text-slate-700">Batal</button>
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
    function openDeleteStockOutModal(btn) {
        document.getElementById('deleteStockOutForm').action = `/stock-out/${btn.dataset.id}`;
        document.getElementById('deleteStockOutCode').textContent = btn.dataset.code || '';
        openModal('deleteStockOutModal');
    }
</script>
@endsection