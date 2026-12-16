<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Location;
use App\Models\StockIn;
use App\Models\Supplier;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockInController extends Controller
{
    public function index(Request $request)
    {
        $query = StockIn::with(['item', 'supplier', 'location', 'user'])
            ->orderByDesc('transaction_date')
            ->orderByDesc('id');

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('notes', 'like', "%{$search}%")
                  ->orWhereHas('item', fn ($iq) => $iq->where('name', 'like', "%{$search}%")->orWhere('code', 'like', "%{$search}%"))
                  ->orWhereHas('supplier', fn ($sq) => $sq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('item_id')) {
            $query->where('item_id', $request->input('item_id'));
        }

        return view('modules.stock_in.index', [
            'title'      => 'Modul 9 - Transaksi Barang Masuk',
            'breadcrumb' => 'Beranda / Modul 9 - Transaksi Barang Masuk',
            'stockIns'   => $query->get(),
            'items'      => Item::orderBy('name')->get(),
            'suppliers'  => Supplier::orderBy('name')->get(),
            'locations'  => Location::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'             => ['required', 'string', 'max:60', 'unique:stock_ins,code'],
            'transaction_date' => ['required', 'date'],
            'item_id'          => ['required', 'exists:items,id'],
            'supplier_id'      => ['nullable', 'exists:suppliers,id'],
            'location_id'      => ['nullable', 'exists:locations,id'],
            'quantity'         => ['required', 'integer', 'min:1'],
            'notes'            => ['nullable', 'string', 'max:255'],
        ], [
            'code.unique'    => 'Nomor transaksi barang masuk sudah digunakan.',
            'quantity.min'   => 'Jumlah barang masuk minimal 1.',
        ]);

        $stockIn = DB::transaction(function () use ($validated, $request) {
            $item = Item::lockForUpdate()->findOrFail($validated['item_id']);

            $record = StockIn::create([
                'code'             => $validated['code'],
                'transaction_date' => $validated['transaction_date'],
                'item_id'          => $item->id,
                'supplier_id'      => $validated['supplier_id'] ?? null,
                'location_id'      => $validated['location_id'] ?? null,
                'user_id'          => auth()->id(),
                'quantity'         => $validated['quantity'],
                'notes'            => $validated['notes'] ?? null,
            ]);

            $item->increment('stock', (int) $validated['quantity']);

            AuditLogger::record(
                'Transaksi Barang Masuk',
                'Tambah',
                "Mencatat barang masuk {$record->code} untuk {$item->name} (+{$record->quantity}).",
                null,
                $request,
                null,
                $record->toArray()
            );

            return $record;
        });

        return redirect()->route('stock-in.index')
            ->with('success', "Transaksi barang masuk {$stockIn->code} berhasil dicatat dan stok diperbarui.");
    }

    public function destroy(Request $request, StockIn $stockIn)
    {
        DB::transaction(function () use ($stockIn, $request) {
            $item = Item::lockForUpdate()->find($stockIn->item_id);
            $qty = (int) $stockIn->quantity;
            $code = $stockIn->code;
            $snapshot = $stockIn->toArray();

            if ($item) {
                $newStock = max(0, (int) $item->stock - $qty);
                $item->update(['stock' => $newStock]);
            }

            $stockIn->delete();

            AuditLogger::record(
                'Transaksi Barang Masuk',
                'Hapus',
                "Menghapus transaksi barang masuk {$code} (-{$qty}).",
                null,
                $request,
                $snapshot,
                null
            );
        });

        return redirect()->route('stock-in.index')
            ->with('success', 'Transaksi barang masuk dihapus dan stok telah disesuaikan.');
    }
}