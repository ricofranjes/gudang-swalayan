<x-app-layout>
    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-lg rounded-xl border border-gray-200 overflow-hidden">
                <!-- Form Header -->
                <div class="bg-gradient-to-r from-green-500 to-green-600 px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-white flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                Keranjang Stok Barang
                            </h3>
                            <p class="text-green-100 text-sm mt-1">Scan atau masukkan barcode barang</p>
                        </div>
                        @if(session()->has('stock_cart') && count(session('stock_cart')) > 0)
                            <div class="bg-white/20 px-3 py-1 rounded-full">
                                <span class="text-white text-sm font-medium">
                                    {{ count(session('stock_cart')) }} barang
                                </span>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="p-6">
                    @if(session('error'))
                        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg text-sm flex items-center shadow-sm mb-6">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                            </svg>
                            {{ session('error') }}
                        </div>
                    @endif

                    <!-- Barcode Input Form -->
                    @if(!session()->has('stock_cart') || count(session('stock_cart')) == 0)
                        <form action="{{ route('stock.find-item') }}" method="GET" class="space-y-6">
                            <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
                                <label for="barcode" class="block text-sm font-semibold text-gray-700 mb-3">
                                    Barcode / Kode Barang <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <input type="text" id="barcode" name="barcode" 
                                        value="{{ old('barcode') }}" 
                                        class="w-full px-4 py-3 text-lg border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors duration-200 font-mono"
                                        placeholder="Masukkan barcode atau kode barang" required autofocus>
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                        </svg>
                                    </div>
                                </div>
                                @error('barcode')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex justify-end">
                                <button type="submit" 
                                    class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-green-600 to-green-700 text-black rounded-lg hover:from-green-700 hover:to-green-800 transition-all duration-200 shadow-lg transform hover:scale-105">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                    Cari Barang
                                </button>
                            </div>
                        </form>
                    @else
                        <!-- Cart Table -->
                        <div class="bg-gray-50 border border-gray-200 rounded-xl p-6 mb-6">
                            <h4 class="text-lg font-semibold text-gray-900 mb-4">Keranjang Stok</h4>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Barcode</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Barang</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok Awal</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tambah</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Expiry</th>
                                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach(session('stock_cart') as $index => $item)
                                            <tr class="hover:bg-gray-50">
                                                <td class="px-4 py-3 whitespace-nowrap text-sm">
                                                    <span class="font-mono bg-gray-100 px-2 py-1 rounded text-xs">{{ $item['barcode'] }}</span>
                                                </td>
                                                <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">{{ $item['nama_barang'] }}</td>
                                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600">{{ $item['stok_awal'] }} {{ $item['satuan'] }}</td>
                                                <td class="px-4 py-3 whitespace-nowrap text-sm">
                                                    <input type="number" name="jumlah[{{ $index }}]" 
                                                        value="{{ $item['jumlah'] }}" 
                                                        min="1" 
                                                        class="w-20 px-2 py-1 border border-gray-300 rounded focus:ring-2 focus:ring-green-500 focus:border-green-500 text-sm">
                                                </td>
                                                <td class="px-4 py-3 whitespace-nowrap text-sm">
                                                    <input type="date" name="expiry_date[{{ $index }}]" 
                                                        value="{{ $item['expiry_date'] ?? '' }}" 
                                                        class="px-2 py-1 border border-gray-300 rounded focus:ring-2 focus:ring-green-500 focus:border-green-500 text-sm">
                                                </td>
                                                <td class="px-4 py-3 whitespace-nowrap text-center">
                                                    <form action="{{ route('stock.remove-from-cart') }}" method="POST" class="inline">
                                                        @csrf
                                                        <input type="hidden" name="index" value="{{ $index }}">
                                                        <button type="submit" class="text-red-600 hover:text-red-900">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                            </svg>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Summary -->
                            <div class="bg-white border border-gray-200 rounded-xl p-4">
                                <div class="flex justify-between items-center">
                                    <div>
                                        <span class="text-sm text-gray-500">Total Barang:</span>
                                        <span class="text-lg font-semibold text-gray-900">{{ count(session('stock_cart')) }}</span>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-sm text-gray-500">Total Stok:</span>
                                        <span class="text-lg font-semibold text-green-600">
                                            {{ array_sum(array_column(session('stock_cart'), 'jumlah')) }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex justify-between items-center pt-4 border-t border-gray-200">
                                <form action="{{ route('stock.clear-cart') }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                        Kosongkan Keranjang
                                    </button>
                                </form>
                                <div class="flex space-x-8">
                                    <a href="{{ route('dashboard') }}" 
                                        class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                        Batal
                                    </a>
                                    <form action="{{ route('stock.commit-cart') }}" method="POST">
                                        @csrf
                                        <button type="submit" 
                                            class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200"
                                            style="background-color: #fb923c !important;color: #000000 !important;">
                                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            Save
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Add More Items -->
                        <div class="bg-blue-50 border border-blue-200 rounded-xl p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div>
                                    <h4 class="text-lg font-semibold text-blue-900">Tambah Barang Lagi</h4>
                                    <p class="text-sm text-blue-600">Scan atau masukkan barcode barang lainnya</p>
                                </div>
                                <div class="bg-white rounded-lg p-3 shadow-sm">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                    </svg>
                                </div>
                            </div>
                            <form action="{{ route('stock.find-item') }}" method="GET" class="space-y-4">
                                <div class="relative">
                                    <input type="text" id="barcode" name="barcode" 
                                        value="{{ old('barcode') }}" 
                                        class="w-full px-4 py-3 text-lg border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 font-mono"
                                        placeholder="Masukkan barcode atau kode barang" required autofocus>
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="flex justify-end">
                                    <button type="submit" 
                                        class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200"
                                        style="background-color: #white !important; color: #000000 !important;">
                                        Telusuri
                                    </button>
                                </div>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
