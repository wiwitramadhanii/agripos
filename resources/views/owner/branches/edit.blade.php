
@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Tambah Cabang</h3>
            <p class="text-muted mb-0">
                Tambahkan informasi cabang baru ke dalam sistem.
            </p>
        </div>

        <a href="{{ route('owner.branches.index') }}"
           class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    <!-- Form Card -->
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">
                <i class="fas fa-store me-2"></i>
                Informasi Cabang
            </h5>
        </div>

        <div class="card-body p-4">

            <form action="{{ route('owner.branches.store') }}" method="POST">
                @csrf

                <div class="row">

                    <!-- Nama Cabang -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Nama Cabang <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="branch_name"
                               class="form-control @error('branch_name') is-invalid @enderror"
                               placeholder="Masukkan nama cabang"
                               value="{{ old('branch_name') }}">

                        @error('branch_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Kode Cabang -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Kode Cabang <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="branch_code"
                               class="form-control @error('branch_code') is-invalid @enderror"
                               placeholder="Contoh: CAB001"
                               value="{{ old('branch_code') }}">

                        @error('branch_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Nomor Telepon -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Nomor Telepon
                        </label>

                        <input type="text"
                               name="phone"
                               class="form-control @error('phone') is-invalid @enderror"
                               placeholder="Masukkan nomor telepon"
                               value="{{ old('phone') }}">

                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Status Cabang <span class="text-danger">*</span>
                        </label>

                        <select name="status"
                                class="form-select @error('status') is-invalid @enderror">

                            <option value="aktif">
                                Aktif
                            </option>

                            <option value="nonaktif">
                                Tidak Aktif
                            </option>
                        </select>

                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Alamat -->
                    <div class="col-12 mb-3">
                        <label class="form-label fw-semibold">
                            Alamat Cabang <span class="text-danger">*</span>
                        </label>

                        <textarea name="address"
                                  rows="4"
                                  class="form-control @error('address') is-invalid @enderror"
                                  placeholder="Masukkan alamat lengkap cabang">{{ old('address') }}</textarea>

                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <hr class="my-4">

                <!-- Action Buttons -->
                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('owner.branches.index') }}"
                       class="btn btn-light border px-4">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-agripos px-4">
                        <i class="fas fa-save me-1"></i>
                        Simpan Cabang
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection
