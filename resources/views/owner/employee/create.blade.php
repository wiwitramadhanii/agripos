
@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Tambah Karyawan</h4>
            <p class="text-muted mb-0">
                Tambahkan akun karyawan baru ke dalam sistem.
            </p>
        </div>

        <a href="{{ route('owner.employee.index') }}"
           class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    {{-- Alert Error --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <strong>Terjadi kesalahan!</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-8">

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">
                        <i class="fas fa-user-plus me-2 text-primary"></i>
                        Informasi Karyawan
                    </h6>
                </div>

                <div class="card-body p-4">

                    <form action="{{ route('owner.employee.store') }}"
                          method="POST">
                        @csrf

                        {{-- Nama --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Nama Lengkap <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   placeholder="Masukkan nama lengkap"
                                   value="{{ old('name') }}"
                                   required>
                        </div>

                        {{-- ID --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                ID Karyawan <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   name="employee_id"
                                   class="form-control"
                                   placeholder="Contoh: KSR01"
                                   value="{{ old('employee_id') }}"
                                   required>
                            <small class="text-muted">
                                ID digunakan untuk login ke sistem.
                            </small>
                        </div>

                        <hr class="my-4">

                        <h6 class="fw-bold mb-3">
                            Informasi Akun
                        </h6>

                        {{-- Pilih Cabang --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Cabang <span class="text-danger">*</span>
                            </label>

                            <select name="branch_id" class="form-select" required>
                                <option value="">-- Pilih Cabang --</option>
                                
                                @foreach ($branches as $branch)
                                    <option value="{{ $branch->id }}" {{ old('branch_id') == $branch->id ? 'selected' : '' }}>
                                        {{ $branch->branch_name }}
                                    </option>
                                @endforeach
                            </select>

                            @error('branch_id')
                                <small class="text-danger">{{ $message }}</small>
                                
                            @enderror
                        </div>

                        {{-- Role --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Jabatan / Role
                                <span class="text-danger">*</span>
                            </label>
                            <select name="role"
                                    class="form-select"
                                    required>
                                <option value="">Pilih Role</option>
                                <option value="admin"
                                    {{ old('role') == 'admin' ? 'selected' : '' }}>
                                    Admin
                                </option>
                                <option value="kasir"
                                    {{ old('role') == 'kasir' ? 'selected' : '' }}>
                                    Kasir
                                </option>
                            </select>
                        </div>

                        {{-- Password --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Password <span class="text-danger">*</span>
                            </label>
                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   placeholder="Minimal 8 karakter"
                                   required>
                        </div>

                        {{-- Confirm Password --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Konfirmasi Password
                                <span class="text-danger">*</span>
                            </label>
                            <input type="password"
                                   name="password_confirmation"
                                   class="form-control"
                                   placeholder="Ulangi password"
                                   required>
                        </div>

                        {{-- Buttons --}}
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('owner.employee.index') }}"
                               class="btn btn-light border">
                                Batal
                            </a>

                            <button type="submit"
                                    class="btn btn-primary px-4">
                                <i class="fas fa-save me-1"></i>
                                Simpan Karyawan
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>

        {{-- Information Card --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="text-primary mb-3">
                        <i class="fas fa-info-circle fa-2x"></i>
                    </div>

                    <h6 class="fw-bold">Informasi Role</h6>

                    <p class="text-muted small">
                        Setiap karyawan memiliki hak akses sesuai dengan
                        role yang diberikan.
                    </p>

                    <div class="bg-light rounded p-3 mb-3">
                        <div class="fw-bold text-primary mb-1">
                            <i class="fas fa-user-shield me-1"></i>
                            Admin
                        </div>
                        <small class="text-muted">
                            Memiliki akses untuk mengelola data dan
                            operasional sistem sesuai hak akses admin.
                        </small>
                    </div>

                    <div class="bg-light rounded p-3">
                        <div class="fw-bold text-success mb-1">
                            <i class="fas fa-cash-register me-1"></i>
                            Kasir
                        </div>
                        <small class="text-muted">
                            Memiliki akses untuk menjalankan transaksi
                            penjualan dan aktivitas kasir.
                        </small>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
