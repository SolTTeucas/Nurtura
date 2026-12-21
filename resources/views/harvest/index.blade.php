
@extends('layouts.app')

@section('title', 'Panen & Penjualan - Nurtura')

@section('content')

@php
    // Data sementara untuk kebutuhan frontend.
    // Nantinya akan digantikan oleh data dari database.

    $harvests = [
        [
            'id' => 'PN-001',
            'farm' => 'Lahan A - Sukamaju',
            'cycle' => 'Padi - Ciherang',
            'date' => '2026-12-10',
            'quantity' => 1200,
            'unit' => 'kg',
            'quality' => 'Baik',
            'status' => 'Tersedia',
        ],
        [
            'id' => 'PN-002',
            'farm' => 'Lahan B - Cikembar',
            'cycle' => 'Cabai - Rawit Merah',
            'date' => '2026-12-08',
            'quantity' => 350,
            'unit' => 'kg',
            'quality' => 'Baik',
            'status' => 'Terjual Sebagian',
        ],
        [
            'id' => 'PN-003',
            'farm' => 'Lahan A - Sukamaju',
            'cycle' => 'Padi - Ciherang',
            'date' => '2026-11-28',
            'quantity' => 800,
            'unit' => 'kg',
            'quality' => 'Cukup',
            'status' => 'Terjual',
        ],
    ];

    $sales = [
        [
            'id' => 'JL-001',
            'harvest_id' => 'PN-002',
            'farm' => 'Lahan B - Cikembar',
            'buyer' => 'Pasar Tani Banyumas',
            'date' => '2026-12-12',
            'quantity' => 200,
            'unit' => 'kg',
            'price' => 28000,
            'total' => 5600000,
            'status' => 'Lunas',
        ],
        [
            'id' => 'JL-002',
            'harvest_id' => 'PN-003',
            'farm' => 'Lahan A - Sukamaju',
            'buyer' => 'UD Berkah Tani',
            'date' => '2026-12-02',
            'quantity' => 800,
            'unit' => 'kg',
            'price' => 6500,
            'total' => 5200000,
            'status' => 'Lunas',
        ],
        [
            'id' => 'JL-003',
            'harvest_id' => 'PN-002',
            'farm' => 'Lahan B - Cikembar',
            'buyer' => 'Toko Sayur Segar',
            'date' => '2026-12-09',
            'quantity' => 100,
            'unit' => 'kg',
            'price' => 27000,
            'total' => 2700000,
            'status' => 'Belum Lunas',
        ],
    ];

    $totalHarvest = array_sum(array_column($harvests, 'quantity'));
    $totalSales = array_sum(array_column($sales, 'total'));
    $totalSold = array_sum(array_column($sales, 'quantity'));
    $totalTransactions = count($sales);

    $formatDate = fn ($date) => \Carbon\Carbon::parse($date)->translatedFormat('d M Y');
    $formatRupiah = fn ($amount) => 'Rp ' . number_format($amount, 0, ',', '.');
@endphp

