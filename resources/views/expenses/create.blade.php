
@extends('layouts.app')

@section('title', 'Pencatatan Pengeluaran - Nurtura')

@section('content')
<div class="expense-page expense-create-page">

    <div class="expense-page-heading">
        <div>
            <a href="{{ route('expenses.index') }}" class="expense-back-link">
                ← Kembali ke Pengelolaan Pengeluaran
            </a>
            <h1>Pencatatan Pengeluaran Baru</h1>
            <p>Catat biaya produksi untuk setiap lahan dan siklus tanam.</p>
        </div>

        {{-- <span class="expense-form-status">● Formulir Baru</span> --}}
        <span class="expense-form-status">
            <span class="expense-status-dot"></span>
            Kalkulasi Otomatis Disinkronisasi
        </span>
    </div>

    <form id="expenseCreateForm" enctype="multipart/form-data">

        @csrf

        <div class="expense-form-intro">
            <div>
                <h2>Data Pengeluaran</h2>
                <p>Tambahkan satu atau beberapa transaksi pengeluaran sekaligus.</p>
            </div>
            <span id="expenseEntryCount">1 Entri</span>
        </div>

        <div id="expenseEntryRows">

            {{-- EXPENSE ENTRY TEMPLATE / FIRST ENTRY --}}
            <section class="expense-entry-card" data-expense-entry>

                <div class="expense-entry-header">
                    <div class="expense-entry-title">
                        <span class="expense-entry-number">1</span>
                        <div>
                            <h3>Data Pengeluaran</h3>
                            <p>Informasi transaksi dan biaya produksi.</p>
                        </div>
                    </div>

                    <button type="button" class="expense-remove-entry"
                        aria-label="Hapus entri" disabled>
                        ×
                    </button>
                </div>

                <div class="expense-entry-grid">

                    {{-- <div class="expense-field">
                        <label>Lahan <span>*</span></label>
                        <select name="expenses[0][farm]" required>
                            <option value="" disabled selected>Pilih lahan</option>
                            <option value="Lahan A - Sukamaju">Lahan A - Sukamaju</option>
                            <option value="Lahan B - Cikembar">Lahan B - Cikembar</option>
                            <option value="Lahan C - Babakan Pari">Lahan C - Babakan Pari</option>
                        </select>
                    </div>

                    <div class="expense-field">
                        <label>Siklus Tanam <span>*</span></label>
                        <select name="expenses[0][planting_cycle]" required>
                            <option value="" disabled selected>Pilih siklus tanam</option>
                            <option value="Siklus Tanam 1">Siklus Tanam 1</option>
                            <option value="Siklus Tanam 2">Siklus Tanam 2</option>
                            <option value="Siklus Tanam 3">Siklus Tanam 3</option>
                            <option value="Belum ada siklus aktif">Belum ada siklus aktif</option>
                        </select>
                    </div> --}}
                    <div class="expense-field expense-field-full">
                        <label>Lahan / Siklus Tanam <span>*</span></label>
                        <select name="expenses[0][planting_cycle_id]" required>
                            <option value="" disabled selected>Pilih lahan dan siklus tanam</option>

                            <option value="1">
                                Lahan A - Sukamaju · Siklus Tanam 1 · Padi Ciherang
                            </option>

                            <option value="2">
                                Lahan B - Cikembar · Siklus Tanam 1 · Cabai Rawit Merah
                            </option>

                            <option value="3">
                                Lahan C - Babakan Pari · Belum ada siklus tanam aktif
                            </option>
                        </select>
                    </div>

                    <div class="expense-field">
                        <label>Kategori Pengeluaran <span>*</span></label>
                        <select name="expenses[0][category]" required>
                            <option value="" disabled selected>Pilih kategori</option>
                            <option value="Benih">Benih</option>
                            <option value="Pupuk">Pupuk</option>
                            <option value="Pestisida">Pestisida</option>
                            <option value="Tenaga Kerja">Tenaga Kerja</option>
                            <option value="Pengolahan Lahan">Pengolahan Lahan</option>
                            <option value="Irigasi">Irigasi</option>
                            <option value="Peralatan">Peralatan</option>
                            <option value="Transportasi">Transportasi</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>

                    <div class="expense-field">
                        <label>Tanggal Pengeluaran <span>*</span></label>
                        <input type="date" name="expenses[0][expense_date]" required>
                    </div>

                    <div class="expense-field expense-field-full">
                        <label>Nama Item / Keterangan <span>*</span></label>
                        <input type="text" name="expenses[0][item_name]"
                            placeholder="Contoh: Pembelian pupuk NPK Mutiara"
                            maxlength="150" required>
                    </div>

                    <div class="expense-field">
                        <label>Jumlah <span>*</span></label>
                        <input type="number" name="expenses[0][quantity]"
                            class="expense-quantity" min="0.01" step="0.01"
                            placeholder="Contoh: 10" required>
                    </div>

                    <div class="expense-field">
                        <label>Satuan <span>*</span></label>
                        <select name="expenses[0][unit]" required>
                            <option value="kg">Kilogram (kg)</option>
                            <option value="gram">Gram</option>
                            <option value="liter">Liter</option>
                            <option value="ml">Mililiter (ml)</option>
                            <option value="sak">Sak</option>
                            <option value="botol">Botol</option>
                            <option value="buah">Buah</option>
                            <option value="paket">Paket</option>
                            <option value="orang">Orang</option>
                            <option value="hari">Hari</option>
                            <option value="unit">Unit</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>

                    <div class="expense-field">
                        <label>Harga Satuan (Rp) <span>*</span></label>
                        <input type="number" name="expenses[0][unit_price]"
                            class="expense-unit-price" min="0" step="1"
                            placeholder="Contoh: 450000" required>
                    </div>

                    <div class="expense-field">
                        <label>Total Biaya</label>
                        <div class="expense-total-display">
                            <span class="expense-total-value">Rp 0</span>
                        </div>
                    </div>

                    <div class="expense-field expense-field-full">
                        <label>Bukti Transaksi <small>Opsional</small></label>
                        <label class="expense-receipt-upload">
                            <input type="file" name="expenses[0][receipt]"
                                class="expense-receipt-input"
                                accept="image/png,image/jpeg,image/webp,.pdf">
                            <span class="expense-receipt-icon">＋</span>
                            <span class="expense-receipt-copy">
                                <strong class="expense-receipt-name">Unggah bukti transaksi</strong>
                                <small>PNG, JPG, WEBP, atau PDF</small>
                            </span>
                            <span class="expense-receipt-browse">Pilih File</span>
                        </label>
                    </div>

                    <div class="expense-field expense-field-full">
                        <label>Catatan <small>Opsional</small></label>
                        <textarea name="expenses[0][notes]" rows="2"
                            placeholder="Tambahkan keterangan lain mengenai pengeluaran ini..."></textarea>
                    </div>

                </div>

                <div class="expense-entry-footer">
                    <span>Total pengeluaran entri ini</span>
                    <strong class="expense-entry-total">Rp 0</strong>
                </div>

            </section>

        </div>

        <button type="button" class="expense-add-entry" id="addExpenseEntry">
            + Tambah Entri Pengeluaran
        </button>

        <section class="expense-grand-total">
            <div>
                <span>Total Seluruh Pengeluaran</span>
                <small>Akumulasi dari seluruh entri di atas.</small>
            </div>
            <strong id="expenseGrandTotal">Rp 0</strong>
        </section>

        <div class="expense-form-tip">
            <span>i</span>
            <p>
                Pastikan setiap pengeluaran terhubung dengan lahan dan siklus
                tanam yang tepat. Total biaya dihitung otomatis berdasarkan
                jumlah dan harga satuan.
            </p>
        </div>

        <div class="expense-form-actions">
            <a href="{{ route('expenses.index') }}" class="expense-cancel-button">
                Batal
            </a>
            <button type="button" class="expense-submit-button" id="reviewExpenses">
                Tinjau Pengeluaran →
            </button>
        </div>

    </form>

    {{-- REVIEW MODAL --}}
    <div class="expense-review-overlay" id="expenseReviewOverlay" hidden>
        <div class="expense-review-modal">

            <div class="expense-review-heading">
                <div>
                    <h2>Periksa Pengeluaran</h2>
                    <p>Pastikan seluruh informasi sudah benar sebelum dikonfirmasi.</p>
                </div>
                <button type="button" id="closeExpenseReview" aria-label="Tutup">×</button>
            </div>

            <div id="expenseReviewContent"></div>

            <div class="expense-review-total">
                <span>Total Seluruh Pengeluaran</span>
                <strong id="expenseReviewGrandTotal">Rp 0</strong>
            </div>

            <div class="expense-review-actions">
                <button type="button" class="expense-cancel-button" id="backToExpenseForm">
                    Kembali
                </button>
                <button type="button" class="expense-submit-button" id="confirmExpenses">
                    Konfirmasi Pengeluaran
                </button>
            </div>

        </div>
    </div>

    <div class="expense-toast" id="expenseToast" role="status" aria-live="polite">
        <strong>Formulir siap!</strong>
        <span>Antarmuka berjalan. Penyimpanan ke database akan dihubungkan pada tahap backend.</span>
    </div>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const container = document.getElementById('expenseEntryRows');
    const addButton = document.getElementById('addExpenseEntry');
    const entryCount = document.getElementById('expenseEntryCount');
    const grandTotal = document.getElementById('expenseGrandTotal');

    const reviewButton = document.getElementById('reviewExpenses');
    const reviewOverlay = document.getElementById('expenseReviewOverlay');
    const reviewContent = document.getElementById('expenseReviewContent');
    const reviewGrandTotal = document.getElementById('expenseReviewGrandTotal');

    const closeReview = document.getElementById('closeExpenseReview');
    const backButton = document.getElementById('backToExpenseForm');
    const confirmButton = document.getElementById('confirmExpenses');
    const toast = document.getElementById('expenseToast');

    const form = document.getElementById('expenseCreateForm');

    function formatRupiah(value) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0
        }).format(value || 0);
    }

    function getEntryTotal(row) {
        const quantity = Number(
            row.querySelector('.expense-quantity').value
        ) || 0;

        const price = Number(
            row.querySelector('.expense-unit-price').value
        ) || 0;

        return quantity * price;
    }

    function updateEntryTotal(row) {
        const total = getEntryTotal(row);

        row.querySelector('.expense-total-value').textContent =
            formatRupiah(total);

        row.querySelector('.expense-entry-total').textContent =
            formatRupiah(total);

        updateGrandTotal();
    }

    function updateGrandTotal() {
        const rows = Array.from(
            container.querySelectorAll('[data-expense-entry]')
        );

        const total = rows.reduce((sum, row) => {
            return sum + getEntryTotal(row);
        }, 0);

        grandTotal.textContent = formatRupiah(total);
        entryCount.textContent = `${rows.length} Entri`;

        return total;
    }

    function updateEntryIndexes() {
        const rows = Array.from(
            container.querySelectorAll('[data-expense-entry]')
        );

        rows.forEach((row, index) => {
            row.querySelector('.expense-entry-number').textContent =
                index + 1;

            row.querySelectorAll('[name]').forEach(field => {
                field.name = field.name.replace(
                    /expenses\[\d+\]/,
                    `expenses[${index}]`
                );
            });

            row.querySelector('.expense-remove-entry').disabled =
                rows.length === 1;
        });

        entryCount.textContent = `${rows.length} Entri`;
        updateGrandTotal();
    }

    function clearEntry(row) {
        row.querySelectorAll('input').forEach(input => {
            if (input.type === 'file') {
                input.value = '';
            } else {
                input.value = '';
            }
            input.setCustomValidity('');
        });

        row.querySelectorAll('select').forEach(select => {
            select.selectedIndex = 0;
        });

        row.querySelectorAll('textarea').forEach(textarea => {
            textarea.value = '';
        });

        row.querySelector('.expense-receipt-name').textContent =
            'Unggah bukti transaksi';

        updateEntryTotal(row);
    }

    function addEntry() {
        const firstRow = container.querySelector('[data-expense-entry]');
        const newRow = firstRow.cloneNode(true);

        clearEntry(newRow);

        container.appendChild(newRow);
        updateEntryIndexes();

        newRow.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });
    }

    addButton.addEventListener('click', addEntry);

    container.addEventListener('click', function (event) {
        const removeButton = event.target.closest('.expense-remove-entry');

        if (!removeButton || removeButton.disabled) return;

        const row = removeButton.closest('[data-expense-entry]');
        row.remove();

        updateEntryIndexes();
    });

    container.addEventListener('input', function (event) {
        if (
            event.target.classList.contains('expense-quantity') ||
            event.target.classList.contains('expense-unit-price')
        ) {
            updateEntryTotal(event.target.closest('[data-expense-entry]'));
        }
    });

    container.addEventListener('change', function (event) {
        if (event.target.classList.contains('expense-receipt-input')) {
            const file = event.target.files[0];
            const row = event.target.closest('[data-expense-entry]');

            row.querySelector('.expense-receipt-name').textContent =
                file ? file.name : 'Unggah bukti transaksi';
        }
    });

    function validateEntries() {
        const rows = Array.from(
            container.querySelectorAll('[data-expense-entry]')
        );

        for (const row of rows) {
            const fields = row.querySelectorAll(
                'select[required], input[required]'
            );

            for (const field of fields) {
                if (!field.checkValidity()) {
                    field.reportValidity();
                    field.focus();
                    return false;
                }
            }

            const quantity = Number(
                row.querySelector('.expense-quantity').value
            );

            const price = Number(
                row.querySelector('.expense-unit-price').value
            );

            if (quantity <= 0 || price < 0) {
                alert('Jumlah harus lebih dari 0 dan harga tidak boleh negatif.');
                return false;
            }
        }

        return true;
    }

    function createReviewField(label, value) {
        const item = document.createElement('div');
        item.className = 'expense-review-field';

        const heading = document.createElement('span');
        heading.textContent = label;

        const content = document.createElement('strong');
        content.textContent = value || '-';

        item.append(heading, content);

        return item;
    }

    function populateReview() {
        reviewContent.replaceChildren();

        const rows = Array.from(
            container.querySelectorAll('[data-expense-entry]')
        );

        rows.forEach((row, index) => {
            const card = document.createElement('article');
            card.className = 'expense-review-entry';

            const heading = document.createElement('h3');
            heading.textContent = `Pengeluaran ${index + 1}`;

            const grid = document.createElement('div');
            grid.className = 'expense-review-grid';

            const getValue = selector => {
                const field = row.querySelector(selector);
                return field ? field.value.trim() : '';
            };

            const values = [
                ['Lahan / Siklus Tanam', getValue('select[name$="[planting_cycle_id]"]')],
                ['Kategori', getValue('select[name$="[category]"]')],
                ['Tanggal', getValue('input[name$="[expense_date]"]')],
                ['Nama Item', getValue('input[name$="[item_name]"]')],
                ['Jumlah', `${getValue('.expense-quantity')} ${getValue('select[name$="[unit]"]')}`],
                ['Harga Satuan', formatRupiah(Number(getValue('.expense-unit-price')))],
                ['Total Biaya', formatRupiah(getEntryTotal(row))],
                ['Bukti Transaksi', row.querySelector('.expense-receipt-input').files[0]?.name || 'Tidak ada'],
                ['Catatan', getValue('textarea[name$="[notes]"]') || '-']
            ];

            values.forEach(([label, value]) => {
                grid.appendChild(createReviewField(label, value));
            });

            card.append(heading, grid);
            reviewContent.appendChild(card);
        });

        const total = updateGrandTotal();
        reviewGrandTotal.textContent = formatRupiah(total);
    }

    reviewButton.addEventListener('click', function () {
        if (!validateEntries()) return;

        populateReview();
        reviewOverlay.hidden = false;
        document.body.classList.add('expense-modal-open');
    });

    function hideReview() {
        reviewOverlay.hidden = true;
        document.body.classList.remove('expense-modal-open');
    }

    closeReview.addEventListener('click', hideReview);
    backButton.addEventListener('click', hideReview);

    reviewOverlay.addEventListener('click', function (event) {
        if (event.target === reviewOverlay) hideReview();
    });

    confirmButton.addEventListener('click', function () {
        if (!validateEntries()) {
            hideReview();
            return;
        }

        hideReview();
        toast.classList.add('show');

        setTimeout(() => {
            toast.classList.remove('show');
        }, 5000);

        // Frontend demonstration only.
        // Database submission will be connected during backend integration.
    });

    form.addEventListener('submit', function (event) {
        event.preventDefault();
    });

    updateEntryIndexes();

});
</script>
@endpush