@extends('layouts.app')

@section('content')
<div class="space-y-5 min-w-0">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-xl font-bold text-slate-900">Modul 14: Notifikasi &amp; Peringatan</h1>
    </div>

    {{-- Ringkasan Peringatan --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white border border-slate-200 rounded-md p-4">
            <div class="text-xs text-slate-500">Stok Habis (Kritis)</div>
            <div class="text-2xl font-bold text-rose-600 mt-1">{{ $criticalCount }}</div>
        </div>
        <div class="bg-white border border-slate-200 rounded-md p-4">
            <div class="text-xs text-slate-500">Stok Menipis (Peringatan)</div>
            <div class="text-2xl font-bold text-amber-600 mt-1">{{ $warningCount }}</div>
        </div>
        <div class="bg-white border border-slate-200 rounded-md p-4">
            <div class="text-xs text-slate-500">Selisih Stock Opname</div>
            <div class="text-2xl font-bold text-[#23538a] mt-1">{{ $infoCount }}</div>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-md p-5 min-w-0">
        <form method="GET" action="{{ route('notifications.index') }}" class="flex flex-wrap items-center gap-2 mb-4">
            <select name="severity" class="border border-slate-300 rounded px-3 py-2 text-xs focus:outline-none focus:border-[#23538a]">
                <option value="all" @selected($severity === 'all')>Semua Tingkat Peringatan</option>
                <option value="critical" @selected($severity === 'critical')>Kritis (Stok Habis)</option>
                <option value="warning" @selected($severity === 'warning')>Peringatan (Stok Menipis)</option>
                <option value="info" @selected($severity === 'info')>Info (Selisih Opname)</option>
            </select>
            <button type="submit" class="px-4 py-2 text-xs font-medium bg-[#23538a] text-white rounded hover:bg-[#1c4370]">
                Filter
            </button>
            <a href="{{ route('notifications.index') }}" class="px-4 py-2 text-xs border border-slate-300 text-slate-700 rounded hover:bg-slate-50">
                Reset
            </a>
        </form>

        <div class="space-y-3">
            @forelse($alerts as $alert)
                @php
                    $badge = match($alert->severity) {
                        'critical' => 'bg-rose-100 text-rose-800 border-rose-200',
                        'warning'  => 'bg-amber-100 text-amber-800 border-amber-200',
                        default    => 'bg-sky-100 text-sky-800 border-sky-200',
                    };
                @endphp
                <div class="border border-slate-200 rounded-md p-4 flex flex-wrap items-center justify-between gap-3">
                    <div class="space-y-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="px-2 py-0.5 rounded text-[11px] font-semibold border {{ $badge }}">
                                {{ $alert->level_label }}
                            </span>
                            <span class="text-[11px] text-slate-500">{{ $alert->module }}</span>
                        </div>
                        <div class="text-xs font-bold text-slate-900">{{ $alert->title }}</div>
                        <div class="text-xs text-slate-600">{{ $alert->detail }}</div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <form method="POST" action="{{ route('notifications.acknowledge') }}">
                            @csrf
                            <input type="hidden" name="summary" value="{{ $alert->title }}">
                            <button type="submit" class="px-3 py-1.5 text-xs border border-slate-300 rounded text-slate-700 hover:bg-slate-50">
                                Tandai Ditinjau
                            </button>
                        </form>
                        <a href="{{ $alert->action_url }}" class="px-3 py-1.5 text-xs font-medium bg-[#23538a] text-white rounded hover:bg-[#1c4370]">
                            {{ $alert->action_text }}
                        </a>
                    </div>
                </div>
            @empty
                <div class="py-6 text-center text-xs text-slate-500">
                    Tidak ada peringatan aktif untuk filter saat ini. Semua stok dan opname dalam kondisi normal.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection