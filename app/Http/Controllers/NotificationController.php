<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockMovement;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $severity = $request->input('severity', 'all');

        $latestMovements = StockMovement::orderByDesc('id')
            ->get()
            ->unique('item_id')
            ->keyBy('item_id');

        $allItems = Item::with(['category', 'unit'])->get()->map(function ($item) use ($latestMovements) {
            $move = $latestMovements->get($item->id);
            $currentStock = $move
                ? (int) ($move->balance_after ?? (((int) ($move->qty_in ?? 0)) - ((int) ($move->qty_out ?? 0))))
                : 0;

            $item->current_stock_calc = $currentStock;
            return $item;
        })->sortBy('current_stock_calc')->values();

        $outOfStockItems = $allItems->filter(fn ($item) => (int) $item->current_stock_calc <= 0);
        $lowStockItems   = $allItems->filter(function ($item) {
            $stock = (int) $item->current_stock_calc;
            $min   = (int) ($item->minimum_stock ?? 0);
            return $stock > 0 && $stock <= $min;
        });

        $discrepancyOpnames = DB::table('stock_opname_items as soi')
            ->join('stock_opnames as so', 'so.id', '=', 'soi.stock_opname_id')
            ->leftJoin('items as i', 'i.id', '=', 'soi.item_id')
            ->where('soi.difference', '!=', 0)
            ->select(
                'soi.id',
                'soi.difference',
                'soi.system_stock',
                'soi.physical_stock',
                'so.opname_code',
                'so.opname_date',
                'so.is_approved',
                'i.name as item_name'
            )
            ->orderByDesc('so.opname_date')
            ->orderByDesc('soi.id')
            ->get();

        $alerts = collect();

        foreach ($outOfStockItems as $item) {
            $alerts->push((object) [
                'id'          => 'out-' . $item->id,
                'severity'    => 'critical',
                'level_label' => 'Kritis (Habis)',
                'module'      => 'Stok Barang',
                'title'       => "{$item->name} ({$item->code}) kehabisan stok",
                'detail'      => "Stok saat ini: " . (int) $item->current_stock_calc . " | Batas minimum: " . (int) ($item->minimum_stock ?? 0),
                'action_url'  => route('stock-in.index'),
                'action_text' => 'Catat Barang Masuk',
            ]);
        }

        foreach ($lowStockItems as $item) {
            $alerts->push((object) [
                'id'          => 'low-' . $item->id,
                'severity'    => 'warning',
                'level_label' => 'Peringatan (Menipis)',
                'module'      => 'Stok Barang',
                'title'       => "{$item->name} ({$item->code}) mendekati batas minimum",
                'detail'      => "Stok saat ini: " . (int) $item->current_stock_calc . " | Batas minimum: " . (int) ($item->minimum_stock ?? 0),
                'action_url'  => route('stock-in.index'),
                'action_text' => 'Restock Barang',
            ]);
        }

        foreach ($discrepancyOpnames as $op) {
            $diff = (int) $op->difference;
            $sign = $diff > 0 ? "+{$diff}" : (string) $diff;
            $statusLabel = !empty($op->is_approved) ? 'Sudah disetujui' : 'Belum disetujui';

            $alerts->push((object) [
                'id'          => 'opn-' . $op->id,
                'severity'    => 'info',
                'level_label' => 'Selisih Opname',
                'module'      => 'Stock Opname',
                'title'       => "Selisih stok opname {$op->opname_code} pada " . ($op->item_name ?? 'Barang'),
                'detail'      => "Sistem: {$op->system_stock} | Fisik: {$op->physical_stock} | Selisih: {$sign} ({$statusLabel})",
                'action_url'  => route('opname.index'),
                'action_text' => 'Buka Stock Opname',
            ]);
        }

        if (in_array($severity, ['critical', 'warning', 'info'], true)) {
            $alerts = $alerts->where('severity', $severity)->values();
        }

        return view('modules.notifications.index', [
            'title'         => 'Modul 14 - Notifikasi & Peringatan',
            'breadcrumb'    => 'Beranda / Modul 14 - Notifikasi & Peringatan',
            'alerts'        => $alerts,
            'severity'      => $severity,
            'criticalCount' => $outOfStockItems->count(),
            'warningCount'  => $lowStockItems->count(),
            'infoCount'     => $discrepancyOpnames->count(),
        ]);
    }

    public function acknowledge(Request $request)
    {
        $validated = $request->validate([
            'summary' => ['required', 'string', 'max:255'],
        ]);

        AuditLogger::record(
            'Notifikasi & Peringatan',
            'Tinjau',
            "Meninjau peringatan sistem: {$validated['summary']}.",
            null,
            $request,
            null,
            ['reviewed' => true]
        );

        return back()->with('success', 'Peringatan telah dicatat sebagai sudah ditinjau.');
    }
}