<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\StockIn;
use App\Models\StockOpname;
use App\Models\StockOut;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $reportType = $request->input('type', 'stock_summary');
        $startDate  = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate    = $request->input('end_date', now()->toDateString());
        $categoryId = $request->input('category_id');

        $itemsQuery = Item::with(['category', 'unit'])->orderBy('id');
        if (!empty($categoryId)) {
            $itemsQuery->where('category_id', $categoryId);
        }
        $items = $itemsQuery->get();

        $stockIns = collect();
        if (Schema::hasTable('stock_ins')) {
            $inDateCol = Schema::hasColumn('stock_ins', 'transaction_date')
                ? 'transaction_date'
                : (Schema::hasColumn('stock_ins', 'date') ? 'date' : 'created_at');

            $stockInsQuery = StockIn::with(['item', 'supplier', 'location'])
                ->whereDate($inDateCol, '>=', $startDate)
                ->whereDate($inDateCol, '<=', $endDate)
                ->orderByDesc($inDateCol)
                ->orderByDesc('id');

            if (!empty($categoryId)) {
                $stockInsQuery->whereHas('item', fn ($q) => $q->where('category_id', $categoryId));
            }
            $stockIns = $stockInsQuery->get()->map(function ($row) use ($inDateCol) {
                $row->display_date = $row->{$inDateCol};
                return $row;
            });
        }

        $stockOuts = collect();
        if (Schema::hasTable('stock_outs')) {
            $outDateCol = Schema::hasColumn('stock_outs', 'transaction_date')
                ? 'transaction_date'
                : (Schema::hasColumn('stock_outs', 'date') ? 'date' : 'created_at');

            $stockOutsQuery = StockOut::with(['item', 'location'])
                ->whereDate($outDateCol, '>=', $startDate)
                ->whereDate($outDateCol, '<=', $endDate)
                ->orderByDesc($outDateCol)
                ->orderByDesc('id');

            if (!empty($categoryId)) {
                $stockOutsQuery->whereHas('item', fn ($q) => $q->where('category_id', $categoryId));
            }
            $stockOuts = $stockOutsQuery->get()->map(function ($row) use ($outDateCol) {
                $row->display_date = $row->{$outDateCol};
                return $row;
            });
        }

        $opnames = collect();
        if (Schema::hasTable('stock_opnames')) {
            $opDateCol = Schema::hasColumn('stock_opnames', 'opname_date')
                ? 'opname_date'
                : (Schema::hasColumn('stock_opnames', 'date') ? 'date' : 'created_at');

            $opnamesQuery = StockOpname::with(['item', 'location'])
                ->whereDate($opDateCol, '>=', $startDate)
                ->whereDate($opDateCol, '<=', $endDate)
                ->orderByDesc($opDateCol)
                ->orderByDesc('id');

            if (!empty($categoryId)) {
                $opnamesQuery->whereHas('item', fn ($q) => $q->where('category_id', $categoryId));
            }
            $opnames = $opnamesQuery->get()->map(function ($row) use ($opDateCol) {
                $row->display_date = $row->{$opDateCol};
                return $row;
            });
        }

        return view('modules.reports.index', [
            'title'         => 'Modul 13 - Laporan Inventaris',
            'breadcrumb'    => 'Beranda / Modul 13 - Laporan Inventaris',
            'reportType'    => $reportType,
            'startDate'     => $startDate,
            'endDate'       => $endDate,
            'categoryId'    => $categoryId,
            'categories'    => Category::orderBy('name')->get(),
            'items'         => $items,
            'stockIns'      => $stockIns,
            'stockOuts'     => $stockOuts,
            'opnames'       => $opnames,
            'totalStockIn'  => (int) $stockIns->sum('quantity'),
            'totalStockOut' => (int) $stockOuts->sum('quantity'),
            'totalItems'    => $items->count(),
            'totalStockQty' => (int) $items->sum(fn ($i) => (int) ($i->stock ?? 0)),
        ]);
    }
}