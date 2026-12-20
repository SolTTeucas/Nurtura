<?php

use App\Models\PlantingCycle;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function dbCycle(User $user): PlantingCycle
{
    $farm = $user->farms()->create([
        'name' => 'Lahan Dash',
        'location' => 'Sukamaju',
        'land_area' => 1,
        'land_area_unit' => 'ha',
        'soil_type' => 'Lempung',
        'irrigation_type' => 'Pompa',
    ]);

    return $farm->plantingCycles()->create([
        'crop_name' => 'Padi',
        'planting_date' => '2026-05-01',
        'status' => 'active',
    ]);
}

function dbSeed(PlantingCycle $cycle): void
{
    $cycle->expenses()->create([
        'category' => 'Pupuk', 'expense_date' => '2026-06-01', 'description' => 'Urea',
        'quantity' => 100, 'unit' => 'kg', 'unit_price' => 2500, // 250.000
    ]);
    $cycle->expenses()->create([
        'category' => 'Benih', 'expense_date' => '2026-06-10', 'description' => 'Benih',
        'quantity' => 50, 'unit' => 'kg', 'unit_price' => 15000, // 750.000
    ]);

    $kg = $cycle->harvests()->create(['harvest_date' => '2026-09-05', 'quantity' => 1000, 'unit' => 'kg']);
    $cycle->harvests()->create(['harvest_date' => '2026-09-06', 'quantity' => 2, 'unit' => 'ton']);

    $kg->sales()->create([
        'sale_date' => '2026-09-10', 'quantity_sold' => 400, 'unit_price' => 6000, // 2.400.000
        'payment_status' => 'unpaid',
    ]);
}

it('INT-12: menghitung pendapatan, biaya, dan keuntungan dengan benar', function () {
    $user = User::factory()->create();
    dbSeed(dbCycle($user));

    $res = $this->actingAs($user)->getJson('/backend/dashboard')->assertOk();

    expect((float) $res->json('totals.revenue'))->toBe(2400000.0);
    expect((float) $res->json('totals.expenses'))->toBe(1000000.0);
    expect((float) $res->json('totals.profit'))->toBe(1400000.0);
    expect((float) $res->json('expenses_by_category.Pupuk'))->toBe(250000.0);
    expect((float) $res->json('expenses_by_category.Benih'))->toBe(750000.0);
});

it('total panen dipisah per satuan, tidak menjumlahkan kg dan ton', function () {
    $user = User::factory()->create();
    dbSeed(dbCycle($user));

    $res = $this->actingAs($user)->getJson('/backend/dashboard')->assertOk();

    expect((float) $res->json('harvest_by_unit.kg'))->toBe(1000.0);
    expect((float) $res->json('harvest_by_unit.ton'))->toBe(2.0);
    expect((float) $res->json('sold_by_unit.kg'))->toBe(400.0);
});

it('filter rentang tanggal konsisten untuk pendapatan dan biaya', function () {
    $user = User::factory()->create();
    dbSeed(dbCycle($user));

    // hanya Juni: biaya 1.000.000, belum ada penjualan
    $res = $this->actingAs($user)->getJson('/backend/dashboard?from=2026-06-01&to=2026-06-30')->assertOk();
    expect((float) $res->json('totals.expenses'))->toBe(1000000.0);
    expect((float) $res->json('totals.revenue'))->toBe(0.0);
    expect((float) $res->json('totals.profit'))->toBe(-1000000.0);

    // hanya September: penjualan 2.400.000, tanpa biaya
    $res = $this->actingAs($user)->getJson('/backend/dashboard?from=2026-09-01&to=2026-09-30')->assertOk();
    expect((float) $res->json('totals.revenue'))->toBe(2400000.0);
    expect((float) $res->json('totals.expenses'))->toBe(0.0);
});

it('rentang tanggal terbalik ditolak', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->getJson('/backend/dashboard?from=2026-09-30&to=2026-09-01')
        ->assertStatus(422)->assertJsonValidationErrors('to');
});

it('dashboard hanya menghitung data milik user yang login', function () {
    $a = User::factory()->create();
    $b = User::factory()->create();
    dbSeed(dbCycle($a));

    $res = $this->actingAs($b)->getJson('/backend/dashboard')->assertOk();

    expect((float) $res->json('totals.revenue'))->toBe(0.0);
    expect((float) $res->json('totals.expenses'))->toBe(0.0);
    expect($res->json('counts.farms'))->toBe(0);
});

it('tamu ditolak', function () {
    $this->getJson('/backend/dashboard')->assertUnauthorized();
});