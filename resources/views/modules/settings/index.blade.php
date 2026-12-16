@extends('layouts.app')

@section('content')
<div class="max-w-5xl space-y-6" x-data="{ saving: false }">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h1 class="text-xl font-bold text-gray-800">{{ $title ?? 'Modul 15 - Pengaturan Sistem' }}</h1>
        <p class="text-sm text-gray-500 mt-1">{{ $breadcrumb ?? 'Beranda / Modul 15 - Pengaturan Sistem' }}</p>
    </div>

    @if(session('success'))
        <div class="rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-lg bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-700">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        method="POST"
        action="{{ route('settings.update') }}"
        @submit="saving = true"
        class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-6"
    >
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label for="organization_name" class="block text-sm font-medium text-gray-700 mb-1">Nama Organisasi / Instansi</label>
                <input
                    type="text"
                    id="organization_name"
                    name="organization_name"
                    value="{{ old('organization_name', $setting->organization_name ?? '') }}"
                    placeholder="Contoh: Gudang Utama Inventaris"
                    class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500"
                >
            </div>

            <div>
                <label for="contact_info" class="block text-sm font-medium text-gray-700 mb-1">Kontak (Telepon / Email)</label>
                <input
                    type="text"
                    id="contact_info"
                    name="contact_info"
                    value="{{ old('contact_info', $setting->contact_info ?? '') }}"
                    placeholder="Contoh: admin@contoh.com / 0812..."
                    class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500"
                >
            </div>

            <div class="md:col-span-2">
                <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                <input
                    type="text"
                    id="address"
                    name="address"
                    value="{{ old('address', $setting->address ?? '') }}"
                    placeholder="Alamat lengkap organisasi atau gudang"
                    class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500"
                >
            </div>

            <div>
                <label for="website_or_logo" class="block text-sm font-medium text-gray-700 mb-1">Website / Path Logo</label>
                <input
                    type="text"
                    id="website_or_logo"
                    name="website_or_logo"
                    value="{{ old('website_or_logo', $setting->website_or_logo ?? '') }}"
                    placeholder="Contoh: https://example.com atau images/logo.png"
                    class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500"
                >
            </div>

            <div>
                <label for="item_code_format" class="block text-sm font-medium text-gray-700 mb-1">Format Kode Barang</label>
                <input
                    type="text"
                    id="item_code_format"
                    name="item_code_format"
                    value="{{ old('item_code_format', $setting->item_code_format ?? 'BRG-{SEQ}') }}"
                    placeholder="Contoh: BRG-{SEQ}"
                    class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500"
                >
            </div>

            <div>
                <label for="default_minimum_stock" class="block text-sm font-medium text-gray-700 mb-1">Stok Minimum Default</label>
                <input
                    type="number"
                    id="default_minimum_stock"
                    name="default_minimum_stock"
                    min="0"
                    value="{{ old('default_minimum_stock', $setting->default_minimum_stock ?? 0) }}"
                    class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500"
                >
            </div>

            <div>
                <label for="timezone" class="block text-sm font-medium text-gray-700 mb-1">Zona Waktu (Timezone)</label>
                @php
                    $currentTz = old('timezone', $setting->timezone ?? 'Asia/Jakarta');
                    $timezones = ['Asia/Jakarta', 'Asia/Makassar', 'Asia/Jayapura', 'UTC'];
                @endphp
                <select id="timezone" name="timezone" class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                    @foreach($timezones as $tz)
                        <option value="{{ $tz }}" @selected($currentTz === $tz)>{{ $tz }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="date_format" class="block text-sm font-medium text-gray-700 mb-1">Format Tanggal</label>
                @php
                    $currentFmt = old('date_format', $setting->date_format ?? 'd/m/Y');
                    $formats = ['d/m/Y', 'Y-m-d', 'd-m-Y', 'd M Y'];
                @endphp
                <select id="date_format" name="date_format" class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                    @foreach($formats as $fmt)
                        <option value="{{ $fmt }}" @selected($currentFmt === $fmt)>{{ $fmt }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="session_timeout_minutes" class="block text-sm font-medium text-gray-700 mb-1">Batas Waktu Sesi (Menit)</label>
                <input
                    type="number"
                    id="session_timeout_minutes"
                    name="session_timeout_minutes"
                    min="5"
                    max="1440"
                    value="{{ old('session_timeout_minutes', $setting->session_timeout_minutes ?? 60) }}"
                    class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500"
                >
            </div>

            <div>
                <label for="backup_schedule" class="block text-sm font-medium text-gray-700 mb-1">Jadwal Backup</label>
                @php
                    $currentBackup = old('backup_schedule', $setting->backup_schedule ?? 'daily');
                    $schedules = [
                        'manual'  => 'Manual',
                        'daily'   => 'Harian (Daily)',
                        'weekly'  => 'Mingguan (Weekly)',
                        'monthly' => 'Bulanan (Monthly)',
                    ];
                @endphp
                <select id="backup_schedule" name="backup_schedule" class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                    @foreach($schedules as $val => $label)
                        <option value="{{ $val }}" @selected($currentBackup === $val)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="pt-2 flex justify-end">
            <button
                type="submit"
                :disabled="saving"
                class="px-5 py-2.5 rounded-lg bg-blue-600 text-white text-sm font-medium hover:bg-blue-700 disabled:opacity-60"
            >
                <span x-show="!saving">Simpan Pengaturan</span>
                <span x-show="saving">Menyimpan...</span>
            </button>
        </div>
    </form>
</div>
@endsection