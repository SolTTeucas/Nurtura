@extends('layouts.app')

@section('title', 'Siklus Tanam Baru - Nurtura')

@section('content')
<div class="farm-create-page">

    <div class="farm-create-heading">
        <div>
            <a href="{{ route('farms.show', $farm->id) }}" class="farm-back-link">
                &larr; Kembali ke Detail Lahan
            </a>
            <h1>Siklus Tanam Baru</h1>
            <p>Tambahkan periode budidaya baru untuk {{ $farm->name }}.</p>
        </div>
    </div>

    <div class="farm-wizard">

        <div class="farm-wizard-steps">
            <div class="wizard-step active" data-step-indicator="0">
                <div class="wizard-step-number">1</div>
                <div class="wizard-step-copy">
                    <strong>Informasi Tanaman</strong>
                    <span>Komoditas dan kebutuhan</span>
                </div>
            </div>

            <div class="wizard-step-line"></div>

            <div class="wizard-step" data-step-indicator="1">
                <div class="wizard-step-number">2</div>
                <div class="wizard-step-copy">
                    <strong>Jadwal Budidaya</strong>
                    <span>Tanam dan panen</span>
                </div>
            </div>

            <div class="wizard-step-line"></div>

            <div class="wizard-step" data-step-indicator="2">
                <div class="wizard-step-number">3</div>
                <div class="wizard-step-copy">
                    <strong>Konfirmasi</strong>
                    <span>Periksa informasi</span>
                </div>
            </div>
        </div>

        <form id="cycleCreateForm"
              method="POST"
              action="{{ url('/backend/farms/' . $farm->id . '/cycles') }}">
            @csrf

            <div id="cycleErrors"
                 class="alert alert-danger"
                 role="alert"
                 hidden></div>

            {{-- STEP 1 --}}
            <section class="wizard-panel active" data-step="0">

                <div class="wizard-form-grid">

                    <div class="wizard-field full-width">
                        <label for="crop_name">Jenis Tanaman <span>*</span></label>
                        <input type="text"
                               id="crop_name"
                               name="crop_name"
                               maxlength="120"
                               placeholder="Contoh: Padi"
                               required>
                    </div>

                    <div class="wizard-field full-width">
                        <label for="crop_variety">Varietas</label>
                        <input type="text"
                               id="crop_variety"
                               name="crop_variety"
                               maxlength="120"
                               placeholder="Contoh: Ciherang">
                    </div>

                </div>

                {{-- FERTILIZERS --}}
                <div class="requirement-section">
                    <div class="requirement-heading">
                        <div>
                            <h3>Kebutuhan Pupuk</h3>
                            <p>Tambahkan pupuk yang direncanakan.</p>
                        </div>
                    </div>

                    <div id="fertilizerRows">
                        <div class="requirement-row" data-input-row>
                            <div class="requirement-row-number">1</div>

                            <div class="requirement-row-fields">
                                <div class="requirement-field fertilizer-name">
                                    <label>Nama Pupuk</label>
                                    <input type="text"
                                           data-field="name"
                                           placeholder="Contoh: NPK">
                                </div>

                                <div class="requirement-field">
                                    <label>Jumlah</label>
                                    <input type="number"
                                           data-field="quantity"
                                           min="0"
                                           step="0.01"
                                           placeholder="0">
                                </div>

                                <div class="requirement-field">
                                    <label>Satuan</label>
                                    <select data-field="unit">
                                        <option value="kg">kg</option>
                                        <option value="gram">gram</option>
                                        <option value="liter">liter</option>
                                        <option value="sak">sak</option>
                                    </select>
                                </div>

                                <div class="requirement-field fertilizer-notes">
                                    <label>Catatan</label>
                                    <input type="text"
                                           data-field="notes"
                                           placeholder="Opsional">
                                </div>
                            </div>

                            <button type="button"
                                    class="remove-requirement-row"
                                    aria-label="Hapus pupuk"
                                    disabled>×</button>
                        </div>
                    </div>

                    <button type="button"
                            class="add-requirement-button"
                            id="addFertilizer">
                        + Tambah Pupuk
                    </button>
                </div>

                {{-- PESTICIDES --}}
                <div class="requirement-section">
                    <div class="requirement-heading">
                        <div>
                            <h3>Kebutuhan Pestisida</h3>
                            <p>Tambahkan pestisida yang direncanakan.</p>
                        </div>
                    </div>

                    <div id="pesticideRows">
                        <div class="requirement-row" data-input-row>
                            <div class="requirement-row-number">1</div>

                            <div class="requirement-row-fields">
                                <div class="requirement-field fertilizer-name">
                                    <label>Nama Pestisida</label>
                                    <input type="text"
                                           data-field="name"
                                           placeholder="Contoh: Insektisida">
                                </div>

                                <div class="requirement-field">
                                    <label>Jumlah</label>
                                    <input type="number"
                                           data-field="quantity"
                                           min="0"
                                           step="0.01"
                                           placeholder="0">
                                </div>

                                <div class="requirement-field">
                                    <label>Satuan</label>
                                    <select data-field="unit">
                                        <option value="liter">liter</option>
                                        <option value="ml">ml</option>
                                        <option value="kg">kg</option>
                                        <option value="gram">gram</option>
                                        <option value="botol">botol</option>
                                    </select>
                                </div>

                                <div class="requirement-field fertilizer-notes">
                                    <label>Catatan</label>
                                    <input type="text"
                                           data-field="notes"
                                           placeholder="Opsional">
                                </div>
                            </div>

                            <button type="button"
                                    class="remove-requirement-row"
                                    aria-label="Hapus pestisida"
                                    disabled>×</button>
                        </div>
                    </div>

                    <button type="button"
                            class="add-requirement-button"
                            id="addPesticide">
                        + Tambah Pestisida
                    </button>
                </div>

            </section>

            {{-- STEP 2 --}}
            <section class="wizard-panel" data-step="1">

                <div class="schedule-section">
                    <div class="schedule-section-heading">
                        <h3>Periode Tanam</h3>
                        <p>Tentukan tanggal mulai dan akhir penanaman.</p>
                    </div>

                    <div class="wizard-form-grid">

                        <div class="wizard-field">
                            <label for="planting_date">Tanggal Mulai Tanam <span>*</span></label>
                            <input type="date"
                                   id="planting_date"
                                   name="planting_date"
                                   required>
                        </div>

                        <div class="wizard-field">
                            <label for="planting_end_date">Akhir Periode Tanam <span>*</span></label>
                            <input type="date"
                                   id="planting_end_date"
                                   name="planting_end_date"
                                   required>
                        </div>

                    </div>
                </div>

                <div class="schedule-section harvest-section">
                    <div class="schedule-section-heading">
                        <h3>Estimasi Panen</h3>
                        <p>Tambahkan satu atau beberapa periode panen.</p>
                    </div>

                    <div id="harvestRows">

                        <div class="harvest-row" data-harvest-row>

                            <div class="harvest-row-header">
                                <span class="harvest-number">1</span>
                                <strong>Periode Panen</strong>

                                <button type="button"
                                        class="remove-harvest-row"
                                        disabled>×</button>
                            </div>

                            <div class="harvest-row-grid">

                                <div class="wizard-field">
                                    <label>Mulai Panen <span>*</span></label>
                                    <input type="date"
                                           data-field="start_date"
                                           required>
                                </div>

                                <div class="wizard-field">
                                    <label>Akhir Panen <span>*</span></label>
                                    <input type="date"
                                           data-field="end_date"
                                           required>
                                </div>

                                <div class="wizard-field">
                                    <label>Estimasi Hasil <span>*</span></label>
                                    <input type="number"
                                           data-field="expected_yield"
                                           min="0.01"
                                           step="0.01"
                                           placeholder="Contoh: 45"
                                           required>
                                </div>

                                <div class="wizard-field">
                                    <label>Satuan Hasil</label>
                                    <select data-field="unit">
                                        <option value="kg">kg</option>
                                        <option value="ton">Ton</option>
                                        <option value="kuintal">Kuintal</option>
                                        <option value="ikat">Ikat</option>
                                        <option value="buah">Buah</option>
                                    </select>
                                </div>

                                <div class="wizard-field full-width">
                                    <label>Catatan</label>
                                    <input type="text"
                                           data-field="notes"
                                           placeholder="Opsional">
                                </div>

                            </div>
                        </div>

                    </div>

                    <button type="button"
                            class="add-harvest-button"
                            id="addHarvest">
                        + Tambah Estimasi Panen
                    </button>
                </div>

                <div class="wizard-field full-width">
                    <label for="notes">Catatan Siklus <span class="optional-label">Opsional</span></label>
                    <textarea id="notes"
                              name="notes"
                              rows="3"
                              placeholder="Catatan tambahan mengenai siklus tanam ini..."></textarea>
                </div>

            </section>

            {{-- STEP 3: REVIEW --}}
            <section class="wizard-panel" data-step="review">

                <div class="wizard-panel-heading">
                    <div class="wizard-heading-icon">✓</div>
                    <div>
                        <h2>Periksa Siklus Tanam</h2>
                        <p>Pastikan informasi sudah benar sebelum disimpan.</p>
                    </div>
                </div>

                <div class="farm-review-card">

                    <div class="farm-review-section">
                        <div class="farm-review-heading">
                            <h3>Informasi Tanaman</h3>
                            <button type="button"
                                    class="review-edit-button"
                                    data-edit-step="0">Ubah</button>
                        </div>

                        <div class="farm-review-grid">
                            <div>
                                <span>Nama Lahan</span>
                                <strong>{{ $farm->name }}</strong>
                            </div>
                            <div>
                                <span>Komoditas</span>
                                <strong id="reviewCrop">-</strong>
                            </div>
                            <div>
                                <span>Varietas</span>
                                <strong id="reviewVariety">-</strong>
                            </div>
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
                            <h3>Jadwal Budidaya</h3>
                            <button type="button"
                                    class="review-edit-button"
                                    data-edit-step="1">Ubah</button>
                        </div>

                        <div class="farm-review-grid">
                            <div>
                                <span>Mulai Tanam</span>
                                <strong id="reviewPlantingDate">-</strong>
                            </div>
                            <div>
                                <span>Akhir Periode Tanam</span>
                                <strong id="reviewPlantingEndDate">-</strong>
                            </div>
                        </div>

                        <div class="review-repeatable-group">
                            <h4>Estimasi Panen</h4>
                            <div id="reviewHarvests"></div>
                        </div>

                        <div class="review-repeatable-group">
                            <h4>Catatan Siklus</h4>
                            <p id="reviewNotes">-</p>
                        </div>
                    </div>

                </div>
            </section>

            {{-- WIZARD FOOTER --}}
            <div class="wizard-footer">

                <button type="button"
                        class="btn wizard-btn-back"
                        id="wizardBack">
                    Kembali
                </button>

                <div class="wizard-footer-right">

                    <span class="wizard-step-counter" id="wizardStepCounter">
                        Langkah 1 dari 3
                    </span>

                    <button type="button"
                            class="btn btn-nurtura wizard-btn-next"
                            id="wizardNext">
                        Selanjutnya &rarr;
                    </button>

                    <button type="button"
                            class="btn btn-nurtura wizard-btn-next"
                            id="wizardReview"
                            hidden>
                        Tinjau Informasi &rarr;
                    </button>

                    <button type="button"
                            class="btn btn-nurtura wizard-btn-next"
                            id="wizardConfirm"
                            hidden>
                        Simpan Siklus ✓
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

    const form = document.getElementById('cycleCreateForm');
    const errorBox = document.getElementById('cycleErrors');

    const panels = Array.from(document.querySelectorAll('.wizard-panel'));
    const indicators = Array.from(document.querySelectorAll('[data-step-indicator]'));

    const backButton = document.getElementById('wizardBack');
    const nextButton = document.getElementById('wizardNext');
    const reviewButton = document.getElementById('wizardReview');
    const confirmButton = document.getElementById('wizardConfirm');
    const stepCounter = document.getElementById('wizardStepCounter');

    const plantingDate = document.getElementById('planting_date');
    const plantingEndDate = document.getElementById('planting_end_date');
    const harvestContainer = document.getElementById('harvestRows');

    let currentStep = 0;
    let isSubmitting = false;

    function showStep(step) {
        currentStep = step;

        const isReview = step === 'review';

        panels.forEach(panel => {
            panel.classList.toggle(
                'active',
                panel.dataset.step === String(step)
            );
        });

        indicators.forEach((indicator, index) => {
            indicator.classList.toggle('active', !isReview && index === step);
            indicator.classList.toggle('completed', isReview || index < step);
        });

        backButton.hidden = step === 0;
        nextButton.hidden = isReview || step >= 1;
        reviewButton.hidden = isReview || step !== 1;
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

        for (const field of panel.querySelectorAll('input, select, textarea')) {
            if (!field.checkValidity()) {
                field.reportValidity();
                field.focus();
                return false;
            }
        }

        return true;
    }

    nextButton.addEventListener('click', function () {
        if (validateCurrentStep()) showStep(1);
    });

    backButton.addEventListener('click', function () {
        showStep(currentStep === 'review' ? 1 : 0);
    });

    document.querySelectorAll('[data-edit-step]').forEach(button => {
        button.addEventListener('click', function () {
            showStep(Number(this.dataset.editStep));
        });
    });

    // Repeatable fertilizer and pesticide rows.
    function addInputRow(type) {
        const container = document.getElementById(
            type === 'fertilizer' ? 'fertilizerRows' : 'pesticideRows'
        );

        const first = container.querySelector('[data-input-row]');
        const clone = first.cloneNode(true);

        clone.querySelectorAll('input').forEach(input => input.value = '');
        clone.querySelectorAll('select').forEach(select => select.selectedIndex = 0);

        container.appendChild(clone);
        updateInputRows(container);
    }

    function updateInputRows(container) {
        const rows = Array.from(container.querySelectorAll('[data-input-row]'));

        rows.forEach((row, index) => {
            row.querySelector('.requirement-row-number').textContent = index + 1;
            row.querySelector('.remove-requirement-row').disabled = rows.length === 1;
        });
    }

    document.getElementById('addFertilizer').addEventListener('click', () => {
        addInputRow('fertilizer');
    });

    document.getElementById('addPesticide').addEventListener('click', () => {
        addInputRow('pesticide');
    });

    ['fertilizerRows', 'pesticideRows'].forEach(id => {
        const container = document.getElementById(id);

        container.addEventListener('click', function (event) {
            const button = event.target.closest('.remove-requirement-row');

            if (!button || button.disabled) return;

            button.closest('[data-input-row]').remove();
            updateInputRows(container);
        });
    });

    // Repeatable harvest schedules.
    function updateHarvestRows() {
        const rows = Array.from(
            harvestContainer.querySelectorAll('[data-harvest-row]')
        );

        rows.forEach((row, index) => {
            row.querySelector('.harvest-number').textContent = index + 1;
            row.querySelector('.remove-harvest-row').disabled = rows.length === 1;
        });
    }

    document.getElementById('addHarvest').addEventListener('click', function () {
        const first = harvestContainer.querySelector('[data-harvest-row]');
        const clone = first.cloneNode(true);

        clone.querySelectorAll('input').forEach(input => {
            input.value = '';
            input.setCustomValidity('');
        });

        clone.querySelectorAll('select').forEach(select => {
            select.selectedIndex = 0;
        });

        harvestContainer.appendChild(clone);
        updateHarvestRows();
        updateDateLimits();
    });

    harvestContainer.addEventListener('click', function (event) {
        const button = event.target.closest('.remove-harvest-row');

        if (!button || button.disabled) return;

        button.closest('[data-harvest-row]').remove();
        updateHarvestRows();
    });

    // Date validation.
    function updateDateLimits() {
        plantingEndDate.min = plantingDate.value;

        harvestContainer.querySelectorAll('[data-harvest-row]').forEach(row => {
            row.querySelector('[data-field="start_date"]').min = plantingDate.value;
        });
    }

    function validateDates() {
        plantingEndDate.setCustomValidity('');

        if (
            plantingDate.value &&
            plantingEndDate.value &&
            plantingEndDate.value < plantingDate.value
        ) {
            plantingEndDate.setCustomValidity(
                'Akhir periode tanam tidak boleh sebelum tanggal mulai tanam.'
            );
            plantingEndDate.reportValidity();
            return false;
        }

        for (const row of harvestContainer.querySelectorAll('[data-harvest-row]')) {
            const start = row.querySelector('[data-field="start_date"]');
            const end = row.querySelector('[data-field="end_date"]');

            start.setCustomValidity('');
            end.setCustomValidity('');

            if (start.value && start.value < plantingDate.value) {
                start.setCustomValidity(
                    'Panen tidak boleh dimulai sebelum tanggal tanam.'
                );
                start.reportValidity();
                return false;
            }

            if (start.value && end.value && end.value < start.value) {
                end.setCustomValidity(
                    'Akhir panen tidak boleh sebelum mulai panen.'
                );
                end.reportValidity();
                return false;
            }
        }

        return true;
    }

    plantingDate.addEventListener('change', updateDateLimits);
    plantingEndDate.addEventListener('change', updateDateLimits);

    // Review helpers.
    function formatDate(value) {
        if (!value) return '-';

        return new Intl.DateTimeFormat('id-ID', {
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        }).format(new Date(value + 'T00:00:00'));
    }

    function addReviewItem(container, pairs) {
        const item = document.createElement('div');
        item.className = 'review-repeatable-item';

        pairs.forEach(([label, value]) => {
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

    function populateInputReview(containerId, rowContainerId, type) {
        const target = document.getElementById(containerId);
        target.replaceChildren();

        document.querySelectorAll(`#${rowContainerId} [data-input-row]`)
            .forEach(row => {
                const name = row.querySelector('[data-field="name"]').value.trim();
                const quantity = row.querySelector('[data-field="quantity"]').value;
                const unit = row.querySelector('[data-field="unit"]').value;
                const notes = row.querySelector('[data-field="notes"]').value.trim();

                if (!name) return;

                addReviewItem(target, [
                    [`Nama ${type}`, name],
                    ['Jumlah', quantity ? `${quantity} ${unit}` : '-'],
                    ['Catatan', notes || '-']
                ]);
            });
    }

    function populateReview() {
        document.getElementById('reviewCrop').textContent =
            document.getElementById('crop_name').value;

        document.getElementById('reviewVariety').textContent =
            document.getElementById('crop_variety').value || '-';

        document.getElementById('reviewPlantingDate').textContent =
            formatDate(plantingDate.value);

        document.getElementById('reviewPlantingEndDate').textContent =
            formatDate(plantingEndDate.value);

        document.getElementById('reviewNotes').textContent =
            document.getElementById('notes').value || '-';

        populateInputReview('reviewFertilizers', 'fertilizerRows', 'Pupuk');
        populateInputReview('reviewPesticides', 'pesticideRows', 'Pestisida');

        const harvestReview = document.getElementById('reviewHarvests');
        harvestReview.replaceChildren();

        harvestContainer.querySelectorAll('[data-harvest-row]').forEach(row => {
            const start = row.querySelector('[data-field="start_date"]').value;
            const end = row.querySelector('[data-field="end_date"]').value;
            const yieldAmount = row.querySelector('[data-field="expected_yield"]').value;
            const unit = row.querySelector('[data-field="unit"]').value;
            const notes = row.querySelector('[data-field="notes"]').value;

            addReviewItem(harvestReview, [
                ['Periode Panen', `${formatDate(start)} – ${formatDate(end)}`],
                ['Estimasi Hasil', `${yieldAmount} ${unit}`],
                ['Catatan', notes || '-']
            ]);
        });
    }

    reviewButton.addEventListener('click', function () {
        if (!validateCurrentStep()) return;
        if (!validateDates()) return;

        populateReview();
        showStep('review');
    });

    // Build the nested payload expected by Laravel.
    function buildPayload() {
        const data = new FormData(form);

        ['fertilizerRows', 'pesticideRows'].forEach((containerId, groupIndex) => {
            const type = groupIndex === 0 ? 'fertilizer' : 'pesticide';

            document.querySelectorAll(`#${containerId} [data-input-row]`)
                .forEach(row => {
                    const name = row.querySelector('[data-field="name"]').value.trim();

                    if (!name) return;

                    const index = data.getAll('unused').length;
                    const quantity = row.querySelector('[data-field="quantity"]').value;
                    const unit = row.querySelector('[data-field="unit"]').value;
                    const notes = row.querySelector('[data-field="notes"]').value.trim();

                    const currentIndex = Number(data.get('_input_count') || 0);

                    data.append(`inputs[${currentIndex}][input_type]`, type);
                    data.append(`inputs[${currentIndex}][name]`, name);

                    if (quantity !== '') {
                        data.append(`inputs[${currentIndex}][quantity]`, quantity);
                    }

                    if (unit) {
                        data.append(`inputs[${currentIndex}][unit]`, unit);
                    }

                    if (notes) {
                        data.append(`inputs[${currentIndex}][notes]`, notes);
                    }

                    data.set('_input_count', String(currentIndex + 1));
                });
        });

        data.delete('_input_count');

        harvestContainer.querySelectorAll('[data-harvest-row]')
            .forEach((row, index) => {
                row.querySelectorAll('[data-field]').forEach(field => {
                    data.append(
                        `harvest_schedules[${index}][${field.dataset.field}]`,
                        field.value
                    );
                });
            });

        return data;
    }

    // Display server-side validation errors.
    function showErrors(messages) {
        errorBox.replaceChildren();

        const list = document.createElement('ul');
        list.style.marginBottom = '0';

        messages.forEach(message => {
            const item = document.createElement('li');
            item.textContent = message;
            list.appendChild(item);
        });

        errorBox.appendChild(list);
        errorBox.hidden = false;

        errorBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    // Submit.
    async function submitForm() {
        if (isSubmitting) return;

        isSubmitting = true;
        errorBox.hidden = true;

        const originalText = confirmButton.innerHTML;
        confirmButton.disabled = true;
        confirmButton.textContent = 'Menyimpan...';

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: buildPayload()
            });

            let result;

            try {
                result = await response.json();
            } catch {
                throw new Error('Server tidak memberikan respons JSON.');
            }

            if (response.ok && result.id) {
                const detailUrl = @json(url('/farms/' . $farm->id));
                window.location.href = `${detailUrl}?cycle=${result.id}`;
                return;
            }

            if (response.status === 422 && result.errors) {
                showErrors(Object.values(result.errors).flat());
                return;
            }

            if (response.status === 401) {
                throw new Error('Sesi login tidak aktif. Silakan login kembali.');
            }

            if (response.status === 419) {
                throw new Error('Sesi keamanan kedaluwarsa. Muat ulang halaman.');
            }

            throw new Error(result.message || 'Gagal menyimpan siklus tanam.');

        } catch (error) {
            showErrors([error.message || 'Terjadi kesalahan saat menghubungi server.']);
        } finally {
            isSubmitting = false;
            confirmButton.disabled = false;
            confirmButton.innerHTML = originalText;
        }
    }

    confirmButton.addEventListener('click', submitForm);

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        submitForm();
    });

    updateDateLimits();
    showStep(0);
});
</script>
@endpush
