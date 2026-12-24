@extends('layouts.app')

@section('title', 'Edit Lahan - Nurtura')

@section('content')

<div class="container-fluid py-4">

    <div class="mb-4">
        <a href="{{ route('farms.show', $farm->id) }}"
           class="text-decoration-none text-secondary">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Detail Lahan
        </a>

        <h1 class="mt-3 mb-2">Edit Informasi Lahan</h1>
        <p class="text-muted">
            Perbarui informasi dasar lahan tanpa mengubah riwayat siklus tanam.
        </p>
    </div>

    @if (session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form
                action="{{ route('farms.update', $farm->id) }}"
                method="POST"
                enctype="multipart/form-data"
            >

                @csrf
                @method('PUT')

                <h5 class="fw-bold mb-4">Informasi Umum</h5>

                <div class="row g-3">

                    <div class="col-12">
                        <label for="name" class="form-label">
                            Nama Lahan <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="name"
                            name="name"
                            value="{{ old('name', $farm->name) }}"
                            maxlength="150"
                            required
                        >
                    </div>

                    <div class="col-12">
                        <label for="location" class="form-label">
                            Lokasi <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="location"
                            name="location"
                            value="{{ old('location', $farm->location) }}"
                            maxlength="255"
                            required
                        >
                    </div>

                    <div class="col-md-6">
                        <label for="land_area" class="form-label">
                            Luas Lahan <span class="text-danger">*</span>
                        </label>

                        <input
                            type="number"
                            class="form-control"
                            id="land_area"
                            name="land_area"
                            value="{{ old('land_area', $farm->land_area) }}"
                            min="0.01"
                            step="0.01"
                            required
                        >
                    </div>

                    <div class="col-md-6">
                        <label for="land_area_unit" class="form-label">
                            Satuan Luas
                        </label>

                        <select
                            class="form-select"
                            id="land_area_unit"
                            name="land_area_unit"
                            required
                        >
                            <option value="ha"
                                {{ old('land_area_unit', $farm->land_area_unit) === 'ha' ? 'selected' : '' }}>
                                Hektare (Ha)
                            </option>

                            <option value="m2"
                                {{ old('land_area_unit', $farm->land_area_unit) === 'm2' ? 'selected' : '' }}>
                                Meter Persegi (m²)
                            </option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="soil_type" class="form-label">
                            Jenis Tanah <span class="text-danger">*</span>
                        </label>

                        <select
                            class="form-select"
                            id="soil_type"
                            name="soil_type"
                            required
                        >
                            @foreach ([
                                'Lempung',
                                'Andosol',
                                'Aluvial',
                                'Regosol',
                                'Grumosol',
                                'Latosol',
                                'Mediteran',
                                'Lainnya'
                            ] as $soil)
                                <option value="{{ $soil }}"
                                    {{ old('soil_type', $farm->soil_type) === $soil ? 'selected' : '' }}>
                                    {{ $soil }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="irrigation_type" class="form-label">
                            Jenis Pengairan <span class="text-danger">*</span>
                        </label>

                        <select
                            class="form-select"
                            id="irrigation_type"
                            name="irrigation_type"
                            required
                        >
                            @foreach ([
                                'Irigasi teknis',
                                'Irigasi setengah teknis',
                                'Irigasi sederhana',
                                'Tadah hujan',
                                'Pompa',
                                'Lainnya'
                            ] as $irrigation)
                                <option value="{{ $irrigation }}"
                                    {{ old('irrigation_type', $farm->irrigation_type) === $irrigation ? 'selected' : '' }}>
                                    {{ $irrigation }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12">
                        <label for="notes" class="form-label">
                            Catatan <span class="text-muted">(Opsional)</span>
                        </label>

                        <textarea
                            class="form-control"
                            id="notes"
                            name="notes"
                            rows="3"
                            placeholder="Tambahkan informasi lain mengenai lahan..."
                        >{{ old('notes', $farm->notes) }}</textarea>
                    </div>

                </div>

                <hr class="my-4">

                <h5 class="fw-bold mb-3">Foto Lahan</h5>

                <div class="row g-3 align-items-start">

                    <div class="col-md-5">
                        <div class="border rounded p-2">
                            @if ($farm->photo_path)
                                <img
                                    src="{{ asset('storage/' . $farm->photo_path) }}"
                                    alt="Foto {{ $farm->name }}"
                                    id="currentFarmPhoto"
                                    class="img-fluid rounded"
                                    style="width: 100%; max-height: 240px; object-fit: cover;"
                                >
                            @else
                                <div
                                    id="photoPlaceholder"
                                    class="d-flex align-items-center justify-content-center bg-light rounded"
                                    style="height: 180px;"
                                >
                                    <span class="text-muted">
                                        <i class="bi bi-image"></i>
                                        Belum ada foto
                                    </span>
                                </div>

                                <img
                                    src=""
                                    alt="Pratinjau foto baru"
                                    id="currentFarmPhoto"
                                    class="img-fluid rounded"
                                    style="width: 100%; max-height: 240px; object-fit: cover; display: none;"
                                >
                            @endif
                        </div>
                    </div>

                    <div class="col-md-7">
                        <label for="photo" class="form-label">
                            Unggah Foto Baru
                        </label>

                        <input
                            type="file"
                            class="form-control"
                            id="photo"
                            name="photo"
                            accept="image/png,image/jpeg,image/webp"
                        >

                        <div class="form-text">
                            PNG, JPG, atau WEBP. Maksimal 2 MB.
                        </div>

                        <p class="small text-muted mt-2 mb-0">
                            Kosongkan bagian ini jika ingin mempertahankan foto saat ini.
                        </p>
                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex flex-wrap justify-content-end gap-2">

                    <a
                        href="{{ route('farms.show', $farm->id) }}"
                        class="btn btn-light border"
                    >
                        Batal
                    </a>

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-lg"></i>
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const photoInput = document.getElementById('photo');
    const photoPreview = document.getElementById('currentFarmPhoto');
    const placeholder = document.getElementById('photoPlaceholder');

    photoInput.addEventListener('change', function () {

        const file = this.files[0];

        if (!file) return;

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!allowedTypes.includes(file.type)) {
            alert('Format foto harus PNG, JPG, atau WEBP.');
            this.value = '';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2 MB.');
            this.value = '';
            return;
        }

        photoPreview.src = URL.createObjectURL(file);
        photoPreview.style.display = 'block';

        if (placeholder) {
            placeholder.style.display = 'none';
        }
    });

});
</script>
@endpush
