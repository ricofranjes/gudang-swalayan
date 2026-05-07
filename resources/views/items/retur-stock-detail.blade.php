<x-app-layout>
    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-lg rounded-xl border border-gray-200 overflow-hidden">
                <!-- Form Header -->
                <div class="bg-gradient-to-r from-red-500 to-red-600 px-6 py-4">
                    
                    <p class="text-red-100 text-sm mt-1">Masukkan jumlah stok yang akan diretur</p>
                </div>

                <div class="p-6">
                    <!-- Item Info -->
                    <div class="bg-gradient-to-r from-red-50 to-orange-50 border border-red-200 rounded-xl p-6 mb-6">
                        <div class="flex items-start justify-between mb-4">
                            <div>
                                <h4 class="text-lg font-semibold text-red-900 mb-1">Informasi Barang</h4>
                                <p class="text-sm text-red-600">Detail barang yang akan diretur</p>
                            </div>
                            <div class="bg-white rounded-lg p-3 shadow-sm">
                                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5H9m2 0V9a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2z"></path>
                                </svg>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <!-- Left Column -->
                            <div class="space-y-4">
                                <div class="flex items-center">
                                    <div class="w-2 h-2 bg-red-500 rounded-full mr-3"></div>
                                    <div>
                                        <span class="text-xs text-gray-500 uppercase tracking-wider">Nama Barang</span>
                                        <h3 class="text-lg font-bold text-gray-900">{{ $item->nama_barang }}</h3>
                                    </div>
                                </div>
                                
                                <div class="flex items-center">
                                    <div class="w-2 h-2 bg-green-500 rounded-full mr-3"></div>
                                    <div>
                                        <span class="text-xs text-gray-500 uppercase tracking-wider">Kode Barang</span>
                                        <p class="font-mono text-sm font-semibold text-gray-800 bg-white px-3 py-1 rounded border border-gray-200">{{ $item->kode_barang }}</p>
                                    </div>
                                </div>
                                
                                <div class="flex items-center">
                                    <div class="w-2 h-2 bg-blue-500 rounded-full mr-3"></div>
                                    <div>
                                        <span class="text-xs text-gray-500 uppercase tracking-wider">Barcode</span>
                                        <p class="font-mono text-sm font-semibold text-gray-800 bg-white px-3 py-1 rounded border border-gray-200">
                                            {{ $item->barcode ?? 'Tidak ada barcode' }}
                                        </p>
                                    </div>
                                </div>
                                
                                <div class="flex items-center">
                                    <div class="w-2 h-2 bg-indigo-500 rounded-full mr-3"></div>
                                    <div>
                                        <span class="text-xs text-gray-500 uppercase tracking-wider">Satuan</span>
                                        <p class="text-sm font-medium text-gray-800 bg-white px-3 py-1 rounded border border-gray-200">{{ $item->satuan }}</p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Right Column -->
                            <div class="space-y-4">
                                <div class="flex items-center">
                                    <div class="w-2 h-2 bg-purple-500 rounded-full mr-3"></div>
                                    <div>
                                        <span class="text-xs text-gray-500 uppercase tracking-wider">Kategori</span>
                                        <p class="text-sm font-medium text-gray-800">{{ $item->category?->name ?? 'Tidak ada kategori' }}</p>
                                    </div>
                                </div>
                                
                                <div class="flex items-center">
                                    <div class="w-2 h-2 bg-yellow-500 rounded-full mr-3"></div>
                                    <div>
                                        <span class="text-xs text-gray-500 uppercase tracking-wider">Supplier</span>
                                        <p class="text-sm font-medium text-gray-800 bg-white px-3 py-1 rounded border border-gray-200">{{ $item->supplier ?? 'Tidak ada supplier' }}</p>
                                    </div>
                                </div>
                                
                                <div class="flex items-center">
                                    <div class="w-2 h-2 bg-orange-500 rounded-full mr-3"></div>
                                    <div>
                                        <span class="text-xs text-gray-500 uppercase tracking-wider">Stok Saat Ini</span>
                                        <div class="flex items-baseline">
                                            <span class="text-2xl font-bold text-red-600">{{ $item->getCurrentStock() }}</span>
                                            <span class="ml-1 text-sm text-gray-600">{{ $item->satuan }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Form -->
                    <form action="{{ route('stock.retur.add-to-cart') }}" method="POST" class="space-y-6">
                        @csrf
                        <input type="hidden" name="item_id" value="{{ $item->id }}">

                        <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
                            <label for="jumlah" class="block text-sm font-semibold text-gray-700 mb-3">
                                Jumlah Stok Retur <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="number" id="jumlah" name="jumlah" 
                                    value="{{ old('jumlah', 1) }}" 
                                    class="w-full px-4 py-3 text-lg border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors duration-200"
                                    placeholder="0" min="1" max="{{ $item->getCurrentStock() }}" required>
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                    <span class="text-gray-500 text-sm font-medium">{{ $item->satuan }}</span>
                                </div>
                            </div>
                            @error('jumlah')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Warning -->
                        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 mb-6">
                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-yellow-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 2.502-3.208V8.917c0-1.54-1.963-2.502-3.208-2.502H5.084c-1.54 0-2.502 1.667-2.502 3.208v7.875c0 1.54.963 2.502 2.502 3.208h13.856c1.54 0 2.502-.963 2.502-2.502V8.917c0-1.54-.963-2.502-2.502-3.208z"></path>
                                </svg>
                                <div>
                                    <h4 class="text-sm font-semibold text-yellow-800">Perhatian!</h4>
                                    <p class="text-sm text-yellow-700">Stok akan dikurangi sebanyak jumlah yang dimasukkan. Pastikan jumlah retur tidak melebihi stok yang tersedia ({{ $item->getCurrentStock() }} {{ $item->satuan }}).</p>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="flex justify-end items-center pt-6 border-t border-gray-200">
                            <div class="flex space-x-8">
                                <a href="{{ route('dashboard') }}" 
                                    class="inline-flex items-center px-6 py-3 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors duration-200 font-bold shadow-md"
                                    style="background-color: #ef4444 !important; color: #ffffff !important;">
                                    <svg class="w-3 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                    Batal
                                </a>
                                
                                <button type="submit" 
                                    class="inline-flex items-center px-6 py-3 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors duration-200 font-bold shadow-lg"
                                    style="background-color: #ef4444 !important; color: #ffffff !important;">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 13l-5 5m0 0l-5-5m5 5H9m2 0V9a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2z"></path>
                                    </svg>
                                    Masuk Keranjang Retur
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
