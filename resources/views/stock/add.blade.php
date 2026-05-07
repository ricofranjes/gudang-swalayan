<x-app-layout>
    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <!-- Alert Messages -->
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg text-sm flex items-center shadow-sm mb-6">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('warning'))
                <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded-lg text-sm flex items-center shadow-sm mb-6">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                    </svg>
                    {{ session('warning') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Input Form -->
                <div class="lg:col-span-1">
                    <div class="bg-white shadow-lg rounded-xl border border-gray-200 overflow-hidden">
                        <div class="bg-gradient-to-r from-green-500 to-green-600 px-6 py-4">
                            <h3 class="text-lg font-semibold text-white flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                </svg>
                                Laporan Stok
                            </h3>
                            <p class="text-green-100 text-sm mt-1">Input barang masuk ke sistem</p>
                        </div>

                        <div class="p-6">
                            <form action="{{ route('stock.process') }}" method="POST" class="space-y-4">
                                @csrf

                                <div>
                                    <label for="barcode" class="block text-sm font-medium text-gray-700 mb-2">
                                        Barcode / Kode Barang <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" id="barcode" name="barcode" 
                                        value="{{ old('barcode', $barcode) }}" 
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors duration-200 font-mono"
                                        placeholder="Masukkan barcode atau kode" required autofocus>
                                </div>

                                @if ($item)
                                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                        <h4 class="font-medium text-blue-900 mb-2">Detail Barang:</h4>
                                        <div class="space-y-1 text-sm">
                                            <p><span class="font-medium">Nama:</span> {{ $item->nama_barang }}</p>
                                            <p><span class="font-medium">Kode:</span> {{ $item->kode_barang }}</p>
                                            <p><span class="font-medium">Kategori:</span> {{ $item->category?->name ?? '-' }}</p>
                                            <p><span class="font-medium">Stok Saat Ini:</span> {{ $item->stok }} {{ $item->satuan }}</p>
                                        </div>
                                    </div>
                                @endif

                                <div>
                                    <label for="jumlah" class="block text-sm font-medium text-gray-700 mb-2">
                                        Jumlah <span class="text-red-500">*</span>
                                    </label>
                                    <input type="number" id="jumlah" name="jumlah" 
                                        value="{{ old('jumlah', 1) }}" 
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors duration-200"
                                        placeholder="0" min="1" required>
                                </div>

                                <div>
                                    <label for="expiry_date" class="block text-sm font-medium text-gray-700 mb-2">
                                        Tanggal Expiry
                                    </label>
                                    <input type="date" id="expiry_date" name="expiry_date" 
                                        value="{{ old('expiry_date') }}" 
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors duration-200">
                                    <p class="mt-1 text-xs text-gray-500">Kosongkan jika tidak ada tanggal kadaluarsa</p>
                                </div>

                                <button type="submit" 
                                    class="w-full px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors duration-200 shadow-sm flex items-center justify-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                    </svg>
                                    Tambah ke Daftar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Cart Table -->
                <div class="lg:col-span-2">
                    <div class="bg-white shadow-lg rounded-xl border border-gray-200 overflow-hidden">
                        <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4">
                            <h3 class="text-lg font-semibold text-white flex items-center justify-between">
                                <span class="flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                    </svg>
                                    Daftar Stok Masuk
                                </span>
                                <span class="bg-white/20 px-2 py-1 rounded text-sm">
                                    {{ count($cart) }} barang
                                </span>
                            </h3>
                        </div>

                        <div class="p-6">
                            @if (!empty($cart))
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead class="bg-gray-50">
                                            <tr>
                                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Barcode</th>
                                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode</th>
                                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Barang</th>
                                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Qty</th>
                                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Expiry</th>
                                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            @foreach ($cart as $key => $row)
                                                <tr class="hover:bg-gray-50">
                                                    <td class="px-4 py-3 whitespace-nowrap text-sm">
                                                        <span class="font-mono bg-gray-100 px-2 py-1 rounded text-xs">
                                                            {{ $row['barcode'] ?? '-' }}
                                                        </span>
                                                    </td>
                                                    <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">
                                                        {{ $row['kode_barang'] }}
                                                    </td>
                                                    <td class="px-4 py-3 text-sm text-gray-900">
                                                        {{ $row['nama_barang'] }}
                                                    </td>
                                                    <td class="px-4 py-3 whitespace-nowrap text-center">
                                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                            {{ $row['qty'] }}
                                                        </span>
                                                    </td>
                                                    <td class="px-4 py-3 whitespace-nowrap text-center text-sm">
                                                        @isset($row['expiry_date'])
                                                            <span class="text-xs font-medium {{ \Carbon\Carbon::parse($row['expiry_date'])->isPast() ? 'text-red-600' : 'text-gray-700' }}">
                                                                {{ $row['expiry_date'] }}
                                                            </span>
                                                        @else
                                                            <span class="text-xs text-gray-400">-</span>
                                                        @endisset
                                                    </td>
                                                    <td class="px-4 py-3 whitespace-nowrap text-center">
                                                        <form action="{{ route('stock.remove-item') }}" method="POST" class="inline">
                                                            @csrf
                                                            <input type="hidden" name="item_key" value="{{ $key }}">
                                                            <button type="submit" class="text-red-600 hover:text-red-900" title="Hapus">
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

                                <!-- Action Buttons -->
                                <div class="flex justify-between items-center pt-4 border-t border-gray-200 mt-6">
                                    <div class="text-sm text-gray-500">
                                        Total: <span class="font-semibold text-gray-900">{{ array_sum(array_column($cart, 'qty')) }} barang</span>
                                    </div>
                                    <div class="flex space-x-3">
                                        <form action="{{ route('stock.clear') }}" method="POST">
                                            @csrf
                                            <button type="submit" 
                                                class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200 flex items-center">
                                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                                Kosongkan
                                            </button>
                                        </form>

                                        <form action="{{ route('stock.commit') }}" method="POST">
                                            @csrf
                                            <button type="submit" 
                                                class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors duration-200 shadow-sm flex items-center">
                                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                                Simpan Stok
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @else
                                <div class="text-center py-12">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                    </svg>
                                    <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada barang di daftar</h3>
                                    <p class="mt-1 text-sm text-gray-500">Scan atau masukkan barcode untuk menambah barang.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
