<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Page Header -->
            <h1 class="text-2xl font-bold text-gray-900 mb-6">Laporan Pengurangan Stok Otomatis</h1>

            <div class="bg-white border border-gray-200 rounded-xl p-6 mb-6 shadow-sm">
                <form method="GET" action="{{ route('notifications.system.expired') }}" class="flex items-end gap-4">
                    <div class="flex-1 max-w-md">
                        <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wider">Pilih Supplier Barang</label>
                        <select name="supplier_id" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm font-medium">
                            <option value="">-- Tampilkan Semua Supplier --</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" {{ request('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->nama_supplier }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="px-6 py-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-md text-sm font-bold hover:from-blue-600 hover:to-blue-700 transition-colors shadow-sm uppercase tracking-wider">
                            Tampilkan
                        </button>
                        <a href="{{ route('notifications.system.expired') }}" class="px-6 py-2 bg-gray-100 text-gray-700 rounded-md text-sm font-bold hover:bg-gray-200 transition-colors uppercase tracking-wider">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- System Notifications Table -->
            <div class="bg-white shadow-lg rounded-xl border border-gray-200 overflow-hidden mb-8">
                @if($systemActions->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider font-semibold border-b border-gray-200">
                                <tr>
                                    <th class="px-4 py-3">No. Opnam</th>
                                    <th class="px-4 py-3">Pelaksana</th>
                                    <th class="px-4 py-3">Gudang</th>
                                    <th class="px-4 py-3">Tanggal Pelaksanaan</th>
                                    <th class="px-4 py-3">Supplier</th>
                                    <th class="px-4 py-3">Jumlah Barang</th>
                                    <th class="px-4 py-3">Status</th>
                                    <th class="px-4 py-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($systemActions as $index => $action)
                                    <tr class="hover:bg-gray-50 transition-colors cursor-pointer" onclick="openDetailModal({{ $action->id }})">
                                        <td class="px-4 py-3 font-semibold text-gray-800">{{ $action->no_opnam }}</td>
                                        <td class="px-4 py-3 text-gray-700">Sistem</td>
                                        <td class="px-4 py-3 text-gray-700">{{ $action->gudang }}</td>
                                        <td class="px-4 py-3 text-gray-700">{{ \Carbon\Carbon::parse($action->tanggal_pelaksanaan)->format('d/m/Y') }}</td>
                                        <td class="px-4 py-3">
                                            <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-xs">
                                                {{ $action->items->first()?->item?->supplier?->nama_supplier ?? '-' }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 font-medium text-gray-700">{{ $action->items->count() }} barang</td>
                                        <td class="px-4 py-3">
                                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">Disetujui</span>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <button onclick="event.stopPropagation(); openDetailModal({{ $action->id }})" class="text-blue-600 hover:text-blue-800 text-sm">Lihat Detail</button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex items-center justify-between">
                        <div class="text-sm text-gray-500">
                            Menampilkan {{ $systemActions->firstItem() }} sampai {{ $systemActions->lastItem() }} dari {{ $systemActions->total() }} data
                        </div>
                        {{ $systemActions->links() }}
                    </div>
                @else
                    <div class="py-16 px-8 text-center">
                        <div class="w-20 h-20 mx-auto mb-4 bg-gradient-to-br from-blue-50 to-blue-100 rounded-full flex items-center justify-center">
                            <svg class="w-10 h-10 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-1">Belum Ada Laporan Sistem</h3>
                        <p class="text-gray-500 text-sm">Belum ada tindakan sistem yang dilakukan untuk barang expired.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- MODAL DETAIL --}}
    @foreach($systemActions as $action)
    <div id="modal-{{ $action->id }}" class="fixed inset-0 bg-black/60 z-50 hidden flex items-center justify-center p-4 backdrop-blur-sm" onclick="closeDetailModal({{ $action->id }})">
        <div class="bg-gray-50 rounded-2xl shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col overflow-hidden animate-modal" onclick="event.stopPropagation()">
            <!-- Header with Gradient -->
            <div class="bg-gradient-to-r from-blue-600 to-indigo-700 px-6 py-4 text-white flex items-center justify-between shrink-0">
                <div class="flex items-center gap-4">
                    <div class="bg-white/20 p-2.5 rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold tracking-tight">Review Pengurangan Stok EXP</h2>
                        <p class="text-blue-100 font-medium">No. {{ $action->no_opnam }}</p>
                    </div>
                </div>
                <button onclick="closeDetailModal({{ $action->id }})" class="p-2 bg-white/10 hover:bg-white/20 rounded-lg transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <!-- Modal Body (Scrollable) -->
            <div class="overflow-y-auto p-8 space-y-8 flex-1">
                <!-- Info Cards -->
                <div class="grid grid-cols-3 gap-3">
                    <div class="bg-blue-50 p-3 rounded-lg border border-blue-100">
                        <label class="block text-[10px] font-bold text-blue-500 mb-0.5 uppercase tracking-wider">Pelaksana</label>
                        <p class="text-sm font-bold text-blue-900">Sistem</p>
                    </div>
                    <div class="bg-indigo-50 p-3 rounded-lg border border-indigo-100">
                        <label class="block text-[10px] font-bold text-indigo-500 mb-0.5 uppercase tracking-wider">Gudang</label>
                        <p class="text-sm font-bold text-indigo-900">{{ $action->gudang }}</p>
                    </div>
                    <div class="bg-orange-50 p-3 rounded-lg border border-orange-100">
                        <label class="block text-[10px] font-bold text-orange-500 mb-0.5 uppercase tracking-wider">Tanggal Pelaksanaan</label>
                        <p class="text-sm font-bold text-orange-900">{{ \Carbon\Carbon::parse($action->tanggal_pelaksanaan)->format('d/m/Y') }}</p>
                    </div>
                    <div class="bg-white p-3 rounded-lg border border-gray-200">
                        <label class="block text-[10px] font-bold text-gray-500 mb-0.5 uppercase tracking-wider">Supplier</label>
                        <p class="text-sm font-bold text-gray-900">{{ $action->items->first()->item->supplier->nama_supplier ?? '-' }}</p>
                    </div>
                    <div class="bg-white p-3 rounded-lg border border-gray-200">
                        <label class="block text-[10px] font-bold text-gray-500 mb-0.5 uppercase tracking-wider">Tanggal Input</label>
                        <p class="text-sm font-bold text-gray-900">{{ $action->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <div class="bg-white p-3 rounded-lg border border-gray-200">
                        <label class="block text-[10px] font-bold text-gray-500 mb-0.5 uppercase tracking-wider">Status</label>
                        <p class="text-sm font-bold text-yellow-600">Disetujui</p>
                    </div>
                </div>

                <!-- Table -->
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                        <h3 class="text-lg font-bold text-gray-900">Daftar Barang ({{ $action->items->count() }})</h3>
                    </div>
                    
                    <div class="border border-gray-200 rounded-xl overflow-hidden shadow-sm bg-white">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-gray-50 border-b border-gray-200 text-xs text-gray-500 uppercase tracking-wider font-bold">
                                <tr>
                                    <th class="p-4">NO</th>
                                    <th class="p-4">BARCODE</th>
                                    <th class="p-4">NAMA BARANG</th>
                                    <th class="p-4 text-center">STOK SISTEM</th>
                                    <th class="p-4 text-center">STOK FISIK</th>
                                    <th class="p-4 text-center">SELISIH</th>
                                    <th class="p-4">CATATAN</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($action->items as $idx => $item)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="p-4 text-gray-500">{{ $idx + 1 }}</td>
                                        <td class="p-4 font-mono text-gray-600">{{ $item->item->barcode ?? '-' }}</td>
                                        <td class="p-4 font-bold text-gray-900">{{ $item->item->nama_barang ?? '-' }}</td>
                                        <td class="p-4 text-center text-gray-600">{{ number_format($item->system_qty, 0, ',', '.') }}</td>
                                        <td class="p-4 text-center font-bold text-gray-900">{{ number_format($item->physical_qty, 0, ',', '.') }}</td>
                                        <td class="p-4 text-center">
                                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-md font-bold">
                                                {{ number_format($item->physical_qty - $item->system_qty, 0, ',', '.') }}
                                            </span>
                                        </td>
                                        <td class="p-4 text-gray-500 text-xs">{{ $item->notes }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="px-8 py-5 bg-white border-t border-gray-200 flex justify-between items-center shrink-0">
                <button onclick="closeDetailModal({{ $action->id }})" class="px-6 py-2.5 bg-gray-100 text-gray-700 rounded-lg font-medium hover:bg-gray-200 transition-colors flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Tutup
                </button>
                <div class="flex items-center gap-2 text-green-700 font-bold bg-green-50 px-5 py-2.5 rounded-lg border border-green-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Sudah Disetujui
                </div>
            </div>
        </div>
    </div>
    @endforeach

    <style>
        .animate-modal { animation: modalIn 0.25s ease-out; }
        @keyframes modalIn { 
            from { opacity: 0; transform: scale(0.95) translateY(10px); } 
            to { opacity: 1; transform: scale(1) translateY(0); } 
        }
    </style>

    <script>
        function openDetailModal(id) {
            const modal = document.getElementById('modal-' + id);
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');

                // Mark as read via AJAX
                fetch(`/notifications/opname/${id}/read`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                }).catch(err => console.error('Error marking as read:', err));
            }
        }
        function closeDetailModal(id) {
            const m = document.getElementById('modal-' + id);
            if(m) {
                m.classList.add('hidden');
                document.body.style.overflow = 'auto';
            }
        }
    </script>
</x-app-layout>
