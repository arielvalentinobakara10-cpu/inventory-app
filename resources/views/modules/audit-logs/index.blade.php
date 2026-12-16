@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h1 class="text-xl font-bold text-gray-800">{{ $title ?? 'Modul 16 - Audit Log' }}</h1>
        <p class="text-sm text-gray-500 mt-1">{{ $breadcrumb ?? 'Beranda / Modul 16 - Audit Log' }}</p>
    </div>

    <form method="GET" action="{{ route('audit-logs.index') }}" class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
            <label for="module" class="block text-sm font-medium text-gray-700 mb-1">Modul</label>
            <select id="module" name="module" class="w-full rounded-lg border-gray-300 text-sm">
                <option value="">Semua Modul</option>
                @foreach($modules as $mod)
                    <option value="{{ $mod }}" @selected(($filters['module'] ?? '') === $mod)>{{ $mod }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="action" class="block text-sm font-medium text-gray-700 mb-1">Aksi</label>
            <select id="action" name="action" class="w-full rounded-lg border-gray-300 text-sm">
                <option value="">Semua Aksi</option>
                @foreach($actions as $act)
                    <option value="{{ $act }}" @selected(($filters['action'] ?? '') === $act)>{{ $act }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Pencarian</label>
            <input
                type="text"
                id="search"
                name="search"
                value="{{ $filters['search'] ?? '' }}"
                placeholder="Username, deskripsi, atau IP..."
                class="w-full rounded-lg border-gray-300 text-sm"
            >
        </div>

        <div class="flex items-end gap-2">
            <button type="submit" class="px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-medium hover:bg-blue-700">
                Filter
            </button>
            <a href="{{ route('audit-logs.index') }}" class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-50">
                Reset
            </a>
        </div>
    </form>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">Waktu</th>
                        <th class="px-4 py-3 text-left font-semibold">Pengguna</th>
                        <th class="px-4 py-3 text-left font-semibold">Modul</th>
                        <th class="px-4 py-3 text-left font-semibold">Aksi</th>
                        <th class="px-4 py-3 text-left font-semibold">Deskripsi</th>
                        <th class="px-4 py-3 text-left font-semibold">IP Address</th>
                        <th class="px-4 py-3 text-left font-semibold">Data (Before / After)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($logs as $log)
                        @php
                            $beforeFormatted = is_array($log->before_data)
                                ? json_encode($log->before_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
                                : (is_string($log->before_data) && ($decoded = json_decode($log->before_data, true)) !== null
                                    ? json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
                                    : $log->before_data);

                            $afterFormatted = is_array($log->after_data)
                                ? json_encode($log->after_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
                                : (is_string($log->after_data) && ($decodedAfter = json_decode($log->after_data, true)) !== null
                                    ? json_encode($decodedAfter, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
                                    : $log->after_data);
                        @endphp
                        <tr class="hover:bg-gray-50 align-top">
                            <td class="px-4 py-3 whitespace-nowrap text-gray-600">{{ $log->created_at }}</td>
                            <td class="px-4 py-3 whitespace-nowrap font-medium text-gray-800">{{ $log->username_snapshot ?? '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ $log->module ?? '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-700">
                                    {{ $log->action ?? '-' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-gray-700 max-w-xs">{{ $log->description ?? '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-gray-500">{{ $log->ip_address ?? '-' }}</td>
                            <td class="px-4 py-3 text-xs text-gray-600 min-w-[240px]">
                                @if($beforeFormatted || $afterFormatted)
                                    <details class="cursor-pointer">
                                        <summary class="text-blue-600 hover:underline font-medium">Lihat detail</summary>
                                        <div class="mt-2 space-y-2 bg-gray-50 p-2.5 rounded-lg border border-gray-200">
                                            @if($beforeFormatted)
                                                <div>
                                                    <div class="font-semibold text-gray-700">Before:</div>
                                                    <pre class="whitespace-pre-wrap break-all text-[11px] text-gray-600">{{ $beforeFormatted }}</pre>
                                                </div>
                                            @endif
                                            @if($afterFormatted)
                                                <div>
                                                    <div class="font-semibold text-gray-700">After:</div>
                                                    <pre class="whitespace-pre-wrap break-all text-[11px] text-gray-600">{{ $afterFormatted }}</pre>
                                                </div>
                                            @endif
                                        </div>
                                    </details>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                                Belum ada catatan audit log.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($logs->hasPages())
            <div class="px-4 py-3 border-t border-gray-100">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection