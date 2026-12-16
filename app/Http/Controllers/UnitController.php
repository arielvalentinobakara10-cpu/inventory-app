<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UnitController extends Controller
{
    public function index(Request $request)
    {
        $query = Unit::withCount('items')->orderBy('id');

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('symbol', 'like', "%{$search}%");
            });
        }

        return view('modules.units.index', [
            'title'      => 'Modul 6 - Satuan Barang',
            'breadcrumb' => 'Beranda / Modul 6 - Satuan Barang',
            'units'      => $query->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:80', 'unique:units,name'],
            'symbol'      => ['required', 'string', 'max:30', 'unique:units,symbol'],
            'description' => ['nullable', 'string', 'max:255'],
        ], [
            'name.unique'   => 'Nama satuan sudah terdaftar.',
            'symbol.unique' => 'Simbol satuan sudah digunakan.',
        ]);

        $unit = Unit::create($validated);

        AuditLogger::record(
            'Satuan Barang',
            'Tambah',
            "Menambahkan satuan {$unit->name} ({$unit->symbol}).",
            null,
            $request,
            null,
            $unit->toArray()
        );

        return redirect()->route('units.index')->with('success', "Satuan {$unit->name} berhasil ditambahkan.");
    }

    public function update(Request $request, Unit $unit)
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:80', Rule::unique('units', 'name')->ignore($unit->id)],
            'symbol'      => ['required', 'string', 'max:30', Rule::unique('units', 'symbol')->ignore($unit->id)],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $before = $unit->only(['name', 'symbol', 'description']);
        $unit->update($validated);

        AuditLogger::record(
            'Satuan Barang',
            'Ubah',
            "Memperbarui satuan {$unit->name} ({$unit->symbol}).",
            null,
            $request,
            $before,
            $unit->only(['name', 'symbol', 'description'])
        );

        return redirect()->route('units.index')->with('success', "Satuan {$unit->name} berhasil diperbarui.");
    }

    public function destroy(Request $request, Unit $unit)
    {
        if ($unit->items()->exists()) {
            return back()->with('error', 'Satuan tidak dapat dihapus karena masih digunakan oleh data barang.');
        }

        $snapshot = $unit->toArray();
        $nama = $unit->name;
        $unit->delete();

        AuditLogger::record(
            'Satuan Barang',
            'Hapus',
            "Menghapus satuan {$nama}.",
            null,
            $request,
            $snapshot,
            null
        );

        return redirect()->route('units.index')->with('success', "Satuan {$nama} berhasil dihapus.");
    }
}