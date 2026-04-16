<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Project;
use App\Models\Unit;
use App\Models\Sale;
use App\Models\Finance;
use App\Models\ProjectProgress;
use App\Models\ProjectBudgetItem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Super Admin
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@management.local',
            'password' => Hash::make('password123'),
            'role' => 'super_admin',
            'is_active' => true,
            'project_id' => null,
        ]);

        // Create Company
        $company = \App\Models\Company::create([
            'name' => 'PT. Dian Bangun Negeri',
            'company_code' => 'DBN001',
            'address' => 'Jl. Kemang Raya No. 88, Jakarta Selatan',
            'city' => 'Jakarta Selatan',
            'province' => 'DKI Jakarta',
            'phone' => '021-1234567',
            'email' => 'info@diabangun.co.id',
            'website' => 'https://www.diabangun.co.id',
            'pic_name' => 'Budi Santoso',
            'pic_phone' => '081234567890',
            'pic_email' => 'budi@diabangun.co.id',
            'header_title' => 'PT. Dian Bangun Negeri',
            'header_subtitle' => 'Pengembang Perumahan Terpercaya',
        ]);

        // Create Project: PT. Dian Bangun Negeri
        $project = Project::create([
            'company_id' => $company->id,
            'name' => 'PT. Dian Bangun Negeri',
            'description' => 'Proyek pengembangan perumahan modern dengan 44 unit hunian',
            'location' => 'Jakarta Selatan',
            'start_date' => '2024-01-15',
            'end_date' => '2026-12-31',
            'status' => 'on_progress',
            'land_price' => 15000000000.00,
            'construction_budget' => 25000000000.00,
            // plan data based on dashboard
            'planned_units' => 44,
            'planned_sales' => 80,
            'planned_construction_budget' => 3000000000.00,
            'planned_marketing_budget' => 500000000.00,
            'planned_revenue' => 10857364000.00,
            'planned_profit' => 660069700.00,
        ]);

        // Create Admin User
        $admin = User::create([
            'name' => 'Admin Operator',
            'email' => 'admin@management.local',
            'password' => Hash::make('password123'),
            'role' => 'admin_operator',
            'is_active' => true,
            'project_id' => $project->id,
            'company_id' => $company->id,
        ]);

        // Create Units (44 total: 9 sold, 12 ready stock, 5 on progress, 18 available)
        $unitConfigs = [
            ['type' => 'Rumah Tipe A', 'area' => 100, 'price' => 500000000, 'count' => 15],
            ['type' => 'Rumah Tipe B', 'area' => 150, 'price' => 750000000, 'count' => 15],
            ['type' => 'Rumah Tipe C', 'area' => 200, 'price' => 1000000000, 'count' => 14],
        ];

        $unitCounter = 1;
        $soldCounter = 0;
        $readyStockCounter = 0;
        $progressCounter = 0;

        foreach ($unitConfigs as $config) {
            for ($i = 0; $i < $config['count']; $i++) {
                $status = 'available';
                
                if ($soldCounter < 9) {
                    $status = 'sold';
                    $soldCounter++;
                } elseif ($readyStockCounter < 12) {
                    $status = 'available';
                    $readyStockCounter++;
                } elseif ($progressCounter < 5) {
                    $status = 'on_progress';
                    $progressCounter++;
                }

                Unit::create([
                    'project_id' => $project->id,
                    'unit_name' => $config['type'] . ' - Unit ' . str_pad($unitCounter, 3, '0', STR_PAD_LEFT),
                    'unit_type' => $config['type'],
                    'area' => $config['area'],
                    'price' => $config['price'],
                    'status' => $status,
                    'description' => 'Unit berkualitas dengan lokasi strategis',
                ]);

                $unitCounter++;
            }
        }

        // Create Sales (9 sold units)
        $soldUnits = Unit::where('project_id', $project->id)
            ->where('status', 'sold')
            ->get();

        foreach ($soldUnits as $index => $unit) {
            Sale::create([
                'project_id' => $project->id,
                'unit_id' => $unit->id,
                'buyer_name' => 'Pembeli ' . ($index + 1),
                'buyer_phone' => '08' . rand(10000000000, 99999999999),
                'buyer_email' => 'buyer' . ($index + 1) . '@email.com',
                'sale_date' => now()->subDays(rand(1, 180)),
                'sale_price' => $unit->price,
                'down_payment' => $unit->price * 0.3,
                'payment_status' => 'partial',
                'notes' => 'Penjualan unit ' . $unit->unit_name,
            ]);
        }

        // Create Finances - Cash In
        Finance::create([
            'project_id' => $project->id,
            'type' => 'cash_in',
            'category' => 'penjualan',
            'description' => 'Penjualan 9 unit properti',
            'amount' => 10857364000.00,
            'transaction_date' => now(),
            'payment_method' => 'Transfer',
            'notes' => 'Total penjualan dari 9 unit terjual',
            'created_by' => $admin->id,
        ]);

        Finance::create([
            'project_id' => $project->id,
            'type' => 'cash_in',
            'category' => 'pemasukan_lain',
            'description' => 'Bunga investasi',
            'amount' => 250000000.00,
            'transaction_date' => now(),
            'payment_method' => 'Transfer',
            'created_by' => $admin->id,
        ]);

        // Create Finances - Cash Out - Modal
        Finance::create([
            'project_id' => $project->id,
            'type' => 'cash_out',
            'category' => 'modal',
            'description' => 'Modal awal proyek',
            'amount' => 3450404000.00,
            'transaction_date' => '2024-01-15',
            'payment_method' => 'Transfer',
            'notes' => 'Investasi awal untuk pembangunan',
            'created_by' => $superAdmin->id,
        ]);

        // Create Finances - Cash Out - Lainnya
        Finance::create([
            'project_id' => $project->id,
            'type' => 'cash_out',
            'category' => 'tanah',
            'description' => 'Pembayaran tanah',
            'amount' => 1500000000.00,
            'transaction_date' => '2024-01-20',
            'payment_method' => 'Transfer',
            'created_by' => $admin->id,
        ]);

        Finance::create([
            'project_id' => $project->id,
            'type' => 'cash_out',
            'category' => 'konstruksi',
            'description' => 'Biaya konstruksi fase 1',
            'amount' => 1850000000.00,
            'transaction_date' => '2024-02-01',
            'payment_method' => 'Transfer',
            'created_by' => $admin->id,
        ]);

        Finance::create([
            'project_id' => $project->id,
            'type' => 'cash_out',
            'category' => 'pajak',
            'description' => 'Pajak properti dan perizinan',
            'amount' => 200000000.00,
            'transaction_date' => '2024-02-15',
            'payment_method' => 'Transfer',
            'created_by' => $admin->id,
        ]);

        Finance::create([
            'project_id' => $project->id,
            'type' => 'cash_out',
            'category' => 'marketing',
            'description' => 'Biaya marketing dan promosi',
            'amount' => 300000000.00,
            'transaction_date' => '2024-03-01',
            'payment_method' => 'Transfer',
            'created_by' => $admin->id,
        ]);

        Finance::create([
            'project_id' => $project->id,
            'type' => 'cash_out',
            'category' => 'overhead',
            'description' => 'Biaya overhead operasional',
            'amount' => 250853060.00,
            'transaction_date' => '2024-03-05',
            'payment_method' => 'Transfer',
            'created_by' => $admin->id,
        ]);

        Finance::create([
            'project_id' => $project->id,
            'type' => 'cash_out',
            'category' => 'administrasi',
            'description' => 'Biaya administrasi dan legal',
            'amount' => 200000000.00,
            'transaction_date' => '2024-03-10',
            'payment_method' => 'Transfer',
            'created_by' => $admin->id,
        ]);

        // Create Project Progress
        ProjectProgress::create([
            'project_id' => $project->id,
            'phase' => 'Site Preparation',
            'percentage' => 100,
            'description' => 'Persiapan lokasi dan pembersihan lahan',
            'target_date' => '2024-03-31',
            'actual_date' => '2024-03-30',
            'status' => 'completed',
            'updated_by' => $admin->id,
        ]);

        ProjectProgress::create([
            'project_id' => $project->id,
            'phase' => 'Foundation & Infrastructure',
            'percentage' => 85,
            'description' => 'Pembangunan fondasi dan infrastruktur',
            'target_date' => '2024-08-31',
            'actual_date' => null,
            'status' => 'in_progress',
            'updated_by' => $admin->id,
        ]);

        ProjectProgress::create([
            'project_id' => $project->id,
            'phase' => 'Building Construction',
            'percentage' => 60,
            'description' => 'Konstruksi bangunan rumah',
            'target_date' => '2025-06-30',
            'actual_date' => null,
            'status' => 'in_progress',
            'updated_by' => $admin->id,
        ]);

        ProjectProgress::create([
            'project_id' => $project->id,
            'phase' => 'Finishing & Handover',
            'percentage' => 25,
            'description' => 'Finishing dan penyerahan unit ke pembeli',
            'target_date' => '2026-12-31',
            'actual_date' => null,
            'status' => 'planning',
            'updated_by' => null,
        ]);

        // Create Project Budget Items - Realistic Data for PT. Dian Bangun Negeri
        $budgetItems = [
            // A. BIAYA HARGA DASAR LAHAN
            [
                'category' => 'A. Biaya Harga Dasar Lahan',
                'sub_category' => 'Pembelian Tanah',
                'item_name' => 'Lahan 10 Ha',
                'plan_qty' => 1,
                'plan_unit' => 'Lot',
                'plan_unit_price' => 15000000000,
                'plan_total' => 15000000000,
                'actual_qty' => 1,
                'actual_unit' => 'Lot',
                'actual_unit_price' => 15000000000,
                'actual_total' => 15500000000,
                'notes' => 'Pembelian lahan utama lokasi strategis',
            ],
            [
                'category' => 'A. Biaya Harga Dasar Lahan',
                'sub_category' => 'Pajak dan Biaya Akuisisi',
                'item_name' => 'Pajak Bea Perolehan Hak atas Tanah dan Bangunan',
                'plan_qty' => 1,
                'plan_unit' => 'Paket',
                'plan_unit_price' => 450000000,
                'plan_total' => 450000000,
                'actual_qty' => 1,
                'actual_unit' => 'Paket',
                'actual_unit_price' => 465000000,
                'actual_total' => 465000000,
                'notes' => 'BPHTB dan biaya legal akuisisi lahan',
            ],

            // B. BIAYA PERIJINAN DAN LEGALITAS
            [
                'category' => 'B. Biaya Perijinan dan Legalitas',
                'sub_category' => 'Izin dan Sertifikasi',
                'item_name' => 'Biaya Proses Izin Mendirikan Bangunan (IMB)',
                'plan_qty' => 1,
                'plan_unit' => 'Paket',
                'plan_unit_price' => 75000000,
                'plan_total' => 75000000,
                'actual_qty' => 1,
                'actual_unit' => 'Paket',
                'actual_unit_price' => 85000000,
                'actual_total' => 85000000,
                'notes' => 'Konsultasi dan pengurusan IMB ke pemda',
            ],
            [
                'category' => 'B. Biaya Perijinan dan Legalitas',
                'sub_category' => 'Survei dan Pengukuran',
                'item_name' => 'Biaya Survei dan Pengukuran Lahan',
                'plan_qty' => 1,
                'plan_unit' => 'Paket',
                'plan_unit_price' => 50000000,
                'plan_total' => 50000000,
                'actual_qty' => 1,
                'actual_unit' => 'Paket',
                'actual_unit_price' => 52000000,
                'actual_total' => 52000000,
                'notes' => 'Pengukuran akurat dan peta teknis',
            ],

            // C. BIAYA INFRASTRUKTUR DASAR
            [
                'category' => 'C. Biaya Infrastruktur Dasar',
                'sub_category' => 'Persiapan Lokasi',
                'item_name' => 'Pembersihan dan Pengupasan Lahan',
                'plan_qty' => 10,
                'plan_unit' => 'Ha',
                'plan_unit_price' => 50000000,
                'plan_total' => 500000000,
                'actual_qty' => 10,
                'actual_unit' => 'Ha',
                'actual_unit_price' => 55000000,
                'actual_total' => 550000000,
                'notes' => 'Land clearing dan site preparation',
            ],
            [
                'category' => 'C. Biaya Infrastruktur Dasar',
                'sub_category' => 'Jalan dan Utilitas',
                'item_name' => 'Pembangunan Jalan Akses dan Drainase',
                'plan_qty' => 5,
                'plan_unit' => 'km',
                'plan_unit_price' => 400000000,
                'plan_total' => 2000000000,
                'actual_qty' => 4.5,
                'actual_unit' => 'km',
                'actual_unit_price' => 450000000,
                'actual_total' => 2025000000,
                'notes' => 'Jalan perumahan dan sistem drainase',
            ],
            [
                'category' => 'C. Biaya Infrastruktur Dasar',
                'sub_category' => 'Utilitas Umum',
                'item_name' => 'Instalasi Air Bersih dan Sistem Sanitasi',
                'plan_qty' => 1,
                'plan_unit' => 'Paket',
                'plan_unit_price' => 800000000,
                'plan_total' => 800000000,
                'actual_qty' => 1,
                'actual_unit' => 'Paket',
                'actual_unit_price' => 850000000,
                'actual_total' => 850000000,
                'notes' => 'Sistem utility water dan sewerage',
            ],

            // D. BIAYA KONSTRUKSI BANGUNAN
            [
                'category' => 'D. Biaya Konstruksi Bangunan',
                'sub_category' => 'Rumah Tipe A',
                'item_name' => 'Konstruksi Rumah Tipe A (100m²) - 15 Unit',
                'plan_qty' => 15,
                'plan_unit' => 'Unit',
                'plan_unit_price' => 250000000,
                'plan_total' => 3750000000,
                'actual_qty' => 15,
                'actual_unit' => 'Unit',
                'actual_unit_price' => 270000000,
                'actual_total' => 4050000000,
                'notes' => 'Konstruksi bangunan tipe A dengan finishing',
            ],
            [
                'category' => 'D. Biaya Konstruksi Bangunan',
                'sub_category' => 'Rumah Tipe B',
                'item_name' => 'Konstruksi Rumah Tipe B (150m²) - 15 Unit',
                'plan_qty' => 15,
                'plan_unit' => 'Unit',
                'plan_unit_price' => 350000000,
                'plan_total' => 5250000000,
                'actual_qty' => 15,
                'actual_unit' => 'Unit',
                'actual_unit_price' => 380000000,
                'actual_total' => 5700000000,
                'notes' => 'Konstruksi bangunan tipe B dengan finishing',
            ],
            [
                'category' => 'D. Biaya Konstruksi Bangunan',
                'sub_category' => 'Rumah Tipe C',
                'item_name' => 'Konstruksi Rumah Tipe C (200m²) - 14 Unit',
                'plan_qty' => 14,
                'plan_unit' => 'Unit',
                'plan_unit_price' => 450000000,
                'plan_total' => 6300000000,
                'actual_qty' => 14,
                'actual_unit' => 'Unit',
                'actual_unit_price' => 480000000,
                'actual_total' => 6720000000,
                'notes' => 'Konstruksi bangunan tipe C dengan finishing',
            ],

            // E. BIAYA MARKETING DAN PENJUALAN
            [
                'category' => 'E. Biaya Marketing dan Penjualan',
                'sub_category' => 'Kampanye Marketing',
                'item_name' => 'Iklan, Promosi, dan Branding',
                'plan_qty' => 1,
                'plan_unit' => 'Paket',
                'plan_unit_price' => 300000000,
                'plan_total' => 300000000,
                'actual_qty' => 1,
                'actual_unit' => 'Paket',
                'actual_unit_price' => 280000000,
                'actual_total' => 280000000,
                'notes' => 'Digital marketing, billboard, event',
            ],
            [
                'category' => 'E. Biaya Marketing dan Penjualan',
                'sub_category' => 'Sales Office',
                'item_name' => 'Pembangunan Sales Office dan Display Unit',
                'plan_qty' => 1,
                'plan_unit' => 'Paket',
                'plan_unit_price' => 150000000,
                'plan_total' => 150000000,
                'actual_qty' => 1,
                'actual_unit' => 'Paket',
                'actual_unit_price' => 165000000,
                'actual_total' => 165000000,
                'notes' => 'Sales office dan 2 unit display',
            ],

            // F. BIAYA OVERHEAD DAN MANAJEMEN
            [
                'category' => 'F. Biaya Overhead dan Manajemen',
                'sub_category' => 'Tim Manajemen Proyek',
                'item_name' => 'Gaji dan Tunjangan Tim Manajemen (24 bulan)',
                'plan_qty' => 24,
                'plan_unit' => 'Bulan',
                'plan_unit_price' => 50000000,
                'plan_total' => 1200000000,
                'actual_qty' => 20,
                'actual_unit' => 'Bulan',
                'actual_unit_price' => 55000000,
                'actual_total' => 1100000000,
                'notes' => 'PM, QS, Arsitek, Admin staff',
            ],
            [
                'category' => 'F. Biaya Overhead dan Manajemen',
                'sub_category' => 'Operasional Kantor',
                'item_name' => 'Biaya Operasional Kantor Proyek',
                'plan_qty' => 24,
                'plan_unit' => 'Bulan',
                'plan_unit_price' => 25000000,
                'plan_total' => 600000000,
                'actual_qty' => 20,
                'actual_unit' => 'Bulan',
                'actual_unit_price' => 30000000,
                'actual_total' => 600000000,
                'notes' => 'Sewa kantor, listrik, internet, asuransi',
            ],
        ];

        foreach ($budgetItems as $item) {
            ProjectBudgetItem::create([
                'project_id' => $project->id,
                'category' => $item['category'],
                'sub_category' => $item['sub_category'],
                'item_name' => $item['item_name'],
                'plan_qty' => $item['plan_qty'],
                'plan_unit' => $item['plan_unit'],
                'plan_unit_price' => $item['plan_unit_price'],
                'plan_total' => $item['plan_total'],
                'actual_qty' => $item['actual_qty'],
                'actual_unit' => $item['actual_unit'],
                'actual_unit_price' => $item['actual_unit_price'],
                'actual_total' => $item['actual_total'],
                'notes' => $item['notes'],
            ]);
        }
    }
}

