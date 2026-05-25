<x-app-layout>
    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-teal-700 uppercase">Input Detail Barang Masuk</h2>
            </div>

            <form action="{{ route('stock.add-to-cart') }}" method="POST">
                @csrf
                <input type="hidden" name="item_id" value="{{ $item->id }}">

                <!-- Info Header (Classic ERP style) -->
                <div class="bg-gray-100 px-4 py-2 text-sm text-gray-700 border border-gray-300 mb-4">
                    <div class="flex gap-8">
                        <span><strong>Barang</strong> : <span class="text-teal-700 font-bold uppercase">{{ $item->nama_barang }}</span></span>
                        <span><strong>Gudang</strong> : GUDANG UTAMA</span>
                    </div>
                </div>

                <!-- Item Information (Gray Box) -->
                <div class="bg-white border border-gray-300 p-6 mb-6">
                    <div class="grid grid-cols-2 gap-8">
                        <div class="space-y-4">
                            <div class="flex items-center">
                                <label class="w-40 text-sm font-bold text-gray-700">Barcode</label>
                                <input type="text" value="{{ $item->barcode ?? '-' }}" readonly
                                       class="flex-1 bg-gray-50 border border-gray-400 px-3 py-2 text-sm font-mono font-bold text-gray-600">
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div class="flex items-center">
                                <label class="w-40 text-sm font-bold text-gray-700">Stok Saat Ini</label>
                                <div class="flex-1 bg-teal-50 border border-teal-200 px-3 py-2 text-sm font-black text-teal-700">
                                    {{ $item->getCurrentStock() }} {{ $item->satuan }}
                                </div>
                            </div>
                            <div class="flex items-center">
                                <label class="w-40 text-sm font-bold text-gray-700">Kategori</label>
                                <input type="text" value="{{ $item->category?->name ?? '-' }}" readonly
                                       class="flex-1 bg-gray-50 border border-gray-400 px-3 py-2 text-sm font-bold text-gray-600">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Input Detail (Teal Box) -->
                <div class="bg-white border border-gray-300 p-6">
                    <h3 class="text-sm font-bold text-teal-700 uppercase mb-6 pb-2 border-b border-teal-100">Rincian Stok Masuk</h3>
                    
                    <div class="space-y-6 max-w-2xl">
                        <div class="flex items-center">
                            <label for="jumlah" class="w-48 text-sm font-bold text-gray-700"><span class="text-red-500">*</span> Jumlah Masuk</label>
                            <div class="flex-1 flex gap-2 items-center">
                                <input type="number" id="jumlah" name="jumlah" value="{{ old('jumlah', 1) }}" min="1" required autofocus
                                       class="w-32 border-2 border-teal-500 px-3 py-2 text-lg font-black text-center text-teal-900 focus:ring-4 focus:ring-teal-500/10">
                                <span class="text-sm font-bold text-gray-500 uppercase">{{ $item->satuan }}</span>
                            </div>
                        </div>

                        <div class="flex items-center">
                            <label for="supplier_id" class="w-48 text-sm font-bold text-gray-700">Supplier</label>
                            <select id="supplier_id" name="supplier_id" class="flex-1 border border-gray-400 px-3 py-2 text-sm bg-white font-bold">
                                <option value="">-- Tanpa Supplier --</option>
                                @foreach($suppliers as $s)
                                    <option value="{{ $s->id }}">{{ $s->nama_supplier }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex items-center">
                            <label for="expiry_date" class="w-48 text-sm font-bold text-gray-700">Tanggal Kadaluarsa</label>
                            <input type="date" id="expiry_date" name="expiry_date" 
                                   class="flex-1 border border-gray-400 px-3 py-2 text-sm font-bold">
                        </div>
                    </div>
                </div>

                <!-- Footer Buttons -->
                <div class="flex items-center gap-3 pt-6">
                    <button type="submit" 
                            class="px-8 py-2.5 bg-teal-600 border border-teal-700 text-white text-sm font-bold uppercase hover:bg-teal-700 transition-colors shadow-md flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                        Tambahkan Ke Daftar
                    </button>
                    <a href="{{ route('stock.add-form') }}" 
                       class="px-8 py-2.5 bg-gray-100 border border-gray-400 text-gray-700 text-sm font-bold uppercase hover:bg-gray-200 transition-colors shadow-sm">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
