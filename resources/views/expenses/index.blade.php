
@extends('layouts.app')

@section('title', 'Pengeluaran - Nurtura')

@section('content')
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
            <strong>Rp 98.400.000</strong>
            <small>Akumulasi seluruh pengeluaran</small>
        </article>

        <article class="expense-stat-card">
            <div class="expense-stat-top">
                <span>Rata-rata Pengeluaran</span>
                <span class="expense-stat-icon">∑</span>
            </div>
            <strong>Rp 33.450.000</strong>
            <small>Rata-rata per lahan</small>
        </article>

        <article class="expense-stat-card">
            <div class="expense-stat-top">
                <span>Biaya Tertinggi</span>
                <span class="expense-stat-icon">↗</span>
            </div>
            <strong>Rp 27.550.000</strong>
            <small>Lahan A - Sukamaju</small>
        </article>

        <article class="expense-stat-card">
            <div class="expense-stat-top">
                <span>Pengeluaran Bulan Ini</span>
                <span class="expense-stat-icon">▦</span>
            </div>
            <strong>Rp 8.200.000</strong>
            <small>Desember 2026</small>
        </article>

    </div>

    {{-- LARGEST EXPENSE --}}
    <section class="expense-highlight">
        <div>
            <span class="expense-eyebrow">PENGELUARAN TERBESAR</span>
            <h2>Biaya persiapan dan pengolahan lahan</h2>
            <p>Lahan A - Sukamaju · Siklus Tanam 1</p>
        </div>

        <div class="expense-highlight-value">
            <strong>Rp 27.550.000</strong>
            <span>28% dari total pengeluaran</span>
        </div>
    </section>

    {{-- EXPENSE TABLE --}}
    <section class="expense-panel">

        <div class="expense-panel-heading">
            <div>
                <h2>Riwayat Pengeluaran</h2>
                <p>Daftar transaksi biaya produksi yang telah dicatat.</p>
            </div>
            <span class="expense-record-count" id="expenseRecordCount">6 Transaksi</span>
        </div>

        {{-- SEARCH AND FILTERS --}}
        <div class="expense-toolbar">

            <div class="expense-search">
                <span>⌕</span>
                <input type="search" id="expenseSearch"
                    placeholder="Cari nama item, lahan, atau keterangan...">
            </div>

            <select id="expenseFarmFilter" aria-label="Filter lahan">
                <option value="">Semua Lahan</option>
                <option value="Lahan A - Sukamaju">Lahan A - Sukamaju</option>
                <option value="Lahan B - Cikembar">Lahan B - Cikembar</option>
                <option value="Lahan C - Babakan Pari">Lahan C - Babakan Pari</option>
            </select>

            <select id="expenseCategoryFilter" aria-label="Filter kategori">
                <option value="">Semua Kategori</option>
                <option value="Benih">Benih</option>
                <option value="Pupuk">Pupuk</option>
                <option value="Pestisida">Pestisida</option>
                <option value="Tenaga Kerja">Tenaga Kerja</option>
                <option value="Pengolahan Lahan">Pengolahan Lahan</option>
                <option value="Irigasi">Irigasi</option>
                <option value="Lainnya">Lainnya</option>
            </select>

            <select id="expenseMonthFilter" aria-label="Filter bulan">
                <option value="">Semua Bulan</option>
                <option value="2026-12">Desember 2026</option>
                <option value="2026-11">November 2026</option>
                <option value="2026-10">Oktober 2026</option>
            </select>

        </div>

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

                    <tr data-farm="Lahan A - Sukamaju" data-category="Pupuk" data-date="2026-12-15">
                        <td>15 Des 2026</td>
                        <td>
                            <strong>Lahan A - Sukamaju</strong>
                            <small>Siklus Tanam 1</small>
                        </td>
                        <td><span class="expense-category-tag">Pupuk</span></td>
                        <td>
                            <strong>Pupuk NPK Mutiara</strong>
                            <small>Pemupukan awal</small>
                        </td>
                        <td>10 sak</td>
                        <td class="expense-amount">Rp 4.500.000</td>
                        <td class="expense-actions">
                            <button type="button" class="expense-edit" disabled title="Edit belum tersedia">✎</button>
                            <button type="button" class="expense-delete" aria-label="Hapus">×</button>
                        </td>
                    </tr>

                    <tr data-farm="Lahan A - Sukamaju" data-category="Tenaga Kerja" data-date="2026-12-12">
                        <td>12 Des 2026</td>
                        <td>
                            <strong>Lahan A - Sukamaju</strong>
                            <small>Siklus Tanam 1</small>
                        </td>
                        <td><span class="expense-category-tag">Tenaga Kerja</span></td>
                        <td>
                            <strong>Upah tenaga pengolahan</strong>
                            <small>Persiapan lahan</small>
                        </td>
                        <td>5 orang</td>
                        <td class="expense-amount">Rp 2.500.000</td>
                        <td class="expense-actions">
                            <button type="button" class="expense-edit" disabled title="Edit belum tersedia">✎</button>
                            <button type="button" class="expense-delete" aria-label="Hapus">×</button>
                        </td>
                    </tr>

                    <tr data-farm="Lahan B - Cikembar" data-category="Benih" data-date="2026-12-10">
                        <td>10 Des 2026</td>
                        <td>
                            <strong>Lahan B - Cikembar</strong>
                            <small>Siklus Tanam 1</small>
                        </td>
                        <td><span class="expense-category-tag">Benih</span></td>
                        <td>
                            <strong>Benih cabai rawit</strong>
                            <small>Persiapan penanaman</small>
                        </td>
                        <td>2 kg</td>
                        <td class="expense-amount">Rp 1.200.000</td>
                        <td class="expense-actions">
                            <button type="button" class="expense-edit" disabled title="Edit belum tersedia">✎</button>
                            <button type="button" class="expense-delete" aria-label="Hapus">×</button>
                        </td>
                    </tr>

                    <tr data-farm="Lahan B - Cikembar" data-category="Pestisida" data-date="2026-11-28">
                        <td>28 Nov 2026</td>
                        <td>
                            <strong>Lahan B - Cikembar</strong>
                            <small>Siklus Tanam 1</small>
                        </td>
                        <td><span class="expense-category-tag">Pestisida</span></td>
                        <td>
                            <strong>Insektisida tanaman</strong>
                            <small>Pengendalian hama</small>
                        </td>
                        <td>5 liter</td>
                        <td class="expense-amount">Rp 850.000</td>
                        <td class="expense-actions">
                            <button type="button" class="expense-edit" disabled title="Edit belum tersedia">✎</button>
                            <button type="button" class="expense-delete" aria-label="Hapus">×</button>
                        </td>
                    </tr>

                    <tr data-farm="Lahan A - Sukamaju" data-category="Pengolahan Lahan" data-date="2026-11-20">
                        <td>20 Nov 2026</td>
                        <td>
                            <strong>Lahan A - Sukamaju</strong>
                            <small>Siklus Tanam 1</small>
                        </td>
                        <td><span class="expense-category-tag">Pengolahan Lahan</span></td>
                        <td>
                            <strong>Sewa traktor</strong>
                            <small>Pengolahan tanah</small>
                        </td>
                        <td>1 paket</td>
                        <td class="expense-amount">Rp 3.000.000</td>
                        <td class="expense-actions">
                            <button type="button" class="expense-edit" disabled title="Edit belum tersedia">✎</button>
                            <button type="button" class="expense-delete" aria-label="Hapus">×</button>
                        </td>
                    </tr>

                    <tr data-farm="Lahan C - Babakan Pari" data-category="Irigasi" data-date="2026-10-18">
                        <td>18 Okt 2026</td>
                        <td>
                            <strong>Lahan C - Babakan Pari</strong>
                            <small>Belum ada siklus aktif</small>
                        </td>
                        <td><span class="expense-category-tag">Irigasi</span></td>
                        <td>
                            <strong>Perawatan saluran air</strong>
                            <small>Perawatan lahan</small>
                        </td>
                        <td>1 paket</td>
                        <td class="expense-amount">Rp 750.000</td>
                        <td class="expense-actions">
                            <button type="button" class="expense-edit" disabled title="Edit belum tersedia">✎</button>
                            <button type="button" class="expense-delete" aria-label="Hapus">×</button>
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>

        {{-- TABLE FOOTER --}}
        <div class="expense-table-footer">
            <span id="expenseVisibleCount">Menampilkan 6 dari 6 transaksi</span>

            <div class="expense-pagination">
                <button type="button" disabled>‹</button>
                <button type="button" class="active">1</button>
                <button type="button" disabled>›</button>
            </div>
        </div>

    </section>

    {{-- CHANGE HISTORY --}}
    <section class="expense-panel expense-history-panel">

        <div class="expense-panel-heading">
            <div>
                <h2>Riwayat Perubahan Data</h2>
                <p>Aktivitas terbaru pada pencatatan pengeluaran.</p>
            </div>
            <span class="expense-history-label">Aktivitas Terbaru</span>
        </div>

        <div class="expense-history-list">

            <article class="expense-history-item">
                <span class="expense-history-dot added"></span>
                <div>
                    <strong>Pengeluaran baru ditambahkan</strong>
                    <p>Pupuk NPK Mutiara · Lahan A - Sukamaju</p>
                    <small>20 Desember 2026, 09:15 · oleh Admin</small>
                </div>
                <span class="expense-history-action added">Tambah</span>
            </article>

            <article class="expense-history-item">
                <span class="expense-history-dot edited"></span>
                <div>
                    <strong>Data pengeluaran diperbarui</strong>
                    <p>Upah tenaga pengolahan · Lahan A - Sukamaju</p>
                    <small>19 Desember 2026, 14:30 · oleh Admin</small>
                </div>
                <span class="expense-history-action edited">Ubah</span>
            </article>

            <article class="expense-history-item">
                <span class="expense-history-dot deleted"></span>
                <div>
                    <strong>Catatan pengeluaran dihapus</strong>
                    <p>Pembelian perlengkapan tambahan · Lahan B - Cikembar</p>
                    <small>18 Desember 2026, 11:05 · oleh Admin</small>
                </div>
                <span class="expense-history-action deleted">Hapus</span>
            </article>

        </div>
    </section>

