
@extends('layouts.app')

@section('title', 'My Farms | Nurtura')

@section('content')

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


@php
    $farms = [
        [
            'id' => 1,
            'name' => 'Lahan A - Sukamaju',
            'location' => 'Banyumas, Jawa Tengah',
            'area' => '1.5 Ha',
            'soil' => 'Lempung',
            'status' => 'Aktif',
            'crop' => 'Padi',
            'variety' => 'Ciherang',
            'period' => '15 Nov 2026 - 20 Mar 2027',
            'progress' => 65,
            'expense' => 'Rp 2.850.000',
            'yield' => '4,5 Ton',
        ],
        [
            'id' => 2,
            'name' => 'Lahan B - Cikembar',
            'location' => 'Banyumas, Jawa Tengah',
            'area' => '0.8 Ha',
            'soil' => 'Andosol',
            'status' => 'Aktif',
            'crop' => 'Cabai',
            'variety' => 'Rawit Merah',
            'period' => '20 Okt 2026 - 15 Feb 2027',
            'progress' => 40,
            'expense' => 'Rp 1.750.000',
            'yield' => '2,0 Ton',
        ],
        [
            'id' => 3,
            'name' => 'Lahan C - Babakan Pari',
            'location' => 'Banyumas, Jawa Tengah',
            'area' => '2.0 Ha',
            'soil' => 'Aluvial',
            'status' => 'Tidak Aktif',
            'crop' => 'Padi',
            'variety' => 'IR 64',
            'period' => 'Belum ada siklus aktif',
            'progress' => 0,
            'expense' => 'Rp 0',
            'yield' => 'Belum tersedia',
        ],
    ];
@endphp


{{-- Summary --}}
<div class="row g-3 mb-4">

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="nurtura-card summary-card">
            <div class="summary-label">Total Luas Lahan</div>
            <div class="summary-value">4.3 Ha</div>
            <div class="summary-note">Seluruh lahan terdaftar</div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="nurtura-card summary-card">
            <div class="summary-label">Total Lahan</div>
            <div class="summary-value">3</div>
            <div class="summary-note">Lahan terdaftar</div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="nurtura-card summary-card">
            <div class="summary-label">Siklus Tanam Aktif</div>
            <div class="summary-value">3</div>
            <div class="summary-note">Sedang berlangsung</div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="nurtura-card summary-card">
            <div class="summary-label">Lahan Siap Tanam</div>
            <div class="summary-value">1</div>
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
                <option>Padi</option>
                <option>Cabai</option>
            </select>
        </div>

    </div>

</div>


{{-- Farm Cards --}}

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-1">Daftar Lahan</h5>
        <p class="summary-note mb-0">
            Menampilkan {{ count($farms) }} lahan terdaftar.
        </p>
    </div>
</div>

<div class="row g-3">

    @foreach ($farms as $farm)

        <div class="col-12 col-lg-4">

            <div class="nurtura-card farm-card h-100">


                {{-- Farm Heading --}}
                <div class="farm-card-top">

                    <span class="status-pill {{ $farm['status'] === 'Aktif' ? 'status-active' : 'status-inactive' }}">
                        {{ $farm['status'] }}
                    </span>

                    <div>
                        <h5 class="farm-name">{{ $farm['name'] }}</h5>
                        <p class="farm-location">{{ $farm['location'] }}</p>
                    </div>

                </div>


                {{-- Farm Image and Land Details --}}
                <div class="farm-image">

                    <div class="farm-land-details">

                        <span>{{ $farm['area'] }}</span>
                        <span>{{ $farm['soil'] }}</span>

                    </div>

                </div>

                {{-- Crop Information --}}
                <div class="farm-crop-info">

                    <strong>{{ $farm['crop'] }}</strong>

                    <span class="farm-variety-pill">
                        {{ $farm['variety'] }}
                    </span>

                </div>

                {{-- Planting Period Progress --}}
                <div class="farm-period-card">

                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <strong>Periode Tanam</strong>

                        @if ($farm['progress'] > 0)
                            <span class="period-percentage">
                                {{ $farm['progress'] }}%
                            </span>
                        @else
                            <span class="period-empty">Belum dimulai</span>
                        @endif
                    </div>

                    <div class="period-date">
                        {{ $farm['period'] }}
                    </div>

                    <div class="progress period-progress">
                        <div
                            class="progress-bar bg-success"
                            role="progressbar"
                            style="width: {{ $farm['progress'] }}%"
                            aria-valuenow="{{ $farm['progress'] }}"
                            aria-valuemin="0"
                            aria-valuemax="100">
                        </div>
                    </div>

                </div>

                {{-- Financial and Yield Information --}}
                <div class="farm-metrics">

                    <div class="farm-metric">
                        <span>Biaya Terpakai</span>
                        <strong>{{ $farm['expense'] }}</strong>
                    </div>

                    <div class="farm-metric">
                        <span>Estimasi Hasil</span>
                        <strong>{{ $farm['yield'] }}</strong>
                    </div>

                </div>

                {{-- Action --}}
                <div class="farm-card-actions">

                    <a
                        href="{{ route('farms.show', $farm['id']) }}"
                        class="btn btn-nurtura w-100">
                        Lihat Lahan
                    </a>

                </div>

            </div>

        </div>

    @endforeach

</div>


@endsection
