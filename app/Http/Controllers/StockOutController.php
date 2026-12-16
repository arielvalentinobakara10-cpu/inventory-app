<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Location;
use App\Models\StockOut;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockOutController extends Controller
{
    public function index(Request $request)
    {
        $query = StockOut::with(['item', 'location', 'user'])
            ->orderByDesc('transaction_date')
            ->orderByDesc('id');

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('recipient', 'like', "%{$search}%")
                  ->orWhere('notes', 'like', "%{$search}%")
                  ->orWhereHas('item', fn ($iq) => $iq->where('name', 'like', "%{$search}%")->orWhere('code', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('item_id')) {
            $query->where('item_id', $request->input('item_id'));
        }

        return view('modules.stock_out.index', [
            'title'      => 'Modul 10 - Transaksi Barang Keluar',
            'breadcrumb' => 'Beranda / Modul 10 - Transaksi Barang Keluar',
            'stockOuts'  => $query->get(),
            'items'      => Item::orderBy('name')->get(),
            'locations'  => Location::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'             => ['required', 'string', 'max:60', 'unique:stock_outs,code'],
            'transaction_date' => ['required', 'date'],
            'item_id'          => ['required', 'exists:items,id'],
            'location_id'      => ['nullable', 'exists:locations,id'],
            'recipient'        => ['nullable', 'string', 'max:150'],
            'quantity'         => ['required', 'integer', 'min:1'],
            'notes'            => ['nullable', 'string', 'max:255'],
        ], [
            'code.unique'  => 'Nomor transaksi barang keluar sudah digunakan.',
            'quantity.min' => 'Jumlah barang keluar minimal 1.',
        ]);

        try {
            $stockOut = DB::transaction(function () use ($validated, $request) {
                $item = Item::lockForUpdate()->findOrFail($validated['item_id']);
                $qty = (int) $validated['quantity'];

                if ((int) $item->stock < $qty) {
                    throw new \RuntimeException("Stok {$item->name} tidak mencukupi (tersedia: {$item->stock}, diminta: {$qty}).");
                }

                $record = StockOut::create([
                    'code'             => $validated['code'],
                    'transaction_date' => $validated['transaction_date'],
                    'item_id'          => $item->id,
                    'location_id'      => $validated['location_id'] ?? null,
                    'user_id'          => auth()->id(),
                    'recipient'        => $validated['recipient'] ?? null,
                    'quantity'         => $qty,
                    'notes'            => $validated['notes'] ?? null,
                ]);

                $item->decrement('stock', $qty);

                AuditLogger::record(
                    'Transaksi Barang Keluar',
                    'Tambah',
                    "Mencatat barang keluar {$record->code} untuk {$item->name} (-{$qty}).",
                    null,
                    $request,
                    null,
                    $record->toArray()
                );

                return $record;
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('stock-out.index')
            ->with('success', "Transaksi barang keluar {$stockOut->code} berhasil dicatat dan stok diperbarui.");
    }

    public function destroy(Request $request, StockOut $stockOut)
    {
        DB::transaction(function () use ($stockOut, $request) {
            $item = Item::lockForUpdate()->find($stockOut->item_id);
            $qty = (int) $stockOut->quantity;
            $code = $stockOut->code;
            $snapshot = $stockOut->toArray();

            if ($item) {
                $item->increment('stock', $qty);
            }

            $stockOut->delete();

            AuditLogger::record(
                'Transaksi Barang Keluar',
                'Hapus',
                "Menghapus transaksi barang keluar {$code} (+{$qty}).",
                null,
                $request,
                $snapshot,
                null
            );
        });

        return redirect()->route('stock-out.index')
            ->with('success', 'Transaksi barang keluar dihapus dan stok dikembalikan.');
    }
}