
@extends('layouts.app')

@section('title', 'Detail Lahan - Nurtura')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | TEMPORARY DEMONSTRATION DATA
    |--------------------------------------------------------------------------
    | This data is only for building the frontend.
    | Later, it will be replaced with data from the Farm model and
    | its related PlantingCycle, Activity, Harvest, and Sales records.
    */

    $farm = [
        'id' => 1,
        'name' => 'Lahan A - Sukamaju',
        'location' => 'Sukamaju, Banyumas',
        'area' => '1,5 Ha',
        'soil_type' => 'Lempung',
        'irrigation' => 'Irigasi Teknis',
        'status' => 'Aktif',
        'crop' => 'Padi',
        'variety' => 'Ciherang',
        'planting_date' => '15 November 2026',
        'planting_end_date' => '20 Maret 2027',
        'expenses' => 'Rp2.850.000',
        'estimated_yield' => '4,5 Ton',
    ];

    $activities = [
        'preparation' => [
            [
                'name' => 'Pengolahan tanah',
                'date' => '16 November 2026',
                'description' => 'Persiapan dan penggemburan lahan.',
            ],
            [
                'name' => 'Persiapan irigasi',
                'date' => '19 November 2026',
                'description' => 'Pemeriksaan saluran pengairan.',
            ],
        ],
        'planting' => [
            [
                'name' => 'Penanaman bibit',
                'date' => '22 November 2026',
                'description' => 'Penanaman bibit padi Ciherang.',
            ],
        ],
        'growth' => [
            [
                'name' => 'Pemupukan',
                'date' => '2 Desember 2026',
                'description' => 'Pemberian pupuk NPK sebanyak 25 kg.',
            ],
            [
                'name' => 'Pengendalian hama',
                'date' => '8 Desember 2026',
                'description' => 'Pengendalian hama pada area tanaman.',
            ],
            [
                'name' => 'Penyiraman',
                'date' => '12 Desember 2026',
                'description' => 'Pemeliharaan irigasi rutin.',
            ],
        ],
        'harvest' => [],
    ];

    $phases = [
        [
            'id' => 'preparation',
            'number' => '01',
            'name' => 'Persiapan Lahan',
            'description' => 'Pengolahan tanah dan persiapan kebutuhan awal.',
            'date' => '15 – 20 November 2026',
            'status' => 'completed',
            'status_label' => 'Selesai',
            'activity_count' => count($activities['preparation']),
        ],
        [
            'id' => 'planting',
            'number' => '02',
            'name' => 'Penanaman',
            'description' => 'Penanaman bibit dan pencatatan awal budidaya.',
            'date' => '21 – 25 November 2026',
            'status' => 'completed',
            'status_label' => 'Selesai',
            'activity_count' => count($activities['planting']),
        ],
        [
            'id' => 'growth',
            'number' => '03',
            'name' => 'Masa Pertumbuhan',
            'description' => 'Pemeliharaan tanaman dan pemantauan kondisi lahan.',
            'date' => '26 November 2026 – 15 Februari 2027',
            'status' => 'active',
            'status_label' => 'Berlangsung',
            'activity_count' => count($activities['growth']),
        ],
        [
            'id' => 'harvest',
            'number' => '04',
            'name' => 'Masa Panen',
            'description' => 'Pencatatan hasil panen dan produksi.',
            'date' => '16 Februari – 20 Maret 2027',
            'status' => 'upcoming',
            'status_label' => 'Terjadwal',
            'activity_count' => count($activities['harvest']),
        ],
    ];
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
                    {{ $farm['status'] }}
                </span>
            </div>
        </div>
    </div>


    {{-- FARM OVERVIEW --}}
    <section class="farm-overview-card">

        <div class="farm-overview-visual">
            <div class="farm-visual-placeholder">
                <i class="bi bi-image"></i>
                <span>Foto Lahan</span>
            </div>
        </div>

        <div class="farm-overview-content">

            <div class="farm-overview-heading">
                <div>
                    <span class="farm-id-label">
                        ID Lahan #{{ $farm['id'] }}
                    </span>

                    <h2>{{ $farm['name'] }}</h2>

                    <p>
                        <i class="bi bi-geo-alt"></i>
                        {{ $farm['location'] }}
                    </p>
                </div>

                <button type="button" class="farm-edit-button" disabled>
                    <i class="bi bi-pencil"></i>
                    Edit Lahan
                </button>
            </div>

            <div class="farm-information-grid">

                <div class="farm-information-item">
                    <span>Luas Lahan</span>
                    <strong>{{ $farm['area'] }}</strong>
                </div>

                <div class="farm-information-item">
                    <span>Jenis Tanah</span>
                    <strong>{{ $farm['soil_type'] }}</strong>
                </div>

                <div class="farm-information-item">
                    <span>Sistem Irigasi</span>
                    <strong>{{ $farm['irrigation'] }}</strong>
                </div>

                <div class="farm-information-item">
                    <span>Komoditas</span>
                    <strong>{{ $farm['crop'] }}</strong>
                </div>

            </div>

            <div class="farm-overview-divider"></div>

            <div class="farm-overview-metrics">

                <div class="farm-metric">
                    <span>Biaya Terpakai</span>
                    <strong>{{ $farm['expenses'] }}</strong>
                    <small>Total pengeluaran siklus</small>
                </div>

                <div class="farm-metric">
                    <span>Estimasi Hasil</span>
                    <strong>{{ $farm['estimated_yield'] }}</strong>
                    <small>Target produksi</small>
                </div>

                <div class="farm-metric">
                    <span>Varietas</span>
                    <strong>{{ $farm['variety'] }}</strong>
                    <small>{{ $farm['crop'] }}</small>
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

            <button type="button" class="cycle-add-button" disabled>
                <i class="bi bi-plus-lg"></i>
                Siklus Tanam Baru
            </button>
        </div>


        {{-- CYCLE SUMMARY --}}
        <div class="planting-cycle-summary">

            <div class="cycle-summary-main">
                <div class="cycle-crop-icon">
                    <i class="bi bi-flower1"></i>
                </div>

                <div>
                    <span>Siklus Aktif</span>
                    <h3>{{ $farm['crop'] }} {{ $farm['variety'] }}</h3>
                    <p>
                        {{ $farm['planting_date'] }}
                        <i class="bi bi-arrow-right"></i>
                        {{ $farm['planting_end_date'] }}
                    </p>
                </div>
            </div>

            <div class="cycle-progress-wrapper">
                <div class="cycle-progress-label">
                    <span>Perkembangan Siklus</span>
                    <strong>55%</strong>
                </div>

                <div class="cycle-progress-track">
                    <div class="cycle-progress-fill"></div>
                </div>

                <small>Estimasi berdasarkan jadwal budidaya</small>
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

                @foreach ($phases as $index => $phase)

                    <button
                        type="button"
                        class="phase-card {{ $phase['status'] === 'active' ? 'is-active' : '' }}"
                        data-phase="{{ $phase['id'] }}"
                        aria-expanded="{{ $phase['status'] === 'active' ? 'true' : 'false' }}"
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
                        <h3 id="selectedPhaseTitle">Masa Pertumbuhan</h3>
                        <p id="selectedPhaseDescription">
                            Pemeliharaan tanaman dan pemantauan kondisi lahan.
                        </p>
                    </div>

                    <span class="phase-status phase-status-active" id="selectedPhaseStatus">
                        Berlangsung
                    </span>
                </div>

                <div class="phase-detail-date" id="selectedPhaseDate">
                    <i class="bi bi-calendar3"></i>
                    26 November 2026 – 15 Februari 2027
                </div>

                <div class="phase-activity-heading">
                    <div>
                        <h4>Riwayat Aktivitas</h4>
                        <span id="activityCount">3 catatan aktivitas</span>
                    </div>
                </div>

                <div class="phase-activity-list" id="phaseActivityList">

                    @foreach ($activities['growth'] as $activity)

                        <div class="phase-activity-item">

                            <div class="activity-timeline-dot"></div>

                            <div class="phase-activity-content">
                                <div class="activity-item-heading">
                                    <strong>{{ $activity['name'] }}</strong>
                                    <span>{{ $activity['date'] }}</span>
                                </div>

                                <p>{{ $activity['description'] }}</p>
                            </div>

                        </div>

                    @endforeach

                </div>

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
                    disabled
                >
                    <i class="bi bi-plus-lg"></i>
                    Tambah Catatan Aktivitas
                </button>

                <p class="phase-action-note">
                    Form pencatatan aktivitas akan dihubungkan pada tahap berikutnya.
                </p>

            </div>

        </div>

    </section>

