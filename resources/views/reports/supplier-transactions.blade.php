<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Page Header -->
            <h1 class="text-2xl font-bold text-gray-900 mb-6">Laporan Input & Retur Barang</h1>

            <!-- Filter -->
            <div class="bg-white border border-gray-200 rounded-xl p-6 mb-6 shadow-sm">
                <form method="GET" action="{{ route('reports.supplier-transactions') }}" class="flex items-end gap-4">
                    <div class="flex-1 max-w-md">
                        <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wider">Pilih Supplier / Gudang</label>
                        <select name="supplier_id" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm font-medium">
                            <option value="">-- Tampilkan Semua Transaksi --</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" {{ request('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->nama_supplier }} {{ $supplier->kode_supplier ? '- ' . $supplier->kode_supplier : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="px-6 py-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-md text-sm font-bold hover:from-blue-600 hover:to-blue-700 transition-colors shadow-sm uppercase tracking-wider">
                            Tampilkan
                        </button>
                        <a href="{{ route('reports.supplier-transactions') }}" class="px-6 py-2 bg-gray-100 text-gray-700 rounded-md text-sm font-bold hover:bg-gray-200 transition-colors uppercase tracking-wider">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- Master Table -->
            <div class="bg-white shadow-lg rounded-xl border border-gray-200 overflow-hidden mb-8">
                @if($pagedGroups->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left font-bold text-gray-500 uppercase tracking-wider">Ref Transaksi</th>
                                    <th class="px-4 py-3 text-left font-bold text-gray-500 uppercase tracking-wider">Pelaksana</th>
                                    <th class="px-4 py-3 text-left font-bold text-gray-500 uppercase tracking-wider">Gudang / Supplier</th>
                                    <th class="px-4 py-3 text-left font-bold text-gray-500 uppercase tracking-wider">Tanggal</th>
                                    <th class="px-4 py-3 text-center font-bold text-gray-500 uppercase tracking-wider">Jenis</th>
                                    <th class="px-4 py-3 text-center font-bold text-gray-500 uppercase tracking-wider">Jumlah Barang</th>
                                    <th class="px-4 py-3 text-center font-bold text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-4 py-3 text-center font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($pagedGroups as $group)
                                    @php
                                        $first = $group->first();
                                        $supplierName = $first->item?->supplier?->nama_supplier ?? 'Tanpa Supplier';
                                        $pelaksanaName = $first->user?->name ?? 'Sistem';
                                        if ($first->reference_type === 'request' && $first->requestUser()) {
                                            $pelaksanaName = $first->requestUser()->name;
                                        }
                                        $isMasuk = $first->type == 'in';
                                        $refCode = $first->reference_code ?? ($first->created_at->format('YmdHi') . '-' . $first->id);
                                    @endphp
                                    <tr class="hover:bg-gray-50 transition-colors cursor-pointer" onclick="openDetailModal('{{ $loop->index }}')">
                                        <td class="px-4 py-3 font-semibold text-gray-800">{{ $refCode }}</td>
                                        <td class="px-4 py-3 text-gray-700">{{ $pelaksanaName }}</td>
                                        <td class="px-4 py-3 text-gray-700">{{ $supplierName }}</td>
                                        <td class="px-4 py-3 text-gray-700">{{ $first->created_at->format('d/m/Y') }}</td>
                                        <td class="px-4 py-3 text-center">
                                            @if($isMasuk)
                                                <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-semibold">Masuk</span>
                                            @else
                                                <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-semibold">Keluar</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 font-medium text-gray-700 text-center">{{ $group->count() }} barang</td>
                                        <td class="px-4 py-3 text-center">
                                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">Selesai</span>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <button onclick="event.stopPropagation(); openDetailModal('{{ $loop->index }}')" class="text-blue-600 hover:text-blue-800 text-sm">Lihat Detail</button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex items-center justify-between">
                        <div class="text-sm text-gray-500">
                            Menampilkan {{ $pagedGroups->firstItem() }} sampai {{ $pagedGroups->lastItem() }} dari {{ $pagedGroups->total() }} data
                        </div>
                        {{ $pagedGroups->links() }}
                    </div>
                @else
                    <div class="py-16 px-8 text-center">
                        <div class="w-20 h-20 mx-auto mb-4 bg-gradient-to-br from-blue-50 to-blue-100 rounded-full flex items-center justify-center">
                            <svg class="w-10 h-10 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-1">Belum Ada Laporan Transaksi</h3>
                        <p class="text-gray-500 text-sm">Tidak ada transaksi barang masuk atau retur yang sesuai dengan filter.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- MODAL DETAIL --}}
    @foreach($pagedGroups as $group)
        @php
            $first = $group->first();
            $supplierName = $first->item?->supplier?->nama_supplier ?? 'Tanpa Supplier';
            $supplierCode = $first->item?->supplier?->kode_supplier ?? '';
            $pelaksanaName = $first->user?->name ?? 'Sistem';
            if ($first->reference_type === 'request' && $first->requestUser()) {
                $pelaksanaName = $first->requestUser()->name;
            }
            $isMasuk = $first->type == 'in';
            $refCode = $first->reference_code ?? ($first->created_at->format('YmdHi') . '-' . $first->id);
            $typeText = $isMasuk ? 'Barang Masuk (Tambah Stok)' : 'Barang Keluar (Retur)';
            $gradient = $isMasuk ? 'from-blue-600 to-indigo-700' : 'from-red-600 to-orange-700';
            $iconBg = $isMasuk ? 'bg-blue-50' : 'bg-red-50';
            $iconColor = $isMasuk ? 'text-blue-500' : 'text-red-500';
        @endphp
        <div id="modal-{{ $loop->index }}" class="fixed inset-0 bg-black/60 z-50 hidden flex items-center justify-center p-4 backdrop-blur-sm" onclick="closeDetailModal('{{ $loop->index }}')">
            <div class="bg-gray-50 rounded-2xl shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col overflow-hidden animate-modal" onclick="event.stopPropagation()">
                <!-- Header with Gradient -->
                <div class="bg-gradient-to-r {{ $gradient }} px-6 py-4 text-white flex items-center justify-between shrink-0">
                    <div class="flex items-center gap-4">
                        <div class="bg-white/20 p-2.5 rounded-xl">
                            @if($isMasuk)
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
                            @else
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
                            @endif
                        </div>
                        <div>
                            <h2 class="text-lg font-bold tracking-tight">{{ $typeText }}</h2>
                            <p class="text-white/80 font-medium">Ref: {{ $refCode }}</p>
                        </div>
                    </div>
                    <button onclick="closeDetailModal('{{ $loop->index }}')" class="p-2 bg-white/10 hover:bg-white/20 rounded-lg transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <!-- Modal Body (Scrollable) -->
                <div class="overflow-y-auto p-8 space-y-8 flex-1">
                    <!-- Info Cards -->
                    <div class="grid grid-cols-3 gap-3">
                        <div class="{{ $iconBg }} p-3 rounded-lg border {{ $isMasuk ? 'border-blue-100' : 'border-red-100' }}">
                            <label class="block text-[10px] font-bold {{ $iconColor }} mb-0.5 uppercase tracking-wider">Pelaksana</label>
                            <p class="text-sm font-bold {{ $isMasuk ? 'text-blue-900' : 'text-red-900' }}">{{ $pelaksanaName }}</p>
                        </div>
                        <div class="bg-indigo-50 p-3 rounded-lg border border-indigo-100">
                            <label class="block text-[10px] font-bold text-indigo-500 mb-0.5 uppercase tracking-wider">Gudang / Supplier</label>
                            <p class="text-sm font-bold text-indigo-900">{{ $supplierName }}</p>
                        </div>
                        <div class="bg-orange-50 p-3 rounded-lg border border-orange-100">
                            <label class="block text-[10px] font-bold text-orange-500 mb-0.5 uppercase tracking-wider">Tanggal Pelaksanaan</label>
                            <p class="text-sm font-bold text-orange-900">{{ $first->created_at->format('d/m/Y') }}</p>
                        </div>
                        <div class="bg-white p-3 rounded-lg border border-gray-200">
                            <label class="block text-[10px] font-bold text-gray-500 mb-0.5 uppercase tracking-wider">Waktu Input</label>
                            <p class="text-sm font-bold text-gray-900">{{ $first->created_at->format('H:i') }} WIB</p>
                        </div>
                        <div class="bg-white p-3 rounded-lg border border-gray-200">
                            <label class="block text-[10px] font-bold text-gray-500 mb-0.5 uppercase tracking-wider">Status</label>
                            <p class="text-sm font-bold text-green-600">Selesai</p>
                        </div>
                    </div>

                    <!-- Table -->
                    <div>
                        <div class="flex items-center gap-3 mb-4">
                            <h3 class="text-lg font-bold text-gray-900">Daftar Barang ({{ $group->count() }})</h3>
                            <div class="h-px flex-1 bg-gray-200"></div>
                        </div>
                        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider w-12">No</th>
                                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Barcode</th>
                                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Barang</th>
                                        <th class="px-4 py-3 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Stok Awal</th>
                                        <th class="px-4 py-3 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Perubahan</th>
                                        <th class="px-4 py-3 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Stok Akhir</th>
                                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Catatan</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach($group as $itemIndex => $itemMovement)
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="px-4 py-3 text-sm font-semibold text-gray-900">{{ $itemIndex + 1 }}</td>
                                            <td class="px-4 py-3 text-xs font-mono text-gray-500">{{ $itemMovement->item->kode_barang ?? '-' }}</td>
                                            <td class="px-4 py-3 text-sm font-bold text-gray-900">{{ $itemMovement->item->nama_barang }}</td>
                                            <td class="px-4 py-3 text-sm text-right font-medium text-gray-600">{{ number_format($itemMovement->stock_before, 0, ',', '.') }}</td>
                                            <td class="px-4 py-3 text-sm text-right font-bold {{ $isMasuk ? 'text-blue-600' : 'text-red-600' }}">
                                                {{ $isMasuk ? '+' : '-' }}{{ number_format($itemMovement->quantity, 0, ',', '.') }}
                                            </td>
                                            <td class="px-4 py-3 text-sm text-right font-bold text-gray-900">{{ number_format($itemMovement->stock_after, 0, ',', '.') }}</td>
                                            <td class="px-4 py-3 text-xs text-gray-500">{{ $itemMovement->description ?? '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <style>
        @keyframes modalFadeIn {
            from { opacity: 0; transform: scale(0.95) translateY(10px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }
        .animate-modal {
            animation: modalFadeIn 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
    </style>

    <script>
        function openDetailModal(id) {
            const modal = document.getElementById('modal-' + id);
            if (modal) {
                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeDetailModal(id) {
            const modal = document.getElementById('modal-' + id);
            if (modal) {
                modal.classList.add('hidden');
                document.body.style.overflow = 'auto';
            }
        }

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                const modals = document.querySelectorAll('[id^="modal-"]:not(.hidden)');
                modals.forEach(modal => {
                    modal.classList.add('hidden');
                });
                document.body.style.overflow = 'auto';
            }
        });
    </script>
        </div>
    </div>
</x-app-layout>
