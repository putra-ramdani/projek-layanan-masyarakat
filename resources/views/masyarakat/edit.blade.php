@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold text-dark mb-1">Edit Data Masyarakat</h2>
                    <p class="text-muted small mb-0">Ubah data yang perlu diperbaiki, lalu klik Simpan.</p>
                </div>
                <a href="{{ route('masyarakat.index') }}" class="btn btn-outline-secondary btn-sm px-3">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <div class="card border-0 shadow-sm p-4" style="border-radius: 16px;">

                <form action="{{ route('masyarakat.update', $masyarakat->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold text-secondary">Nomor KK</label>
                            <input type="text" name="nomor_kk"
                                   class="form-control @error('nomor_kk') is-invalid @enderror"
                                   value="{{ old('nomor_kk', $masyarakat->nomor_kk) }}"
                                   placeholder="Masukkan 16 digit No. KK">
                            @error('nomor_kk')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold text-secondary">Nomor KTP (NIK)</label>
                            <input type="text" name="nomor_ktp"
                                   class="form-control @error('nomor_ktp') is-invalid @enderror"
                                   value="{{ old('nomor_ktp', $masyarakat->nomor_ktp) }}"
                                   placeholder="Masukkan 16 digit NIK">
                            @error('nomor_ktp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label fw-semibold text-secondary">Nama Lengkap</label>
                            <input type="text" name="nama"
                                   class="form-control @error('nama') is-invalid @enderror"
                                   value="{{ old('nama', $masyarakat->nama) }}"
                                   placeholder="Nama sesuai identitas">
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label fw-semibold text-secondary">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror">
                                <option value="" disabled> Pilih Jenis Kelamin </option>
                                <option value="Laki-Laki" {{ old('jenis_kelamin', $masyarakat->jenis_kelamin) == 'Laki-Laki' ? 'selected' : '' }}>Laki-Laki</option>
                                <option value="Perempuan" {{ old('jenis_kelamin', $masyarakat->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                            @error('jenis_kelamin')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 mb-4">
                            <label class="form-label fw-semibold text-secondary">Alamat Lengkap</label>
                            <textarea name="alamat"
                                      class="form-control @error('alamat') is-invalid @enderror"
                                      rows="3"
                                      placeholder="Contoh: Jl. Merdeka No. 10, RT 01/RW 02">{{ old('alamat', $masyarakat->alamat) }}</textarea>
                            @error('alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-warning py-2 fw-bold shadow-sm text-white">
                            <i class="bi bi-pencil-square me-2"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<style>
    body {
        background-color: #f3f4f6;
    }

    .form-label {
        font-size: 0.85rem;
    }

    .form-control, .form-select {
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 10px 15px;
        font-size: 0.95rem;
        transition: all 0.2s ease;
    }

    .form-control:focus, .form-select:focus {
        border-color: #f59e0b;
        box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
    }

    .btn-warning {
        background-color: #f59e0b;
        border: none;
        border-radius: 10px;
        transition: all 0.3s;
    }

    .btn-warning:hover {
        background-color: #d97706;
        transform: translateY(-1px);
    }

    .invalid-feedback {
        font-size: 0.8rem;
    }
</style>
@endpush
