<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Laporan Barang Masuk & Keluar') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form method="GET" class="mb-3 d-flex gap-2 align-items-end">
                        <div>
                            <label class="form-label">Dari Tanggal</label>
                            <input type="date" name="from" value="{{ request('from') }}" class="form-control">
                        </div>
                        <div>
                            <label class="form-label">Sampai</label>
                            <input type="date" name="to" value="{{ request('to') }}" class="form-control">
                        </div>
                        <div>
                            <label class="form-label">Jenis</label>
                            <select name="type" class="form-select">
                                <option value="">Semua</option>
                                <option value="in" {{ request('type')=='in' ? 'selected' : '' }}>Masuk</option>
                                <option value="out" {{ request('type')=='out' ? 'selected' : '' }}>Keluar</option>
                            </select>
                        </div>
                        <div>
                            <button type="submit" class="btn btn-primary">Filter</button>
                        </div>
                    </form>

                    <link rel="stylesheet"
                          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>Tanggal</th>
                                <th>Barang</th>
                                <th>Jenis</th>
                                <th>Qty</th>
                                <th>User</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse ($movements as $m)
                            <tr>
                                <td>{{ $m->created_at->format('d-m-Y H:i') }}</td>
                                <td>{{ $m->item->nama_barang ?? '-' }}</td>
                                <td>{{ $m->type == 'in' ? 'Masuk' : 'Keluar' }}</td>
                                <td>{{ $m->qty }}</td>
                                <td>{{ $m->user->name ?? '-' }}</td>
                                <td>{{ $m->note }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Belum ada data pergerakan stok.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>

                    {{ $movements->withQueryString()->links() }}

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
