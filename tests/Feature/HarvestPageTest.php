<?php

use App\Models\Harvest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function hpHarvest(User $user, string $farmName, float $qty = 1000): Harvest
{
    $farm = $user->farms()->create([
        'name' => $farmName,
        'location' => 'Sukamaju',
        'land_area' => 1,
        'land_area_unit' => 'ha',
        'soil_type' => 'Lempung',
        'irrigation_type' => 'Pompa',
    ]);

    $cycle = $farm->plantingCycles()->create([
        'crop_name' => 'Padi',
        'crop_variety' => 'Ciherang',
        'planting_date' => '2026-05-01',
        'status' => 'active',
    ]);

    return $cycle->harvests()->create([
        'harvest_date' => '2026-09-05',
        'quantity' => $qty,
        'unit' => 'kg',
        'quality_grade' => 'Baik',
    ]);
}

it('tamu diarahkan ke login', function () {
    $this->get('/harvests')->assertRedirect(route('login'));
});

it('halaman panen hanya menampilkan data milik user yang login', function () {
    $this->withoutVite();

    $a = User::factory()->create();
    $b = User::factory()->create();
    hpHarvest($a, 'Lahan Uji A');
    hpHarvest($b, 'Lahan Uji B');

    $this->actingAs($a)->get('/harvests')
        ->assertOk()
        ->assertSee('Lahan Uji A')
        ->assertDontSee('Lahan Uji B')
        ->assertViewHas('harvests', fn ($h) => count($h) === 1);
});

it('status panen dan penjualan dipetakan dari database', function () {
    $this->withoutVite();

    $user = User::factory()->create();
    $harvest = hpHarvest($user, 'Lahan Uji A');
    $harvest->sales()->create([
        'sale_date' => '2026-09-10',
        'quantity_sold' => 400,
        'unit_price' => 6000,
        'gross_amount' => 0,
        'buyer_name' => 'Tengkulak',
        'payment_status' => 'paid',
    ]);

    $this->actingAs($user)->get('/harvests')
        ->assertOk()
        ->assertViewHas('harvests', fn ($h) => $h[0]['status'] === 'Terjual Sebagian')
        ->assertViewHas('sales', fn ($s) => $s[0]['status'] === 'Lunas' && $s[0]['total'] === 2400000.0);
});