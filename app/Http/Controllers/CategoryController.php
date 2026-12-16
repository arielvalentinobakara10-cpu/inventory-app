<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Category::withCount('items')->orderBy('id');

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        return view('modules.categories.index', [
            'title'      => 'Modul 5 - Kategori Barang',
            'breadcrumb' => 'Beranda / Modul 5 - Kategori Barang',
            'categories' => $query->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'        => ['required', 'string', 'max:50', 'unique:categories,code'],
            'name'        => ['required', 'string', 'max:120', 'unique:categories,name'],
            'description' => ['nullable', 'string', 'max:255'],
        ], [
            'code.unique' => 'Kode kategori sudah digunakan.',
            'name.unique' => 'Nama kategori sudah terdaftar.',
        ]);

        $category = Category::create($validated);

        AuditLogger::record(
            'Kategori Barang',
            'Tambah',
            "Menambahkan kategori {$category->name} ({$category->code}).",
            null,
            $request,
            null,
            $category->toArray()
        );

        return redirect()->route('categories.index')->with('success', "Kategori {$category->name} berhasil ditambahkan.");
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'code'        => ['required', 'string', 'max:50', Rule::unique('categories', 'code')->ignore($category->id)],
            'name'        => ['required', 'string', 'max:120', Rule::unique('categories', 'name')->ignore($category->id)],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $before = $category->only(['code', 'name', 'description']);
        $category->update($validated);

        AuditLogger::record(
            'Kategori Barang',
            'Ubah',
            "Memperbarui kategori {$category->name} ({$category->code}).",
            null,
            $request,
            $before,
            $category->only(['code', 'name', 'description'])
        );

        return redirect()->route('categories.index')->with('success', "Kategori {$category->name} berhasil diperbarui.");
    }

    public function destroy(Request $request, Category $category)
    {
        if ($category->items()->exists()) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih dipakai oleh data barang.');
        }

        $snapshot = $category->toArray();
        $nama = $category->name;
        $category->delete();

        AuditLogger::record(
            'Kategori Barang',
            'Hapus',
            "Menghapus kategori {$nama}.",
            null,
            $request,
            $snapshot,
            null
        );

        return redirect()->route('categories.index')->with('success', "Kategori {$nama} berhasil dihapus.");
    }
}