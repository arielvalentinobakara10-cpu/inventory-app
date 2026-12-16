<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\ItemStock;
use App\Models\StockInTransaction;
use App\Models\StockMovement;
use App\Models\StockOutTransaction;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $now = Carbon::now();

        $totalBarang = Item::count();
        $barangBaruBulanIni = Item::whereYear('created_at', $now->year)
            ->whereMonth('created_at', $now->month)
            ->count();

        $barangMasukBulanIni = (int) StockMovement::where('movement_type', 'Masuk')
            ->whereYear('created_at', $now->year)
            ->whereMonth('created_at', $now->month)
            ->sum('qty_in');

        $barangKeluarBulanIni = (int) StockMovement::where('movement_type', 'Keluar')
            ->whereYear('created_at', $now->year)
            ->whereMonth('created_at', $now->month)
            ->sum('qty_out');

        $itemsWithStock = Item::with(['stocks', 'category', 'unit'])->get()->map(function ($item) {
            $stok = (int) $item->stocks->sum('quantity');
            $min = (int) $item->minimum_stock;
            $status = $stok <= 0
                ? 'Habis'
                : ($stok <= (int) floor($min * 0.5)
                    ? 'Kritis'
                    : ($stok < $min ? 'Menipis' : 'Aman'));

            return (object) [
                'id' => $item->id,
                'code' => $item->code,
                'name' => $item->name,
                'stock' => $stok,
                'min_stock' => $min,
                'unit_symbol' => $item->unit?->symbol ?? '',
                'category_name' => $item->category?->name ?? '-',
                'status' => $status,
            ];
        });

        $minimumStockItems = $itemsWithStock
            ->filter(fn ($row) => $row->stock < $row->min_stock)
            ->sortBy('stock')
            ->values();

        $stokMinimumCount = $minimumStockItems->count();

        // Gabungkan transaksi terakhir (Masuk, Keluar, Opname/Mutasi)
        $recentTransactions = collect();

        foreach (StockInTransaction::with('supplier')->latest('created_at')->take(5)->get() as $trm) {
            $recentTransactions->push((object) [
                'code' => $trm->transaction_number,
                'party' => $trm->supplier?->name ?? '-',
                'time_label' => Carbon::parse($trm->created_at)->isToday()
                    ? Carbon::parse($trm->created_at)->format('H:i')
                    : Carbon::parse($trm->created_at)->format('d M'),
                'type' => 'Masuk',
                'sort_at' => $trm->created_at,
            ]);
        }

        foreach (StockOutTransaction::latest('created_at')->take(5)->get() as $trk) {
            $recentTransactions->push((object) [
                'code' => $trk->request_number,
                'party' => 'Dept. ' . $trk->department,
                'time_label' => Carbon::parse($trk->created_at)->isToday()
                    ? Carbon::parse($trk->created_at)->format('H:i')
                    : Carbon::parse($trk->created_at)->format('d M'),
                'type' => 'Keluar',
                'sort_at' => $trk->created_at,
            ]);
        }

        foreach (StockMovement::whereIn('movement_type', ['Opname', 'Mutasi'])->latest('created_at')->take(5)->get() as $mov) {
            $recentTransactions->push((object) [
                'code' => $mov->reference_code ?? ('MOV-' . $mov->id),
                'party' => $mov->notes ?: 'Gudang Utama',
                'time_label' => Carbon::parse($mov->created_at)->isToday()
                    ? Carbon::parse($mov->created_at)->format('H:i')
                    : Carbon::parse($mov->created_at)->format('d M'),
                'type' => $mov->movement_type,
                'sort_at' => $mov->created_at,
            ]);
        }

        $recentTransactions = $recentTransactions
            ->sortByDesc('sort_at')
            ->take(5)
            ->values();

        // Grafik Masuk vs Keluar (6 bulan terakhir)
        $monthlyChart = collect();
        for ($i = 5; $i >= 0; $i--) {
            $monthDate = $now->copy()->subMonths($i);
            $masuk = (int) StockMovement::where('movement_type', 'Masuk')
                ->whereYear('created_at', $monthDate->year)
                ->whereMonth('created_at', $monthDate->month)
                ->sum('qty_in');

            $keluar = (int) StockMovement::where('movement_type', 'Keluar')
                ->whereYear('created_at', $monthDate->year)
                ->whereMonth('created_at', $monthDate->month)
                ->sum('qty_out');

            $monthlyChart->push((object) [
                'month' => $monthDate->locale('id')->translatedFormat('M'),
                'masuk' => $masuk,
                'keluar' => $keluar,
            ]);
        }

        // Stok per Kategori (persentase proporsi stok)
        $totalAllStock = max((int) ItemStock::sum('quantity'), 1);
        $categories = Category::with('items.stocks')->get()->map(function ($cat) use ($totalAllStock) {
            $catStock = $cat->items->sum(fn ($it) => $it->stocks->sum('quantity'));
            $percent = (int) round(($catStock / $totalAllStock) * 100);

            return (object) [
                'name' => $cat->name,
                'stock' => $catStock,
                'percent' => $percent,
            ];
        })->filter(fn ($c) => $c->stock > 0 || in_array($c->name, ['Elektronik', 'ATK']))->values();

        return view('modules.dashboard.index', [
            'title' => 'Modul 2 - Dashboard',
            'breadcrumb' => 'Beranda / Dashboard',
            'totalBarang' => $totalBarang,
            'barangBaruBulanIni' => $barangBaruBulanIni,
            'barangMasukBulanIni' => $barangMasukBulanIni,
            'barangKeluarBulanIni' => $barangKeluarBulanIni,
            'stokMinimumCount' => $stokMinimumCount,
            'minimumStockItems' => $minimumStockItems,
            'recentTransactions' => $recentTransactions,
            'monthlyChart' => $monthlyChart,
            'categoryStocks' => $categories,
        ]);
    }
}