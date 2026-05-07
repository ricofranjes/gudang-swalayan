@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Stok Opname - Input</h2>

    <form method="GET" action="{{ route('stock-opname.user.create') }}" class="mb-4">
        <div class="row">
            <div class="col-md-4">
                <label>Kategori / Golongan</label>
                <select name="category_id" class="form-control">
                    <option value="">-- pilih --</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" @if(request('category_id')==$c->id) selected @endif>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 align-self-end">
                <button class="btn btn-primary">Load Items</button>
            </div>
        </div>
    </form>

    @if($items->count())
    <form method="POST" action="{{ route('stock-opname.user.store') }}" id="opnameForm">
        @csrf
        <input type="hidden" name="category_id" value="{{ request('category_id') }}">
        <input type="hidden" name="status" id="op_status" value="draft">
        <div class="mb-3">
            <label>Judul (opsional)</label>
            <input type="text" name="title" class="form-control">
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Satuan</th>
                    <th>Qty Fisik (Diisi Staf)</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                <tr>
                    <td>{{ $item->kode_barang ?? '-' }}</td>
                    <td>{{ $item->nama_barang }}</td>
                    <td>{{ $item->satuan ?? '-' }}</td>
                    <td style="width:160px;"><input type="number" min="0" step="0.001" name="items[{{ $item->id }}]" class="form-control" value=""></td>
                    <td><input type="text" name="notes[{{ $item->id }}]" class="form-control"></td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="flex space-x-2">
            <button type="button" id="saveDraft" class="btn btn-secondary">Simpan Draft</button>
            <button type="button" id="submitOpname" class="btn btn-success">Submit Stok Opname</button>
        </div>
    </form>
    <script>
        document.getElementById('saveDraft').addEventListener('click', function(){
            document.getElementById('op_status').value = 'draft';
            document.getElementById('opnameForm').submit();
        });
        document.getElementById('submitOpname').addEventListener('click', function(){
            document.getElementById('op_status').value = 'submitted';
            document.getElementById('opnameForm').submit();
        });
    </script>
    
    @else
        <p>Pilih golongan lalu klik "Load Items" untuk melihat barang.</p>
    @endif
</div>
@endsection