</div>
@endsection


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const search = document.getElementById('expenseSearch');
    const farmFilter = document.getElementById('expenseFarmFilter');
    const categoryFilter = document.getElementById('expenseCategoryFilter');
    const monthFilter = document.getElementById('expenseMonthFilter');

    const tbody = document.getElementById('expenseTableBody');
    const visibleCount = document.getElementById('expenseVisibleCount');
    const recordCount = document.getElementById('expenseRecordCount');

    function getRows() {
        return Array.from(tbody.querySelectorAll('tr'));
    }

    // FILTER TABLE
    function filterExpenses() {
        const keyword = search.value.toLowerCase().trim();
        const farm = farmFilter.value;
        const category = categoryFilter.value;
        const month = monthFilter.value;

        const rows = getRows();
        let visible = 0;

        rows.forEach(row => {
            const text = row.textContent.toLowerCase();

            const matches =
                text.includes(keyword) &&
                (!farm || row.dataset.farm === farm) &&
                (!category || row.dataset.category === category) &&
                (!month || row.dataset.date.startsWith(month));

            row.hidden = !matches;

            if (matches) {
                visible++;
            }
        });

        visibleCount.textContent =
            `Menampilkan ${visible} dari ${rows.length} transaksi`;

        recordCount.textContent = `${rows.length} Transaksi`;
    }

    [search, farmFilter, categoryFilter, monthFilter].forEach(control => {
        control.addEventListener('input', filterExpenses);
        control.addEventListener('change', filterExpenses);
    });

    // DELETE SAMPLE ROW
    tbody.addEventListener('click', function (event) {
        const button = event.target.closest('.expense-delete');

        if (!button) return;

        const row = button.closest('tr');

        if (confirm('Hapus baris contoh ini dari tampilan?')) {
            row.remove();
            filterExpenses();
        }
    });

    // GET VISIBLE DATA FOR EXPORT
    function getExportData() {
        return getRows()
            .filter(row => !row.hidden)
            .map(row => {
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

        const printWindow = window.open('', '_blank');

        if (!printWindow) {
            alert('Izinkan pop-up pada browser untuk membuat laporan PDF.');
            return;
        }

        const doc = printWindow.document;

        doc.open();

        // Create a separate HTML document for printing.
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

        printWindow.onload = function () {
            printWindow.print();
        };
    });

    // INITIAL TABLE STATE
    filterExpenses();

});
</script>
@endpush
