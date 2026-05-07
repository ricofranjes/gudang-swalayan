@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Review Stok Opname</h2>
    <table class="table">
        <thead>
            <tr><th>ID</th><th>Judul</th><th>Pengirim</th><th>Tanggal</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @foreach($opnames as $op)
            <tr>
                <td>{{ $op->id }}</td>
                <td>{{ $op->title }}</td>
                <td>{{ $op->user?->name }}</td>
                <td>{{ $op->created_at }}</td>
                <td><a href="{{ route('stock-opname.kepala.show', $op) }}" class="btn btn-sm btn-primary">Lihat</a></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
