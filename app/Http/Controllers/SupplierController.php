<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $query = Supplier::orderBy('id');

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        return view('modules.suppliers.index', [
            'title'      => 'Modul 7 - Data Supplier',
            'breadcrumb' => 'Beranda / Modul 7 - Data Supplier',
            'suppliers'  => $query->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'    => ['required', 'string', 'max:50', 'unique:suppliers,code'],
            'name'    => ['required', 'string', 'max:150'],
            'phone'   => ['nullable', 'string', 'max:40'],
            'email'   => ['nullable', 'email', 'max:150'],
            'address' => ['nullable', 'string', 'max:255'],
            'status'  => ['required', Rule::in(['Aktif', 'Nonaktif'])],
        ], [
            'code.unique' => 'Kode supplier sudah digunakan.',
        ]);

        $supplier = Supplier::create($validated);

        AuditLogger::record(
            'Data Supplier',
            'Tambah',
            "Menambahkan supplier {$supplier->name} ({$supplier->code}).",
            null,
            $request,
            null,
            $supplier->toArray()
        );

        return redirect()->route('suppliers.index')->with('success', "Supplier {$supplier->name} berhasil ditambahkan.");
    }

    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'code'    => ['required', 'string', 'max:50', Rule::unique('suppliers', 'code')->ignore($supplier->id)],
            'name'    => ['required', 'string', 'max:150'],
            'phone'   => ['nullable', 'string', 'max:40'],
            'email'   => ['nullable', 'email', 'max:150'],
            'address' => ['nullable', 'string', 'max:255'],
            'status'  => ['required', Rule::in(['Aktif', 'Nonaktif'])],
        ], [
            'code.unique' => 'Kode supplier sudah digunakan.',
        ]);

        $before = $supplier->only(['code', 'name', 'phone', 'email', 'address', 'status']);
        $supplier->update($validated);

        AuditLogger::record(
            'Data Supplier',
            'Ubah',
            "Memperbarui supplier {$supplier->name} ({$supplier->code}).",
            null,
            $request,
            $before,
            $supplier->only(['code', 'name', 'phone', 'email', 'address', 'status'])
        );

        return redirect()->route('suppliers.index')->with('success', "Data supplier {$supplier->name} berhasil diperbarui.");
    }

    public function destroy(Request $request, Supplier $supplier)
    {
        $snapshot = $supplier->toArray();
        $nama = $supplier->name;
        $supplier->delete();

        AuditLogger::record(
            'Data Supplier',
            'Hapus',
            "Menghapus supplier {$nama} ({$snapshot['code']}).",
            null,
            $request,
            $snapshot,
            null
        );

        return redirect()->route('suppliers.index')->with('success', "Supplier {$nama} berhasil dihapus.");
    }
}