<div class="harvest-page">

    {{-- Page Header --}}
    <div class="page-header harvest-page-header">
        <div>
            <h1 class="page-title">Panen & Penjualan</h1>
            <p class="page-description">
                Pantau hasil panen dan catat transaksi penjualan hasil pertanian.
            </p>
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="row g-3 harvest-summary-row">

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="summary-card harvest-summary-card">
                <div class="harvest-summary-icon harvest-icon-green">
                    <i class="bi bi-basket2"></i>
                </div>
                <div>
                    <p class="summary-label">Total Hasil Panen</p>
                    <h3 class="summary-value">
                        {{ number_format($totalHarvest, 0, ',', '.') }}
                        <span class="harvest-summary-unit">kg</span>
                    </h3>
                    <p class="summary-note">Dari seluruh catatan panen</p>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="summary-card harvest-summary-card">
                <div class="harvest-summary-icon harvest-icon-blue">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div>
                    <p class="summary-label">Total Terjual</p>
                    <h3 class="summary-value">
                        {{ number_format($totalSold, 0, ',', '.') }}
                        <span class="harvest-summary-unit">kg</span>
                    </h3>
                    <p class="summary-note">Akumulasi kuantitas penjualan</p>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="summary-card harvest-summary-card">
                <div class="harvest-summary-icon harvest-icon-yellow">
                    <i class="bi bi-cash-stack"></i>
                </div>
                <div>
                    <p class="summary-label">Total Pendapatan</p>
                    <h3 class="summary-value harvest-revenue-value">
                        {{ $formatRupiah($totalSales) }}
                    </h3>
                    <p class="summary-note">Dari seluruh transaksi penjualan</p>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="summary-card harvest-summary-card">
                <div class="harvest-summary-icon harvest-icon-purple">
                    <i class="bi bi-receipt"></i>
                </div>
                <div>
                    <p class="summary-label">Transaksi Penjualan</p>
                    <h3 class="summary-value">{{ $totalTransactions }}</h3>
                    <p class="summary-note">Jumlah catatan transaksi</p>
                </div>
            </div>
        </div>

    </div>

    {{-- Main Records Card --}}
    <div class="nurtura-card harvest-records-card">

        {{-- Tabs and Primary Action --}}
        <div class="harvest-toolbar">
            <div class="harvest-tabs" role="tablist" aria-label="Jenis catatan">
                <button
                    type="button"
                    class="harvest-tab active"
                    id="harvestTab"
                    role="tab"
                    aria-selected="true"
                    aria-controls="harvestPanel"
                    data-target="harvestPanel">
                    <i class="bi bi-basket2"></i>
                    Data Panen
                    <span class="harvest-tab-count">{{ count($harvests) }}</span>
                </button>

                <button
                    type="button"
                    class="harvest-tab"
                    id="salesTab"
                    role="tab"
                    aria-selected="false"
                    aria-controls="salesPanel"
                    data-target="salesPanel">
                    <i class="bi bi-receipt"></i>
                    Data Penjualan
                    <span class="harvest-tab-count">{{ count($sales) }}</span>
                </button>
            </div>

            <button type="button" class="btn btn-nurtura harvest-add-button" disabled>
                <i class="bi bi-plus-lg"></i>
                <span id="harvestAddButtonLabel">Catat Panen</span>
            </button>
        </div>

        {{-- Harvest Panel --}}
        <section
            class="harvest-tab-panel active"
            id="harvestPanel"
            role="tabpanel"
            aria-labelledby="harvestTab">

            <div class="harvest-panel-heading">
                <div>
                    <h2 class="harvest-section-title">Riwayat Panen</h2>
                    <p class="harvest-section-description">
                        Daftar hasil panen dari seluruh lahan dan siklus tanam.
                    </p>
                </div>
            </div>

            <div class="harvest-filter-bar">
                <div class="harvest-search">
                    <i class="bi bi-search"></i>
                    <input
                        type="text"
                        id="harvestSearch"
                        class="form-control"
                        placeholder="Cari lahan, komoditas, atau ID panen...">
                </div>

                <select id="harvestStatusFilter" class="form-select harvest-status-filter">
                    <option value="">Semua Status</option>
                    <option value="Tersedia">Tersedia</option>
                    <option value="Terjual Sebagian">Terjual Sebagian</option>
                    <option value="Terjual">Terjual</option>
                </select>
            </div>

            <div class="table-responsive harvest-table-wrapper">
                <table class="table harvest-table" id="harvestTable">
                    <thead>
                        <tr>
                            <th>ID Panen</th>
                            <th>Lahan & Komoditas</th>
                            <th>Tanggal Panen</th>
                            <th>Jumlah</th>
                            <th>Kualitas</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($harvests as $harvest)
                            <tr data-status="{{ $harvest['status'] }}">
                                <td>
                                    <span class="harvest-record-id">
                                        {{ $harvest['id'] }}
                                    </span>
                                </td>
                                <td>
                                    <div class="harvest-table-primary">
                                        {{ $harvest['farm'] }}
                                    </div>
                                    <div class="harvest-table-secondary">
                                        {{ $harvest['cycle'] }}
                                    </div>
                                </td>
                                <td>{{ $formatDate($harvest['date']) }}</td>
                                <td class="harvest-quantity">
                                    {{ number_format($harvest['quantity'], 0, ',', '.') }}
                                    {{ $harvest['unit'] }}
                                </td>
                                <td>{{ $harvest['quality'] }}</td>
                                <td>
                                    <span class="harvest-status-badge
                                        {{ $harvest['status'] === 'Tersedia' ? 'status-available' : '' }}
                                        {{ $harvest['status'] === 'Terjual Sebagian' ? 'status-partial' : '' }}
                                        {{ $harvest['status'] === 'Terjual' ? 'status-sold' : '' }}">
                                        {{ $harvest['status'] }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <button type="button" class="harvest-action-button" disabled title="Lihat detail">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button type="button" class="harvest-action-button" disabled title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="harvest-empty-state d-none" id="harvestEmptyState">
                    <i class="bi bi-search"></i>
                    <p>Tidak ada catatan panen yang sesuai.</p>
                </div>
            </div>

            <div class="harvest-table-footer">
                <span>Menampilkan {{ count($harvests) }} catatan panen</span>
            </div>
        </section>

        {{-- Sales Panel --}}
        <section
            class="harvest-tab-panel"
            id="salesPanel"
            role="tabpanel"
            aria-labelledby="salesTab"
            hidden>

            <div class="harvest-panel-heading">
                <div>
                    <h2 class="harvest-section-title">Riwayat Penjualan</h2>
                    <p class="harvest-section-description">
                        Catatan transaksi penjualan dari hasil panen.
                    </p>
                </div>
            </div>

            <div class="harvest-filter-bar">
                <div class="harvest-search">
                    <i class="bi bi-search"></i>
                    <input
                        type="text"
                        id="salesSearch"
                        class="form-control"
                        placeholder="Cari pembeli, lahan, atau ID transaksi...">
                </div>

                <select id="salesStatusFilter" class="form-select harvest-status-filter">
                    <option value="">Semua Status</option>
                    <option value="Lunas">Lunas</option>
                    <option value="Belum Lunas">Belum Lunas</option>
                </select>
            </div>

            <div class="table-responsive harvest-table-wrapper">
                <table class="table harvest-table" id="salesTable">
                    <thead>
                        <tr>
                            <th>ID Transaksi</th>
                            <th>Pembeli</th>
                            <th>Lahan</th>
                            <th>Tanggal</th>
                            <th>Jumlah Terjual</th>
                            <th>Total Penjualan</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sales as $sale)
                            <tr data-status="{{ $sale['status'] }}">
                                <td>
                                    <span class="harvest-record-id">
                                        {{ $sale['id'] }}
                                    </span>
                                    <div class="harvest-table-secondary">
                                        Panen: {{ $sale['harvest_id'] }}
                                    </div>
                                </td>
                                <td>
                                    <div class="harvest-table-primary">
                                        {{ $sale['buyer'] }}
                                    </div>
                                </td>
                                <td>{{ $sale['farm'] }}</td>
                                <td>{{ $formatDate($sale['date']) }}</td>
                                <td class="harvest-quantity">
                                    {{ number_format($sale['quantity'], 0, ',', '.') }}
                                    {{ $sale['unit'] }}
                                </td>
                                <td class="harvest-revenue-cell">
                                    {{ $formatRupiah($sale['total']) }}
                                </td>
                                <td>
                                    <span class="harvest-status-badge
                                        {{ $sale['status'] === 'Lunas' ? 'status-paid' : 'status-unpaid' }}">
                                        {{ $sale['status'] }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <button type="button" class="harvest-action-button" disabled title="Lihat detail">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button type="button" class="harvest-action-button" disabled title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="harvest-empty-state d-none" id="salesEmptyState">
                    <i class="bi bi-search"></i>
                    <p>Tidak ada transaksi yang sesuai.</p>
                </div>
            </div>

            <div class="harvest-table-footer">
                <span>Menampilkan {{ count($sales) }} transaksi penjualan</span>
            </div>
        </section>

    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const tabs = document.querySelectorAll('.harvest-tab');
    const panels = document.querySelectorAll('.harvest-tab-panel');
    const addButtonLabel = document.getElementById('harvestAddButtonLabel');

    // Tab switching
    tabs.forEach(tab => {
        tab.addEventListener('click', function () {
            const targetId = this.dataset.target;

            tabs.forEach(item => {
                item.classList.remove('active');
                item.setAttribute('aria-selected', 'false');
            });

            panels.forEach(panel => {
                panel.classList.remove('active');
                panel.hidden = true;
            });

            this.classList.add('active');
            this.setAttribute('aria-selected', 'true');

            const targetPanel = document.getElementById(targetId);
            targetPanel.classList.add('active');
            targetPanel.hidden = false;

            addButtonLabel.textContent =
                targetId === 'harvestPanel' ? 'Catat Panen' : 'Catat Penjualan';
        });
    });

    // Reusable table search and status filter
    function setupTableFilter(searchId, statusId, tableId, emptyId) {
        const searchInput = document.getElementById(searchId);
        const statusFilter = document.getElementById(statusId);
        const table = document.getElementById(tableId);
        const emptyState = document.getElementById(emptyId);

        if (!searchInput || !statusFilter || !table || !emptyState) return;

        function filterRows() {
            const keyword = searchInput.value.toLowerCase().trim();
            const selectedStatus = statusFilter.value;
            const rows = table.querySelectorAll('tbody tr');

            let visibleCount = 0;

            rows.forEach(row => {
                const rowText = row.textContent.toLowerCase();
                const rowStatus = row.dataset.status;

                const matchesSearch = rowText.includes(keyword);
                const matchesStatus =
                    selectedStatus === '' || rowStatus === selectedStatus;

                const isVisible = matchesSearch && matchesStatus;

                row.classList.toggle('d-none', !isVisible);

                if (isVisible) visibleCount++;
            });

            emptyState.classList.toggle('d-none', visibleCount !== 0);
            table.classList.toggle('d-none', visibleCount === 0);
        }

        searchInput.addEventListener('input', filterRows);
        statusFilter.addEventListener('change', filterRows);
    }

    setupTableFilter(
        'harvestSearch',
        'harvestStatusFilter',
        'harvestTable',
        'harvestEmptyState'
    );

    setupTableFilter(
        'salesSearch',
        'salesStatusFilter',
        'salesTable',
        'salesEmptyState'
    );

});
</script>
@endpush