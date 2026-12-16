@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-gray-800">{{ $title ?? 'Modul 13 - Laporan Inventaris' }}</h1>
                <p class="text-sm text-gray-500 mt-1">{{ $breadcrumb ?? 'Beranda / Modul 13 - Laporan Inventaris' }}</p>
            </div>
            <button type="button" onclick="window.print()" class="px-4 py-2 rounded-lg bg-slate-800 text-white text-sm font-medium hover:bg-slate-700">
                Cetak Laporan
            </button>
        </div>

        <form method="GET" action="{{ route('reports.index') }}" class="mt-6 grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Jenis Laporan</label>
                <select name="report_type" class="w-full rounded-lg border-gray-300 text-sm">
                    <option value="stock_summary" @selected(($reportType ?? 'stock_summary') === 'stock_summary')>Ringkasan Stok</option>
                    <option value="stock_in" @selected(($reportType ?? '') === 'stock_in')>Barang Masuk</option>
                    <option value="stock_out" @selected(($reportType ?? '') === 'stock_out')>Barang Keluar</option>
                    <option value="opname" @selected(($reportType ?? '') === 'opname')>Stock Opname</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Tanggal Mulai</label>
                <input type="date" name="start_date" value="{{ $startDate ?? '' }}" class="w-full rounded-lg border-gray-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Tanggal Akhir</label>
                <input type="date" name="end_date" value="{{ $endDate ?? '' }}" class="w-full rounded-lg border-gray-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Kategori</label>
                <select name="category_id" class="w-full rounded-lg border-gray-300 text-sm">
                    <option value="">Semua Kategori</option>
                    @foreach(($categories ?? collect()) as $cat)
                        <option value="{{ $cat->id }}" @selected((string) ($categoryId ?? '') === (string) $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-medium hover:bg-blue-700">
                    Terapkan Filter
                </button>
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <p class="text-xs text-gray-500">Total Item</p>
            <p class="text-2xl font-bold text-gray-800 mt-1">{{ number_format($totalItems ?? 0) }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <p class="text-xs text-gray-500">Total Kuantitas Stok</p>
            <p class="text-2xl font-bold text-gray-800 mt-1">{{ number_format($totalStockQty ?? 0) }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <p class="text-xs text-gray-500">Total Barang Masuk</p>
            <p class="text-2xl font-bold text-emerald-600 mt-1">{{ number_format($totalStockIn ?? 0) }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <p class="text-xs text-gray-500">Total Barang Keluar</p>
            <p class="text-2xl font-bold text-rose-600 mt-1">{{ number_format($totalStockOut ?? 0) }}</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 overflow-x-auto">
        @if(($reportType ?? 'stock_summary') === 'stock_in')
            <h2 class="text-base font-semibold text-gray-800 mb-4">Riwayat Barang Masuk</h2>
            <table class="w-full text-sm text-left border-collapse">
                <thead>
                    <tr class="border-b text-gray-600">
                        <th class="py-2 pr-4">Tanggal</th>
                        <th class="py-2 pr-4">Kode</th>
                        <th class="py-2 pr-4">Barang</th>
                        <th class="py-2 pr-4">Qty</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(($stockIns ?? collect()) as $row)
                        <tr class="border-b">
                            <td class="py-2 pr-4">{{ $row->transaction_date ?? $row->created_at }}</td>
                            <td class="py-2 pr-4">{{ $row->code ?? '-' }}</td>
                            <td class="py-2 pr-4">{{ $row->item->name ?? ($row->item_name ?? '-') }}</td>
                            <td class="py-2 pr-4">{{ $row->quantity ?? ($row->qty ?? 0) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-4 text-center text-gray-500">Tidak ada data barang masuk pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        @elseif(($reportType ?? '') === 'stock_out')
            <h2 class="text-base font-semibold text-gray-800 mb-4">Riwayat Barang Keluar</h2>
            <table class="w-full text-sm text-left border-collapse">
                <thead>
                    <tr class="border-b text-gray-600">
                        <th class="py-2 pr-4">Tanggal</th>
                        <th class="py-2 pr-4">Kode</th>
                        <th class="py-2 pr-4">Barang</th>
                        <th class="py-2 pr-4">Qty</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(($stockOuts ?? collect()) as $row)
                        <tr class="border-b">
                            <td class="py-2 pr-4">{{ $row->transaction_date ?? $row->created_at }}</td>
                            <td class="py-2 pr-4">{{ $row->code ?? '-' }}</td>
                            <td class="py-2 pr-4">{{ $row->item->name ?? ($row->item_name ?? '-') }}</td>
                            <td class="py-2 pr-4">{{ $row->quantity ?? ($row->qty ?? 0) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-4 text-center text-gray-500">Tidak ada data barang keluar pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        @elseif(($reportType ?? '') === 'opname')
            <h2 class="text-base font-semibold text-gray-800 mb-4">Laporan Stock Opname</h2>
            <table class="w-full text-sm text-left border-collapse">
                <thead>
                    <tr class="border-b text-gray-600">
                        <th class="py-2 pr-4">Tanggal</th>
                        <th class="py-2 pr-4">Kode</th>
                        <th class="py-2 pr-4">Barang</th>
                        <th class="py-2 pr-4">Sistem</th>
                        <th class="py-2 pr-4">Fisik</th>
                        <th class="py-2 pr-4">Selisih</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(($opnames ?? collect()) as $row)
                        <tr class="border-b">
                            <td class="py-2 pr-4">{{ $row->opname_date ?? $row->created_at }}</td>
                            <td class="py-2 pr-4">{{ $row->code ?? '-' }}</td>
                            <td class="py-2 pr-4">{{ $row->item->name ?? '-' }}</td>
                            <td class="py-2 pr-4">{{ $row->system_stock ?? 0 }}</td>
                            <td class="py-2 pr-4">{{ $row->physical_stock ?? 0 }}</td>
                            <td class="py-2 pr-4">{{ $row->difference ?? 0 }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-4 text-center text-gray-500">Tidak ada data stock opname pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        @else
            <h2 class="text-base font-semibold text-gray-800 mb-4">Ringkasan Stok Barang</h2>
            <table class="w-full text-sm text-left border-collapse">
                <thead>
                    <tr class="border-b text-gray-600">
                        <th class="py-2 pr-4">Kode</th>
                        <th class="py-2 pr-4">Nama Barang</th>
                        <th class="py-2 pr-4">Kategori</th>
                        <th class="py-2 pr-4">Stok</th>
                        <th class="py-2 pr-4">Min Stok</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(($items ?? collect()) as $item)
                        <tr class="border-b">
                            <td class="py-2 pr-4">{{ $item->code ?? '-' }}</td>
                            <td class="py-2 pr-4">{{ $item->name ?? '-' }}</td>
                            <td class="py-2 pr-4">{{ $item->category->name ?? '-' }}</td>
                            <td class="py-2 pr-4">{{ $item->stock ?? 0 }}</td>
                            <td class="py-2 pr-4">{{ $item->min_stock ?? 0 }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-4 text-center text-gray-500">Tidak ada data barang.</td></tr>
                    @endforelse
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection