<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Location;
use App\Models\StockOpname;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockOpnameController extends Controller
{
    public function index(Request $request)
    {
        $query = StockOpname::with(['item', 'location', 'user'])
            ->orderByDesc('opname_date')
            ->orderByDesc('id');

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('notes', 'like', "%{$search}%")
                  ->orWhereHas('item', fn ($iq) => $iq->where('name', 'like', "%{$search}%")->orWhere('code', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('item_id')) {
            $query->where('item_id', $request->input('item_id'));
        }

        return view('modules.opname.index', [
            'title'      => 'Modul 12 - Stock Opname',
            'breadcrumb' => 'Beranda / Modul 12 - Stock Opname',
            'opnames'    => $query->get(),
            'items'      => Item::orderBy('name')->get(),
            'locations'  => Location::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'           => ['required', 'string', 'max:60', 'unique:stock_opnames,code'],
            'opname_date'    => ['required', 'date'],
            'item_id'        => ['required', 'exists:items,id'],
            'location_id'    => ['nullable', 'exists:locations,id'],
            'physical_stock' => ['required', 'integer', 'min:0'],
            'apply_stock'    => ['nullable', 'boolean'],
            'notes'          => ['nullable', 'string', 'max:255'],
        ], [
            'code.unique' => 'Kode stock opname sudah digunakan.',
        ]);

        $opname = DB::transaction(function () use ($validated, $request) {
            $item = Item::lockForUpdate()->findOrFail($validated['item_id']);
            $systemStock = (int) ($item->stock ?? 0);
            $physicalStock = (int) $validated['physical_stock'];
            $difference = $physicalStock - $systemStock;
            $shouldAdjust = $request->boolean('apply_stock');

            if ($shouldAdjust) {
                $item->update(['stock' => $physicalStock]);
            }

            $record = StockOpname::create([
                'code'           => $validated['code'],
                'opname_date'    => $validated['opname_date'],
                'item_id'        => $item->id,
                'location_id'    => $validated['location_id'] ?? null,
                'user_id'        => auth()->id(),
                'system_stock'   => $systemStock,
                'physical_stock' => $physicalStock,
                'difference'     => $difference,
                'is_adjusted'    => $shouldAdjust,
                'notes'          => $validated['notes'] ?? null,
            ]);

            AuditLogger::record(
                'Stock Opname',
                'Tambah',
                "Mencatat stock opname {$record->code} untuk {$item->name} (Sistem: {$systemStock}, Fisik: {$physicalStock}, Selisih: {$difference}).",
                null,
                $request,
                ['system_stock' => $systemStock],
                [
                    'physical_stock' => $physicalStock,
                    'difference'     => $difference,
                    'is_adjusted'    => $shouldAdjust,
                ]
            );

            return $record;
        });

        return redirect()->route('opname.index')
            ->with('success', "Data stock opname {$opname->code} berhasil disimpan.");
    }

    public function adjustStock(Request $request, StockOpname $opname)
    {
        if ($opname->is_adjusted) {
            return back()->with('error', "Stock opname {$opname->code} sudah diterapkan ke stok barang.");
        }

        DB::transaction(function () use ($opname, $request) {
            $item = Item::lockForUpdate()->findOrFail($opname->item_id);
            $beforeStock = (int) ($item->stock ?? 0);
            $targetStock = (int) $opname->physical_stock;

            $item->update(['stock' => $targetStock]);
            $opname->update(['is_adjusted' => true]);

            AuditLogger::record(
                'Stock Opname',
                'Ubah',
                "Menerapkan hasil stock opname {$opname->code} untuk {$item->name} menjadi {$targetStock}.",
                null,
                $request,
                ['stock' => $beforeStock],
                ['stock' => $targetStock]
            );
        });

        return redirect()->route('opname.index')
            ->with('success', "Stok fisik pada {$opname->code} berhasil diterapkan ke data barang.");
    }

    public function destroy(Request $request, StockOpname $opname)
    {
        $snapshot = $opname->toArray();
        $code = $opname->code;
        $opname->delete();

        AuditLogger::record(
            'Stock Opname',
            'Hapus',
            "Menghapus riwayat stock opname {$code}.",
            null,
            $request,
            $snapshot,
            null
        );

        return redirect()->route('opname.index')
            ->with('success', "Riwayat stock opname {$code} berhasil dihapus.");
    }
}