@extends('layouts.app')

@section('title', 'Detail Lahan - Nurtura')

@section('content')

@php
    use Carbon\Carbon;

    /*
    |--------------------------------------------------------------------------
    | FARM AND PLANTING CYCLE DATA
    |--------------------------------------------------------------------------
    */

    $allCycles = $farm->plantingCycles
        ->sortByDesc('planting_date')
        ->values();

    $requestedCycleId = request()->query('cycle');

    $cycle = $requestedCycleId
        ? $allCycles->firstWhere('id', (int) $requestedCycleId)
        : null;

    $cycle = $cycle
        ?? $allCycles->where('status', 'active')->first()
        ?? $allCycles->first();

    $formatArea = function ($farm) {
        $area = (float) $farm->land_area;

        if ($farm->land_area_unit === 'm2') {
            return number_format($area, 0, ',', '.') . ' m²';
        }

        return number_format($area, 2, ',', '.') . ' Ha';
    };

    $formatRupiah = function ($amount) {
        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    };

    $statusLabels = [
        'active' => 'Aktif',
        'planned' => 'Direncanakan',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];

    $cycleStatus = $cycle
        ? ($statusLabels[$cycle->status] ?? ucfirst($cycle->status))
        : 'Belum Ada Siklus';

    /*
    |--------------------------------------------------------------------------
    | ACTIVITY RECORDS
    |--------------------------------------------------------------------------
    */

    $activities = [
        'preparation' => [],
        'planting' => [],
        'growth' => [],
        'harvest' => [],
    ];

    /*
    |--------------------------------------------------------------------------
    | HARVEST SCHEDULES AND DATE FORMATTER
    |--------------------------------------------------------------------------
    */

    $harvestSchedules = collect();

    $formatDate = function ($date) {
        return $date
            ? Carbon::parse($date)->translatedFormat('d F Y')
            : null;
    };

    if ($cycle) {
        foreach ($cycle->activities as $activity) {
            $phaseKey = $activity->phase_key;

            $phase = array_key_exists($phaseKey, $activities)
                ? $phaseKey
                : 'growth';

            $activities[$phase][] = [
                'name' => $activity->title,
                'date' => $activity->activity_date
                    ? $activity->activity_date->translatedFormat('d F Y')
                    : '-',
                'description' => $activity->description ?? 'Tidak ada deskripsi.',
            ];
        }

        $harvestSchedules = $cycle->harvestSchedules
            ->sortBy('start_date')
            ->values();
    }

    /*
    |--------------------------------------------------------------------------
    | AUTOMATIC PREPARATION SCHEDULE
    |--------------------------------------------------------------------------
    */

    $preparationStart = null;
    $preparationEnd = null;
    $today = Carbon::today();

    if ($cycle && $cycle->planting_date) {
        $preparationStart = Carbon::parse($cycle->planting_date)
            ->subDays(7);

        $preparationEnd = Carbon::parse($cycle->planting_date)
            ->subDay();
    }

    /*
    |--------------------------------------------------------------------------
    | PHASE PRESENTATION
    |--------------------------------------------------------------------------
    */

    $phases = [];

    if ($cycle) {
        $phaseDefinitions = [
            [
                'id' => 'preparation',
                'number' => '01',
                'name' => 'Persiapan Lahan',
                'description' => 'Pengolahan tanah dan persiapan kebutuhan awal.',
            ],
            [
                'id' => 'planting',
                'number' => '02',
                'name' => 'Penanaman',
                'description' => 'Penanaman bibit dan pencatatan awal budidaya.',
            ],
            [
                'id' => 'growth',
                'number' => '03',
                'name' => 'Masa Pertumbuhan',
                'description' => 'Pemeliharaan tanaman dan pemantauan kondisi lahan.',
            ],
            [
                'id' => 'harvest',
                'number' => '04',
                'name' => 'Masa Panen',
                'description' => 'Pencatatan hasil panen dan produksi.',
            ],
        ];

        foreach ($phaseDefinitions as $index => $definition) {

            if ($definition['id'] === 'preparation') {

                if (!$preparationStart || !$preparationEnd) {
                    $phaseStatus = 'upcoming';
                } elseif ($cycle->status === 'completed') {
                    $phaseStatus = 'completed';
                } elseif ($today->lt($preparationStart)) {
                    $phaseStatus = 'upcoming';
                } elseif ($today->lte($preparationEnd)) {
                    $phaseStatus = 'active';
                } else {
                    $phaseStatus = 'completed';
                }

            } elseif ($cycle->status === 'completed') {

                $phaseStatus = 'completed';

            } elseif (
                $cycle->status === 'planned'
                || $cycle->status === 'cancelled'
            ) {

                $phaseStatus = 'upcoming';

            } else {

                $phaseStatus = $index < 2
                    ? 'completed'
                    : ($index === 2 ? 'active' : 'upcoming');
            }

            $phaseStatusLabel = match ($phaseStatus) {
                'completed' => 'Selesai',
                'active' => 'Berlangsung',
                default => 'Terjadwal',
            };

            $definition['status'] = $phaseStatus;
            $definition['status_label'] = $phaseStatusLabel;

            $definition['activity_count'] = count(
                $activities[$definition['id']]
            );

            switch ($definition['id']) {

                case 'preparation':

                    $start = $formatDate($preparationStart);
                    $end = $formatDate($preparationEnd);

                    $definition['date'] = $start && $end
                        ? $start . ' – ' . $end
                        : 'Jadwal belum tersedia';

                    break;

                case 'planting':

                    $start = $formatDate($cycle->planting_date);
                    $end = $formatDate($cycle->planting_end_date);

                    $definition['date'] = $start
                        ? $start . ($end ? ' – ' . $end : '')
                        : 'Jadwal belum tersedia';

                    break;

                case 'growth':

                    $growthStart = $formatDate($cycle->planting_end_date);

                    $firstHarvest = $harvestSchedules->first();

                    $growthEnd = $firstHarvest
                        ? $formatDate($firstHarvest->start_date)
                        : null;

                    $definition['date'] = $growthStart
                        ? $growthStart . ($growthEnd ? ' – ' . $growthEnd : '')
                        : 'Jadwal belum tersedia';

                    break;

                case 'harvest':

                    if ($harvestSchedules->isEmpty()) {
                        $definition['date'] = 'Jadwal panen belum tersedia';
                        break;
                    }

                    $definition['date'] = $harvestSchedules
                        ->map(function ($schedule) use ($formatDate) {

                            $start = $formatDate($schedule->start_date);
                            $end = $formatDate($schedule->end_date);

                            return $start
                                ? $start . ($end ? ' – ' . $end : '')
                                : 'Jadwal belum tersedia';

                        })
                        ->implode(' | ');

                    break;
            }

            $phases[] = $definition;
        }
    }

    $initialPhase = collect($phases)->firstWhere('status', 'active')
        ?? collect($phases)->first();

    $initialPhaseId = $initialPhase['id'] ?? null;

