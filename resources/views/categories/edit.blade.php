@extends('layouts.master')

@section('content')
<div class="container mt-4">

    <h2>Edit Kategori</h2>

    <form action="{{ route('categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Kategori</label>
            <input type="text" name="name" id="name" value="{{ $category->name }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Slug</label>
            <input type="text" name="slug" id="slug" value="{{ $category->slug }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="is_active" class="form-control">
                <option value="1" {{ $category->is_active ? 'selected' : '' }}>Aktif</option>
                <option value="0" {{ !$category->is_active ? 'selected' : '' }}>Nonaktif</option>
            </select>
        </div>

        <button class="btn btn-primary">Update</button>
    </form>

</div>
@endsection