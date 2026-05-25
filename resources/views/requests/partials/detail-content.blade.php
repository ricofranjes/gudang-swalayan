<!-- Modal Header -->
<div class="bg-gradient-to-r from-teal-500 to-teal-600 px-6 py-4 flex items-center justify-between">
    <div class="flex items-center gap-3">
        <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
        </div>
        <div>
            <h2 class="text-lg font-bold text-white">Detail Permintaan Barang</h2>
            <p class="text-xs text-teal-200">No. {{ $stockRequest->no_permintaan }}</p>
        </div>
    </div>
    <button onclick="hideDetailModal()" class="w-8 h-8 flex items-center justify-center rounded-lg bg-white/10 hover:bg-white/20 text-white transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
    </button>
</div>

<!-- Modal Body -->
<div class="overflow-y-auto flex-1 p-6 space-y-5">
    <!-- Header Info Cards -->
    <div class="grid grid-cols-3 gap-3">
        <div class="bg-teal-50 border border-teal-100 rounded-lg p-3">
            <p class="text-xs text-teal-500 font-medium mb-0.5">Pemohon</p>
            <p class="text-sm font-semibold text-teal-900">{{ $stockRequest->user->name }}</p>
        </div>
        <div class="bg-purple-50 border border-purple-100 rounded-lg p-3">
            <p class="text-xs text-purple-500 font-medium mb-0.5">Divisi</p>
            <p class="text-sm font-semibold text-purple-900">{{ $stockRequest->divisi ?? '-' }}</p>
        </div>
        <div class="bg-blue-50 border border-blue-100 rounded-lg p-3">
            <p class="text-xs text-blue-500 font-medium mb-0.5">Kategori</p>
            <p class="text-sm font-semibold text-blue-900">
                {{ $stockRequest->items->first()->item->category->name ?? 'Campuran' }}
            </p>
        </div>
        <div class="bg-amber-50 border border-amber-100 rounded-lg p-3">
            <p class="text-xs text-amber-500 font-medium mb-0.5">Tanggal Permintaan</p>
            <p class="text-sm font-semibold text-amber-900">{{ $stockRequest->created_at->format('d/m/Y H:i') }}</p>
        </div>
        <div class="bg-gray-50 border border-gray-200 rounded-lg p-3">
            <p class="text-xs text-gray-500 font-medium mb-0.5">Status</p>
            <p class="text-sm font-semibold  {{ $stockRequest->status === 'approved' ? 'text-green-600' : ($stockRequest->status === 'pending' ? 'text-yellow-600' : ($stockRequest->status === 'rejected' ? 'text-red-600' : 'text-gray-600')) }}">
                {{ ucfirst($stockRequest->status) }}
            </p>
        </div>
        @if($stockRequest->approvedBy)
        <div class="bg-green-50 border border-green-100 rounded-lg p-3">
            <p class="text-xs text-green-500 font-medium mb-0.5">Disetujui Oleh</p>
            <p class="text-sm font-semibold text-green-900">{{ $stockRequest->approvedBy->name }}</p>
        </div>
        @endif
    </div>

    @if($stockRequest->rejection_reason)
    <div class="bg-red-50 border border-red-100 rounded-lg p-3 text-red-800">
        <p class="text-xs font-bold uppercase mb-1">Alasan Penolakan:</p>
        <p class="text-sm">{{ $stockRequest->rejection_reason }}</p>
    </div>
    @endif

    @if($stockRequest->notes)
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3">
        <p class="text-xs text-yellow-600 font-medium mb-1">Catatan Keperluan</p>
        <p class="text-sm text-yellow-900">{{ $stockRequest->notes }}</p>
    </div>
    @endif

    <!-- Table Barang -->
    <div>
        <h3 class="text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
            </svg>
            Daftar Barang ({{ $stockRequest->items->count() }})
        </h3>
        <div class="overflow-x-auto rounded-lg border border-gray-200">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 text-gray-500">
                        <th class="px-3 py-2.5 text-center text-xs font-semibold uppercase">No</th>
                        <th class="px-3 py-2.5 text-left text-xs font-semibold uppercase">Barcode</th>
                        <th class="px-3 py-2.5 text-left text-xs font-semibold uppercase">Nama Barang</th>
                        <th class="px-3 py-2.5 text-center text-xs font-semibold uppercase">Stok Sistem</th>
                        <th class="px-3 py-2.5 text-center text-xs font-semibold uppercase">Jumlah Diminta</th>
                        <th class="px-3 py-2.5 text-center text-xs font-semibold uppercase">Satuan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($stockRequest->items as $index => $reqItem)
                        @php $currentStock = $reqItem->system_stock ?? $reqItem->item->getCurrentStock(); @endphp
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-3 py-2.5 text-center text-gray-500">{{ $index + 1 }}</td>
                            <td class="px-3 py-2.5 font-mono text-xs text-gray-600">{{ $reqItem->item->barcode ?? '-' }}</td>
                            <td class="px-3 py-2.5 font-medium text-gray-900">{{ $reqItem->item->nama_barang }}</td>
                            <td class="px-3 py-2.5 text-center text-gray-600">{{ $currentStock }}</td>
                            <td class="px-3 py-2.5 text-center font-bold text-gray-900">{{ $reqItem->quantity_requested }}</td>
                            <td class="px-3 py-2.5 text-center text-gray-500">{{ $reqItem->item->satuan }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Footer / Actions for Kepala Gudang -->
@if(auth()->user()->role->name === 'kepala_gudang' && $stockRequest->status === 'pending')
<div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex items-center gap-3">
    <form action="{{ route('requests.approve', $stockRequest->id) }}" method="POST" class="m-0" onsubmit="return confirm('Setujui permintaan ini?')">
        @csrf
        <button type="submit" class="px-6 py-2.5 bg-teal-600 text-white rounded-xl font-bold hover:bg-teal-700 shadow-lg shadow-teal-600/20 transition-all flex items-center gap-2 text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
            Setujui Sekarang
        </button>
    </form>
    
    <a href="{{ route('requests.detail', $stockRequest->id) }}" class="px-6 py-2.5 bg-white text-red-600 border border-red-200 rounded-xl font-bold hover:bg-red-50 transition-all flex items-center gap-2 text-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
        Tolak / Review Lanjut
    </a>
</div>
@endif

<!-- Modal Footer -->
<div class="border-t border-gray-200 px-6 py-4 bg-gray-50 flex items-center justify-between">
    <button onclick="hideDetailModal()" class="px-5 py-2.5 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 font-medium text-sm transition-colors flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
        </svg>
        Kembali
    </button>
    @if($stockRequest->status == 'approved')
    <button onclick="window.print()" class="px-5 py-2.5 bg-teal-600 text-white rounded-lg hover:bg-teal-700 font-medium text-sm transition-colors flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
        </svg>
        Cetak
    </button>
    @endif
</div>
