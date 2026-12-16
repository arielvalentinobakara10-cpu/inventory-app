<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\Unit;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::with(['category', 'unit'])->orderBy('id');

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

        if ($request->filled('unit_id')) {
            $query->where('unit_id', $request->input('unit_id'));
        }

        return view('modules.items.index', [
            'title'      => 'Modul 4 - Master Data Barang',
            'breadcrumb' => 'Beranda / Modul 4 - Master Data Barang',
            'items'      => $query->get(),
            'categories' => Category::orderBy('name')->get(),
            'units'      => Unit::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'        => ['required', 'string', 'max:60', 'unique:items,code'],
            'name'        => ['required', 'string', 'max:160'],
            'category_id' => ['required', 'exists:categories,id'],
            'unit_id'     => ['required', 'exists:units,id'],
            'min_stock'   => ['required', 'integer', 'min:0'],
            'stock'       => ['nullable', 'integer', 'min:0'],
            'status'      => ['required', Rule::in(['Aktif', 'Nonaktif'])],
        ], [
            'code.unique' => 'Kode barang sudah digunakan.',
        ]);

        $item = Item::create([
            'code'        => $validated['code'],
            'name'        => $validated['name'],
            'category_id' => $validated['category_id'],
            'unit_id'     => $validated['unit_id'],
            'min_stock'   => $validated['min_stock'],
            'stock'       => $validated['stock'] ?? 0,
            'status'      => $validated['status'],
        ]);

        AuditLogger::record(
            'Master Data Barang',
            'Tambah',
            "Menambahkan barang {$item->name} ({$item->code}).",
            null,
            $request,
            null,
            $item->toArray()
        );

        return redirect()->route('items.index')->with('success', "Barang {$item->name} berhasil ditambahkan.");
    }

    public function update(Request $request, Item $item)
    {
        $validated = $request->validate([
            'code'        => ['required', 'string', 'max:60', Rule::unique('items', 'code')->ignore($item->id)],
            'name'        => ['required', 'string', 'max:160'],
            'category_id' => ['required', 'exists:categories,id'],
            'unit_id'     => ['required', 'exists:units,id'],
            'min_stock'   => ['required', 'integer', 'min:0'],
            'status'      => ['required', Rule::in(['Aktif', 'Nonaktif'])],
        ], [
            'code.unique' => 'Kode barang sudah digunakan.',
        ]);

        $before = $item->only(['code', 'name', 'category_id', 'unit_id', 'min_stock', 'status']);
        $item->update($validated);

        AuditLogger::record(
            'Master Data Barang',
            'Ubah',
            "Memperbarui barang {$item->name} ({$item->code}).",
            null,
            $request,
            $before,
            $item->only(['code', 'name', 'category_id', 'unit_id', 'min_stock', 'status'])
        );

        return redirect()->route('items.index')->with('success', "Data barang {$item->name} berhasil diperbarui.");
    }

    public function destroy(Request $request, Item $item)
    {
        $snapshot = $item->toArray();
        $nama = $item->name;
        $item->delete();

        AuditLogger::record(
            'Master Data Barang',
            'Hapus',
            "Menghapus barang {$nama} ({$snapshot['code']}).",
            null,
            $request,
            $snapshot,
            null
        );

        return redirect()->route('items.index')->with('success', "Barang {$nama} berhasil dihapus.");
    }
}