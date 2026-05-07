<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-lg rounded-xl border border-gray-200 overflow-hidden">
                <div class="bg-gradient-to-r from-teal-500 to-teal-600 px-6 py-4">
                    <h3 class="text-lg font-semibold text-black flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                        </svg>
                        Detail Stok Opname
                    </h3>
                </div>

                <div class="p-6 space-y-6">
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Barang</label>
                            <p class="text-lg font-semibold text-gray-900">{{ $opname->item->nama_barang }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Tanggal Input</label>
                            <p class="text-lg text-gray-900">{{ $opname->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-6">
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <label class="block text-sm font-medium text-blue-700 mb-1">Stok Sistem</label>
                            <p class="text-2xl font-bold text-blue-900">{{ $opname->system_qty }}</p>
                        </div>
                        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                            <label class="block text-sm font-medium text-green-700 mb-1">Stok Fisik</label>
                            <p class="text-2xl font-bold text-green-900">{{ $opname->physical_qty }}</p>
                        </div>
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Selisih</label>
                            <p class="text-2xl font-bold {{ $opname->difference() > 0 ? 'text-green-600' : ($opname->difference() < 0 ? 'text-red-600' : 'text-gray-600') }}">
                                {{ $opname->difference() > 0 ? '+' : '' }}{{ $opname->difference() }}
                            </p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Status</label>
                        @if($opname->status === 'draft')
                            <span class="px-3 py-1 text-sm rounded-full bg-gray-100 text-gray-700">Draft</span>
                        @elseif($opname->status === 'submitted')
                            <span class="px-3 py-1 text-sm rounded-full bg-yellow-100 text-yellow-700">Menunggu Persetujuan</span>
                        @elseif($opname->status === 'approved')
                            <span class="px-3 py-1 text-sm rounded-full bg-green-100 text-green-700">Disetujui</span>
                        @elseif($opname->status === 'rejected')
                            <span class="px-3 py-1 text-sm rounded-full bg-red-100 text-red-700">Ditolak</span>
                        @endif
                    </div>

                    @if($opname->notes)
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Catatan</label>
                            <p class="text-gray-900 bg-gray-50 p-3 rounded-lg">{{ $opname->notes }}</p>
                        </div>
                    @endif

                    @if($opname->approved_by)
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Disetujui/Ditolak Oleh</label>
                            <p class="text-gray-900">{{ $opname->approver->name }}</p>
                        </div>
                    @endif

                    @if($opname->posted_at)
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Tanggal Posting</label>
                            <p class="text-gray-900">{{ $opname->posted_at->format('d/m/Y H:i') }}</p>
                        </div>
                    @endif

                    <div class="flex items-center gap-4 pt-4 border-t">
                        <a href="{{ route('stok-opname.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors font-medium">
                            Kembali
                        </a>
                        @if($opname->status === 'draft' && $opname->user_id === auth()->id())
                            <a href="{{ route('stok-opname.edit', $opname) }}" class="px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition-colors font-medium">
                                Edit Draft
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
