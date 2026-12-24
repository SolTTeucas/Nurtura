@extends('layouts.app')

@section('title', 'My Farms | Nurtura')

@section('content')

@php
    use Carbon\Carbon;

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
@endphp

<div class="page-header">
    <div>
        <h1 class="page-title">Lahan dan Siklus Tanam</h1>
        <p class="page-description">
            Kelola lahan pertanian dan pantau siklus tanam Anda.
        </p>
    </div>

    <a href="{{ route('farms.create') }}" class="btn btn-nurtura">
        + Tambah Lahan Baru
    </a>
</div>

{{-- Summary --}}
<div class="row g-3 mb-4">

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="nurtura-card summary-card">
            <div class="summary-label">Total Luas Lahan</div>
            <div class="summary-value">
                {{ number_format($stats['total_area_ha'], 2, ',', '.') }} Ha
            </div>
            <div class="summary-note">Seluruh lahan terdaftar</div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="nurtura-card summary-card">
            <div class="summary-label">Total Lahan</div>
            <div class="summary-value">{{ $stats['total_farms'] }}</div>
            <div class="summary-note">Lahan terdaftar</div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="nurtura-card summary-card">
            <div class="summary-label">Siklus Tanam Aktif</div>
            <div class="summary-value">{{ $stats['active_cycles'] }}</div>
            <div class="summary-note">Sedang berlangsung</div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="nurtura-card summary-card">
            <div class="summary-label">Lahan Siap Tanam</div>
            <div class="summary-value">{{ $stats['farms_without_active_cycle'] }}</div>
            <div class="summary-note">Belum memiliki siklus aktif</div>
        </div>
    </div>

</div>

{{-- Search and Filters --}}
<div class="nurtura-card mb-4">
    <div class="row g-2 align-items-center">

        <div class="col-12 col-lg">
            <input
                type="search"
                class="form-control form-control-sm"
                placeholder="Cari nama lahan, lokasi, atau tanaman..."
            >
        </div>

        <div class="col-6 col-lg-auto">
            <select class="form-select form-select-sm">
                <option value="">Semua Status</option>
                <option>Aktif</option>
                <option>Tidak Aktif</option>
            </select>
        </div>

        <div class="col-6 col-lg-auto">
            <select class="form-select form-select-sm">
                <option value="">Semua Tanaman</option>
                @foreach ($farms->flatMap->plantingCycles->pluck('crop_name')->unique() as $crop)
                    <option>{{ $crop }}</option>
                @endforeach
            </select>
        </div>

    </div>
</div>

{{-- Farm Cards --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-1">Daftar Lahan</h5>
        <p class="summary-note mb-0">
            Menampilkan {{ $farms->count() }} lahan terdaftar.
        </p>
    </div>
</div>

<div class="row g-3">

    @forelse ($farms as $farm)

        @php
            $cycle = $farm->plantingCycles
                ->where('status', 'active')
                ->sortByDesc('planting_date')
                ->first()
                ?? $farm->plantingCycles->sortByDesc('planting_date')->first();

            $cycleExpense = $cycle?->expenses_sum_amount ?? 0;

            $statusLabels = [
                'active' => 'Aktif',
                'planned' => 'Direncanakan',
                'completed' => 'Selesai',
            ];

            $statusLabel = $cycle
                ? ($statusLabels[$cycle->status] ?? ucfirst($cycle->status))
                : 'Belum Ada Siklus';
        @endphp

        <div class="col-12 col-lg-4">
            <div class="nurtura-card farm-card h-100">

                {{-- Farm Heading --}}
                <div class="farm-card-top">

                    <span class="status-pill {{ $cycle?->status === 'active' ? 'status-active' : 'status-inactive' }}">
                        {{ $statusLabel }}
                    </span>

                    <div>
                        <h5 class="farm-name">{{ $farm->name }}</h5>
                        <p class="farm-location">{{ $farm->location }}</p>
                    </div>

                </div>

                {{-- Farm Image and Land Details --}}
                <div class="farm-image">

                    @if ($farm->photo_path)
                        <img
                            src="{{ asset('storage/' . $farm->photo_path) }}"
                            alt="Foto {{ $farm->name }}"
                            class="farm-card-photo"
                        >
                    @else
                        <div class="farm-image-placeholder">
                            <i class="bi bi-image"></i>
                            <span>Foto Lahan</span>
                        </div>
                    @endif

                    <div class="farm-land-details">
                        <span>{{ $formatArea($farm) }}</span>
                        <span>{{ $farm->soil_type }}</span>
                    </div>

                </div>

                {{-- Crop Information --}}
                <div class="farm-crop-info">

                    @if ($cycle)
                        <strong>{{ $cycle->crop_name }}</strong>

                        @if ($cycle->crop_variety)
                            <span class="farm-variety-pill">
                                {{ $cycle->crop_variety }}
                            </span>
                        @endif
                    @else
                        <strong>Belum ada tanaman</strong>
                    @endif

                </div>

                {{-- Planting Period --}}
                <div class="farm-period-card">

                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <strong>Periode Tanam</strong>

                        @if ($cycle)
                            <span class="period-percentage">
                                {{ $statusLabel }}
                            </span>
                        @else
                            <span class="period-empty">Belum dimulai</span>
                        @endif
                    </div>

                    <div class="period-date">
                        @if ($cycle)
                            {{ $cycle->planting_date?->format('d M Y') ?? '-' }}
                            -
                            {{ $cycle->planting_end_date?->format('d M Y') ?? 'Belum ditentukan' }}
                        @else
                            Belum ada siklus tanam
                        @endif
                    </div>

                    <div class="progress period-progress">
                        <div
                            class="progress-bar bg-success"
                            role="progressbar"
                            style="width: {{ $cycle?->status === 'active' ? '100' : '0' }}%"
                            aria-valuenow="{{ $cycle?->status === 'active' ? '100' : '0' }}"
                            aria-valuemin="0"
                            aria-valuemax="100">
                        </div>
                    </div>

                </div>

                {{-- Financial and Yield Information --}}
                <div class="farm-metrics">

                    <div class="farm-metric">
                        <span>Biaya Terpakai</span>
                        <strong>{{ $formatRupiah($cycleExpense) }}</strong>
                    </div>

                    <div class="farm-metric">
                        <span>Estimasi Hasil</span>
                        <strong>Belum tersedia</strong>
                    </div>

                </div>

                {{-- Action --}}
                <div class="farm-card-actions">
                    <a
                        href="{{ route('farms.show', $farm->id) }}"
                        class="btn btn-nurtura w-100">
                        Lihat Lahan
                    </a>
                </div>

            </div>
        </div>

    @empty

        <div class="col-12">
            <div class="nurtura-card text-center py-5">
                <h5 class="fw-bold">Belum Ada Lahan</h5>
                <p class="summary-note">
                    Tambahkan lahan pertanian pertama Anda untuk mulai menggunakan Nurtura.
                </p>
                <a href="{{ route('farms.create') }}" class="btn btn-nurtura">
                    + Tambah Lahan Baru
                </a>
            </div>
        </div>

    @endforelse

</div>

@endsection
