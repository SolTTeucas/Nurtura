@extends('layouts.app')

@section('title', 'Tambah Lahan - Nurtura')

@section('content')
<div class="farm-create-page">

    <div class="farm-create-heading">
        <div>
            <a href="{{ route('farms.index') }}" class="farm-back-link">
                <span aria-hidden="true">&larr;</span> Kembali ke Daftar Lahan
            </a>
            <h1>Tambah Lahan Baru</h1>
            <p>Lengkapi informasi lahan dan rencana penanaman untuk mulai mengelolanya.</p>
        </div>
    </div>

    <div class="farm-wizard">

        {{-- STEP NAVIGATION --}}
        <div class="farm-wizard-steps" id="farmWizardSteps">
            <div class="wizard-step active" data-step-indicator="0">
                <div class="wizard-step-number">1</div>
                <div class="wizard-step-copy">
                    <strong>Informasi Lahan</strong>
                    <span>Data dasar lahan</span>
                </div>
            </div>

            <div class="wizard-step-line"></div>

            <div class="wizard-step" data-step-indicator="1">
                <div class="wizard-step-number">2</div>
                <div class="wizard-step-copy">
                    <strong>Informasi Tanaman</strong>
                    <span>Komoditas dan varietas</span>
                </div>
            </div>

            <div class="wizard-step-line"></div>

            <div class="wizard-step" data-step-indicator="2">
                <div class="wizard-step-number">3</div>
                <div class="wizard-step-copy">
                    <strong>Jadwal Tanam</strong>
                    <span>Periode penanaman</span>
                </div>
            </div>
        </div>

        <form id="farmCreateForm"
              method="POST"
              action="{{ url('/backend/farms') }}"
              enctype="multipart/form-data">
            @csrf

            {{-- SERVER VALIDATION ERRORS --}}
            <div id="farmSubmissionErrors"
                 class="alert alert-danger"
                 role="alert"
                 hidden
                 style="margin-bottom: 20px;">
            </div>

            {{-- STEP 1: GENERAL INFORMATION --}}
            <section class="wizard-panel active" data-step="0">
                <div class="wizard-form-grid">

                    <div class="wizard-field full-width">
                        <label for="farm_name">Nama Lahan <span>*</span></label>
                        <input type="text" id="farm_name" name="farm_name"
                            placeholder="Contoh: Lahan A - Sukamaju"
                            required maxlength="100">
                    </div>

                    <div class="wizard-field full-width">
                        <label for="location">Lokasi <span>*</span></label>
                        <input type="text" id="location" name="location"
                            placeholder="Ketik lokasi lahan"
                            required maxlength="255">
                    </div>

                    <div class="wizard-field">
                        <label for="land_area">Luas Lahan <span>*</span></label>
                        <div class="land-area-input">
                            <input type="number" id="land_area" name="land_area"
                                placeholder="Contoh: 1.5"
                                min="0.01" step="0.1" required>
                            <select id="land_area_unit" name="land_area_unit"
                                aria-label="Satuan luas lahan">
                                <option value="ha">Ha</option>
                                <option value="m2">m²</option>
                            </select>
                        </div>
                    </div>

                    <div class="wizard-field">
                        <label for="soil_type">Jenis Tanah <span>*</span></label>
                        <select id="soil_type" name="soil_type" required>
                            <option value="" disabled selected>Pilih jenis tanah</option>
                            <option value="Lempung">Lempung</option>
                            <option value="Andosol">Andosol</option>
                            <option value="Aluvial">Aluvial</option>
                            <option value="Regosol">Regosol</option>
                            <option value="Grumosol">Grumosol</option>
                            <option value="Latosol">Latosol</option>
                            <option value="Mediteran">Mediteran</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>

                    <div class="wizard-field full-width">
                        <label for="irrigation_type">Jenis Pengairan <span>*</span></label>
                        <select id="irrigation_type" name="irrigation_type" required>
                            <option value="" disabled selected>Pilih jenis pengairan</option>
                            <option value="Irigasi teknis">Irigasi teknis</option>
                            <option value="Irigasi setengah teknis">Irigasi setengah teknis</option>
                            <option value="Irigasi sederhana">Irigasi sederhana</option>
                            <option value="Tadah hujan">Tadah hujan</option>
                            <option value="Pompa">Pompa</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>

                    <div class="wizard-field full-width">
                        <label for="farm_photo">
                            Thumbnail Lahan
                            <span class="optional-label">Opsional</span>
                        </label>

                        <label for="farm_photo" class="farm-upload-area" id="farmUploadArea">
                            <input type="file" id="farm_photo" name="photo"
                                accept="image/png,image/jpeg,image/webp">

                            <div class="farm-upload-placeholder" id="uploadPlaceholder">
                                <div class="upload-icon">＋</div>
                                <strong>Unggah foto lahan</strong>
                                <span>Klik untuk memilih foto atau tarik file ke area ini.</span>
                                <small>PNG, JPG, atau WEBP · Maksimal 2 MB</small>
                            </div>

                            <div class="farm-upload-preview" id="uploadPreview">
                                <img src="" alt="Pratinjau foto lahan" id="farmPhotoPreview">
                                <div class="farm-upload-file-info">
                                    <strong id="farmPhotoName">Nama foto</strong>
                                    <span id="farmPhotoSize">Ukuran foto</span>
                                    <span class="farm-change-photo">Ganti foto</span>
                                </div>
                            </div>
                        </label>
                    </div>

                </div>
            </section>

            {{-- STEP 2: CROP INFORMATION --}}
            <section class="wizard-panel" data-step="1">

                <div class="wizard-form-grid">
                    <div class="wizard-field full-width">
                        <label for="crop_name">Jenis Tanaman <span>*</span></label>
                        <input type="text" id="crop_name" name="crop_name"
                            placeholder="Contoh: Padi"
                            required maxlength="100">
                    </div>

                    <div class="wizard-field full-width">
                        <label for="crop_variety">Varietas <span>*</span></label>
                        <input type="text" id="crop_variety" name="crop_variety"
                            placeholder="Contoh: Ciherang, IR 64, Inpari 32"
                            required maxlength="100">
                    </div>
                </div>

                {{-- FERTILIZER REQUIREMENTS --}}
                <div class="requirement-section">
                    <div class="requirement-heading">
                        <div>
                            <h3>Kebutuhan Pupuk</h3>
                            <p>Tambahkan jenis pupuk yang direncanakan untuk siklus tanam ini.</p>
                        </div>
                    </div>

                    <div id="fertilizerRows">
                        <div class="requirement-row" data-row-type="fertilizer">
                            <div class="requirement-row-number">1</div>

                            <div class="requirement-row-fields">
                                <div class="requirement-field fertilizer-name">
                                    <label>Nama Pupuk</label>
                                    <input type="text" name="fertilizers[0][name]"
                                        placeholder="Contoh: NPK">
                                </div>

                                <div class="requirement-field">
                                    <label>Jumlah</label>
                                    <input type="number" name="fertilizers[0][quantity]"
                                        min="0.01" step="0.01" placeholder="0">
                                </div>

                                <div class="requirement-field">
                                    <label>Satuan</label>
                                    <select name="fertilizers[0][unit]">
                                        <option value="kg">kg</option>
                                        <option value="gram">gram</option>
                                        <option value="liter">liter</option>
                                        <option value="sak">sak</option>
                                    </select>
                                </div>

                                <div class="requirement-field fertilizer-notes">
                                    <label>Catatan</label>
                                    <input type="text" name="fertilizers[0][notes]"
                                        placeholder="Opsional">
                                </div>
                            </div>

                            <button type="button" class="remove-requirement-row"
                                aria-label="Hapus pupuk" disabled>×</button>
                        </div>
                    </div>

                    <button type="button" class="add-requirement-button" id="addFertilizer">
                        + Tambah Pupuk
                    </button>
                </div>

                {{-- PESTICIDE REQUIREMENTS --}}
                <div class="requirement-section">
                    <div class="requirement-heading">
                        <div>
                            <h3>Kebutuhan Pestisida</h3>
                            <p>Catat pestisida yang direncanakan untuk perlindungan tanaman.</p>
                        </div>
                    </div>

                    <div id="pesticideRows">
                        <div class="requirement-row" data-row-type="pesticide">
                            <div class="requirement-row-number">1</div>

                            <div class="requirement-row-fields">
                                <div class="requirement-field fertilizer-name">
                                    <label>Nama Pestisida</label>
                                    <input type="text" name="pesticides[0][name]"
                                        placeholder="Contoh: Insektisida">
                                </div>

                                <div class="requirement-field">
                                    <label>Jumlah</label>
                                    <input type="number" name="pesticides[0][quantity]"
                                        min="0.01" step="0.01" placeholder="0">
                                </div>

                                <div class="requirement-field">
                                    <label>Satuan</label>
                                    <select name="pesticides[0][unit]">
                                        <option value="liter">liter</option>
                                        <option value="ml">ml</option>
                                        <option value="kg">kg</option>
                                        <option value="gram">gram</option>
                                        <option value="botol">botol</option>
                                    </select>
                                </div>

                                <div class="requirement-field fertilizer-notes">
                                    <label>Catatan</label>
                                    <input type="text" name="pesticides[0][notes]"
                                        placeholder="Opsional">
                                </div>
                            </div>

                            <button type="button" class="remove-requirement-row"
                                aria-label="Hapus pestisida" disabled>×</button>
                        </div>
                    </div>

                    <button type="button" class="add-requirement-button" id="addPesticide">
                        + Tambah Pestisida
                    </button>
                </div>

            </section>

            {{-- STEP 3: PLANTING SCHEDULE --}}
            <section class="wizard-panel" data-step="2">

                <div class="schedule-section">
                    <div class="schedule-section-heading">
                        <h3>Periode Tanam</h3>
                        <p>Tentukan tanggal mulai dan akhir periode tanam.</p>
                    </div>

                    <div class="wizard-form-grid">
                        <div class="wizard-field">
                            <label for="planting_date">Tanggal Mulai Tanam <span>*</span></label>
                            <input type="date" id="planting_date"
                                name="planting_date" required>
                        </div>

                        <div class="wizard-field">
                            <label for="planting_end_date">Akhir Periode Tanam <span>*</span></label>
                            <input type="date" id="planting_end_date"
                                name="planting_end_date" required>
                        </div>
                    </div>
                </div>

                <div class="schedule-section harvest-section">
                    <div class="schedule-section-heading">
                        <h3>Estimasi Panen</h3>
                        <p>Tambahkan satu atau beberapa periode panen yang diperkirakan.</p>
                    </div>

                    <div id="harvestRows">
                        <div class="harvest-row" data-harvest-row>

                            <div class="harvest-row-header">
                                <span class="harvest-number">1</span>
                                <strong>Periode Panen</strong>
                                <button type="button" class="remove-harvest-row"
                                    aria-label="Hapus periode panen" disabled>×</button>
                            </div>

                            <div class="harvest-row-grid">
                                <div class="wizard-field">
                                    <label>Mulai Panen <span>*</span></label>
                                    <input type="date" name="harvests[0][start_date]" required>
                                </div>

                                <div class="wizard-field">
                                    <label>Akhir Panen <span>*</span></label>
                                    <input type="date" name="harvests[0][end_date]" required>
                                </div>

                                <div class="wizard-field">
                                    <label>Estimasi Hasil <span>*</span></label>
                                    <input type="number" name="harvests[0][yield]"
                                        min="0.01" step="0.01" placeholder="Contoh: 45"
                                        required>
                                </div>

                                <div class="wizard-field">
                                    <label>Satuan Hasil</label>
                                    <select name="harvests[0][unit]">
                                        <option value="kg">kg</option>
                                        <option value="ton">Ton</option>
                                        <option value="kuintal">Kuintal</option>
                                        <option value="ikat">Ikat</option>
                                        <option value="buah">Buah</option>
                                    </select>
                                </div>

                                <div class="wizard-field full-width">
                                    <label>Catatan <span class="optional-label">Opsional</span></label>
                                    <input type="text" name="harvests[0][notes]"
                                        placeholder="Catatan mengenai periode panen ini...">
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="button" class="add-harvest-button" id="addHarvest">
                        + Tambah Estimasi Panen
                    </button>
                </div>

                <div class="wizard-tip">
                    <span class="wizard-tip-icon">i</span>
                    <p>Estimasi hasil merupakan perkiraan awal dan dapat diperbarui sesuai perkembangan tanaman serta kondisi panen di lapangan.</p>
                </div>
            </section>

            {{-- REVIEW --}}
            <section class="wizard-panel" data-step="review">

                <div class="wizard-panel-heading">
                    <div class="wizard-heading-icon">✓</div>
                    <div>
                        <h2>Periksa Informasi Lahan</h2>
                        <p>Pastikan informasi yang kamu masukkan sudah benar sebelum melanjutkan.</p>
                    </div>
                </div>

                <div class="farm-review-card">

                    <div class="farm-review-section">
                        <div class="farm-review-heading">
                            <h3>Informasi Lahan</h3>
                            <button type="button" class="review-edit-button"
                                data-edit-step="0">Ubah</button>
                        </div>

                        <div class="farm-review-grid">
                            <div><span>Nama Lahan</span><strong id="review_farm_name">-</strong></div>
                            <div><span>Lokasi</span><strong id="review_location">-</strong></div>
                            <div><span>Luas Lahan</span><strong id="review_land_area">-</strong></div>
                            <div><span>Jenis Tanah</span><strong id="review_soil_type">-</strong></div>
                            <div>
                                <span>Jenis Pengairan</span>
                                <strong id="review_irrigation_type">-</strong>
                            </div>
                            <div class="farm-review-photo" id="reviewPhotoContainer">
                                <img src="" alt="Foto lahan" id="reviewPhoto">
                                <span>Foto lahan</span>
                            </div>
                        </div>
                    </div>

                    <div class="farm-review-section">
                        <div class="farm-review-heading">
                            <h3>Informasi Tanaman</h3>
                            <button type="button" class="review-edit-button"
                                data-edit-step="1">Ubah</button>
                        </div>

                        <div class="farm-review-grid">
                            <div><span>Komoditas</span><strong id="review_crop_name">-</strong></div>
                            <div><span>Varietas</span><strong id="review_crop_variety">-</strong></div>
                        </div>

                        <div class="review-repeatable-group">
                            <h4>Kebutuhan Pupuk</h4>
                            <div id="reviewFertilizers"></div>
                        </div>

                        <div class="review-repeatable-group">
                            <h4>Kebutuhan Pestisida</h4>
                            <div id="reviewPesticides"></div>
                        </div>
                    </div>

                    <div class="farm-review-section">
                        <div class="farm-review-heading">
                            <h3>Jadwal Penanaman</h3>
                            <button type="button" class="review-edit-button"
                                data-edit-step="2">Ubah</button>
                        </div>

                        <div class="farm-review-grid">
                            <div>
                                <span>Mulai Tanam</span>
                                <strong id="review_planting_date">-</strong>
                            </div>
                            <div>
                                <span>Akhir Periode Tanam</span>
                                <strong id="review_planting_end_date">-</strong>
                            </div>
                        </div>

                        <div class="review-repeatable-group">
                            <h4>Estimasi Panen</h4>
                            <div id="reviewHarvests"></div>
                        </div>
                    </div>

                </div>

                <div class="wizard-tip">
                    <span class="wizard-tip-icon">i</span>
                    <p>Setelah dikonfirmasi, informasi ini akan digunakan untuk membuat data lahan dan siklus tanam.</p>
                </div>
            </section>

            {{-- NAVIGATION BUTTONS --}}
            <div class="wizard-footer">
                <button type="button" class="btn wizard-btn-back" id="wizardBack">
                    Kembali
                </button>

                <div class="wizard-footer-right">
                    <span class="wizard-step-counter" id="wizardStepCounter">
                        Langkah 1 dari 3
                    </span>

                    <button type="button" class="btn btn-nurtura wizard-btn-next"
                        id="wizardNext">
                        Selanjutnya <span aria-hidden="true">&rarr;</span>
                    </button>

                    <button type="button" class="btn btn-nurtura wizard-btn-next"
                        id="wizardReview" hidden>
                        Tinjau Informasi <span aria-hidden="true">&rarr;</span>
                    </button>

                    <button type="button" class="btn btn-nurtura wizard-btn-next"
                        id="wizardConfirm" hidden>
                        Konfirmasi Data <span aria-hidden="true">✓</span>
                    </button>
                </div>
            </div>

        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('farmCreateForm');
    const errorBox = document.getElementById('farmSubmissionErrors');

    const panels = Array.from(document.querySelectorAll('.wizard-panel'));
    const indicators = Array.from(document.querySelectorAll('[data-step-indicator]'));

    const backButton = document.getElementById('wizardBack');
    const nextButton = document.getElementById('wizardNext');
    const reviewButton = document.getElementById('wizardReview');
    const confirmButton = document.getElementById('wizardConfirm');
    const stepCounter = document.getElementById('wizardStepCounter');

    const harvestContainer = document.getElementById('harvestRows');

    const plantingDate = document.getElementById('planting_date');
    const plantingEndDate = document.getElementById('planting_end_date');

    let currentStep = 0;
    let isSubmitting = false;

    // -------------------------------------
    // WIZARD NAVIGATION
    // -------------------------------------

    function showStep(step) {
        currentStep = step;

        const isReview = step === 'review';

        panels.forEach(panel => {
            panel.classList.toggle('active', panel.dataset.step === String(step));
        });

        indicators.forEach((indicator, index) => {
            indicator.classList.toggle('active', !isReview && index === step);
            indicator.classList.toggle('completed', isReview || index < step);
        });

        backButton.hidden = step === 0;
        nextButton.hidden = isReview || step >= 2;
        reviewButton.hidden = isReview || step !== 2;
        confirmButton.hidden = !isReview;

        stepCounter.textContent = isReview
            ? 'Pemeriksaan akhir'
            : `Langkah ${step + 1} dari 3`;

        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function validateCurrentStep() {
        const panel = panels.find(
            item => item.dataset.step === String(currentStep)
        );

        const fields = panel.querySelectorAll('input, select, textarea');

        for (const field of fields) {
            if (field.type === 'file') continue;

            if (!field.checkValidity()) {
                field.reportValidity();
                field.focus();
                return false;
            }
        }

        return true;
    }

    function validateAllSteps() {
        const fields = form.querySelectorAll('input, select, textarea');

        for (const field of fields) {
            if (field.type === 'file' || !field.willValidate) continue;

            if (!field.checkValidity()) {
                const panel = field.closest('.wizard-panel');

                if (panel && panel.dataset.step !== 'review') {
                    showStep(Number(panel.dataset.step));
                }

                field.reportValidity();
                field.focus();
                return false;
            }
        }

        return true;
    }

    nextButton.addEventListener('click', function () {
        if (validateCurrentStep()) {
            showStep(currentStep + 1);
        }
    });

    backButton.addEventListener('click', function () {
        showStep(currentStep === 'review' ? 2 : currentStep - 1);
    });

    reviewButton.addEventListener('click', function () {
        if (!validateCurrentStep()) return;
        if (!validateScheduleRanges()) return;

        populateReview();
        showStep('review');
    });

    document.querySelectorAll('[data-edit-step]').forEach(button => {
        button.addEventListener('click', function () {
            showStep(Number(this.dataset.editStep));
        });
    });

    // -------------------------------------
    // REPEATABLE FERTILIZER / PESTICIDE ROWS
    // -------------------------------------

    function updateRequirementRows(container, type) {
        const rows = Array.from(container.querySelectorAll('.requirement-row'));

        rows.forEach((row, index) => {
            row.querySelector('.requirement-row-number').textContent = index + 1;

            row.querySelectorAll('[name]').forEach(field => {
                field.name = field.name.replace(
                    new RegExp(`${type}s\\[\\d+\\]`),
                    `${type}s[${index}]`
                );
            });

            row.querySelector('.remove-requirement-row').disabled =
                rows.length === 1;
        });
    }

    function addRequirementRow(type) {
        const container = document.getElementById(
            type === 'fertilizer' ? 'fertilizerRows' : 'pesticideRows'
        );

        const firstRow = container.querySelector('.requirement-row');
        const newRow = firstRow.cloneNode(true);

        newRow.querySelectorAll('input').forEach(input => {
            input.value = '';
        });

        newRow.querySelectorAll('select').forEach(select => {
            select.selectedIndex = 0;
        });

        container.appendChild(newRow);
        updateRequirementRows(container, type);
    }

    document.getElementById('addFertilizer').addEventListener('click', () => {
        addRequirementRow('fertilizer');
    });

    document.getElementById('addPesticide').addEventListener('click', () => {
        addRequirementRow('pesticide');
    });

    ['fertilizer', 'pesticide'].forEach(type => {
        const container = document.getElementById(
            type === 'fertilizer' ? 'fertilizerRows' : 'pesticideRows'
        );

        container.addEventListener('click', function (event) {
            const button = event.target.closest('.remove-requirement-row');

            if (!button || button.disabled) return;

            button.closest('.requirement-row').remove();
            updateRequirementRows(container, type);
        });
    });

    // -------------------------------------
    // REPEATABLE HARVEST ROWS
    // -------------------------------------

    function updateHarvestRows() {
        const rows = Array.from(
            harvestContainer.querySelectorAll('[data-harvest-row]')
        );

        rows.forEach((row, index) => {
            row.querySelector('.harvest-number').textContent = index + 1;

            row.querySelectorAll('[name]').forEach(field => {
                field.name = field.name.replace(
                    /harvests\[\d+\]/,
                    `harvests[${index}]`
                );
            });

            row.querySelector('.remove-harvest-row').disabled =
                rows.length === 1;
        });
    }

    document.getElementById('addHarvest').addEventListener('click', function () {
        const firstRow = harvestContainer.querySelector('[data-harvest-row]');
        const newRow = firstRow.cloneNode(true);

        newRow.querySelectorAll('input').forEach(input => {
            input.value = '';
            input.setCustomValidity('');
        });

        newRow.querySelectorAll('select').forEach(select => {
            select.selectedIndex = 0;
        });

        newRow.querySelector('[name$="[start_date]"]').min =
            plantingDate.value;

        harvestContainer.appendChild(newRow);
        updateHarvestRows();
    });

    harvestContainer.addEventListener('click', function (event) {
        const button = event.target.closest('.remove-harvest-row');

        if (!button || button.disabled) return;

        button.closest('[data-harvest-row]').remove();
        updateHarvestRows();
    });

    // -------------------------------------
    // DATE VALIDATION
    // -------------------------------------

    function updateDatePickerLimits() {
        plantingEndDate.min = plantingDate.value;

        harvestContainer.querySelectorAll('[data-harvest-row]').forEach(row => {
            const start = row.querySelector('[name$="[start_date]"]');
            start.min = plantingDate.value;
        });
    }

    function validateScheduleRanges() {
        plantingEndDate.setCustomValidity('');

        const rows = harvestContainer.querySelectorAll('[data-harvest-row]');

        rows.forEach(row => {
            const start = row.querySelector('[name$="[start_date]"]');
            const end = row.querySelector('[name$="[end_date]"]');

            start.setCustomValidity('');
            end.setCustomValidity('');
        });

        if (
            plantingDate.value &&
            plantingEndDate.value &&
            plantingEndDate.value < plantingDate.value
        ) {
            plantingEndDate.setCustomValidity(
                'Akhir periode tanam tidak boleh sebelum tanggal mulai tanam.'
            );

            plantingEndDate.reportValidity();
            plantingEndDate.focus();
            return false;
        }

        for (const row of rows) {
            const start = row.querySelector('[name$="[start_date]"]');
            const end = row.querySelector('[name$="[end_date]"]');

            if (start.value && end.value && end.value < start.value) {
                end.setCustomValidity(
                    'Akhir panen tidak boleh sebelum tanggal mulai panen.'
                );

                end.reportValidity();
                end.focus();
                return false;
            }

            if (
                plantingDate.value &&
                start.value &&
                start.value < plantingDate.value
            ) {
                start.setCustomValidity(
                    'Periode panen tidak boleh dimulai sebelum tanggal tanam.'
                );

                start.reportValidity();
                start.focus();
                return false;
            }
        }

        return true;
    }

    plantingDate.addEventListener('change', updateDatePickerLimits);
    plantingEndDate.addEventListener('change', updateDatePickerLimits);

    // -------------------------------------
    // REVIEW SCREEN
    // -------------------------------------

    function valueOf(id) {
        const field = document.getElementById(id);

        return field && field.value.trim() !== ''
            ? field.value.trim()
            : '-';
    }

    function setReview(target, source) {
        document.getElementById(target).textContent = valueOf(source);
    }

    function formatDate(value) {
        if (!value) return '-';

        return new Intl.DateTimeFormat('id-ID', {
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        }).format(new Date(value + 'T00:00:00'));
    }

    function addReviewItem(container, values) {
        const item = document.createElement('div');
        item.className = 'review-repeatable-item';

        values.forEach(([label, value]) => {
            const field = document.createElement('div');
            const title = document.createElement('span');
            const content = document.createElement('strong');

            title.textContent = label;
            content.textContent = value || '-';

            field.append(title, content);
            item.appendChild(field);
        });

        container.appendChild(item);
    }

    function populateReview() {
        [
            ['review_farm_name', 'farm_name'],
            ['review_location', 'location'],
            ['review_soil_type', 'soil_type'],
            ['review_irrigation_type', 'irrigation_type'],
            ['review_crop_name', 'crop_name'],
            ['review_crop_variety', 'crop_variety']
        ].forEach(([target, source]) => {
            setReview(target, source);
        });

        const area = valueOf('land_area');
        const unit = document.getElementById('land_area_unit').value;

        document.getElementById('review_land_area').textContent =
            area === '-' ? '-' : `${area} ${unit === 'm2' ? 'm²' : 'Ha'}`;

        document.getElementById('review_planting_date').textContent =
            formatDate(plantingDate.value);

        document.getElementById('review_planting_end_date').textContent =
            formatDate(plantingEndDate.value);

        // Fertilizer review.
        const fertilizerReview = document.getElementById('reviewFertilizers');
        fertilizerReview.replaceChildren();

        document.querySelectorAll('#fertilizerRows .requirement-row').forEach(row => {
            const name = row.querySelector('[name$="[name]"]').value.trim();
            const quantity = row.querySelector('[name$="[quantity]"]').value;
            const unit = row.querySelector('[name$="[unit]"]').value;
            const notes = row.querySelector('[name$="[notes]"]').value.trim();

            if (!name && !quantity && !notes) return;

            addReviewItem(fertilizerReview, [
                ['Nama Pupuk', name || '-'],
                ['Jumlah', quantity ? `${quantity} ${unit}` : '-'],
                ['Catatan', notes || '-']
            ]);
        });

        // Pesticide review.
        const pesticideReview = document.getElementById('reviewPesticides');
        pesticideReview.replaceChildren();

        document.querySelectorAll('#pesticideRows .requirement-row').forEach(row => {
            const name = row.querySelector('[name$="[name]"]').value.trim();
            const quantity = row.querySelector('[name$="[quantity]"]').value;
            const unit = row.querySelector('[name$="[unit]"]').value;
            const notes = row.querySelector('[name$="[notes]"]').value.trim();

            if (!name && !quantity && !notes) return;

            addReviewItem(pesticideReview, [
                ['Nama Pestisida', name || '-'],
                ['Jumlah', quantity ? `${quantity} ${unit}` : '-'],
                ['Catatan', notes || '-']
            ]);
        });

        // Harvest review.
        const harvestReview = document.getElementById('reviewHarvests');
        harvestReview.replaceChildren();

        document.querySelectorAll('[data-harvest-row]').forEach(row => {
            const start = row.querySelector('[name$="[start_date]"]').value;
            const end = row.querySelector('[name$="[end_date]"]').value;
            const yieldAmount = row.querySelector('[name$="[yield]"]').value;
            const unit = row.querySelector('[name$="[unit]"]').value;
            const notes = row.querySelector('[name$="[notes]"]').value.trim();

            addReviewItem(harvestReview, [
                ['Periode Panen', `${formatDate(start)} – ${formatDate(end)}`],
                ['Estimasi Hasil', `${yieldAmount} ${unit}`],
                ['Catatan', notes || '-']
            ]);
        });

        // Photo review.
        const photo = document.getElementById('farm_photo').files[0];
        const photoContainer = document.getElementById('reviewPhotoContainer');

        if (photo) {
            document.getElementById('reviewPhoto').src =
                URL.createObjectURL(photo);

            photoContainer.hidden = false;
        } else {
            photoContainer.hidden = true;
        }
    }

    // -------------------------------------
    // PHOTO PREVIEW
    // -------------------------------------

    const photoInput = document.getElementById('farm_photo');
    const uploadArea = document.getElementById('farmUploadArea');
    const uploadPlaceholder = document.getElementById('uploadPlaceholder');
    const uploadPreview = document.getElementById('uploadPreview');

    function processPhoto(file) {
        if (!file) return;

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!allowedTypes.includes(file.type)) {
            alert('Format foto harus PNG, JPG, atau WEBP.');
            photoInput.value = '';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2 MB.');
            photoInput.value = '';
            return;
        }

        document.getElementById('farmPhotoPreview').src =
            URL.createObjectURL(file);

        document.getElementById('farmPhotoName').textContent = file.name;

        document.getElementById('farmPhotoSize').textContent =
            (file.size / 1024 / 1024).toFixed(2) + ' MB';

        uploadPlaceholder.hidden = true;
        uploadPreview.classList.add('visible');
    }

    photoInput.addEventListener('change', function () {
        processPhoto(this.files[0]);
    });

    ['dragenter', 'dragover'].forEach(name => {
        uploadArea.addEventListener(name, event => {
            event.preventDefault();
            uploadArea.classList.add('dragging');
        });
    });

    ['dragleave', 'drop'].forEach(name => {
        uploadArea.addEventListener(name, event => {
            event.preventDefault();
            uploadArea.classList.remove('dragging');
        });
    });

    uploadArea.addEventListener('drop', event => {
        const file = event.dataTransfer.files[0];

        if (!file) return;

        const transfer = new DataTransfer();
        transfer.items.add(file);

        photoInput.files = transfer.files;
        processPhoto(file);
    });

    // -------------------------------------
    // ERROR DISPLAY
    // -------------------------------------

    function clearErrors() {
        errorBox.replaceChildren();
        errorBox.hidden = true;
    }

    function showErrors(messages) {
        errorBox.replaceChildren();

        const heading = document.createElement('strong');
        heading.textContent = 'Data belum dapat disimpan. Periksa kembali:';

        const list = document.createElement('ul');
        list.style.marginBottom = '0';
        list.style.marginTop = '8px';

        messages.forEach(message => {
            const item = document.createElement('li');
            item.textContent = message;
            list.appendChild(item);
        });

        errorBox.append(heading, list);
        errorBox.hidden = false;

        errorBox.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });
    }

    function getStepFromErrorKey(key) {
        if (
            key === 'name' ||
            key === 'location' ||
            key === 'land_area' ||
            key === 'land_area_unit' ||
            key === 'soil_type' ||
            key === 'irrigation_type' ||
            key === 'photo' ||
            key === 'farm_name'
        ) {
            return 0;
        }

        if (
            key === 'crop_name' ||
            key === 'crop_variety' ||
            key.startsWith('inputs.') ||
            key.startsWith('fertilizers.') ||
            key.startsWith('pesticides.')
        ) {
            return 1;
        }

        if (
            key === 'planting_date' ||
            key === 'planting_end_date' ||
            key.startsWith('harvest_schedules.') ||
            key.startsWith('harvests.')
        ) {
            return 2;
        }

        return 0;
    }

    function handleValidationErrors(errors) {
        const entries = Object.entries(errors || {});

        const messages = entries.flatMap(([, messages]) =>
            Array.isArray(messages) ? messages : [messages]
        );

        const firstErrorKey = entries.length ? entries[0][0] : '';
        const step = firstErrorKey ? getStepFromErrorKey(firstErrorKey) : 0;

        showStep(step);
        showErrors(messages.length ? messages : ['Periksa kembali data yang dimasukkan.']);
    }

    // -------------------------------------
    // BUILD BACKEND PAYLOAD
    // -------------------------------------

    function buildPayload() {
        const formData = new FormData(form);

        // Remove the original frontend-only repeatable field names.
        for (const key of [...formData.keys()]) {
            if (
                /^(fertilizers|pesticides|harvests)\[\d+\]/.test(key)
            ) {
                formData.delete(key);
            }
        }

        // Convert fertilizer and pesticide rows into inputs[].
        let inputIndex = 0;

        const requirementGroups = [
            {
                container: document.getElementById('fertilizerRows'),
                type: 'fertilizer'
            },
            {
                container: document.getElementById('pesticideRows'),
                type: 'pesticide'
            }
        ];

        requirementGroups.forEach(group => {
            group.container.querySelectorAll('.requirement-row').forEach(row => {
                const name = row.querySelector('[name$="[name]"]').value.trim();

                // Ignore entirely blank optional rows.
                if (!name) return;

                const quantity = row.querySelector('[name$="[quantity]"]').value;
                const unit = row.querySelector('[name$="[unit]"]').value;
                const notes = row.querySelector('[name$="[notes]"]').value.trim();

                formData.append(
                    `inputs[${inputIndex}][input_type]`,
                    group.type
                );

                formData.append(
                    `inputs[${inputIndex}][name]`,
                    name
                );

                if (quantity !== '') {
                    formData.append(
                        `inputs[${inputIndex}][quantity]`,
                        quantity
                    );
                }

                if (unit !== '') {
                    formData.append(
                        `inputs[${inputIndex}][unit]`,
                        unit
                    );
                }

                if (notes !== '') {
                    formData.append(
                        `inputs[${inputIndex}][notes]`,
                        notes
                    );
                }

                inputIndex++;
            });
        });

        // Convert all harvest rows into harvest_schedules[].
        harvestContainer.querySelectorAll('[data-harvest-row]').forEach((row, index) => {
            const start = row.querySelector('[name$="[start_date]"]').value;
            const end = row.querySelector('[name$="[end_date]"]').value;
            const yieldAmount = row.querySelector('[name$="[yield]"]').value;
            const unit = row.querySelector('[name$="[unit]"]').value;
            const notes = row.querySelector('[name$="[notes]"]').value.trim();

            formData.append(
                `harvest_schedules[${index}][start_date]`,
                start
            );

            formData.append(
                `harvest_schedules[${index}][end_date]`,
                end
            );

            formData.append(
                `harvest_schedules[${index}][expected_yield]`,
                yieldAmount
            );

            formData.append(
                `harvest_schedules[${index}][unit]`,
                unit
            );

            if (notes !== '') {
                formData.append(
                    `harvest_schedules[${index}][notes]`,
                    notes
                );
            }
        });

        return formData;
    }

    // -------------------------------------
    // SUBMIT TO LARAVEL
    // -------------------------------------

    async function submitFarmForm() {
        if (isSubmitting) return;

        clearErrors();

        // Validate every step again before sending.
        if (!validateAllSteps()) return;

        if (!validateScheduleRanges()) {
            showStep(2);
            return;
        }

        isSubmitting = true;

        const originalButtonText = confirmButton.innerHTML;

        confirmButton.disabled = true;
        confirmButton.textContent = 'Menyimpan...';

        try {
            const formData = buildPayload();

            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            });

            let result;

            try {
                result = await response.json();
            } catch (error) {
                throw new Error(
                    'Server tidak memberikan respons JSON. Periksa sesi login atau respons Laravel.'
                );
            }

            // Successful creation: controller returns the farm with its ID.
            if (response.ok && result.id) {
                const farmDetailUrl = @json(url('/farms'));

                window.location.href = `${farmDetailUrl}/${result.id}`;
                return;
            }

            // Laravel FormRequest validation response.
            if (response.status === 422 && result.errors) {
                handleValidationErrors(result.errors);
                return;
            }

            if (response.status === 401) {
                throw new Error('Sesi login tidak aktif. Silakan login kembali.');
            }

            if (response.status === 419) {
                throw new Error('Sesi atau token keamanan telah kedaluwarsa. Muat ulang halaman dan coba kembali.');
            }

            throw new Error(
                result.message || 'Terjadi kesalahan saat menyimpan data lahan.'
            );

        } catch (error) {
            showStep(currentStep === 'review' ? 2 : currentStep);

            showErrors([
                error.message || 'Tidak dapat terhubung ke server. Silakan coba kembali.'
            ]);

        } finally {
            isSubmitting = false;
            confirmButton.disabled = false;
            confirmButton.innerHTML = originalButtonText;
        }
    }

    // Confirm button now performs the actual submission.
    confirmButton.addEventListener('click', submitFarmForm);

    // Prevent accidental normal form submission.
    form.addEventListener('submit', function (event) {
        event.preventDefault();
        submitFarmForm();
    });

    // Initialize date picker restrictions and wizard.
    updateDatePickerLimits();
    showStep(0);

});
</script>
@endpush
