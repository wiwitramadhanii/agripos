
@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Tambah Kategori Produk</h4>
            <p class="text-muted mb-0">
                Tambahkan kategori baru untuk mengelompokkan produk.
            </p>
        </div>

        <a href="{{ route('owner.categories.index') }}"
           class="btn btn-outline-secondary">
            <i class="fa fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    {{-- Card Form --}}
    <div class="row">
        <div class="col-lg-8 col-md-10">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">
                        <i class="fa fa-tags text-success me-2"></i>
                        Informasi Kategori
                    </h5>
                </div>

                <div class="card-body">

                    <form action="{{ route('owner.categories.store') }}"
                          method="POST">

                        @csrf

                        {{-- Kode Kategori --}}
                        {{-- <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Kode Kategori
                            </label>

                            <input type="text"
                                   class="form-control bg-light"
                                   value="Otomatis oleh sistem"
                                   readonly>

                            <small class="text-muted">
                                Kode kategori akan dibuat otomatis saat data disimpan.
                            </small>
                        </div> --}}

                        {{-- Nama Kategori --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Nama Kategori
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="category_name"
                                   class="form-control @error('category_name') is-invalid @enderror"
                                   value="{{ old('category_name') }}"
                                   placeholder="Contoh: Pupuk, Pestisida, Benih"
                                   required>

                            @error('category_name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Deskripsi --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Deskripsi Kategori
                            </label>

                            <textarea name="description"
                                      rows="4"
                                      class="form-control @error('description') is-invalid @enderror"
                                      placeholder="Masukkan deskripsi kategori produk...">{{ old('description') }}</textarea>

                            @error('description')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Cabang --}}
                        {{-- @if(auth()->user()->role === 'owner')
                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Cabang
                                    <span class="text-danger">*</span>
                                </label>

                                <select name="branch_id"
                                        class="form-select @error('branch_id') is-invalid @enderror"
                                        required>

                                    <option value="">
                                        -- Pilih Cabang --
                                    </option>

                                    @foreach($branches as $branch)
                                        <option value="{{ $branch->id }}"
                                            {{ old('branch_id') == $branch->id ? 'selected' : '' }}>
                                            {{ $branch->name }}
                                        </option>
                                    @endforeach

                                </select>

                                @error('branch_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        @else
                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Cabang
                                </label>

                                <input type="text"
                                       class="form-control bg-light"
                                       value="{{ auth()->user()->branch->name ?? 'Cabang Aktif' }}"
                                       readonly>
                            </div>
                        @endif --}}

                        {{-- Status --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Status Kategori
                            </label>

                            <select name="status"
                                    class="form-select @error('status') is-invalid @enderror">

                                <option value="Aktif"
                                    {{ old('status', 'Aktif') == 'Aktif' ? 'selected' : '' }}>
                                    Aktif
                                </option>

                                <option value="Nonaktif"
                                    {{ old('status') == 'Nonaktif' ? 'selected' : '' }}>
                                    Nonaktif
                                </option>

                            </select>

                            @error('status')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <hr>

                        {{-- Tombol --}}
                        <div class="d-flex justify-content-end gap-2">

                            <a href="{{ route('owner.categories.index') }}"
                               class="btn btn-outline-secondary">
                                <i class="fa fa-times me-1"></i>
                                Batal
                            </a>

                            <button type="submit" class="btn btn-success">
                                <i class="fa fa-save me-1"></i>
                                Simpan Kategori
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>

        {{-- Informasi --}}
        <div class="col-lg-4 col-md-10 mt-3 mt-lg-0">

            <div class="card border-0 shadow-sm">
                <div class="card-body">

                    <h6 class="fw-bold mb-3">
                        <i class="fa fa-info-circle text-success me-2"></i>
                        Informasi
                    </h6>

                    <p class="text-muted small">
                        Kategori produk digunakan untuk mengelompokkan
                        produk berdasarkan jenisnya agar pengelolaan
                        produk dan stok lebih mudah.
                    </p>

                    <hr>

                    <p class="fw-semibold small mb-2">
                        Contoh Kategori:
                    </p>

                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge bg-success">Pupuk</span>
                        <span class="badge bg-primary">Herbisida</span>
                        <span class="badge bg-warning text-dark">Insektisida</span>
                        <span class="badge bg-info text-dark">Fungisida</span>
                        <span class="badge bg-secondary">Benih</span>
                        <span class="badge bg-dark">Alat Pertanian</span>
                    </div>

                    <hr>

                    <p class="text-muted small mb-0">
                        <i class="fa fa-lightbulb-o text-warning me-1"></i>
                        Pastikan nama kategori belum terdaftar
                        agar tidak terjadi duplikasi data.
                    </p>

                </div>
            </div>

        </div>
    </div>

</div>
@endsection
