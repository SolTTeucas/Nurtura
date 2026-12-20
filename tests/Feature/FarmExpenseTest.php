<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function feCycle(User $user)
{
    $farm = $user->farms()->create([
        'name' => 'Lahan Tes',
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

function feExpense(array $override = []): array
{
    return array_merge([
        'category' => 'Pupuk',
        'expense_date' => '2026-11-05',
        'description' => 'Urea',
        'quantity' => 100,
        'unit' => 'kg',
        'unit_price' => 2500,
    ], $override);
}

it('menyimpan banyak pengeluaran dan menghitung amount di server', function () {
    $user = User::factory()->create();
    $cycle = feCycle($user);

    $this->actingAs($user)->postJson('/backend/expenses', [
        'planting_cycle_id' => $cycle->id,
        'expenses' => [
            feExpense(['amount' => 1]),
            feExpense(['category' => 'Benih', 'description' => 'Benih', 'quantity' => 50, 'unit_price' => 15000]),
        ],
    ])->assertCreated();

    expect($cycle->expenses()->count())->toBe(2);
    expect($cycle->total_expenses)->toBe(1000000.0); // 250.000 + 750.000
});

it('menerima item_name sebagai alias description', function () {
    $user = User::factory()->create();
    $cycle = feCycle($user);

    $row = feExpense();
    unset($row['description']);
    $row['item_name'] = 'Urea alias';

    $this->actingAs($user)->postJson('/backend/expenses', [
        'planting_cycle_id' => $cycle->id,
        'expenses' => [$row],
    ])->assertCreated();

    expect($cycle->expenses()->first()->description)->toBe('Urea alias');
});

it('menolak kategori yang tidak dikenal', function () {
    $user = User::factory()->create();
    $cycle = feCycle($user);

    $this->actingAs($user)->postJson('/backend/expenses', [
        'planting_cycle_id' => $cycle->id,
        'expenses' => [feExpense(['category' => 'Salah'])],
    ])->assertStatus(422);

    expect($cycle->expenses()->count())->toBe(0);
});

it('satu baris tidak valid membatalkan seluruh simpanan', function () {
    $user = User::factory()->create();
    $cycle = feCycle($user);

    $this->actingAs($user)->postJson('/backend/expenses', [
        'planting_cycle_id' => $cycle->id,
        'expenses' => [feExpense(), feExpense(['quantity' => 0])],
    ])->assertStatus(422);

    expect($cycle->expenses()->count())->toBe(0);
});

it('tidak bisa menambah pengeluaran ke siklus milik user lain', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $cycle = feCycle($owner);

    $this->actingAs($other)->postJson('/backend/expenses', [
        'planting_cycle_id' => $cycle->id,
        'expenses' => [feExpense()],
    ])->assertForbidden();

    expect($cycle->expenses()->count())->toBe(0);
});

it('update menghitung ulang amount dan user lain mendapat 404', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $cycle = feCycle($owner);
    $expense = $cycle->expenses()->create(feExpense());

    $this->actingAs($owner)->putJson("/backend/expenses/{$expense->id}", feExpense(['quantity' => 200]))->assertOk();
    expect((float) $expense->fresh()->amount)->toBe(500000.0);

    $this->actingAs($other)->putJson("/backend/expenses/{$expense->id}", feExpense())->assertNotFound();
    $this->actingAs($other)->deleteJson("/backend/expenses/{$expense->id}")->assertNotFound();
});

it('lahan baru menyimpan siklus pertama, input, dan jadwal panen dalam satu transaksi', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->postJson('/backend/farms', [
        'farm_name' => 'Lahan Baru', // alias dari name
        'location' => 'Cikembar',
        'land_area' => 2,
        'land_area_unit' => 'ha',
        'soil_type' => 'Andosol',
        'irrigation_type' => 'Pompa',
        'crop_name' => 'Cabai',
        'planting_date' => '2020-01-01',
        'inputs' => [['input_type' => 'fertilizer', 'name' => 'Urea', 'quantity' => 10, 'unit' => 'kg']],
        'harvest_schedule' => ['start_date' => '2020-06-01', 'expected_yield' => 500, 'unit' => 'kg'],
    ])->assertCreated();

    $farm = $user->farms()->first();
    expect($farm->name)->toBe('Lahan Baru');

    $cycle = $farm->plantingCycles()->first();
    expect($cycle->status)->toBe('active');
    expect($cycle->inputs()->count())->toBe(1);
    expect($cycle->harvestSchedules()->count())->toBe(1);
});

it('tanggal tanam di masa depan membuat siklus berstatus planned', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->postJson('/backend/farms', [
        'name' => 'Lahan Depan',
        'location' => 'Cikembar',
        'land_area' => 1,
        'land_area_unit' => 'ha',
        'soil_type' => 'Aluvial',
        'irrigation_type' => 'Tadah hujan',
        'crop_name' => 'Padi',
        'planting_date' => '2099-01-01',
    ])->assertCreated();

    expect($user->farms()->first()->plantingCycles()->first()->status)->toBe('planned');
});

it('lahan milik user lain mengembalikan 404', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $cycle = feCycle($owner);

    $this->actingAs($other)->getJson("/backend/farms/{$cycle->farm_id}")->assertNotFound();
});