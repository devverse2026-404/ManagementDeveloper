<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['nama_kategori' => 'Pendapatan', 'tipe' => 'cash_in', 'parent_id' => null],
            ['nama_kategori' => 'Unit Rumah', 'tipe' => 'cash_in', 'parent_id' => 1],
            ['nama_kategori' => 'Modal', 'tipe' => 'cash_in', 'parent_id' => 1],
            ['nama_kategori' => 'Pengeluaran', 'tipe' => 'cash_out', 'parent_id' => null],
            ['nama_kategori' => 'HPP', 'tipe' => 'cash_out', 'parent_id' => 4],
            ['nama_kategori' => 'Lahan', 'tipe' => 'cash_out', 'parent_id' => 5],
            ['nama_kategori' => 'Legalitas', 'tipe' => 'cash_out', 'parent_id' => 5],
            ['nama_kategori' => 'Konstruksi', 'tipe' => 'cash_out', 'parent_id' => 5],
            ['nama_kategori' => 'Overhead', 'tipe' => 'cash_out', 'parent_id' => 4],
            ['nama_kategori' => 'Inventaris', 'tipe' => 'cash_out', 'parent_id' => 9],
            ['nama_kategori' => 'Operasional', 'tipe' => 'cash_out', 'parent_id' => 9],
        ];

        foreach ($categories as $category) {
            \App\Models\Category::create($category);
        }
    }
}