@endphp

<div class="farm-detail-page">

    {{-- PAGE HEADER --}}
    <div class="page-header farm-detail-header">
        <div>
            <a href="{{ route('farms.index') }}" class="farm-back-link">
                <i class="bi bi-arrow-left"></i>
                Kembali ke Daftar Lahan
            </a>

            <div class="farm-detail-title-row">
                <div>
                    <h1 class="page-title">Detail Lahan</h1>
                    <p class="page-description">
                        Informasi lahan dan perkembangan siklus tanam.
                    </p>
                </div>

                <span class="farm-status-badge">
                    <span></span>
                    {{ $cycleStatus }}
                </span>
            </div>
        </div>
    </div>

    {{-- FARM OVERVIEW --}}
    <section class="farm-overview-card">

        <div class="farm-overview-visual">
            @if ($farm->photo_path)
                <img
                    src="{{ asset('storage/' . $farm->photo_path) }}"
                    alt="Foto {{ $farm->name }}"
                    class="farm-overview-photo"
                >
            @else
                <div class="farm-visual-placeholder">
                    <i class="bi bi-image"></i>
                    <span>Foto Lahan</span>
                </div>
            @endif
        </div>

        <div class="farm-overview-content">

            <div class="farm-overview-heading">
                <div>
                    <span class="farm-id-label">
                        ID Lahan #{{ $farm->id }}
                    </span>

                    <h2>{{ $farm->name }}</h2>

                    <p>
                        <i class="bi bi-geo-alt"></i>
                        {{ $farm->location }}
                    </p>
                </div>

                <a
                    href="{{ route('farms.edit', $farm->id) }}"
                    class="farm-edit-button"
                >
                    <i class="bi bi-pencil"></i>
                    Edit Lahan
                </a>
            </div>

            <div class="farm-information-grid">

                <div class="farm-information-item">
                    <span>Luas Lahan</span>
                    <strong>{{ $formatArea($farm) }}</strong>
                </div>

                <div class="farm-information-item">
                    <span>Jenis Tanah</span>
                    <strong>{{ $farm->soil_type }}</strong>
                </div>

                <div class="farm-information-item">
                    <span>Sistem Irigasi</span>
                    <strong>{{ $farm->irrigation_type }}</strong>
                </div>

                <div class="farm-information-item">
                    <span>Komoditas</span>
                    <strong>{{ $cycle?->crop_name ?? 'Belum ada tanaman' }}</strong>
                </div>

            </div>

            <div class="farm-overview-divider"></div>

            <div class="farm-overview-metrics">

                <div class="farm-metric">
                    <span>Biaya Terpakai</span>
                    <strong>
                        {{ $formatRupiah($cycle?->expenses_sum_amount ?? 0) }}
                    </strong>
                    <small>Total pengeluaran siklus</small>
                </div>

                <div class="farm-metric">
                    <span>Estimasi Hasil</span>
                    <strong>Belum tersedia</strong>
                    <small>Target produksi</small>
                </div>

                <div class="farm-metric">
                    <span>Varietas</span>
                    <strong>{{ $cycle?->crop_variety ?? 'Belum ditentukan' }}</strong>
                    <small>{{ $cycle?->crop_name ?? '-' }}</small>
                </div>

            </div>

        </div>
    </section>

    {{-- PLANTING CYCLE --}}
    <section class="planting-cycle-section">

        <div class="section-heading">
            <div>
                <span class="section-eyebrow">AKTIVITAS BUDIDAYA</span>
                <h2>Siklus Tanam</h2>
                <p>
                    Pantau setiap tahap dan catat aktivitas selama proses budidaya.
                </p>
            </div>

            <a
                href="{{ route('cycles.create', $farm->id) }}"
                class="cycle-add-button"
            >
                <i class="bi bi-plus-lg"></i>
                Siklus Tanam Baru
            </a>
        </div>

        {{-- CYCLE HISTORY SELECTOR --}}
        @if ($allCycles->isNotEmpty())

            <div class="cycle-history-section">

                <div class="cycle-history-heading">
                    <div>
                        <h3>Riwayat Siklus Tanam</h3>
                        <p>
                            {{ $allCycles->count() }} siklus tercatat pada lahan ini.
                            Pilih siklus untuk melihat detailnya.
                        </p>
                    </div>
                </div>

                <form
                    method="GET"
                    action="{{ route('farms.show', $farm->id) }}"
                    class="cycle-history-form"
                >
                    <label for="cycleHistorySelect">
                        Pilih Siklus
                    </label>

                    <select
                        name="cycle"
                        id="cycleHistorySelect"
                        class="form-select cycle-history-select"
                        onchange="this.form.submit()"
                    >

                        @foreach ($allCycles as $historyCycle)

                            <option
                                value="{{ $historyCycle->id }}"
                                {{ $cycle && $cycle->id === $historyCycle->id ? 'selected' : '' }}
                            >
                                {{ $historyCycle->crop_name }}
                                @if ($historyCycle->crop_variety)
                                    - {{ $historyCycle->crop_variety }}
                                @endif
                                |
                                {{ $historyCycle->planting_date?->translatedFormat('d M Y') ?? '-' }}
                                |
                                {{ $statusLabels[$historyCycle->status] ?? ucfirst($historyCycle->status) }}
                            </option>

                        @endforeach

                    </select>
                </form>

            </div>

        @endif

        @if ($cycle)

            {{-- CYCLE SUMMARY --}}
            <div class="planting-cycle-summary">

                <div class="cycle-summary-main">
                    <div class="cycle-crop-icon">
                        <i class="bi bi-flower1"></i>
                    </div>

                    <div>
                        <span>Siklus {{ $cycleStatus }}</span>

                        <h3>
                            {{ $cycle->crop_name }}
                            {{ $cycle->crop_variety }}
                        </h3>

                        <p>
                            {{ $cycle->planting_date?->translatedFormat('d F Y') ?? '-' }}

                            <i class="bi bi-arrow-right"></i>

                            {{ $cycle->planting_end_date?->translatedFormat('d F Y') ?? 'Belum ditentukan' }}
                        </p>
                    </div>
                </div>

                <div class="cycle-progress-wrapper">
                    <div class="cycle-progress-label">
                        <span>Status Siklus</span>
                        <strong>{{ $cycleStatus }}</strong>
                    </div>

                    <div class="cycle-progress-track">
                        <div
                            class="cycle-progress-fill"
                            style="width: {{ $cycle->status === 'completed' ? '100' : ($cycle->status === 'active' ? '50' : '0') }}%">
                        </div>
                    </div>

                    <small>
                        Indikator sementara berdasarkan status siklus, bukan persentase waktu.
                    </small>
                </div>

            </div>

            {{-- PHASE TIMELINE --}}
            <div class="phase-section-heading">
                <div>
                    <h3>Tahapan Budidaya</h3>
                    <p>Pilih tahapan untuk melihat catatan aktivitasnya.</p>
                </div>

                <span class="phase-count">
                    {{ count($phases) }} Tahapan
                </span>
            </div>

            <div class="phase-layout">

                {{-- PHASE STACK --}}
                <div class="phase-timeline">

                    @foreach ($phases as $phase)

                        <button
                            type="button"
                            class="phase-card {{ $phase['id'] === $initialPhaseId ? 'is-active' : '' }}"
                            data-phase="{{ $phase['id'] }}"
                            aria-expanded="{{ $phase['id'] === $initialPhaseId ? 'true' : 'false' }}"
                        >

                            <div class="phase-card-indicator">
                                @if ($phase['status'] === 'completed')
                                    <i class="bi bi-check-lg"></i>
                                @elseif ($phase['status'] === 'active')
                                    <i class="bi bi-circle-fill"></i>
                                @else
                                    <i class="bi bi-lock"></i>
                                @endif
                            </div>

                            <div class="phase-card-content">

                                <div class="phase-card-topline">
                                    <span class="phase-number">
                                        TAHAP {{ $phase['number'] }}
                                    </span>

                                    <span class="phase-status phase-status-{{ $phase['status'] }}">
                                        {{ $phase['status_label'] }}
                                    </span>
                                </div>

                                <h4>{{ $phase['name'] }}</h4>

                                <p>{{ $phase['description'] }}</p>

                                <div class="phase-card-meta">
                                    <span>
                                        <i class="bi bi-calendar3"></i>
                                        {{ $phase['date'] }}
                                    </span>

                                    <span>
                                        <i class="bi bi-journal-text"></i>
                                        {{ $phase['activity_count'] }} catatan
                                    </span>
                                </div>

                            </div>

                            <div class="phase-card-chevron">
                                <i class="bi bi-chevron-down"></i>
                            </div>

                        </button>

                    @endforeach

                </div>

                {{-- SELECTED PHASE DETAIL --}}
                <div class="phase-detail-panel" id="phaseDetailPanel">

                    <div class="phase-detail-panel-header">
                        <div>
                            <span class="section-eyebrow">DETAIL TAHAPAN</span>
                            <h3 id="selectedPhaseTitle"></h3>
                            <p id="selectedPhaseDescription"></p>
                        </div>

                        <span class="phase-status" id="selectedPhaseStatus"></span>
                    </div>

                    <div class="phase-detail-date" id="selectedPhaseDate">
                        <i class="bi bi-calendar3"></i>
                    </div>

                    <div class="phase-activity-heading">
                        <div>
                            <h4>Riwayat Aktivitas</h4>
                            <span id="activityCount">0 catatan aktivitas</span>
                        </div>
                    </div>

                    <div class="phase-activity-list" id="phaseActivityList"></div>

                    <div class="phase-empty-state" id="phaseEmptyState" hidden>
                        <i class="bi bi-journal-plus"></i>
                        <strong>Belum ada aktivitas</strong>
                        <p>
                            Catatan aktivitas untuk tahapan ini belum tersedia.
                        </p>
                    </div>

                    <button
                        type="button"
                        class="phase-add-activity-button"
                        id="addActivityButton"
                    >
                        <i class="bi bi-plus-lg"></i>
                        Tambah Catatan Aktivitas
                    </button>

                    <p class="phase-action-note" id="phaseActionNote">
                        Catat kegiatan budidaya pada tahapan ini.
                    </p>

                </div>

            </div>

            {{-- ADD ACTIVITY MODAL --}}
            <div
                class="modal fade"
                id="addActivityModal"
                tabindex="-1"
                aria-labelledby="addActivityModalLabel"
                aria-hidden="true"
            >
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">

                        <form id="activityForm">

                            @csrf

                            <div class="modal-header">
                                <div>
                                    <h5 class="modal-title" id="addActivityModalLabel">
                                        Tambah Catatan Aktivitas
                                    </h5>
                                    <small class="text-muted" id="activityModalPhase">
                                        Tahapan budidaya
                                    </small>
                                </div>

                                <button
                                    type="button"
                                    class="btn-close"
                                    data-bs-dismiss="modal"
                                    aria-label="Tutup"
                                ></button>
                            </div>

                            <div class="modal-body">

                                <div
                                    class="alert alert-danger"
                                    id="activityFormError"
                                    role="alert"
                                    hidden
                                ></div>

                                <div class="mb-3">
                                    <label for="activityType" class="form-label">
                                        Jenis Aktivitas
                                    </label>

                                    <input
                                        type="text"
                                        class="form-control"
                                        id="activityType"
                                        name="activity_type"
                                        maxlength="80"
                                        placeholder="Contoh: Pemupukan"
                                        required
                                    >
                                </div>

                                <div class="mb-3">
                                    <label for="activityTitle" class="form-label">
                                        Nama Aktivitas
                                    </label>

                                    <input
                                        type="text"
                                        class="form-control"
                                        id="activityTitle"
                                        name="title"
                                        maxlength="150"
                                        placeholder="Contoh: Pemupukan susulan pertama"
                                        required
                                    >
                                </div>

                                <div class="mb-3">
                                    <label for="activityDate" class="form-label">
                                        Tanggal Aktivitas
                                    </label>

                                    <input
                                        type="date"
                                        class="form-control"
                                        id="activityDate"
                                        name="activity_date"
                                        value="{{ now()->format('Y-m-d') }}"
                                        required
                                    >
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="activityQuantity" class="form-label">
                                            Jumlah <span class="text-muted">(Opsional)</span>
                                        </label>

                                        <input
                                            type="number"
                                            class="form-control"
                                            id="activityQuantity"
                                            name="quantity"
                                            min="0"
                                            step="0.01"
                                            placeholder="Contoh: 5"
                                        >
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="activityUnit" class="form-label">
                                            Satuan <span class="text-muted">(Opsional)</span>
                                        </label>

                                        <input
                                            type="text"
                                            class="form-control"
                                            id="activityUnit"
                                            name="unit"
                                            maxlength="30"
                                            placeholder="Contoh: kg"
                                        >
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="activityDescription" class="form-label">
                                        Deskripsi <span class="text-muted">(Opsional)</span>
                                    </label>

                                    <textarea
                                        class="form-control"
                                        id="activityDescription"
                                        name="description"
                                        rows="3"
                                        placeholder="Tuliskan detail kegiatan..."
                                    ></textarea>
                                </div>

                                <input
                                    type="hidden"
                                    name="planting_cycle_id"
                                    value="{{ $cycle->id }}"
                                >

                                <input
                                    type="hidden"
                                    name="phase_key"
                                    id="activityPhaseKey"
                                >

                            </div>

                            <div class="modal-footer">
                                <button
                                    type="button"
                                    class="btn btn-light"
                                    data-bs-dismiss="modal"
                                >
                                    Batal
                                </button>

                                <button
                                    type="submit"
                                    class="btn btn-success"
                                    id="saveActivityButton"
                                >
                                    <i class="bi bi-check-lg"></i>
                                    Simpan Aktivitas
                                </button>
                            </div>

                        </form>

                    </div>
                </div>
            </div>

        @else

            <div class="nurtura-card text-center py-5">
                <h5 class="fw-bold">Belum Ada Siklus Tanam</h5>
                <p class="summary-note">
                    Lahan ini belum memiliki siklus tanam. Tambahkan siklus untuk mulai mencatat kegiatan budidaya.
                </p>
            </div>

        @endif

    </section>