</div>


{{-- TEMPORARY PHASE INTERACTION --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const phases = @json($phases);
    const activities = @json($activities);

    const phaseCards = document.querySelectorAll('.phase-card');

    const title = document.getElementById('selectedPhaseTitle');
    const description = document.getElementById('selectedPhaseDescription');
    const status = document.getElementById('selectedPhaseStatus');
    const date = document.getElementById('selectedPhaseDate');
    const activityList = document.getElementById('phaseActivityList');
    const activityCount = document.getElementById('activityCount');
    const emptyState = document.getElementById('phaseEmptyState');
    const addButton = document.getElementById('addActivityButton');

    function selectPhase(phaseId) {

        const phase = phases.find(item => item.id === phaseId);

        if (!phase) return;

        // Update selected card
        phaseCards.forEach(card => {
            const isSelected = card.dataset.phase === phaseId;

            card.classList.toggle('is-active', isSelected);
            card.setAttribute('aria-expanded', isSelected ? 'true' : 'false');
        });

        // Update panel heading
        title.textContent = phase.name;
        description.textContent = phase.description;

        status.textContent = phase.status_label;
        status.className = 'phase-status phase-status-' + phase.status;

        date.innerHTML = '<i class="bi bi-calendar3"></i> ' + phase.date;

        // Get activity records for the selected phase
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

        // Upcoming phases are not yet available for activity entry.
        addButton.disabled = phase.status === 'upcoming';
    }

    phaseCards.forEach(card => {
        card.addEventListener('click', function () {
            selectPhase(this.dataset.phase);
        });
    });

    // Select the active phase on initial page load.
    selectPhase('growth');

});
</script>

@endsection