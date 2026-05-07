<x-app-layout>
    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-lg rounded-xl border border-gray-200 overflow-hidden">
                <!-- Form Header -->
                <div class="bg-gradient-to-r from-green-500 to-green-600 px-6 py-4">
                    
                    <p class="text-green-100 text-sm mt-1">Masukkan jumlah stok yang akan ditambahkan</p>
                </div>

                <div class="p-6">
                    <!-- Item Info -->
                    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-xl p-6 mb-6">
                        <div class="flex items-start justify-between mb-4">
                            <div>
                                <h4 class="text-lg font-semibold text-blue-900 mb-1">Informasi Barang</h4>
                                <p class="text-sm text-blue-600">Detail barang yang akan ditambah stok</p>
                            </div>
                            <div class="bg-white rounded-lg p-3 shadow-sm">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <!-- Left Column -->
                            <div class="space-y-4">
                                <div class="flex items-center">
                                    <div class="w-2 h-2 bg-blue-500 rounded-full mr-3"></div>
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
                                    <div class="w-2 h-2 bg-indigo-500 rounded-full mr-3"></div>
                                    <div>
                                        <span class="text-xs text-gray-500 uppercase tracking-wider">Barcode</span>
                                        <p class="font-mono text-sm font-semibold text-gray-800 bg-white px-3 py-1 rounded border border-gray-200">
                                            {{ $item->barcode ?? 'Tidak ada barcode' }}
                                        </p>
                                    </div>
                                </div>
                                
                                <div class="flex items-center">
                                    <div class="w-2 h-2 bg-cyan-500 rounded-full mr-3"></div>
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
                                            <span class="text-2xl font-bold text-green-600">{{ $item->getCurrentStock() }}</span>
                                            <span class="ml-1 text-sm text-gray-600">{{ $item->satuan }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Form -->
                    <form action="{{ route('stock.add-to-cart') }}" method="POST" class="space-y-6">
                        @csrf
                        <input type="hidden" name="item_id" value="{{ $item->id }}">

                        <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm space-y-6">
                            <div>
                                <label for="jumlah" class="block text-sm font-semibold text-gray-700 mb-3">
                                    Jumlah Stok Masuk <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <input type="number" id="jumlah" name="jumlah" 
                                        value="{{ old('jumlah', 1) }}" 
                                        class="w-full px-4 py-3 text-lg border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors duration-200"
                                        placeholder="0" min="1" required>
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                        <span class="text-gray-500 text-sm font-medium">{{ $item->satuan }}</span>
                                    </div>
                                </div>
                                @error('jumlah')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="expiry_date" class="block text-sm font-semibold text-gray-700 mb-3">
                                    Tanggal Expiry
                                </label>
                                <input type="date" id="expiry_date" name="expiry_date" 
                                    value="{{ old('expiry_date') }}" 
                                    class="w-full px-4 py-3 text-lg border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors duration-200"
                                    placeholder="Pilih tanggal expiry">
                                <p class="mt-1 text-xs text-gray-500">Kosongkan jika barang tidak memiliki tanggal kadaluarsa</p>
                                @error('expiry_date')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="flex justify-end items-center pt-6 border-t border-gray-200">
                            <div class="flex space-x-6" style="gap: 1.5rem !important;">
                                <a href="{{ route('dashboard') }}" 
                                    class="inline-flex items-center px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors duration-200 font-bold shadow-lg">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                    Batal
                                </a>
                                <button type="submit" 
                                    class="inline-flex items-center px-6 py-3 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors duration-200 font-bold shadow-lg"
                                    style="background-color: #ef4444 !important; color: #ffffff !important;">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                    </svg>
                                    Tambah ke Keranjang
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
