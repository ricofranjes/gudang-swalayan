<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-2xl font-bold text-gray-900 mb-6">Review Stok Opname (Kepala Gudang)</h1>

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-4">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-4">{{ session('error') }}</div>
            @endif

            @if($opnames->count())
                <div class="bg-white shadow-lg rounded-xl border border-gray-200 overflow-hidden">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. Opnam</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pelaksana</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Gudang</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal Pelaksanaan</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kategori</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Jumlah Barang</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($opnames as $op)
                                <tr class="hover:bg-gray-50 cursor-pointer" onclick="openModal({{ $op->id }})">
                                    <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $op->no_opnam ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900">{{ $op->user?->name ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-600">{{ $op->gudang ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-600">
                                        {{ $op->tanggal_pelaksanaan ? \Carbon\Carbon::parse($op->tanggal_pelaksanaan)->format('d/m/Y') : '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-sm">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                            {{ $op->category?->name ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-center text-gray-600">{{ $op->items->count() }} barang</td>
                                    <td class="px-4 py-3 text-center">
                                        @if($op->status === 'submitted')
                                            <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700">Menunggu</span>
                                        @elseif($op->status === 'approved')
                                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">Disetujui</span>
                                        @elseif($op->status === 'rejected')
                                            <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-700">Ditolak</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <button onclick="event.stopPropagation(); openModal({{ $op->id }})" class="text-blue-600 hover:text-blue-800 text-sm">Lihat Detail</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="bg-white rounded-xl border border-gray-200 p-8 text-center">
                    <p class="text-gray-500">Tidak ada opname yang menunggu persetujuan.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Modal Overlay -->
    @foreach($opnames as $op)
    <div id="modal-{{ $op->id }}" class="fixed inset-0 bg-black/50 z-40 hidden items-center justify-center p-4" onclick="closeModal({{ $op->id }})">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col overflow-hidden animate-modal" onclick="event.stopPropagation()">
            <!-- Modal Header -->
            <div class="bg-gradient-to-r from-blue-600 to-indigo-700 px-6 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-white">Review Stok Opname</h2>
                        <p class="text-xs text-blue-200">No. {{ $op->no_opnam ?? '-' }}</p>
                    </div>
                </div>
                <button onclick="closeModal({{ $op->id }})" class="w-8 h-8 flex items-center justify-center rounded-lg bg-white/10 hover:bg-white/20 text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="overflow-y-auto flex-1 p-6 space-y-5">
                <!-- Header Info Cards -->
                <div class="grid grid-cols-3 gap-3">
                    <div class="bg-blue-50 border border-blue-100 rounded-lg p-3">
                        <p class="text-xs text-blue-500 font-medium mb-0.5">Pelaksana</p>
                        <p class="text-sm font-semibold text-blue-900">{{ $op->title ?? $op->user?->name ?? '-' }}</p>
                    </div>
                    <div class="bg-indigo-50 border border-indigo-100 rounded-lg p-3">
                        <p class="text-xs text-indigo-500 font-medium mb-0.5">Gudang</p>
                        <p class="text-sm font-semibold text-indigo-900">{{ $op->gudang ?? '-' }}</p>
                    </div>
                    <div class="bg-purple-50 border border-purple-100 rounded-lg p-3">
                        <p class="text-xs text-purple-500 font-medium mb-0.5">Tanggal Pelaksanaan</p>
                        <p class="text-sm font-semibold text-purple-900">{{ $op->tanggal_pelaksanaan ? \Carbon\Carbon::parse($op->tanggal_pelaksanaan)->format('d/m/Y') : '-' }}</p>
                    </div>
                    @php
                        $categoryName = $op->category?->name;
                        if (!$categoryName && $op->items) {
                            $categories = $op->items->map(fn($oi) => $oi->item?->category?->name)->filter()->unique();
                            $categoryName = $categories->count() == 1 ? $categories->first() : ($categories->count() > 1 ? 'Campuran' : '-');
                        }
                    @endphp
                    <div class="bg-teal-50 border border-teal-100 rounded-lg p-3">
                        <p class="text-xs text-teal-500 font-medium mb-0.5">Kategori</p>
                        <p class="text-sm font-semibold text-teal-900">{{ $categoryName ?? '-' }}</p>
                    </div>
                    <div class="bg-amber-50 border border-amber-100 rounded-lg p-3">
                        <p class="text-xs text-amber-500 font-medium mb-0.5">Tanggal Input</p>
                        <p class="text-sm font-semibold text-amber-900">{{ $op->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-3">
                        <p class="text-xs text-gray-500 font-medium mb-0.5">Status</p>
                        <p class="text-sm font-semibold text-yellow-600">{{ ucfirst($op->status) }}</p>
                    </div>
                </div>

                @if($op->notes)
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3">
                    <p class="text-xs text-yellow-600 font-medium mb-1">Catatan</p>
                    <p class="text-sm text-yellow-900">{{ $op->notes }}</p>
                </div>
                @endif

                <!-- Table Barang -->
                <div>
                    <h3 class="text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                        </svg>
                        Daftar Barang ({{ $op->items->count() }})
                    </h3>
                    <div class="overflow-x-auto rounded-lg border border-gray-200">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-gray-50">
                                    <th class="px-3 py-2.5 text-left text-xs font-semibold text-gray-500 uppercase">No</th>
                                    <th class="px-3 py-2.5 text-left text-xs font-semibold text-gray-500 uppercase">Barcode</th>
                                    <th class="px-3 py-2.5 text-left text-xs font-semibold text-gray-500 uppercase">Nama Barang</th>
                                    <th class="px-3 py-2.5 text-center text-xs font-semibold text-gray-500 uppercase">Stok Sistem</th>
                                    <th class="px-3 py-2.5 text-center text-xs font-semibold text-gray-500 uppercase">Stok Fisik</th>
                                    <th class="px-3 py-2.5 text-center text-xs font-semibold text-gray-500 uppercase">Selisih</th>
                                    <th class="px-3 py-2.5 text-left text-xs font-semibold text-gray-500 uppercase">Catatan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($op->items as $index => $item)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-3 py-2.5 text-center text-gray-500">{{ $index + 1 }}</td>
                                        <td class="px-3 py-2.5 font-mono text-xs text-gray-600">{{ $item->item?->barcode ?? '-' }}</td>
                                        <td class="px-3 py-2.5 font-medium text-gray-900">{{ $item->item?->nama_barang ?? '-' }}</td>
                                        <td class="px-3 py-2.5 text-center text-gray-600">{{ number_format($item->system_qty ?? 0, 0, ',', '.') }}</td>
                                        <td class="px-3 py-2.5 text-center font-bold text-gray-900">{{ number_format($item->physical_qty ?? 0, 0, ',', '.') }}</td>
                                        <td class="px-3 py-2.5 text-center">
                                            @if($item->difference > 0)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-green-100 text-green-700">+{{ number_format($item->difference, 0, ',', '.') }}</span>
                                            @elseif($item->difference < 0)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-700">{{ number_format($item->difference, 0, ',', '.') }}</span>
                                            @else
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-gray-100 text-gray-500">0</span>
                                            @endif
                                        </td>
                                        <td class="px-3 py-2.5 text-gray-500 text-xs">{{ $item->notes ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="border-t border-gray-200 px-6 py-4 bg-gray-50 flex items-center justify-between">
                <button onclick="closeModal({{ $op->id }})" class="px-5 py-2.5 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 font-medium text-sm transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Kembali
                </button>
                @if($op->status === 'submitted')
                <form method="POST" action="{{ route('stock-opname.kepala.approve', $op) }}" onsubmit="return confirm('Yakin setujui opname ini? Stok akan diperbarui.')">
                    @csrf
                    <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-lg hover:from-green-600 hover:to-emerald-700 font-medium text-sm transition-all shadow-lg shadow-green-200 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Setujui
                    </button>
                </form>
                @else
                <span class="px-4 py-2 bg-green-100 text-green-700 rounded-lg text-sm font-semibold flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Sudah Disetujui
                </span>
                @endif
            </div>
        </div>
    </div>
    @endforeach

    <style>
        .animate-modal {
            animation: modalIn 0.25s ease-out;
        }
        @keyframes modalIn {
            from { opacity: 0; transform: scale(0.95) translateY(10px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }
    </style>

    <script>
        function openModal(id) {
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
        function closeModal(id) {
            const modal = document.getElementById('modal-' + id);
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        }
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('[id^="modal-"]').forEach(function(modal) {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                });
            }
        });
    </script>
</x-app-layout>
