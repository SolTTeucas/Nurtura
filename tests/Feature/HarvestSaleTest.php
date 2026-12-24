<?php

use App\Models\Harvest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function hsHarvest(User $user, float $qty = 1000): Harvest
{
    $farm = $user->farms()->create([
        'name' => 'Lahan Tes',
        'location' => 'Sukamaju',
        'land_area' => 1,
        'land_area_unit' => 'ha',
        'soil_type' => 'Lempung',
        'irrigation_type' => 'Pompa',
    ]);

    $cycle = $farm->plantingCycles()->create([
        'crop_name' => 'Padi',
        'planting_date' => '2026-05-01',
        'status' => 'active',
    ]);

    return $cycle->harvests()->create([
        'harvest_date' => '2026-09-05',
        'quantity' => $qty,
        'unit' => 'kg',
    ]);
}

function hsSale(array $override = []): array
{
    return array_merge([
        'sale_date' => '2026-09-10',
        'quantity_sold' => 400,
        'unit_price' => 6000,
        'buyer_name' => 'Tengkulak',
        'payment_status' => 'unpaid',
    ], $override);
}

it('menyimpan penjualan dan menghitung gross_amount di server', function () {
    $user = User::factory()->create();
    $harvest = hsHarvest($user);

    $this->actingAs($user)
        ->postJson("/backend/harvests/{$harvest->id}/sales", hsSale(['gross_amount' => 1]))
        ->assertCreated();

    $sale = $harvest->sales()->first();
    expect((float) $sale->gross_amount)->toBe(2400000.0);
    expect($harvest->fresh()->availability_status)->toBe('Terjual Sebagian');
    expect($harvest->fresh()->remaining_quantity)->toBe(600.0);
});

it('menolak penjualan yang melebihi sisa panen', function () {
    $user = User::factory()->create();
    $harvest = hsHarvest($user);

    $this->actingAs($user)
        ->postJson("/backend/harvests/{$harvest->id}/sales", hsSale(['quantity_sold' => 1000.01]))
        ->assertStatus(422)
        ->assertJsonValidationErrors('quantity_sold');

    expect($harvest->sales()->count())->toBe(0);
});

it('menolak penjualan kedua yang membuat total melebihi panen', function () {
    $user = User::factory()->create();
    $harvest = hsHarvest($user);

    $this->actingAs($user)->postJson("/backend/harvests/{$harvest->id}/sales", hsSale(['quantity_sold' => 700]))->assertCreated();
    $this->actingAs($user)->postJson("/backend/harvests/{$harvest->id}/sales", hsSale(['quantity_sold' => 301]))->assertStatus(422);

    expect($harvest->sales()->count())->toBe(1);
});

it('status menjadi Terjual saat seluruh panen terjual', function () {
    $user = User::factory()->create();
    $harvest = hsHarvest($user);

    $this->actingAs($user)
        ->postJson("/backend/harvests/{$harvest->id}/sales", hsSale(['quantity_sold' => 1000]))
        ->assertCreated();

    expect($harvest->fresh()->availability_status)->toBe('Terjual');
});

it('status paid mengisi paid_amount sama dengan total', function () {
    $user = User::factory()->create();
    $harvest = hsHarvest($user);

    $this->actingAs($user)
        ->postJson("/backend/harvests/{$harvest->id}/sales", hsSale(['payment_status' => 'paid']))
        ->assertCreated();

    expect((float) $harvest->sales()->first()->paid_amount)->toBe(2400000.0);
});

it('partially_paid wajib paid_amount di antara 0 dan total', function () {
    $user = User::factory()->create();
    $harvest = hsHarvest($user);
    $url = "/backend/harvests/{$harvest->id}/sales";

    $this->actingAs($user)->postJson($url, hsSale(['payment_status' => 'partially_paid']))->assertStatus(422);
    $this->actingAs($user)->postJson($url, hsSale(['payment_status' => 'partially_paid', 'paid_amount' => 2400000]))->assertStatus(422);
    $this->actingAs($user)->postJson($url, hsSale(['payment_status' => 'partially_paid', 'paid_amount' => 1000000]))->assertCreated();
});

it('mengubah penjualan mengabaikan jumlah penjualan itu sendiri', function () {
    $user = User::factory()->create();
    $harvest = hsHarvest($user);
    $sale = $harvest->sales()->create(hsSale() + ['gross_amount' => 0]);

    $this->actingAs($user)->putJson("/backend/sales/{$sale->id}", hsSale(['quantity_sold' => 1000]))->assertOk();
    $this->actingAs($user)->putJson("/backend/sales/{$sale->id}", hsSale(['quantity_sold' => 1001]))->assertStatus(422);
});

it('panen tidak bisa dikurangi di bawah jumlah yang sudah terjual', function () {
    $user = User::factory()->create();
    $harvest = hsHarvest($user);
    $harvest->sales()->create(hsSale(['quantity_sold' => 400]) + ['gross_amount' => 0]);

    $payload = ['harvest_date' => '2026-09-05', 'unit' => 'kg'];

    $this->actingAs($user)->putJson("/backend/harvests/{$harvest->id}", $payload + ['quantity' => 399])->assertStatus(422);
    $this->actingAs($user)->putJson("/backend/harvests/{$harvest->id}", $payload + ['quantity' => 400])->assertOk();
});

it('panen yang sudah punya penjualan tidak bisa dihapus', function () {
    $user = User::factory()->create();
    $harvest = hsHarvest($user);
    $harvest->sales()->create(hsSale() + ['gross_amount' => 0]);

    $this->actingAs($user)->deleteJson("/backend/harvests/{$harvest->id}")->assertStatus(422);
    expect(Harvest::find($harvest->id))->not->toBeNull();
});

it('panen tanpa penjualan bisa dihapus', function () {
    $user = User::factory()->create();
    $harvest = hsHarvest($user);

    $this->actingAs($user)->deleteJson("/backend/harvests/{$harvest->id}")->assertNoContent();
    expect(Harvest::find($harvest->id))->toBeNull();
});

it('user lain tidak bisa melihat, menjual, atau menghapus panen orang lain', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $harvest = hsHarvest($owner);

    $this->actingAs($other)->getJson("/backend/harvests/{$harvest->id}")->assertNotFound();
    $this->actingAs($other)->postJson("/backend/harvests/{$harvest->id}/sales", hsSale())->assertNotFound();
    $this->actingAs($other)->deleteJson("/backend/harvests/{$harvest->id}")->assertNotFound();
});

it('tamu ditolak', function () {
    $this->getJson('/backend/harvests')->assertUnauthorized();
});