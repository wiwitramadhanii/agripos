
@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="font-weight-bold">Pengelolaan Cabang</h4>
        </div>

        <a href="{{ route('owner.branches.create') }}"
           class="btn btn-tambah-cabang">
             Tambah Cabang
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th>No</th>
                            <th>Kode Cabang</th>
                            <th>Nama Cabang</th>
                            <th>Alamat</th>
                            <th>Telepon</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($branches as $branch)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $branch->branch_code }}</td>
                            <td>{{ $branch->branch_name }}</td>
                            <td>{{ $branch->address ?? '-' }}</td>
                            <td>{{ $branch->phone ?? '-' }}</td>
                            <td>
                                @if($branch->status == 'aktif')
                                    <span class="badge badge-success">
                                        Aktif
                                    </span>
                                @else
                                    <span class="badge badge-secondary">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('owner.branches.edit', $branch->id) }}"
                                   class="btn btn-sm btn-light border">
                                   <i class="fa-solid fa-pen text-warning"></i>
                                </a>

                                <form action="{{ route('owner.branches.destroy', $branch->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Hapus cabang ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-light border">
                                            <i class="fa-solid fa-trash text-danger"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                Belum ada data cabang.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<style>
    .btn-tambah-cabang {
        background-color: #24734a;
        color: white;
        border: 1px solid #24734a;
        padding: 10px 18px;
        border-radius: 8px;
        font-weight: 500;
        transition: 0.2s;
    }

    .btn-tambah-cabang:hover {
        background-color: #195c39;
        border-color: #195c39;
        color: white;
    }
    .badge-success {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;

    background: #E5F6EC !important;
    color: #16834E !important;

    border: 1px solid #B7E4C7;
    border-radius: 50px;

    padding: 7px 14px;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 0.3px;

    box-shadow: 0 2px 5px rgba(25, 135, 84, 0.06);
}

.badge-secondary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;

    background: #F1F3F5 !important;
    color: #68737D !important;

    border: 1px solid #DCE1E5;
    border-radius: 50px;

    padding: 7px 14px;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 0.3px;

    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.03);
}

/* Ikon badge */
.badge-success i {
    color: #198754 !important;
    font-size: 8px;
}

.badge-secondary i {
    color: #89939C !important;
    font-size: 8px;
}

/* Hover Effect */
.badge-success,
.badge-secondary {
    transition: all 0.2s ease;
}

.badge-success:hover {
    background: #D1F0DD !important;
    border-color: #8DD3A9;
    transform: translateY(-1px);
}

.badge-secondary:hover {
    background: #E5E9ED !important;
    transform: translateY(-1px);
}
</style>
@endsection
