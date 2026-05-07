@extends('layouts.app')

@section('content')
<div class="container form-container">
    <h3 class="mb-3">Edit Kategori</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('categories.update', $category->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Kategori</label>
                    <input type="text" name="name"
                           class="form-control"
                           value="{{ old('name', $category->name) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Kode (opsional)</label>
                    <input type="text" name="code"
                           class="form-control"
                           value="{{ old('code', $category->code) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="description"
                              class="form-control"
                              rows="3">{{ old('description', $category->description) }}</textarea>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
