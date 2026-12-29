
@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Edit Karyawan</h4>
            <p class="text-muted mb-0">
                Perbarui informasi dan akun karyawan.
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

        {{-- Form Edit --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">
                        <i class="fas fa-user-edit text-primary me-2"></i>
                        Informasi Karyawan
                    </h6>
                </div>

                <div class="card-body p-4">

                    <form action="{{ route('owner.employee.update', $karyawan->id) }}"
                          method="POST">
                        @csrf
                        @method('PUT')

                        {{-- Nama --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Nama Lengkap
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   value="{{ old('name', $karyawan->name) }}"
                                   placeholder="Masukkan nama lengkap"
                                   required>
                        </div>

                        {{-- Employee ID --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                ID Karyawan
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="employee_id"
                                   class="form-control"
                                   value="{{ old('employee_id', $karyawan->employee_id) }}"
                                   placeholder="Masukkan ID karyawan"
                                   required>
                        </div>

                        {{-- Cabang --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Cabang
                                <span class="text-danger">*</span>
                            </label>

                            <select name="branch_id"
                                    class="form-select"
                                    required>
                                <option value="">-- Pilih Cabang --</option>

                                @foreach ($branches as $branch)
                                    <option value="{{ $branch->id }}"
                                        {{ old('branch_id', $karyawan->branch_id) == $branch->id ? 'selected' : '' }}>
                                        {{ $branch->branch_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Role --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Jabatan / Role
                                <span class="text-danger">*</span>
                            </label>

                            <select name="role" class="form-select" required>
                                <option value="">-- Pilih Role --</option>

                                <option value="admin"
                                    {{ old('role', $karyawan->role) == 'admin' ? 'selected' : '' }}>
                                    Admin
                                </option>

                                <option value="kasir"
                                    {{ old('role', $karyawan->role) == 'kasir' ? 'selected' : '' }}>
                                    Kasir
                                </option>
                            </select>
                        </div>

                        {{-- Status --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Status Akun
                            </label>

                            <select name="is_active" class="form-select">
                                <option value="1"
                                    {{ old('is_active', $karyawan->is_active) == 1 ? 'selected' : '' }}>
                                    Aktif
                                </option>

                                <option value="0"
                                    {{ old('is_active', $karyawan->is_active) == 0 ? 'selected' : '' }}>
                                    Nonaktif
                                </option>
                            </select>
                        </div>

                        <hr class="my-4">

                        {{-- Password --}}
                        <h6 class="fw-bold mb-2">
                            <i class="fas fa-lock text-primary me-2"></i>
                            Ubah Password
                        </h6>

                        <p class="text-muted small">
                            Kosongkan password jika tidak ingin mengubah password karyawan.
                        </p>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Password Baru
                            </label>

                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   placeholder="Masukkan password baru">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Konfirmasi Password Baru
                            </label>

                            <input type="password"
                                   name="password_confirmation"
                                   class="form-control"
                                   placeholder="Ulangi password baru">
                        </div>

                        {{-- Buttons --}}
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('owner.employee.index') }}"
                               class="btn btn-light border">
                                Batal
                            </a>

                            <button type="submit"
                                    class="btn btn-agripos px-4">
                                <i class="fas fa-save me-1"></i>
                                Simpan Perubahan
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>

        {{-- Informasi Karyawan --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">

                    <div class="text-primary mb-3">
                        <i class="fas fa-id-card fa-2x"></i>
                    </div>

                    <h6 class="fw-bold">Detail Akun Karyawan</h6>

                    <p class="text-muted small">
                        Informasi akun karyawan yang sedang diedit.
                    </p>

                    <hr>

                    <div class="mb-3">
                        <small class="text-muted d-block">ID Karyawan</small>
                        <strong>{{ $karyawan->employee_id }}</strong>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted d-block">Nama</small>
                        <strong>{{ $karyawan->name }}</strong>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted d-block">Role Saat Ini</small>
                        <span class="badge {{ $karyawan->role == 'admin' ? 'bg-primary' : 'bg-success' }}">
                            {{ ucfirst($karyawan->role) }}
                        </span>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted d-block">Cabang Saat Ini</small>
                        <strong>
                            {{ $karyawan->branch->branch_name ?? '-' }}
                        </strong>
                    </div>

                    <div>
                        <small class="text-muted d-block">Status Akun</small>

                        @if ($karyawan->is_active)
                            <span class="badge badge-success">Aktif</span>
                        @else
                            <span class="badge badge-secondary">Nonaktif</span>
                        @endif
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>
@endsection
