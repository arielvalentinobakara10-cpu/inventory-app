<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\{
    Role, Permission, User, Category, Unit, UnitConversion,
    Supplier, Warehouse, Rack, Item, ItemStock,
    NotificationSetting, SystemSetting
};

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        // 1. Roles
        $adminRole = Role::firstOrCreate(
            ['slug' => 'administrator'],
            ['name' => 'Administrator']
        );
        $managerRole = Role::firstOrCreate(
            ['slug' => 'manajer'],
            ['name' => 'Manajer']
        );
        $staffRole = Role::firstOrCreate(
            ['slug' => 'staf-gudang'],
            ['name' => 'Staf Gudang']
        );

        // 2. Permissions untuk Staf Gudang (sesuai Modul 3 wireframe)
        $permDashboard = Permission::firstOrCreate(
            ['module_key' => 'dashboard'],
            [
                'module_label' => 'Dashboard',
                'can_view' => true, 'can_create' => false, 'can_update' => false, 'can_delete' => false,
            ]
        );
        $permItems = Permission::firstOrCreate(
            ['module_key' => 'items'],
            [
                'module_label' => 'Master Data Barang',
                'can_view' => true, 'can_create' => true, 'can_update' => true, 'can_delete' => false,
            ]
        );
        $permStockIn = Permission::firstOrCreate(
            ['module_key' => 'stock_in'],
            [
                'module_label' => 'Barang Masuk',
                'can_view' => true, 'can_create' => true, 'can_update' => false, 'can_delete' => false,
            ]
        );
        $permReports = Permission::firstOrCreate(
            ['module_key' => 'reports'],
            [
                'module_label' => 'Laporan',
                'can_view' => true, 'can_create' => false, 'can_update' => false, 'can_delete' => false,
            ]
        );

        $staffRole->permissions()->syncWithoutDetaching([
            $permDashboard->id, $permItems->id, $permStockIn->id, $permReports->id
        ]);

        // 3. Users (sesuai Modul 3 wireframe)
        User::firstOrCreate(
            ['username' => 'budi.s'],
            [
                'name' => 'Budi Santoso', 'email' => 'budi@perusahaan.com',
                'password' => Hash::make('password123'), 'role_id' => $adminRole->id, 'status' => 'Aktif'
            ]
        );
        User::firstOrCreate(
            ['username' => 'siti.a'],
            [
                'name' => 'Siti Aminah', 'email' => 'siti@perusahaan.com',
                'password' => Hash::make('password123'), 'role_id' => $staffRole->id, 'status' => 'Aktif'
            ]
        );
        User::firstOrCreate(
            ['username' => 'dewi.l'],
            [
                'name' => 'Dewi Lestari', 'email' => 'dewi@perusahaan.com',
                'password' => Hash::make('password123'), 'role_id' => $managerRole->id, 'status' => 'Aktif'
            ]
        );
        User::firstOrCreate(
            ['username' => 'rudi.h'],
            [
                'name' => 'Rudi Hartono', 'email' => 'rudi@perusahaan.com',
                'password' => Hash::make('password123'), 'role_id' => $staffRole->id, 'status' => 'Nonaktif'
            ]
        );

        // 4. Kategori (sesuai Modul 5)
        $katElektronik = Category::firstOrCreate(['code' => 'KAT-01'], ['name' => 'Elektronik']);
        Category::firstOrCreate(['code' => 'KAT-02'], ['name' => 'Komputer', 'parent_id' => $katElektronik->id]);
        Category::firstOrCreate(['code' => 'KAT-03'], ['name' => 'Jaringan', 'parent_id' => $katElektronik->id]);
        $katAtk = Category::firstOrCreate(['code' => 'KAT-04'], ['name' => 'ATK']);
        Category::firstOrCreate(['code' => 'KAT-05'], ['name' => 'Kebersihan']);

        // 5. Satuan & Konversi (sesuai Modul 6)
        $satPcs = Unit::firstOrCreate(['code' => 'SAT-01'], ['name' => 'Pieces', 'symbol' => 'pcs']);
        $satBox = Unit::firstOrCreate(['code' => 'SAT-02'], ['name' => 'Box', 'symbol' => 'box']);
        $satUnit = Unit::firstOrCreate(['code' => 'SAT-03'], ['name' => 'Unit', 'symbol' => 'unit']);
        Unit::firstOrCreate(['code' => 'SAT-04'], ['name' => 'Liter', 'symbol' => 'liter']);
        Unit::firstOrCreate(['code' => 'SAT-05'], ['name' => 'Kilogram', 'symbol' => 'kg']);

        UnitConversion::firstOrCreate([
            'from_unit_id' => $satBox->id,
            'to_unit_id' => $satPcs->id,
            'multiplier' => 12,
        ]);

        // 6. Supplier (sesuai Modul 7)
        $sup1 = Supplier::firstOrCreate(
            ['code' => 'SUP-01'],
            [
                'name' => 'PT Maju Jaya', 'contact_person' => 'Hendra',
                'phone' => '0812-3456-7890', 'email' => 'sales@majujaya.co.id', 'city' => 'Medan',
                'address' => 'Jl. Gatot Subroto No. 12, Medan'
            ]
        );
        $sup2 = Supplier::firstOrCreate(
            ['code' => 'SUP-02'],
            [
                'name' => 'CV Sinar Abadi', 'contact_person' => 'Lina',
                'phone' => '0821-1111-2222', 'email' => 'lina@sinarabadi.com', 'city' => 'Jakarta'
            ]
        );

        // 7. Gudang & Rak (sesuai Modul 8)
        $gd1 = Warehouse::firstOrCreate(['code' => 'GD1'], ['name' => 'Gudang Utama']);
        Warehouse::firstOrCreate(['code' => 'GD2'], ['name' => 'Gudang Bahan']);
        Warehouse::firstOrCreate(['code' => 'GD3'], ['name' => 'Gudang Cabang']);

        $rakA1 = Rack::firstOrCreate(
            ['code' => 'GD1-A1'],
            ['warehouse_id' => $gd1->id, 'zone' => 'Elektronik', 'capacity' => 200]
        );
        $rakA3 = Rack::firstOrCreate(
            ['code' => 'GD1-A3'],
            ['warehouse_id' => $gd1->id, 'zone' => 'Elektronik', 'capacity' => 200]
        );
        $rakB2 = Rack::firstOrCreate(
            ['code' => 'GD1-B2'],
            ['warehouse_id' => $gd1->id, 'zone' => 'ATK', 'capacity' => 300]
        );

        // 8. Master Barang & Stok Awal (sesuai Modul 4)
        $brg1 = Item::firstOrCreate(
            ['code' => 'BRG-001'],
            [
                'name' => 'Laptop Lenovo ThinkPad', 'category_id' => $katElektronik->id,
                'unit_id' => $satUnit->id, 'supplier_id' => $sup1->id, 'default_rack_id' => $rakA1->id,
                'unit_price' => 14500000, 'minimum_stock' => 5
            ]
        );
        ItemStock::firstOrCreate(
            ['item_id' => $brg1->id, 'rack_id' => $rakA1->id],
            ['quantity' => 24]
        );

        $brg2 = Item::firstOrCreate(
            ['code' => 'BRG-007'],
            [
                'name' => 'Kabel LAN Cat6 (305m)', 'category_id' => $katElektronik->id,
                'unit_id' => $satBox->id, 'supplier_id' => $sup1->id, 'default_rack_id' => $rakA3->id,
                'unit_price' => 1250000, 'minimum_stock' => 15
            ]
        );
        ItemStock::firstOrCreate(
            ['item_id' => $brg2->id, 'rack_id' => $rakA3->id],
            ['quantity' => 14]
        );

        $brg3 = Item::firstOrCreate(
            ['code' => 'BRG-014'],
            [
                'name' => 'Kertas A4 80gr', 'category_id' => $katAtk->id,
                'unit_id' => $satBox->id, 'supplier_id' => $sup2->id, 'default_rack_id' => $rakB2->id,
                'unit_price' => 240000, 'minimum_stock' => 20
            ]
        );
        ItemStock::firstOrCreate(
            ['item_id' => $brg3->id, 'rack_id' => $rakB2->id],
            ['quantity' => 8]
        );

        // 9. Pengaturan Default (sesuai Modul 14 & 15)
        if (NotificationSetting::count() === 0) {
            NotificationSetting::create([
                'notify_min_stock' => true, 'notify_new_stock_in' => true,
                'notify_stock_out_request' => true, 'notify_opname_result' => true,
                'notify_email' => true, 'recipients' => 'Semua Manajer & Admin', 'default_min_stock' => 10
            ]);
        }

        if (SystemSetting::count() === 0) {
            SystemSetting::create([
                'organization_name' => 'PT Contoh Sejahtera',
                'item_code_format' => 'BRG-0000',
                'default_minimum_stock' => 10,
                'timezone' => 'WIB',
                'date_format' => 'DD/MM/YYYY',
                'session_timeout_minutes' => 15,
                'backup_schedule' => 'Harian 23:00'
            ]);
        }
    }
}