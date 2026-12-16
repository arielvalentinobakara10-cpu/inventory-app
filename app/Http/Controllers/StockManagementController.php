<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\StockIn;
use App\Models\StockOut;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StockManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::with(['category', 'unit'])->orderBy('name');

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        $items = $query->get();

        if ($request->filled('stock_status')) {
            $statusFilter = $request->input('stock_status');
            $items = $items->filter(function ($item) use ($statusFilter) {
                $stock = (int) ($item->stock ?? 0);
                $minStock = (int) ($item->min_stock ?? 0);

                if ($statusFilter === 'habis') {
                    return $stock <= 0;
                }
                if ($statusFilter === 'menipis') {
                    return $stock > 0 && $stock <= $minStock;
                }
                if ($statusFilter === 'aman') {
                    return $stock > $minStock;
                }
                return true;
            })->values();
        }

        $allItems = Item::all();
        $totalItems = $allItems->count();
        $lowStockCount = $allItems->filter(fn ($i) => (int) ($i->stock ?? 0) > 0 && (int) ($i->stock ?? 0) <= (int) ($i->min_stock ?? 0))->count();
        $outOfStockCount = $allItems->filter(fn ($i) => (int) ($i->stock ?? 0) <= 0)->count();

        $ins = StockIn::with('item')->latest('id')->limit(10)->get()->map(fn ($trx) => (object) [
            'type'  => 'Masuk',
            'code'  => $trx->code,
            'date'  => $trx->transaction_date,
            'item'  => $trx->item?->name ?? '-',
            'qty'   => '+' . $trx->quantity,
            'notes' => $trx->notes,
        ]);

        $outs = StockOut::with('item')->latest('id')->limit(10)->get()->map(fn ($trx) => (object) [
            'type'  => 'Keluar',
            'code'  => $trx->code,
            'date'  => $trx->transaction_date,
            'item'  => $trx->item?->name ?? '-',
            'qty'   => '-' . $trx->quantity,
            'notes' => $trx->notes,
        ]);

        $recentMutations = $ins->concat($outs)
            ->sortByDesc('date')
            ->take(12)
            ->values();

        return view('modules.stock.index', [
            'title'           => 'Modul 11 - Manajemen Stok',
            'breadcrumb'      => 'Beranda / Modul 11 - Manajemen Stok',
            'items'           => $items,
            'categories'      => Category::orderBy('name')->get(),
            'totalItems'      => $totalItems,
            'lowStockCount'   => $lowStockCount,
            'outOfStockCount' => $outOfStockCount,
            'recentMutations' => $recentMutations,
        ]);
    }

    public function adjust(Request $request, Item $item)
    {
        $validated = $request->validate([
            'adjustment_type' => ['required', Rule::in(['set', 'add', 'subtract'])],
            'quantity'        => ['required', 'integer', 'min:0'],
            'notes'           => ['nullable', 'string', 'max:255'],
        ]);

        try {
            DB::transaction(function () use ($validated, $item, $request) {
                $lockedItem = Item::lockForUpdate()->findOrFail($item->id);
                $beforeStock = (int) ($lockedItem->stock ?? 0);
                $qty = (int) $validated['quantity'];

                $afterStock = match ($validated['adjustment_type']) {
                    'set'      => $qty,
                    'add'      => $beforeStock + $qty,
                    'subtract' => $beforeStock - $qty,
                };

                if ($afterStock < 0) {
                    throw new \RuntimeException("Penyesuaian gagal: stok {$lockedItem->name} tidak boleh kurang dari 0 (stok saat ini: {$beforeStock}).");
                }

                $lockedItem->update(['stock' => $afterStock]);

                AuditLogger::record(
                    'Manajemen Stok',
                    'Ubah',
                    "Penyesuaian stok {$lockedItem->name} ({$lockedItem->code}) dari {$beforeStock} menjadi {$afterStock}. Catatan: " . ($validated['notes'] ?? '-'),
                    null,
                    $request,
                    ['stock' => $beforeStock],
                    ['stock' => $afterStock]
                );
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('stock.index')->with('success', "Stok barang {$item->name} berhasil disesuaikan.");
    }
}