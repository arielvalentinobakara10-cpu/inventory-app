<?php

namespace App\Http\Controllers;

use App\Models\SystemSetting;
use App\Services\AuditLogger;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $setting = SystemSetting::first();

        return view('modules.settings.index', [
            'title'      => 'Modul 15 - Pengaturan Sistem',
            'breadcrumb' => 'Beranda / Modul 15 - Pengaturan Sistem',
            'setting'    => $setting,
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'organization_name'       => ['nullable', 'string', 'max:255'],
            'address'                 => ['nullable', 'string', 'max:500'],
            'contact_info'            => ['nullable', 'string', 'max:255'],
            'website_or_logo'         => ['nullable', 'string', 'max:255'],
            'item_code_format'        => ['nullable', 'string', 'max:100'],
            'default_minimum_stock'   => ['nullable', 'integer', 'min:0'],
            'timezone'                => ['required', 'string', 'max:100'],
            'date_format'             => ['required', 'string', 'max:50'],
            'session_timeout_minutes' => ['required', 'integer', 'min:5', 'max:1440'],
            'backup_schedule'         => ['required', 'string', 'max:50'],
        ]);

        $validated['default_minimum_stock']   = (int) ($validated['default_minimum_stock'] ?? 0);
        $validated['session_timeout_minutes'] = (int) $validated['session_timeout_minutes'];

        $setting    = SystemSetting::first();
        $beforeData = $setting ? $setting->toArray() : [];

        if ($setting) {
            $setting->update($validated);
        } else {
            $setting = SystemSetting::create($validated);
        }

        $afterData = $setting->fresh()->toArray();

        AuditLogger::record(
            'Pengaturan Sistem',
            'Ubah',
            'Memperbarui konfigurasi pengaturan sistem.',
            null,
            $request,
            !empty($beforeData) ? $beforeData : null,
            $afterData
        );

        return redirect()
            ->route('settings.index')
            ->with('success', 'Pengaturan sistem berhasil disimpan.');
    }
}