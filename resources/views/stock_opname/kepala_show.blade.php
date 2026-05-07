@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Review Stok Opname #{{ $stockOpname->id }}</h2>
    <p>Judul: {{ $stockOpname->title }}</p>
    <form method="POST" action="{{ route('stock-opname.kepala.approve', $stockOpname) }}">
        @csrf
        <table class="table">
            <thead>
                <tr>
                    <th>Nama Barang</th>
                    <th>Jumlah Sistem</th>
                    <th>Jumlah Fisik</th>
                    <th>Selisih</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $totalSystem = 0;
                    $totalPhysical = 0;
                    $totalDiff = 0;
                @endphp
                @foreach($stockOpname->items as $it)
                <tr>
                    <td>{{ $it->item?->nama_barang }}</td>
                    <td>{{ number_format($it->system_qty ?? 0,3) }}</td>
                    <td>{{ number_format($it->physical_qty ?? 0,3) }}</td>
                    <td>{{ is_null($it->difference) ? '-' : number_format($it->difference,3) }}</td>
                </tr>
                @php
                    $totalSystem += $it->system_qty ?? 0;
                    $totalPhysical += $it->physical_qty ?? 0;
                    $totalDiff += $it->difference ?? 0;
                @endphp
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th>Total</th>
                    <th>{{ number_format($totalSystem,3) }}</th>
                    <th>{{ number_format($totalPhysical,3) }}</th>
                    <th>{{ number_format($totalDiff,3) }}</th>
                </tr>
            </tfoot>
        </table>
        <button class="btn btn-success">Approve</button>
    </form>
</div>
@endsection
