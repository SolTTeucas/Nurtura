<?php

namespace Database\Seeders;

use App\Models\Farm;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Petani Tes',
            'email' => 'petani@nurtura.test',
            'password' => 'password',
        ]);

        // ===== Lahan A - Sukamaju: 1 siklus selesai + 1 siklus aktif =====
        $a = Farm::create([
            'user_id' => $user->id,
            'name' => 'Lahan A',
            'location' => 'Sukamaju',
            'land_area' => 2.5,
            'land_area_unit' => 'ha',
            'soil_type' => 'Lempung',
            'irrigation_type' => 'Irigasi teknis',
        ]);

        $a->plantingCycles()->create([
            'crop_name' => 'Padi',
            'crop_variety' => 'Ciherang',
            'planting_date' => '2026-05-01',
            'planting_end_date' => '2026-05-10',
            'actual_end_date' => '2026-09-05',
            'status' => 'completed',
        ]);

        $a1 = $a->plantingCycles()->create([
            'crop_name' => 'Padi',
            'crop_variety' => 'Inpari 32',
            'planting_date' => '2026-11-01',
            'planting_end_date' => '2026-11-12',
            'status' => 'active',
        ]);
        $a1->inputs()->createMany([
            ['input_type' => 'fertilizer', 'name' => 'Urea', 'quantity' => 100, 'unit' => 'kg', 'notes' => 'Pemupukan awal'],
            ['input_type' => 'fertilizer', 'name' => 'NPK Phonska', 'quantity' => 150, 'unit' => 'kg', 'notes' => null],
            ['input_type' => 'pesticide', 'name' => 'Insektisida Regent', 'quantity' => 2, 'unit' => 'liter', 'notes' => 'Wereng'],
        ]);
        $a1->expenses()->createMany([
            ['category' => 'Benih', 'expense_date' => '2026-10-28', 'description' => 'Benih Inpari 32', 'quantity' => 50, 'unit' => 'kg', 'unit_price' => 15000],
            ['category' => 'Pupuk', 'expense_date' => '2026-11-05', 'description' => 'Urea', 'quantity' => 100, 'unit' => 'kg', 'unit_price' => 2500],
            ['category' => 'Tenaga Kerja', 'expense_date' => '2026-11-02', 'description' => 'Buruh tanam', 'quantity' => 10, 'unit' => 'orang', 'unit_price' => 100000],
        ]);

        // ===== Lahan B - Cikembar: 1 siklus aktif (cabai) =====
        $b = Farm::create([
            'user_id' => $user->id,
            'name' => 'Lahan B',
            'location' => 'Cikembar',
            'land_area' => 1.2,
            'land_area_unit' => 'ha',
            'soil_type' => 'Andosol',
            'irrigation_type' => 'Pompa',
        ]);

        $b1 = $b->plantingCycles()->create([
            'crop_name' => 'Cabai',
            'crop_variety' => 'Cabai Rawit',
            'planting_date' => '2026-11-20',
            'planting_end_date' => '2026-12-01',
            'status' => 'active',
        ]);
        $b1->inputs()->createMany([
            ['input_type' => 'fertilizer', 'name' => 'Pupuk Kandang', 'quantity' => 20, 'unit' => 'sak', 'notes' => null],
            ['input_type' => 'pesticide', 'name' => 'Fungisida Antracol', 'quantity' => 1, 'unit' => 'kg', 'notes' => 'Cegah busuk'],
        ]);
        $b1->expenses()->createMany([
            ['category' => 'Benih', 'expense_date' => '2026-11-15', 'description' => 'Bibit cabai', 'quantity' => 2000, 'unit' => 'buah', 'unit_price' => 500],
            ['category' => 'Irigasi', 'expense_date' => '2026-12-03', 'description' => 'Bensin pompa', 'quantity' => 20, 'unit' => 'liter', 'unit_price' => 10000],
        ]);

        // ===== Lahan C - Babakan Pari: siklus belum dimulai =====
        $c = Farm::create([
            'user_id' => $user->id,
            'name' => 'Lahan C',
            'location' => 'Babakan Pari',
            'land_area' => 3000,
            'land_area_unit' => 'm2',
            'soil_type' => 'Aluvial',
            'irrigation_type' => 'Tadah hujan',
        ]);

        $c->plantingCycles()->create([
            'crop_name' => 'Padi',
            'crop_variety' => 'IR 64',
            'planting_date' => '2027-01-10',
            'planting_end_date' => '2027-01-20',
            'status' => 'planned',
        ]);
    }
}