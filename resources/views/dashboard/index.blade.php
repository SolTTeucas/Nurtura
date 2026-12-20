
@extends('layouts.app')

@section('title', 'Dashboard | Nurtura')

@section('content')

    <div class="page-header">
        <div>
            <h1 class="page-title">Dashboard</h1>
            <p class="page-description">
                Overview of your agricultural activities and finances.
            </p>
        </div>

        <button class="btn btn-nurtura">
            + Add New Record
        </button>
    </div>

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="nurtura-card summary-card">
                <div class="summary-label">Total Farms</div>
                <div class="summary-value">3</div>
                <div class="summary-note">Registered farms</div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="nurtura-card summary-card">
                <div class="summary-label">Active Planting Cycles</div>
                <div class="summary-value">3</div>
                <div class="summary-note">Across all farms</div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="nurtura-card summary-card">
                <div class="summary-label">Recorded Expenses</div>
                <div class="summary-value">Rp 8.480.000</div>
                <div class="summary-note">Total recorded production costs</div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="nurtura-card summary-card">
                <div class="summary-label">Recorded Revenue</div>
                <div class="summary-value">Rp 12.750.000</div>
                <div class="summary-note">From recorded produce sales</div>
            </div>
        </div>

    </div>

    {{-- Main Dashboard Content --}}
    <div class="row g-3">

        <div class="col-12 col-xl-7">
            <div class="nurtura-card h-100">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="fw-bold mb-1">Active Planting Cycles</h5>
                        <p class="summary-note mb-0">
                            Overview of your ongoing cultivation.
                        </p>
                    </div>

                    <a href="/farms" class="small text-success">
                        View all
                    </a>
                </div>

                <div class="border-bottom py-3">
                    <div class="d-flex justify-content-between">
                        <strong>Lahan A - Sukamaju</strong>
                        <span class="badge text-bg-success">Vegetative</span>
                    </div>
                    <small class="text-secondary">Rice · Period 2</small>
                </div>

                <div class="border-bottom py-3">
                    <div class="d-flex justify-content-between">
                        <strong>Lahan B - Cikembar</strong>
                        <span class="badge text-bg-warning">Reproductive</span>
                    </div>
                    <small class="text-secondary">Chili · Period 3</small>
                </div>

                <div class="py-3">
                    <div class="d-flex justify-content-between">
                        <strong>Lahan C - Babakan Pari</strong>
                        <span class="badge text-bg-success">Vegetative</span>
                    </div>
                    <small class="text-secondary">Rice · Period 2</small>
                </div>

            </div>
        </div>

        <div class="col-12 col-xl-5">
            <div class="nurtura-card h-100">

                <h5 class="fw-bold mb-1">Financial Overview</h5>
                <p class="summary-note mb-4">
                    Based on recorded transactions.
                </p>

                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Recorded Revenue</span>
                        <strong>Rp 12.750.000</strong>
                    </div>
                    <div class="progress" style="height: 9px;">
                        <div class="progress-bar bg-success"
                             style="width: 100%">
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Recorded Expenses</span>
                        <strong>Rp 8.480.000</strong>
                    </div>
                    <div class="progress" style="height: 9px;">
                        <div class="progress-bar bg-warning"
                             style="width: 66.5%">
                        </div>
                    </div>
                </div>

                <div class="p-3 rounded-3"
                     style="background: var(--nurtura-primary-soft);">
                    <div class="summary-label">Estimated Profit</div>
                    <div class="summary-value text-success">
                        Rp 4.270.000
                    </div>
                    <div class="summary-note">
                        Recorded revenue minus recorded expenses.
                        Excludes unrecorded costs.
                    </div>
                </div>

            </div>
        </div>

    </div>

@endsection
