@extends('layouts.app')

@section('title', 'Pengeluaran - Nurtura')

@section('content')
@php
    $largestExpense = $stats['largest_expense'] ?? null;
    $totalAmount = (float) ($stats['total_amount'] ?? 0);

    $largestExpensePercentage = $largestExpense && $totalAmount > 0
        ? ($largestExpense->amount / $totalAmount) * 100
        : 0;

    $currentMonthLabel = now()->translatedFormat('F Y');

    $hasExpenseFilters = request()->filled('search')
        || request()->filled('farm_id')
        || request()->filled('category')
        || request()->filled('month');

    // Convert the stored YYYY-MM filter into a date-picker value.
    $selectedMonthDate = request()->filled('month')
        ? request('month') . '-01'
        : '';
@endphp

<div class="expense-page">

    {{-- PAGE HEADING --}}
    <div class="expense-page-heading">
        <div>
            <h1>Pencatatan dan Pengelolaan Biaya Produksi</h1>
            <p>Monitor dan kelola seluruh pengeluaran untuk setiap siklus tanam.</p>
        </div>

        <div class="expense-heading-actions">
            <div class="dropdown">
                <button class="btn btn-outline-secondary expense-export-button dropdown-toggle"
                    type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    ↓ Export Laporan
                </button>

                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <button class="dropdown-item" type="button" id="exportExpensesCsv">
                            Export sebagai CSV
                        </button>
                    </li>
                    <li>
                        <button class="dropdown-item" type="button" id="exportExpensesPdf">
                            Export sebagai PDF
                        </button>
                    </li>
                </ul>
            </div>

            <a href="{{ route('expenses.create') }}" class="btn btn-nurtura">
                + Catat Pengeluaran Baru
            </a>
        </div>
    </div>

    {{-- STATISTICS --}}
    <div class="expense-stat-grid">

        <article class="expense-stat-card">
            <div class="expense-stat-top">
                <span>Total Pengeluaran</span>
                <span class="expense-stat-icon">Rp</span>
            </div>
            <strong>Rp {{ number_format($stats['total_amount'] ?? 0, 0, ',', '.') }}</strong>
            <small>Akumulasi seluruh pengeluaran</small>
        </article>

        <article class="expense-stat-card">
            <div class="expense-stat-top">
                <span>Rata-rata Pengeluaran</span>
                <span class="expense-stat-icon">∑</span>
            </div>
            <strong>Rp {{ number_format($stats['average_per_farm'] ?? 0, 0, ',', '.') }}</strong>
            <small>Rata-rata per lahan</small>
        </article>

        <article class="expense-stat-card">
            <div class="expense-stat-top">
                <span>Biaya Tertinggi</span>
                <span class="expense-stat-icon">↗</span>
            </div>

            <strong>
                @if($largestExpense)
                    Rp {{ number_format($largestExpense->amount, 0, ',', '.') }}
                @else
                    Rp 0
                @endif
            </strong>

            <small>
                @if($largestExpense)
                    {{ $largestExpense->plantingCycle?->farm?->name ?? 'Lahan tidak tersedia' }}
                @else
                    Belum ada pengeluaran
                @endif
            </small>
        </article>

        <article class="expense-stat-card">
            <div class="expense-stat-top">
                <span>Pengeluaran Bulan Ini</span>
                <span class="expense-stat-icon">▦</span>
            </div>
            <strong>Rp {{ number_format($stats['this_month_amount'] ?? 0, 0, ',', '.') }}</strong>
            <small>{{ $currentMonthLabel }}</small>
        </article>

    </div>

    {{-- LARGEST EXPENSE --}}
    <section class="expense-highlight">
        <div>
            <span class="expense-eyebrow">PENGELUARAN TERBESAR</span>

            @if($largestExpense)
                <h2>{{ $largestExpense->description }}</h2>

                <p>
                    {{ $largestExpense->plantingCycle?->farm?->name ?? 'Lahan tidak tersedia' }}
                    ·
                    {{ $largestExpense->plantingCycle?->crop_name ?? 'Siklus tanam' }}

                    @if($largestExpense->plantingCycle?->crop_variety)
                        ({{ $largestExpense->plantingCycle->crop_variety }})
                    @endif
                </p>
            @else
                <h2>Belum ada data pengeluaran</h2>
                <p>Catat pengeluaran untuk mulai melihat ringkasan biaya produksi.</p>
            @endif
        </div>

        <div class="expense-highlight-value">
            @if($largestExpense)
                <strong>Rp {{ number_format($largestExpense->amount, 0, ',', '.') }}</strong>
                <span>{{ number_format($largestExpensePercentage, 1, ',', '.') }}% dari total pengeluaran</span>
            @else
                <strong>Rp 0</strong>
                <span>Belum tersedia</span>
            @endif
        </div>
    </section>

    {{-- EXPENSE TABLE --}}
    <section class="expense-panel">

        <div class="expense-panel-heading">
            <div>
                <h2>Riwayat Pengeluaran</h2>
                <p>Daftar transaksi biaya produksi yang telah dicatat.</p>
            </div>

            <span class="expense-record-count">
                {{ $expenses->total() }} Transaksi
            </span>
        </div>

        {{-- SEARCH AND FILTERS --}}
        <form
            method="GET"
            action="{{ route('expenses.index') }}"
            class="expense-toolbar"
            id="expenseFilterForm"
        >

            <div class="expense-search">
                <span aria-hidden="true">⌕</span>
                <input
                    type="search"
                    name="search"
                    id="expenseSearch"
                    value="{{ request('search') }}"
                    placeholder="Cari nama item, lahan, atau keterangan..."
                    aria-label="Cari pengeluaran"
                    autocomplete="off"
                >
            </div>

            <select name="farm_id" id="expenseFarmFilter" aria-label="Filter lahan">
                <option value="">Semua Lahan</option>

                @foreach($farms as $farm)
                    <option
                        value="{{ $farm->id }}"
                        {{ (string) request('farm_id') === (string) $farm->id ? 'selected' : '' }}
                    >
                        {{ $farm->name }}
                    </option>
                @endforeach
            </select>

            <select name="category" id="expenseCategoryFilter" aria-label="Filter kategori">
                <option value="">Semua Kategori</option>

                @foreach($categories as $category)
                    <option
                        value="{{ $category }}"
                        {{ request('category') === $category ? 'selected' : '' }}
                    >
                        {{ $category }}
                    </option>
                @endforeach
            </select>

            <div class="expense-month-filter">
                <label for="expenseMonthDate">Bulan</label>

                {{-- Visible calendar date picker --}}
                <input
                    type="date"
                    id="expenseMonthDate"
                    value="{{ $selectedMonthDate }}"
                    aria-label="Pilih tanggal dalam bulan yang ingin difilter"
                >

                {{-- Backend still receives YYYY-MM --}}
                <input
                    type="hidden"
                    name="month"
                    id="expenseMonthFilter"
                    value="{{ request('month') }}"
                >
            </div>

            <div class="expense-filter-actions">
                <a
                    href="{{ route('expenses.index') }}"
                    class="expense-reset-button {{ $hasExpenseFilters ? '' : 'is-disabled' }}"
                    @if(!$hasExpenseFilters)
                        aria-disabled="true"
                        tabindex="-1"
                    @endif
                >
                    Reset
                </a>
            </div>

        </form>

        {{-- TRANSACTION TABLE --}}
        <div class="expense-table-wrap">
            <table class="expense-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Lahan / Siklus Tanam</th>
                        <th>Kategori</th>
                        <th>Nama Item / Keterangan</th>
                        <th>Jumlah</th>
                        <th>Total Biaya</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="expenseTableBody">

                    @forelse($expenses as $expense)
                        @php
                            $cycle = $expense->plantingCycle;
                            $farm = $cycle?->farm;
                        @endphp

                        <tr
                            data-farm="{{ $farm->name ?? '' }}"
                            data-category="{{ $expense->category }}"
                            data-date="{{ $expense->expense_date->format('Y-m-d') }}"
                        >
                            <td>
                                {{ $expense->expense_date->translatedFormat('d M Y') }}
                            </td>

                            <td>
                                <strong>{{ $farm->name ?? 'Lahan tidak tersedia' }}</strong>

                                <small>
                                    {{ $cycle->crop_name ?? 'Siklus tidak tersedia' }}

                                    @if($cycle?->crop_variety)
                                        · {{ $cycle->crop_variety }}
                                    @endif
                                </small>
                            </td>

                            <td>
                                <span class="expense-category-tag">
                                    {{ $expense->category }}
                                </span>
                            </td>

                            <td>
                                <strong>{{ $expense->description }}</strong>

                                @if($expense->notes)
                                    <small>{{ $expense->notes }}</small>
                                @endif
                            </td>

                            <td>
                                @if($expense->quantity !== null)
                                    {{ number_format($expense->quantity, 2, ',', '.') }}
                                    {{ $expense->unit }}
                                @else
                                    -
                                @endif
                            </td>

                            <td class="expense-amount">
                                Rp {{ number_format($expense->amount, 0, ',', '.') }}
                            </td>

                            <td class="expense-actions">
                                <a
                                    href="{{ route('expenses.edit', $expense->id) }}"
                                    class="expense-edit"
                                    title="Edit pengeluaran"
                                    aria-label="Edit pengeluaran"
                                >
                                    ✎
                                </a>

                                <form
                                    method="POST"
                                    action="{{ url('/backend/expenses/' . $expense->id) }}"
                                    class="expense-delete-form"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengeluaran ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="expense-delete"
                                        title="Hapus pengeluaran"
                                        aria-label="Hapus pengeluaran"
                                    >
                                        ×
                                    </button>
                                </form>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <strong>Belum ada transaksi pengeluaran.</strong>
                                <small class="d-block mt-2">
                                    Coba ubah filter pencarian atau catat pengeluaran baru.
                                </small>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- TABLE FOOTER --}}
        <div class="expense-table-footer">
            <span>
                Menampilkan {{ $expenses->count() }} dari {{ $expenses->total() }} transaksi
            </span>

            <div class="expense-pagination">
                {{ $expenses->links() }}
            </div>
        </div>

    </section>


    {{-- CHANGE HISTORY --}}
    <style>
        .expense-history-panel {
            overflow: hidden;
        }

        .expense-history-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .expense-history-count {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 13px;
            border-radius: 30px;
            background: #edf5e9;
            color: #416b3d;
            font-size: 12px;
            font-weight: 700;
        }

        .expense-history-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
            padding: 4px 0;
        }

        .expense-history-card {
            display: flex;
            gap: 15px;
            padding: 19px;
            border: 1px solid #e8eee5;
            border-radius: 14px;
            background: #fff;
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        .expense-history-card:hover {
            border-color: #cbdcc5;
            box-shadow: 0 5px 18px rgba(45, 75, 39, .06);
        }

        .expense-history-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 43px;
            height: 43px;
            border-radius: 12px;
            font-size: 20px;
            font-weight: 700;
        }

        .expense-history-icon.created {
            background: #eaf6e8;
            color: #43823c;
        }

        .expense-history-icon.updated {
            background: #eaf1ff;
            color: #4775c8;
        }

        .expense-history-icon.deleted {
            background: #fff0ed;
            color: #c75d4d;
        }

        .expense-history-content {
            flex: 1;
            min-width: 0;
        }

        .expense-history-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 7px;
        }

        .expense-history-title {
            margin: 0;
            color: #29352a;
            font-size: 14px;
            font-weight: 700;
        }

        .expense-history-badge {
            padding: 4px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .3px;
        }

        .expense-history-badge.created {
            background: #eaf6e8;
            color: #43823c;
        }

        .expense-history-badge.updated {
            background: #eaf1ff;
            color: #4775c8;
        }

        .expense-history-badge.deleted {
            background: #fff0ed;
            color: #c75d4d;
        }

        .expense-history-description {
            margin: 0 0 13px;
            color: #657263;
            font-size: 13px;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .expense-history-meta {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            color: #7b8678;
            font-size: 11px;
        }

        .expense-history-meta span {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .expense-history-amount {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-top: 14px;
            padding: 11px 13px;
            border-radius: 9px;
            background: #f6f8f4;
        }

        .expense-history-amount span {
            color: #788473;
            font-size: 11px;
        }

        .expense-history-amount strong {
            color: #365c32;
            font-size: 14px;
        }

        .expense-history-details {
            margin-top: 13px;
            padding: 11px 13px;
            border: 1px solid #e8eee5;
            border-radius: 9px;
            background: #fafcf9;
        }

        .expense-history-details summary {
            cursor: pointer;
            color: #4d7546;
            font-size: 12px;
            font-weight: 600;
        }

        .expense-history-details ul {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin: 12px 0 0;
            padding-left: 18px;
            color: #697565;
            font-size: 12px;
            overflow-wrap: anywhere;
        }

        .expense-history-empty {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 25px;
            border: 1px dashed #dce6d7;
            border-radius: 13px;
            background: #fafcf9;
        }

        .expense-history-empty-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: #edf5e9;
            color: #56804d;
            font-size: 20px;
        }

        .expense-history-empty strong {
            display: block;
            margin-bottom: 4px;
            color: #40513d;
            font-size: 13px;
        }

        .expense-history-empty p {
            margin: 0;
            color: #849080;
            font-size: 12px;
            line-height: 1.5;
        }

        @media (max-width: 576px) {
            .expense-history-card {
                padding: 14px;
                gap: 11px;
            }

            .expense-history-icon {
                width: 36px;
                height: 36px;
                font-size: 17px;
            }

            .expense-history-meta {
                gap: 9px;
            }

            .expense-history-amount {
                align-items: flex-start;
                flex-direction: column;
                gap: 4px;
            }
        }
    </style>

    <section class="expense-panel expense-history-panel">

        <div class="expense-panel-heading expense-history-heading">
            <div>
                <h2>Riwayat Perubahan Data</h2>
                <p>Aktivitas terbaru pada pencatatan pengeluaran.</p>
            </div>

            <span class="expense-history-count">
                <span>●</span>
                {{ $history->total() }} Aktivitas
            </span>
        </div>

        <div class="expense-history-list">

            @forelse($history as $activity)
                @php
                    $actionConfig = [
                        'created' => [
                            'label' => 'Pengeluaran ditambahkan',
                            'badge' => 'BARU',
                            'icon' => '+',
                        ],
                        'updated' => [
                            'label' => 'Pengeluaran diperbarui',
                            'badge' => 'DIUBAH',
                            'icon' => '✎',
                        ],
                        'deleted' => [
                            'label' => 'Pengeluaran dihapus',
                            'badge' => 'DIHAPUS',
                            'icon' => '×',
                        ],
                    ];

                    $config = $actionConfig[$activity->action]
                        ?? [
                            'label' => 'Data diperbarui',
                            'badge' => 'AKTIVITAS',
                            'icon' => '•',
                        ];

                    $actionClass = in_array(
                        $activity->action,
                        ['created', 'updated', 'deleted']
                    ) ? $activity->action : 'created';

                    $snapshot = $activity->new_values
                        ?? $activity->old_values
                        ?? [];

                    $amount = $snapshot['amount'] ?? null;

                    $fieldLabels = [
                        'planting_cycle_id' => 'Siklus Tanam',
                        'category' => 'Kategori',
                        'expense_date' => 'Tanggal',
                        'description' => 'Keterangan',
                        'quantity' => 'Jumlah',
                        'unit' => 'Satuan',
                        'unit_price' => 'Harga Satuan',
                        'amount' => 'Total Biaya',
                        'currency' => 'Mata Uang',
                        'notes' => 'Catatan',
                    ];
                @endphp

                <article class="expense-history-card">

                    <div class="expense-history-icon {{ $actionClass }}">
                        {{ $config['icon'] }}
                    </div>

                    <div class="expense-history-content">

                        <div class="expense-history-top">
                            <h3 class="expense-history-title">
                                {{ $config['label'] }}
                            </h3>

                            <span class="expense-history-badge {{ $actionClass }}">
                                {{ $config['badge'] }}
                            </span>
                        </div>

                        <p class="expense-history-description">
                            {{ $activity->description }}
                        </p>

                        <div class="expense-history-meta">
                            <span>
                                <span aria-hidden="true">♙</span>
                                {{ $activity->user?->name ?? 'Pengguna tidak tersedia' }}
                            </span>

                            <span>
                                <span aria-hidden="true">◷</span>
                                {{ $activity->created_at->translatedFormat('d M Y, H:i') }}
                            </span>
                        </div>

                        @if($amount !== null)
                            <div class="expense-history-amount">
                                <span>Nilai pengeluaran</span>

                                <strong>
                                    Rp {{ number_format((float) $amount, 0, ',', '.') }}
                                </strong>
                            </div>
                        @endif

                        @if(
                            $activity->action === 'updated'
                            && $activity->old_values
                            && $activity->new_values
                        )
                            @php
                                $changes = [];

                                foreach ($activity->new_values as $field => $newValue) {
                                    $oldValue = $activity->old_values[$field] ?? null;

                                    if ((string) $oldValue !== (string) $newValue) {
                                        $changes[] = [
                                            'field' => $field,
                                            'old' => $oldValue,
                                            'new' => $newValue,
                                        ];
                                    }
                                }
                            @endphp

                            @if(count($changes))
                                <details class="expense-history-details">
                                    <summary>
                                        Lihat {{ count($changes) }} detail perubahan
                                    </summary>

                                    <ul>
                                        @foreach($changes as $change)
                                            <li>
                                                <strong>
                                                    {{ $fieldLabels[$change['field']] ?? ucfirst(str_replace('_', ' ', $change['field'])) }}:
                                                </strong>

                                                {{ $change['old'] ?? '-' }}
                                                →
                                                {{ $change['new'] ?? '-' }}
                                            </li>
                                        @endforeach
                                    </ul>
                                </details>
                            @endif
                        @endif

                    </div>
                </article>

            @empty

                <div class="expense-history-empty">
                    <div class="expense-history-empty-icon">
                        ◷
                    </div>

                    <div>
                        <strong>Belum ada aktivitas perubahan</strong>

                        <p>
                            Aktivitas tambah, ubah, dan hapus pengeluaran
                            akan tercatat dan ditampilkan di sini.
                        </p>
                    </div>
                </div>

            @endforelse

        </div>

        @if($history->hasPages())
            <div class="expense-table-footer">
                <span>
                    Menampilkan {{ $history->count() }} dari
                    {{ $history->total() }} aktivitas
                </span>

                <div class="expense-pagination">
                    {{ $history->links() }}
                </div>
            </div>
        @endif

    </section>


</div>
@endsection


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const filterForm = document.getElementById('expenseFilterForm');
    const searchInput = document.getElementById('expenseSearch');
    const farmFilter = document.getElementById('expenseFarmFilter');
    const categoryFilter = document.getElementById('expenseCategoryFilter');

    const monthDatePicker = document.getElementById('expenseMonthDate');
    const monthHiddenInput = document.getElementById('expenseMonthFilter');

    let searchTimeout;

    // Search submits after the user pauses typing.
    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimeout);

        searchTimeout = setTimeout(function () {
            filterForm.requestSubmit();
        }, 500);
    });

    // Dropdown filters submit immediately.
    [farmFilter, categoryFilter].forEach(function (filter) {
        filter.addEventListener('change', function () {
            clearTimeout(searchTimeout);
            filterForm.requestSubmit();
        });
    });

    // Convert the selected calendar date into YYYY-MM.
    // The backend continues receiving the same month format as before.
    monthDatePicker.addEventListener('change', function () {
        clearTimeout(searchTimeout);

        monthHiddenInput.value = monthDatePicker.value
            ? monthDatePicker.value.substring(0, 7)
            : '';

        filterForm.requestSubmit();
    });

    const tbody = document.getElementById('expenseTableBody');

    // Get transaction rows currently displayed on the page.
    function getRows() {
        return Array.from(tbody.querySelectorAll('tr[data-date]'));
    }

    // Collect displayed transaction data for export.
    function getExportData() {
        return getRows().map(row => {
            const cells = row.querySelectorAll('td');

            return [
                cells[0].textContent.trim(),
                cells[1].innerText.trim().replace(/\s+/g, ' '),
                cells[2].innerText.trim(),
                cells[3].innerText.trim().replace(/\s+/g, ' '),
                cells[4].textContent.trim(),
                cells[5].textContent.trim()
            ];
        });
    }

    // CSV EXPORT
    document.getElementById('exportExpensesCsv').addEventListener('click', function () {

        const headers = [
            'Tanggal',
            'Lahan / Siklus Tanam',
            'Kategori',
            'Nama Item / Keterangan',
            'Jumlah',
            'Total Biaya'
        ];

        const data = getExportData();

        if (data.length === 0) {
            alert('Tidak ada transaksi untuk diekspor.');
            return;
        }

        function escapeCsv(value) {
            return '"' + String(value).replace(/"/g, '""') + '"';
        }

        const csv = [headers, ...data]
            .map(row => row.map(escapeCsv).join(','))
            .join('\r\n');

        const blob = new Blob(
            ['\uFEFF' + csv],
            { type: 'text/csv;charset=utf-8;' }
        );

        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');

        link.href = url;
        link.download = 'laporan-pengeluaran-nurtura.csv';

        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);

        URL.revokeObjectURL(url);
    });

    // PDF / PRINT EXPORT
    document.getElementById('exportExpensesPdf').addEventListener('click', function () {

        const data = getExportData();

        if (data.length === 0) {
            alert('Tidak ada transaksi untuk diekspor.');
            return;
        }

        const printWindow = window.open('', '_blank');

        if (!printWindow) {
            alert('Izinkan pop-up pada browser untuk membuat laporan PDF.');
            return;
        }

        const doc = printWindow.document;

        doc.open();

        const html = doc.createElement('html');
        html.lang = 'id';

        const head = doc.createElement('head');

        const meta = doc.createElement('meta');
        meta.charset = 'UTF-8';

        const title = doc.createElement('title');
        title.textContent = 'Laporan Pengeluaran - Nurtura';

        const style = doc.createElement('style');
        style.textContent = `
            body {
                font-family: Arial, sans-serif;
                padding: 30px;
                color: #252b25;
            }

            h1 {
                font-size: 21px;
                margin-bottom: 5px;
            }

            p {
                color: #687464;
                font-size: 12px;
            }

            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 25px;
                font-size: 10px;
            }

            th, td {
                border: 1px solid #dce5d8;
                padding: 9px 7px;
                text-align: left;
            }

            th {
                background: #edf5e9;
                color: #3e633a;
            }

            @media print {
                body {
                    padding: 0;
                }
            }
        `;

        head.appendChild(meta);
        head.appendChild(title);
        head.appendChild(style);

        const body = doc.createElement('body');

        const heading = doc.createElement('h1');
        heading.textContent = 'Laporan Pengeluaran Produksi';

        const subtitle = doc.createElement('p');
        subtitle.textContent =
            'Nurtura · Dicetak pada ' +
            new Date().toLocaleString('id-ID');

        const table = doc.createElement('table');
        const thead = doc.createElement('thead');
        const headerRow = doc.createElement('tr');

        const headers = [
            'Tanggal',
            'Lahan / Siklus Tanam',
            'Kategori',
            'Nama Item',
            'Jumlah',
            'Total Biaya'
        ];

        headers.forEach(header => {
            const th = doc.createElement('th');
            th.textContent = header;
            headerRow.appendChild(th);
        });

        thead.appendChild(headerRow);

        const pdfBody = doc.createElement('tbody');

        data.forEach(row => {
            const tr = doc.createElement('tr');

            row.forEach(value => {
                const td = doc.createElement('td');
                td.textContent = value;
                tr.appendChild(td);
            });

            pdfBody.appendChild(tr);
        });

        table.appendChild(thead);
        table.appendChild(pdfBody);

        body.appendChild(heading);
        body.appendChild(subtitle);
        body.appendChild(table);

        html.appendChild(head);
        html.appendChild(body);

        doc.appendChild(html);
        doc.close();

        printWindow.focus();

        setTimeout(function () {
            printWindow.print();
        }, 500);
    });

});
</script>
@endpush
