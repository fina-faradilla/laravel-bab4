@extends('layouts.master')

@section('title', 'Daftar Kategori')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Daftar Kategori</h2>

    <a href="{{ route('categories.create') }}"
       class="btn btn-primary">
        <i class="bi bi-plus-circle"></i>
        Tambah Kategori
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">

        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th width="60">ID</th>
                    <th>Nama</th>
                    <th>Slug</th>
                    <th>Status</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($categories as $category)

                    <tr>
                        <td>{{ $category->id }}</td>

                        <td>{{ $category->name }}</td>

                        <td>{{ $category->slug }}</td>

                        <td>
                            @if($category->is_active)
                                <span class="badge bg-success">
                                    Aktif
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    Nonaktif
                                </span>
                            @endif
                        </td>

                        <td>

                            <a href="{{ route('categories.edit', $category) }}"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <button
                                type="button"
                                class="btn btn-danger btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteModal{{ $category->id }}">
                                Hapus
                            </button>

                        </td>

                    </tr>

                    {{-- Modal Hapus --}}
                    <div class="modal fade"
                         id="deleteModal{{ $category->id }}"
                         tabindex="-1"
                         aria-hidden="true">

                        <div class="modal-dialog">
                            <div class="modal-content">

                                <div class="modal-header">

                                    <h5 class="modal-title">
                                        Konfirmasi Hapus
                                    </h5>

                                    <button
                                        type="button"
                                        class="btn-close"
                                        data-bs-dismiss="modal">
                                    </button>

                                </div>

                                <div class="modal-body">

                                    Yakin ingin menghapus kategori
                                    <strong>{{ $category->name }}</strong>?

                                    <div class="text-muted small mt-2">
                                        Kategori yang masih memiliki produk aktif tidak dapat dihapus.
                                    </div>

                                </div>

                                <div class="modal-footer">

                                    <button
                                        type="button"
                                        class="btn btn-secondary"
                                        data-bs-dismiss="modal">
                                        Batal
                                    </button>

                                    <form action="{{ route('categories.destroy', $category) }}"
                                          method="POST">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn btn-danger">
                                            Hapus
                                        </button>

                                    </form>

                                </div>

                            </div>
                        </div>

                    </div>

                @empty

                    <tr>
                        <td colspan="5" class="text-center">
                            Belum ada kategori
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>
</div>
@endsection