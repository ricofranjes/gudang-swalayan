<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Page Header -->
            <div style="display: flex; flex-direction: column; gap: 0.5rem; margin-bottom: 1.5rem;">
                <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.75rem; color: #6B7280;">
                    <a href="{{ route('dashboard') }}" style="color: #6B7280; text-decoration: none;" onmouseover="this.style.color='#3B82F6'" onmouseout="this.style.color='#6B7280'">Dashboard</a>
                    <svg style="width: 0.875rem; height: 0.875rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    <span style="color: #111827; font-weight: 500;">Laporan</span>
                </div>
                <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
                    <div>
                        <h1 style="font-size: 1.75rem; font-weight: 700; color: #111827; margin: 0; letter-spacing: -0.025em;">Laporan Transaksi</h1>
                        <p style="font-size: 0.875rem; color: #6B7280; margin: 0.25rem 0 0;">Daftar seluruh transaksi stok</p>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div style="background: white; border: 1px solid #E5E7EB; border-radius: 0.75rem; padding: 1.5rem; margin-bottom: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                <form method="GET" action="{{ route('reports.transactions') }}">
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 1rem;">
                        <div>
                            <label style="display: block; font-size: 0.875rem; font-weight: 500; color: #374151; margin-bottom: 0.5rem;">Dari Tanggal</label>
                            <input type="date" name="from" value="{{ request('from') }}" style="width: 100%; padding: 0.625rem; border: 1px solid #D1D5DB; border-radius: 0.375rem; font-size: 0.875rem;">
                        </div>
                        <div>
                            <label style="display: block; font-size: 0.875rem; font-weight: 500; color: #374151; margin-bottom: 0.5rem;">Sampai Tanggal</label>
                            <input type="date" name="to" value="{{ request('to') }}" style="width: 100%; padding: 0.625rem; border: 1px solid #D1D5DB; border-radius: 0.375rem; font-size: 0.875rem;">
                        </div>
                        <div>
                            <label style="display: block; font-size: 0.875rem; font-weight: 500; color: #374151; margin-bottom: 0.5rem;">Jenis</label>
                            <select name="type" style="width: 100%; padding: 0.625rem; border: 1px solid #D1D5DB; border-radius: 0.375rem; font-size: 0.875rem;">
                                <option value="">Semua Jenis</option>
                                <option value="in" {{ request('type') == 'in' ? 'selected' : '' }}>Masuk</option>
                                <option value="out" {{ request('type') == 'out' ? 'selected' : '' }}>Keluar</option>
                            </select>
                        </div>
                        <div>
                            <label style="display: block; font-size: 0.875rem; font-weight: 500; color: #374151; margin-bottom: 0.5rem;">Kategori</label>
                            <select name="category_id" style="width: 100%; padding: 0.625rem; border: 1px solid #D1D5DB; border-radius: 0.375rem; font-size: 0.875rem;">
                                <option value="">Semua Kategori</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label style="display: block; font-size: 0.875rem; font-weight: 500; color: #374151; margin-bottom: 0.5rem;">Barang</label>
                            <select name="item_id" style="width: 100%; padding: 0.625rem; border: 1px solid #D1D5DB; border-radius: 0.375rem; font-size: 0.875rem;">
                                <option value="">Semua Barang</option>
                                @foreach($items as $item)
                                    <option value="{{ $item->id }}" {{ request('item_id') == $item->id ? 'selected' : '' }}>
                                        {{ $item->nama_barang }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label style="display: block; font-size: 0.875rem; font-weight: 500; color: #374151; margin-bottom: 0.5rem;">User</label>
                            <select name="user_id" style="width: 100%; padding: 0.625rem; border: 1px solid #D1D5DB; border-radius: 0.375rem; font-size: 0.875rem;">
                                <option value="">Semua User</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div style="display: flex; gap: 0.75rem;">
                        <button type="submit" style="padding: 0.625rem 1.25rem; background: linear-gradient(135deg, #3B82F6, #2563EB); color: white; border: none; border-radius: 0.375rem; font-size: 0.875rem; font-weight: 500; cursor: pointer; transition: all 0.2s;">
                            Filter
                        </button>
                        <a href="{{ route('reports.transactions') }}" style="padding: 0.625rem 1.25rem; background: #F3F4F6; color: #374151; border: none; border-radius: 0.375rem; font-size: 0.875rem; font-weight: 500; text-decoration: none; transition: all 0.2s;">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- Data Table -->
            <div style="background: white; border: 1px solid #E5E7EB; border-radius: 0.75rem; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                @if($movements->count() > 0)
                    <div style="overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse;">
                            <thead style="background: #F9FAFB;">
                                <tr>
                                    <th style="padding: 0.75rem 1rem; text-align: left; font-size: 0.75rem; font-weight: 600; color: #6B7280; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E5E7EB;">No</th>
                                    <th style="padding: 0.75rem 1rem; text-align: left; font-size: 0.75rem; font-weight: 600; color: #6B7280; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E5E7EB;">Tanggal</th>
                                    <th style="padding: 0.75rem 1rem; text-align: left; font-size: 0.75rem; font-weight: 600; color: #6B7280; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E5E7EB;">Barcode</th>
                                    <th style="padding: 0.75rem 1rem; text-align: left; font-size: 0.75rem; font-weight: 600; color: #6B7280; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E5E7EB;">Nama Barang</th>
                                    <th style="padding: 0.75rem 1rem; text-align: left; font-size: 0.75rem; font-weight: 600; color: #6B7280; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E5E7EB;">Supplier</th>
                                    <th style="padding: 0.75rem 1rem; text-align: left; font-size: 0.75rem; font-weight: 600; color: #6B7280; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E5E7EB;">Jenis</th>
                                    <th style="padding: 0.75rem 1rem; text-align: left; font-size: 0.75rem; font-weight: 600; color: #6B7280; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E5E7EB;">Qty</th>
                                    <th style="padding: 0.75rem 1rem; text-align: left; font-size: 0.75rem; font-weight: 600; color: #6B7280; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E5E7EB;">Stok Awal</th>
                                    <th style="padding: 0.75rem 1rem; text-align: left; font-size: 0.75rem; font-weight: 600; color: #6B7280; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E5E7EB;">Stok Akhir</th>
                                    <th style="padding: 0.75rem 1rem; text-align: left; font-size: 0.75rem; font-weight: 600; color: #6B7280; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E5E7EB;">User</th>
                                    <th style="padding: 0.75rem 1rem; text-align: left; font-size: 0.75rem; font-weight: 600; color: #6B7280; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E5E7EB;">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($movements as $index => $movement)
                                    <tr style="border-bottom: 1px solid #F3F4F6;">
                                        <td style="padding: 0.75rem 1rem; font-size: 0.875rem; color: #374151;">{{ $movements->firstItem() + $index }}</td>
                                        <td style="padding: 0.75rem 1rem; font-size: 0.875rem; color: #374151;">{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                                        <td style="padding: 0.75rem 1rem; font-size: 0.875rem; color: #374151;">
                                            <span style="font-family: monospace; background: #F3F4F6; padding: 0.25rem 0.5rem; border-radius: 0.25rem;">{{ $movement->item->barcode ?? '-' }}</span>
                                        </td>
                                        <td style="padding: 0.75rem 1rem; font-size: 0.875rem; color: #374151; font-weight: 500;">{{ $movement->item->nama_barang }}</td>
                                        <td style="padding: 0.75rem 1rem; font-size: 0.875rem; color: #374151;">{{ $movement->batch?->supplier?->nama_supplier ?? '-' }}</td>
                                        <td style="padding: 0.75rem 1rem; font-size: 0.875rem; color: #374151;">
                                            @if($movement->type == 'in')
                                                <span style="background: #10B981; color: white; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem;">MASUK</span>
                                            @else
                                                <span style="background: #EF4444; color: white; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem;">KELUAR</span>
                                            @endif
                                        </td>
                                        <td style="padding: 0.75rem 1rem; font-size: 0.875rem; color: #374151; font-weight: 600;">{{ number_format($movement->quantity, 0, ',', '.') }}</td>
                                        <td style="padding: 0.75rem 1rem; font-size: 0.875rem; color: #374151;">{{ number_format($movement->stock_before, 0, ',', '.') }}</td>
                                        <td style="padding: 0.75rem 1rem; font-size: 0.875rem; color: #374151;">{{ number_format($movement->stock_after, 0, ',', '.') }}</td>
                                        <td style="padding: 0.75rem 1rem; font-size: 0.875rem; color: #374151;">{{ $movement->user->name ?? '-' }}</td>
                                        <td style="padding: 0.75rem 1rem; font-size: 0.875rem; color: #374151;">{{ $movement->description ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div style="padding: 1rem 1.5rem; border-top: 1px solid #E5E7EB; background: #F9FAFB; display: flex; justify-content: between; align-items: center;">
                        <div style="font-size: 0.875rem; color: #6B7280;">
                            Menampilkan {{ $movements->firstItem() }} sampai {{ $movements->lastItem() }} dari {{ $movements->total() }} data
                        </div>
                        {{ $movements->links() }}
                    </div>
                @else
                    <div style="padding: 4rem 2rem; text-align: center;">
                        <div style="width: 5rem; height: 5rem; margin: 0 auto 1rem; border-radius: 9999px; background: linear-gradient(135deg, #FEF3C7, #FDE68A); display: flex; align-items: center; justify-content: center;">
                            <svg style="width: 2.5rem; height: 2.5rem; color: #D97706;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3L-3 3m0 4l-3-3m6 3l-3-3m-9 6h6m-6 0v6m0-6v6m0-6h9"></path></svg>
                        </div>
                        <h3 style="font-size: 1rem; font-weight: 600; color: #111827; margin: 0 0 0.25rem;">Tidak Ada Data</h3>
                        <p style="font-size: 0.875rem; color: #6B7280; margin: 0;">Tidak ada transaksi pada periode ini.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
