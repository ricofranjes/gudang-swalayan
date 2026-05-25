<x-app-layout>
    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <!-- Page Header -->
            <div class="bg-white shadow-lg rounded-xl border border-gray-200 overflow-hidden mb-6">
                <div class="bg-gradient-to-r from-indigo-500 to-indigo-600 px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-white flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                                </svg>
                                Detail Batch & Expiry
                            </h3>
                            <p class="text-indigo-100 text-sm mt-1">Informasi stok per tanggal expiry</p>
                        </div>
                        <a href="{{ route('items.index') }}" class="inline-flex items-center px-4 py-2 bg-white/20 text-white rounded-lg hover:bg-white/30 transition-colors duration-200 text-sm">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            Kembali
                        </a>
                    </div>
                </div>

                <!-- Item Info -->
                <div class="p-6 bg-gradient-to-r from-blue-50 to-indigo-50 border-b border-gray-200">
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div>
                            <span class="text-xs text-gray-500 uppercase tracking-wider">Nama Barang</span>
                            <p class="text-lg font-bold text-gray-900">{{ $item->nama_barang }}</p>
                        </div>
                        <div>
                            <span class="text-xs text-gray-500 uppercase tracking-wider">Barcode</span>
                            <p class="font-mono text-sm font-semibold text-gray-800 bg-white px-3 py-1 rounded border border-gray-200 inline-block">{{ $item->barcode ?? '-' }}</p>
                        </div>
                        <div>
                            <span class="text-xs text-gray-500 uppercase tracking-wider">Kategori</span>
                            <p class="text-sm font-medium text-gray-800">{{ $item->category?->name ?? '-' }}</p>
                        </div>
                        <div>
                            <span class="text-xs text-gray-500 uppercase tracking-wider">Total Stok</span>
                            <div class="flex items-baseline">
                                <span class="text-2xl font-bold text-indigo-600">{{ number_format($totalStock, 0, ',', '.') }}</span>
                                <span class="ml-1 text-sm text-gray-600">{{ $item->satuan }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                @if($expiredBatches->count() > 0)
                <div class="bg-red-50 border border-red-200 rounded-xl p-4">
                    <div class="flex items-center">
                        <div class="bg-red-100 rounded-lg p-3 mr-4">
                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-red-600 font-medium">Sudah Expired</p>
                            <p class="text-2xl font-bold text-red-700">{{ number_format($expiredBatches->sum('quantity_remaining'), 0, ',', '.') }} {{ $item->satuan }}</p>
                            <p class="text-xs text-red-500">{{ $expiredBatches->count() }} batch</p>
                        </div>
                    </div>
                </div>
                @endif

                @if($nearExpiryBatches->count() > 0)
                <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4">
                    <div class="flex items-center">
                        <div class="bg-yellow-100 rounded-lg p-3 mr-4">
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-yellow-600 font-medium">Akan Expired (&lt;90 hari)</p>
                            <p class="text-2xl font-bold text-yellow-700">{{ number_format($nearExpiryBatches->sum('quantity_remaining'), 0, ',', '.') }} {{ $item->satuan }}</p>
                            <p class="text-xs text-yellow-500">{{ $nearExpiryBatches->count() }} batch</p>
                        </div>
                    </div>
                </div>
                @endif

                <div class="bg-green-50 border border-green-200 rounded-xl p-4">
                    <div class="flex items-center">
                        <div class="bg-green-100 rounded-lg p-3 mr-4">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-green-600 font-medium">Stok Baik</p>
                            <p class="text-2xl font-bold text-green-700">{{ number_format($goodBatches->sum('quantity_remaining'), 0, ',', '.') }} {{ $item->satuan }}</p>
                            <p class="text-xs text-green-500">{{ $goodBatches->count() }} batch</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Batch Table -->
            <div class="bg-white shadow-lg rounded-xl border border-gray-200 overflow-hidden">
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4">
                    <h3 class="text-lg font-semibold text-white flex items-center justify-between">
                        <span class="flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                            Daftar Batch
                        </span>
                        <span class="bg-white/20 px-2 py-1 rounded text-sm">
                            {{ $batches->count() }} batch aktif
                        </span>
                    </h3>
                </div>

                <div class="p-6">
                    @if($batches->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Batch #</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Supplier</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Expiry</th>
                                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Qty Masuk</th>
                                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Sisa Stok</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Input</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($batches as $batch)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">
                                                #{{ $batch->id }}
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600">
                                                <div class="font-bold">{{ $batch->supplier->nama_supplier ?? '-' }}</div>
                                                <div class="text-[10px] text-gray-400 font-mono uppercase">{{ $batch->supplier->kode_supplier ?? '' }}</div>
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap text-sm">
                                                @if($batch->expiry_date)
                                                    <span class="font-medium {{ $batch->isExpired() ? 'text-red-600' : ($batch->isNearExpiry() ? 'text-yellow-600' : 'text-gray-900') }}">
                                                        {{ $batch->expiry_date->format('d/m/Y') }}
                                                    </span>
                                                    @if($batch->isExpired())
                                                        <span class="ml-1 text-xs text-red-500">({{ $batch->expiry_date->diffInDays(now()) }} hari lalu)</span>
                                                    @elseif($batch->isNearExpiry())
                                                        <span class="ml-1 text-xs text-yellow-500">({{ $batch->expiry_date->diffInDays(now()) }} hari lagi)</span>
                                                    @else
                                                        <span class="ml-1 text-xs text-gray-400">({{ $batch->expiry_date->diffInDays(now()) }} hari lagi)</span>
                                                    @endif
                                                @else
                                                    <span class="text-gray-400">Tidak ada expiry</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap text-center text-sm text-gray-600">
                                                {{ number_format($batch->quantity, 0, ',', '.') }} {{ $item->satuan }}
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap text-center">
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold {{ $batch->isExpired() ? 'bg-red-100 text-red-800' : ($batch->isNearExpiry() ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') }}">
                                                    {{ number_format($batch->quantity_remaining, 0, ',', '.') }} {{ $item->satuan }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap">
                                                @if($batch->isExpired())
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                                        </svg>
                                                        Expired
                                                    </span>
                                                @elseif($batch->isNearExpiry())
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                                        </svg>
                                                        Hampir Expired
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                                        </svg>
                                                        Baik
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                                                {{ $batch->created_at->format('d/m/Y H:i') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada batch stok</h3>
                            <p class="mt-1 text-sm text-gray-500">Stok belum pernah ditambahkan untuk barang ini.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
