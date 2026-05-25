<x-app-layout>
<div class="fixed inset-0 bg-black/50 z-40 flex items-center justify-center p-4" id="modalBackdrop">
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
                    <p class="text-xs text-blue-200">No. {{ $stockOpname->no_opnam ?? '-' }}</p>
                </div>
            </div>
            <a href="{{ route('stock-opname.kepala.index') }}" class="w-8 h-8 flex items-center justify-center rounded-lg bg-white/10 hover:bg-white/20 text-white transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </a>
        </div>

        <!-- Modal Body -->
        <div class="overflow-y-auto flex-1 p-6 space-y-5">
            <!-- Header Info Cards -->
            <div class="grid grid-cols-3 gap-3">
                <div class="bg-blue-50 border border-blue-100 rounded-lg p-3">
                    <p class="text-xs text-blue-500 font-medium mb-0.5">Pelaksana</p>
                    <p class="text-sm font-semibold text-blue-900">{{ $stockOpname->title ?? $stockOpname->user?->name ?? '-' }}</p>
                </div>
                <div class="bg-indigo-50 border border-indigo-100 rounded-lg p-3">
                    <p class="text-xs text-indigo-500 font-medium mb-0.5">Gudang</p>
                    <p class="text-sm font-semibold text-indigo-900">{{ $stockOpname->gudang ?? '-' }}</p>
                </div>
                <div class="bg-purple-50 border border-purple-100 rounded-lg p-3">
                    <p class="text-xs text-purple-500 font-medium mb-0.5">Tanggal Pelaksanaan</p>
                    <p class="text-sm font-semibold text-purple-900">{{ $stockOpname->tanggal_pelaksanaan ? \Carbon\Carbon::parse($stockOpname->tanggal_pelaksanaan)->format('d/m/Y') : '-' }}</p>
                </div>
                <div class="bg-teal-50 border border-teal-100 rounded-lg p-3">
                    <p class="text-xs text-teal-500 font-medium mb-0.5">Kategori</p>
                    <p class="text-sm font-semibold text-teal-900">{{ $stockOpname->category?->name ?? '-' }}</p>
                </div>
                <div class="bg-amber-50 border border-amber-100 rounded-lg p-3">
                    <p class="text-xs text-amber-500 font-medium mb-0.5">Tanggal Input</p>
                    <p class="text-sm font-semibold text-amber-900">{{ $stockOpname->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-3">
                    <p class="text-xs text-gray-500 font-medium mb-0.5">Status</p>
                    <p class="text-sm font-semibold {{ $stockOpname->status === 'approved' ? 'text-green-600' : 'text-yellow-600' }}">{{ ucfirst($stockOpname->status) }}</p>
                </div>
            </div>

            @if($stockOpname->notes)
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3">
                <p class="text-xs text-yellow-600 font-medium mb-1">Catatan</p>
                <p class="text-sm text-yellow-900">{{ $stockOpname->notes }}</p>
            </div>
            @endif

            <!-- Table Barang -->
            <div>
                <h3 class="text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                    </svg>
                    Daftar Barang ({{ $stockOpname->items->count() }})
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
                            @foreach($stockOpname->items as $index => $item)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-3 py-2.5 text-center text-gray-500">{{ $index + 1 }}</td>
                                    <td class="px-3 py-2.5 font-mono text-xs text-gray-600">{{ $item->item?->barcode ?? '-' }}</td>
                                    <td class="px-3 py-2.5 font-medium text-gray-900">{{ $item->item?->nama_barang ?? '-' }}</td>
                                    <td class="px-3 py-2.5 text-center text-gray-600">{{ number_format($item->display_system_qty ?? 0, 0) }}</td>
                                    <td class="px-3 py-2.5 text-center font-bold text-gray-900">{{ number_format($item->physical_qty ?? 0, 0) }}</td>
                                    <td class="px-3 py-2.5 text-center">
                                        @if($item->calculated_difference > 0)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-green-100 text-green-700">+{{ number_format($item->calculated_difference, 0) }}</span>
                                        @elseif($item->calculated_difference < 0)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-700">{{ number_format($item->calculated_difference, 0) }}</span>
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
            <a href="{{ route('stock-opname.kepala.index') }}" class="px-5 py-2.5 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 font-medium text-sm transition-colors flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Kembali
            </a>
            @if($stockOpname->status !== 'approved')
            <form method="POST" action="{{ route('stock-opname.kepala.approve', $stockOpname) }}" onsubmit="return confirm('Yakin setujui opname ini? Stok akan diperbarui.')">
                @csrf
                <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-lg hover:from-green-600 hover:to-emerald-700 font-medium text-sm transition-all shadow-lg shadow-green-200 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Setujui
                </button>
            </form>
            @endif
        </div>
    </div>
</div>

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
    document.getElementById('modalBackdrop').addEventListener('click', function(e) {
        if (e.target === this) {
            window.location.href = '{{ route("stock-opname.kepala.index") }}';
        }
    });
</script>
</x-app-layout>