</div>

{{-- PHASE INTERACTION AND ACTIVITY SUBMISSION --}}
@if ($cycle)

<script>
document.addEventListener('DOMContentLoaded', function () {

    const phases = @json($phases);
    const activities = @json($activities);
    const initialPhaseId = @json($initialPhaseId);

    const phaseCards = document.querySelectorAll('.phase-card');

    const title = document.getElementById('selectedPhaseTitle');
    const description = document.getElementById('selectedPhaseDescription');
    const status = document.getElementById('selectedPhaseStatus');
    const date = document.getElementById('selectedPhaseDate');
    const activityList = document.getElementById('phaseActivityList');
    const activityCount = document.getElementById('activityCount');
    const emptyState = document.getElementById('phaseEmptyState');
    const addButton = document.getElementById('addActivityButton');
    const actionNote = document.getElementById('phaseActionNote');

    const modalElement = document.getElementById('addActivityModal');
    const activityModal = new bootstrap.Modal(modalElement);

    const activityForm = document.getElementById('activityForm');
    const activityFormError = document.getElementById('activityFormError');
    const activityModalPhase = document.getElementById('activityModalPhase');
    const activityPhaseKey = document.getElementById('activityPhaseKey');
    const saveActivityButton = document.getElementById('saveActivityButton');

    let selectedPhaseId = initialPhaseId;

    /*
    |--------------------------------------------------------------------------
    | SELECT PHASE
    |--------------------------------------------------------------------------
    */

    function selectPhase(phaseId) {

        const phase = phases.find(item => item.id === phaseId);

        if (!phase) return;

        selectedPhaseId = phaseId;

        phaseCards.forEach(card => {
            const isSelected = card.dataset.phase === phaseId;

            card.classList.toggle('is-active', isSelected);
            card.setAttribute('aria-expanded', isSelected ? 'true' : 'false');
        });

        title.textContent = phase.name;
        description.textContent = phase.description;

        status.textContent = phase.status_label;
        status.className = 'phase-status phase-status-' + phase.status;

        date.innerHTML = '';

        const dateIcon = document.createElement('i');
        dateIcon.className = 'bi bi-calendar3';

        date.append(dateIcon, document.createTextNode(' ' + phase.date));

        const records = activities[phaseId] || [];

        activityCount.textContent = records.length + ' catatan aktivitas';

        activityList.innerHTML = '';

        if (records.length === 0) {

            emptyState.hidden = false;
            activityList.hidden = true;

        } else {

            emptyState.hidden = true;
            activityList.hidden = false;

            records.forEach(activity => {

                const item = document.createElement('div');
                item.className = 'phase-activity-item';

                const dot = document.createElement('div');
                dot.className = 'activity-timeline-dot';

                const content = document.createElement('div');
                content.className = 'phase-activity-content';

                const heading = document.createElement('div');
                heading.className = 'activity-item-heading';

                const name = document.createElement('strong');
                name.textContent = activity.name;

                const activityDate = document.createElement('span');
                activityDate.textContent = activity.date;

                const activityDescription = document.createElement('p');
                activityDescription.textContent = activity.description;

                heading.append(name, activityDate);
                content.append(heading, activityDescription);
                item.append(dot, content);

                activityList.appendChild(item);
            });
        }

        addButton.disabled = false;

        actionNote.textContent =
            'Catat kegiatan budidaya pada tahapan ini.';
    }

    phaseCards.forEach(card => {
        card.addEventListener('click', function () {
            selectPhase(this.dataset.phase);
        });
    });

    /*
    |--------------------------------------------------------------------------
    | OPEN ACTIVITY MODAL
    |--------------------------------------------------------------------------
    */

    addButton.addEventListener('click', function () {

        const phase = phases.find(item => item.id === selectedPhaseId);

        if (!phase) return;

        activityForm.reset();

        const today = new Date();
        const localDate = new Date(
            today.getTime() - today.getTimezoneOffset() * 60000
        ).toISOString().slice(0, 10);

        document.getElementById('activityDate').value = localDate;

        activityPhaseKey.value = selectedPhaseId;
        activityModalPhase.textContent = phase.name;

        activityFormError.hidden = true;
        activityFormError.textContent = '';

        activityModal.show();
    });

    /*
    |--------------------------------------------------------------------------
    | SUBMIT ACTIVITY
    |--------------------------------------------------------------------------
    */

    activityForm.addEventListener('submit', async function (event) {

        event.preventDefault();

        activityFormError.hidden = true;
        activityFormError.textContent = '';

        saveActivityButton.disabled = true;
        saveActivityButton.innerHTML =
            '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';

        const formData = new FormData(activityForm);

        const payload = Object.fromEntries(formData.entries());

        payload.quantity = payload.quantity === ''
            ? null
            : Number(payload.quantity);

        payload.unit = payload.unit || null;
        payload.description = payload.description || null;

        try {

            const response = await fetch('{{ url('/backend/activities') }}', {

                method: 'POST',

                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': formData.get('_token'),
                    'X-Requested-With': 'XMLHttpRequest',
                },

                body: JSON.stringify(payload),

            });

            const result = await response.json();

            if (!response.ok) {

                if (response.status === 422 && result.errors) {
                    const messages = Object.values(result.errors).flat();
                    throw new Error(messages.join('\n'));
                }

                throw new Error(
                    result.message || 'Gagal menyimpan aktivitas.'
                );
            }

            activityModal.hide();

            window.location.reload();

        } catch (error) {

            activityFormError.textContent = error.message;
            activityFormError.hidden = false;

        } finally {

            saveActivityButton.disabled = false;
            saveActivityButton.innerHTML =
                '<i class="bi bi-check-lg"></i> Simpan Aktivitas';

        }

    });

    /*
    |--------------------------------------------------------------------------
    | INITIALIZE
    |--------------------------------------------------------------------------
    */

    if (initialPhaseId) {
        selectPhase(initialPhaseId);
    }

});
</script>

@endif

@endsection
