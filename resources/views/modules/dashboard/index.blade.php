@extends('layouts.app')

@section('content')
<div class="space-y-5 min-w-0">
    <h1 class="text-xl font-bold text-slate-900">Modul 2: Dashboard</h1>

    {{-- 4 Kartu Ringkasan Utama --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 min-w-0">
        <div class="bg-white border border-slate-200 rounded-md p-4 min-w-0">
            <div class="text-xs text-slate-500">Total Barang</div>
            <div class="mt-1.5 text-2xl font-bold text-slate-900">{{ number_format($totalBarang, 0, ',', '.') }}</div>
            <div class="mt-1.5 text-[11px] text-slate-500">+{{ $barangBaruBulanIni }} item baru bulan ini</div>
        </div>

        <div class="bg-white border border-slate-200 rounded-md p-4 min-w-0">
            <div class="text-xs text-slate-500">Barang Masuk (bulan ini)</div>
            <div class="mt-1.5 text-2xl font-bold text-slate-900">{{ number_format($barangMasukBulanIni, 0, ',', '.') }}</div>
            <div class="mt-1.5 text-[11px] text-slate-500">Akumulasi bulan berjalan</div>
        </div>

        <div class="bg-white border border-slate-200 rounded-md p-4 min-w-0">
            <div class="text-xs text-slate-500">Barang Keluar (bulan ini)</div>
            <div class="mt-1.5 text-2xl font-bold text-slate-900">{{ number_format($barangKeluarBulanIni, 0, ',', '.') }}</div>
            <div class="mt-1.5 text-[11px] text-slate-500">Akumulasi bulan berjalan</div>
        </div>

        <div class="bg-white border border-slate-200 rounded-md p-4 min-w-0">
            <div class="text-xs text-slate-500">Stok Minimum</div>
            <div class="mt-1.5 text-2xl font-bold text-slate-900">{{ number_format($stokMinimumCount, 0, ',', '.') }}</div>
            <div class="mt-1.5 text-[11px] text-slate-500">Perlu segera restock</div>
        </div>
    </div>

    {{-- Grid Konten 2 Kolom --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 min-w-0">
        {{-- Kolom Kiri: Daftar Barang Stok Minimum & Grafik Masuk vs Keluar --}}
        <div class="space-y-5 min-w-0">
            <div class="bg-white border border-slate-200 rounded-md p-5 min-w-0">
                <h2 class="text-sm font-bold text-slate-900 mb-3">Daftar Barang Stok Minimum</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left border-collapse">
                        <thead>
                            <tr class="bg-[#f1f5f9] text-slate-700 border-b border-slate-200">
                                <th class="py-2 px-3 font-semibold">Kode</th>
                                <th class="py-2 px-3 font-semibold">Nama Barang</th>
                                <th class="py-2 px-3 font-semibold">Stok</th>
                                <th class="py-2 px-3 font-semibold">Min</th>
                                <th class="py-2 px-3 font-semibold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($minimumStockItems as $row)
                                <tr>
                                    <td class="py-2.5 px-3">{{ $row->code }}</td>
                                    <td class="py-2.5 px-3">{{ $row->name }}</td>
                                    <td class="py-2.5 px-3">{{ $row->stock }}</td>
                                    <td class="py-2.5 px-3">{{ $row->min_stock }}</td>
                                    <td class="py-2.5 px-3">{{ $row->status }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-4 px-3 text-center text-slate-500">
                                        Tidak ada barang di bawah stok minimum.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white border border-slate-200 rounded-md p-5 min-w-0">
                <h2 class="text-sm font-bold text-slate-900 mb-3">Grafik Masuk vs Keluar (6 bulan)</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left border-collapse">
                        <thead>
                            <tr class="bg-[#f1f5f9] text-slate-700 border-b border-slate-200">
                                <th class="py-2 px-3 font-semibold">Bulan</th>
                                <th class="py-2 px-3 font-semibold">Masuk</th>
                                <th class="py-2 px-3 font-semibold">Keluar</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($monthlyChart as $m)
                                <tr>
                                    <td class="py-2.5 px-3">{{ $m->month }}</td>
                                    <td class="py-2.5 px-3">{{ $m->masuk }}</td>
                                    <td class="py-2.5 px-3">{{ $m->keluar }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Transaksi Terakhir & Stok per Kategori --}}
        <div class="space-y-5 min-w-0">
            <div class="bg-white border border-slate-200 rounded-md p-5 min-w-0">
                <h2 class="text-sm font-bold text-slate-900 mb-3">Transaksi Terakhir</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left border-collapse">
                        <thead>
                            <tr class="bg-[#f1f5f9] text-slate-700 border-b border-slate-200">
                                <th class="py-2 px-3 font-semibold">No</th>
                                <th class="py-2 px-3 font-semibold">Pihak</th>
                                <th class="py-2 px-3 font-semibold">Waktu</th>
                                <th class="py-2 px-3 font-semibold">Jenis</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($recentTransactions as $trx)
                                <tr>
                                    <td class="py-2.5 px-3">{{ $trx->code }}</td>
                                    <td class="py-2.5 px-3">{{ $trx->party }}</td>
                                    <td class="py-2.5 px-3">{{ $trx->time_label }}</td>
                                    <td class="py-2.5 px-3">{{ $trx->type }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-4 px-3 text-center text-slate-500">
                                        Belum ada transaksi tercatat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white border border-slate-200 rounded-md p-5 min-w-0">
                <h2 class="text-sm font-bold text-slate-900 mb-3">Stok per Kategori</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left border-collapse">
                        <thead>
                            <tr class="bg-[#f1f5f9] text-slate-700 border-b border-slate-200">
                                <th class="py-2 px-3 font-semibold">Kategori</th>
                                <th class="py-2 px-3 font-semibold">Persen</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($categoryStocks as $cat)
                                <tr>
                                    <td class="py-2.5 px-3">{{ $cat->name }}</td>
                                    <td class="py-2.5 px-3">{{ $cat->percent }}%</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="py-4 px-3 text-center text-slate-500">
                                        Belum ada data stok kategori.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection