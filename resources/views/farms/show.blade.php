
@extends('layouts.app')

@section('title', 'Detail Lahan | Nurtura')

@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">Detail Lahan</h1>
        <p class="page-description">
            Informasi dan siklus tanam lahan.
        </p>
    </div>

    <a href="{{ route('farms.index') }}" class="btn btn-outline-secondary btn-sm">
        Kembali ke Daftar Lahan
    </a>
</div>

<div class="nurtura-card">
    <p class="text-secondary mb-0">
        ID Lahan: {{ $farmId }}
    </p>
    <p class="text-secondary mb-0">
        Detail lahan dan siklus tanam akan dibuat pada tahap berikutnya.
    </p>
</div>

@endsection
