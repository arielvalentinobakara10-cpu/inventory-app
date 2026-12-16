@extends('layouts.app')

@section('content')
<div class="space-y-5 min-w-0">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-xl font-bold text-slate-900">Modul 12: Stock Opname</h1>
        <button type="button" onclick="openModal('addOpnameModal')"
                class="px-4 py-2 text-xs font-semibold bg-[#23538a] text-white rounded hover:bg-[#1c4370]">
            + Catat Stock Opname
        </button>
    </div>

    <div class="bg-white border border-slate-200 rounded-md p-5 min-w-0">
        <form method="GET" action="{{ route('opname.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 mb-4">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari kode opname, barang, catatan..."
                   class="border border-slate-300 rounded px-3 py-2 text-xs focus:outline-none focus:border-[#23538a]">

            <select name="item_id" class="border border-slate-300 rounded px-3 py-2 text-xs focus:outline-none focus:border-[#23538a]">
                <option value="">Semua Barang</option>
                @foreach($items as $it)
                    <option value="{{ $it->id }}" @selected((string) request('item_id') === (string) $it->id)>
                        {{ $it->code }} - {{ $it->name }}
                    </option>
                @endforeach
            </select>

            <div class="flex items-center gap-2 sm:col-span-2">
                <button type="submit" class="px-4 py-2 text-xs font-medium bg-[#23538a] text-white rounded hover:bg-[#1c4370]">
                    Filter
                </button>
                <a href="{{ route('opname.index') }}" class="px-4 py-2 text-xs border border-slate-300 text-slate-700 rounded hover:bg-slate-50">
                    Reset
                </a>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left border-collapse">
                <thead>
                    <tr class="bg-[#f1f5f9] text-slate-700 border-b border-slate-200">
                        <th class="py-2.5 px-3 font-semibold">No</th>
                        <th class="py-2.5 px-3 font-semibold">Kode</th>
                        <th class="py-2.5 px-3 font-semibold">Tanggal</th>
                        <th class="py-2.5 px-3 font-semibold">Barang</th>
                        <th class="py-2.5 px-3 font-semibold">Lokasi</th>
                        <th class="py-2.5 px-3 font-semibold">Stok Sistem</th>
                        <th class="py-2.5 px-3 font-semibold">Stok Fisik</th>
                        <th class="py-2.5 px-3 font-semibold">Selisih</th>
                        <th class="py-2.5 px-3 font-semibold">Penyesuaian</th>
                        <th class="py-2.5 px-3 font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($opnames as $index => $op)
                        @php
                            $diff = (int) $op->difference;
                            $diffClass = $diff > 0 ? 'text-emerald-700' : ($diff < 0 ? 'text-rose-700' : 'text-slate-700');
                            $diffText = $diff > 0 ? "+{$diff}" : (string) $diff;
                        @endphp
                        <tr>
                            <td class="py-2.5 px-3">{{ $index + 1 }}</td>
                            <td class="py-2.5 px-3 font-medium text-slate-900">{{ $op->code }}</td>
                            <td class="py-2.5 px-3">{{ $op->opname_date }}</td>
                            <td class="py-2.5 px-3">{{ $op->item?->name ?? '-' }}</td>
                            <td class="py-2.5 px-3">{{ $op->location?->name ?? '-' }}</td>
                            <td class="py-2.5 px-3">{{ $op->system_stock }}</td>
                            <td class="py-2.5 px-3 font-semibold">{{ $op->physical_stock }}</td>
                            <td class="py-2.5 px-3 font-bold {{ $diffClass }}">{{ $diffText }}</td>
                            <td class="py-2.5 px-3">
                                @if($op->is_adjusted)
                                    <span class="px-2 py-0.5 rounded text-[11px] font-medium bg-emerald-100 text-emerald-800">Diterapkan</span>
                                @else
                                    <span class="px-2 py-0.5 rounded text-[11px] font-medium bg-amber-100 text-amber-800">Belum</span>
                                @endif
                            </td>
                            <td class="py-2.5 px-3 space-x-2 whitespace-nowrap">
                                @if(!$op->is_adjusted)
                                    <form method="POST" action="{{ route('opname.adjust', $op->id) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="text-[#23538a] hover:underline font-medium">
                                            Terapkan Stok
                                        </button>
                                    </form>
                                @endif
                                <button type="button"
                                        data-id="{{ $op->id }}"
                                        data-code="{{ $op->code }}"
                                        onclick="openDeleteOpnameModal(this)"
                                        class="text-rose-600 hover:underline font-medium">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="py-4 px-3 text-center text-slate-500">Belum ada data stock opname.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Tambah Stock Opname --}}
