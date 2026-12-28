
@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
<div class="container-fluid">

    {{-- Header Halaman --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Edit Kategori Produk</h4>
            <p class="text-muted mb-0">
                Perbarui informasi kategori produk AGRI POS.
            </p>
        </div>

        <a href="{{ route('owner.categories.index') }}"
           class="btn btn-outline-secondary mt-2 mt-md-0">
            <i class="fa fa-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    {{-- Notifikasi Error --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fa fa-exclamation-circle me-1"></i>
            Terdapat kesalahan pada input data. Silakan periksa kembali.
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">

        {{-- Form Edit --}}
        <div class="col-lg-8 col-md-10">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">
                        <i class="fa fa-pencil text-success me-2"></i>
                        Informasi Kategori
                    </h5>
                </div>

                <div class="card-body">

                    <form action="{{ route('owner.categories.update', $category->id) }}"
                          method="POST">

                        @csrf
                        @method('PUT')

                        {{-- Kode Kategori --}}
                        {{-- <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Kode Kategori
                            </label>

                            <input type="text"
                                   class="form-control bg-light"
                                   value="{{ $category->category_code }}"
                                   readonly>

                            <small class="text-muted">
                                Kode kategori tidak dapat diubah.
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
                                   value="{{ old('category_name', $category->category_name) }}"
                                   placeholder="Masukkan nama kategori"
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
                                      placeholder="Masukkan deskripsi kategori...">{{ old('description', $category->description) }}</textarea>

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
                                            {{ old('branch_id', $category->branch_id) == $branch->id ? 'selected' : '' }}>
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
                                       value="{{ $category->branch->name ?? 'Cabang Aktif' }}"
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
                                    {{ old('status', $category->status) == 'Aktif' ? 'selected' : '' }}>
                                    Aktif
                                </option>

                                <option value="Nonaktif"
                                    {{ old('status', $category->status) == 'Nonaktif' ? 'selected' : '' }}>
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

                        {{-- Tombol Aksi --}}
                        <div class="d-flex justify-content-end gap-2">

                            <a href="{{ route('owner.categories.index') }}"
                               class="btn btn-outline-secondary">
                                <i class="fa fa-times me-1"></i>
                                Batal
                            </a>

                            <button type="submit" class="btn btn-success">
                                <i class="fa fa-save me-1"></i>
                                Update Kategori
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>

        {{-- Informasi Kategori --}}
        <div class="col-lg-4 col-md-10 mt-3 mt-lg-0">

            <div class="card border-0 shadow-sm">
                <div class="card-body">

                    <h6 class="fw-bold mb-3">
                        <i class="fa fa-info-circle text-success me-2"></i>
                        Detail Kategori
                    </h6>

                    <div class="mb-3">
                        <small class="text-muted d-block">
                            Kode Kategori
                        </small>
                        <span class="fw-semibold">
                            {{ $category->category_code }}
                        </span>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted d-block">
                            Nama Kategori
                        </small>
                        <span class="fw-semibold">
                            {{ $category->category_name }}
                        </span>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted d-block">
                            Dibuat Pada
                        </small>
                        <span>
                            {{ $category->created_at->format('d/m/Y H:i') }}
                        </span>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted d-block">
                            Terakhir Diperbarui
                        </small>
                        <span>
                            {{ $category->updated_at->format('d/m/Y H:i') }}
                        </span>
                    </div>

                    <hr>

                    <div class="alert alert-warning small mb-0">
                        <i class="fa fa-exclamation-triangle me-1"></i>
                        Perubahan kategori akan memengaruhi
                        informasi kategori yang ditampilkan
                        pada data produk terkait.
                    </div>

                </div>
            </div>

        </div>

    </div>

</div>
@endsection
