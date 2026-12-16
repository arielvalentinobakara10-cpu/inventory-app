<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LocationController extends Controller
{
    public function index(Request $request)
    {
        $query = Location::orderBy('id');

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        return view('modules.locations.index', [
            'title'      => 'Modul 8 - Data Lokasi/Gudang',
            'breadcrumb' => 'Beranda / Modul 8 - Data Lokasi/Gudang',
            'locations'  => $query->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'        => ['required', 'string', 'max:50', 'unique:locations,code'],
            'name'        => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:255'],
            'status'      => ['required', Rule::in(['Aktif', 'Nonaktif'])],
        ], [
            'code.unique' => 'Kode lokasi/gudang sudah digunakan.',
        ]);

        $location = Location::create($validated);

        AuditLogger::record(
            'Data Lokasi/Gudang',
            'Tambah',
            "Menambahkan lokasi/gudang {$location->name} ({$location->code}).",
            null,
            $request,
            null,
            $location->toArray()
        );

        return redirect()->route('locations.index')->with('success', "Lokasi {$location->name} berhasil ditambahkan.");
    }

    public function update(Request $request, Location $location)
    {
        $validated = $request->validate([
            'code'        => ['required', 'string', 'max:50', Rule::unique('locations', 'code')->ignore($location->id)],
            'name'        => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:255'],
            'status'      => ['required', Rule::in(['Aktif', 'Nonaktif'])],
        ], [
            'code.unique' => 'Kode lokasi/gudang sudah digunakan.',
        ]);

        $before = $location->only(['code', 'name', 'description', 'status']);
        $location->update($validated);

        AuditLogger::record(
            'Data Lokasi/Gudang',
            'Ubah',
            "Memperbarui lokasi/gudang {$location->name} ({$location->code}).",
            null,
            $request,
            $before,
            $location->only(['code', 'name', 'description', 'status'])
        );

        return redirect()->route('locations.index')->with('success', "Data lokasi {$location->name} berhasil diperbarui.");
    }

    public function destroy(Request $request, Location $location)
    {
        $snapshot = $location->toArray();
        $nama = $location->name;
        $location->delete();

        AuditLogger::record(
            'Data Lokasi/Gudang',
            'Hapus',
            "Menghapus lokasi/gudang {$nama} ({$snapshot['code']}).",
            null,
            $request,
            $snapshot,
            null
        );

        return redirect()->route('locations.index')->with('success', "Lokasi {$nama} berhasil dihapus.");
    }
}