<div id="addOpnameModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4">
    <div class="bg-white rounded-md shadow-lg border border-slate-200 w-full max-w-md p-6">
        <h3 class="text-base font-bold text-slate-900 mb-4">Catat Stock Opname</h3>
        <form method="POST" action="{{ route('opname.store') }}" class="space-y-3 text-xs">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-slate-600 mb-1">Kode Opname</label>
                    <input type="text" name="code" value="OPN-{{ date('YmdHis') }}" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-slate-600 mb-1">Tanggal</label>
                    <input type="date" name="opname_date" value="{{ date('Y-m-d') }}" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-slate-600 mb-1">Barang (Stok Sistem Terlihat)</label>
                <select name="item_id" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
                    @foreach($items as $it)
                        <option value="{{ $it->id }}">{{ $it->code }} - {{ $it->name }} (Sistem: {{ $it->stock ?? 0 }})</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-slate-600 mb-1">Lokasi/Gudang</label>
                    <select name="location_id" class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
                        <option value="">-- Opsional --</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}">{{ $loc->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-slate-600 mb-1">Hasil Stok Fisik</label>
                    <input type="number" name="physical_stock" min="0" value="0" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-slate-600 mb-1">Catatan</label>
                <input type="text" name="notes" class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
            </div>
            <div class="flex items-center gap-2 pt-1">
                <input type="checkbox" id="apply_stock" name="apply_stock" value="1" class="rounded border-slate-300">
                <label for="apply_stock" class="text-slate-700">Langsung terapkan stok fisik ke stok sistem barang</label>
            </div>
            <div class="pt-3 flex justify-end gap-2">
                <button type="button" onclick="closeModal('addOpnameModal')" class="px-4 py-2 border border-slate-300 rounded text-slate-700">Batal</button>
                <button type="submit" class="px-4 py-2 bg-[#23538a] text-white rounded font-medium">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Hapus Stock Opname --}}
<div id="deleteOpnameModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4">
    <div class="bg-white rounded-md shadow-lg border border-slate-200 w-full max-w-md p-6">
        <h3 class="text-base font-bold text-slate-900">Konfirmasi Hapus Data</h3>
        <p class="mt-2 text-sm text-slate-600">
            Hapus data stock opname <span id="deleteOpnameCode" class="font-semibold text-slate-900"></span>?
        </p>
        <form id="deleteOpnameForm" method="POST" action="" class="mt-6 flex justify-end gap-3">
            @csrf
            @method('DELETE')
            <button type="button" onclick="closeModal('deleteOpnameModal')" class="px-4 py-2 text-sm border border-slate-300 rounded text-slate-700">Batal</button>
            <button type="submit" class="px-4 py-2 text-sm bg-rose-600 text-white rounded font-medium hover:bg-rose-700">Ya, Hapus</button>
        </form>
    </div>
</div>

<script>
    function openModal(id) {
        const el = document.getElementById(id);
        el.classList.remove('hidden');
        el.classList.add('flex');
    }
    function closeModal(id) {
        const el = document.getElementById(id);
        el.classList.add('hidden');
        el.classList.remove('flex');
    }
    function openDeleteOpnameModal(btn) {
        document.getElementById('deleteOpnameForm').action = `/opname/${btn.dataset.id}`;
        document.getElementById('deleteOpnameCode').textContent = btn.dataset.code || '';
        openModal('deleteOpnameModal');
    }
</script>
@endsection