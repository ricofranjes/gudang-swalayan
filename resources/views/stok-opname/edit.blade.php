<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-lg rounded-xl border border-gray-200 overflow-hidden">
                <div class="bg-gradient-to-r from-teal-500 to-teal-600 px-6 py-4">
                    <h3 class="text-lg font-semibold text-black flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Edit Draft Stok Opname
                    </h3>
                </div>

                <form method="POST" action="{{ route('stok-opname.update', $opname) }}" class="p-6 space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="item_id" class="block text-sm font-medium text-gray-700 mb-1">Pilih Barang</label>
                        <select name="item_id" id="item_id" required
                                class="w-full border-gray-300 rounded-lg shadow-sm focus:border-teal-500 focus:ring-teal-500">
                            <option value="">-- Pilih Barang --</option>
                            @foreach($items as $item)
                                <option value="{{ $item->id }}" 
                                        data-stock="{{ $item->getCurrentStock() }}"
                                        {{ $opname->item_id === $item->id ? 'selected' : '' }}>
                                    {{ $item->nama_barang }} (Stok Sistem: {{ $item->getCurrentStock() }} {{ $item->satuan }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <p class="text-sm text-blue-800">
                            <span class="font-semibold">Stok Sistem:</span> <span id="system-qty-display">{{ $opname->system_qty }}</span>
                        </p>
                    </div>

                    <div>
                        <label for="physical_qty" class="block text-sm font-medium text-gray-700 mb-1">Jumlah Fisik (Hitung Manual)</label>
                        <input type="number" name="physical_qty" id="physical_qty" min="0" required
                               value="{{ $opname->physical_qty }}"
                               class="w-full border-gray-300 rounded-lg shadow-sm focus:border-teal-500 focus:ring-teal-500"
                               placeholder="Masukkan jumlah stok fisik yang dihitung di lapangan">
                    </div>

                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Catatan (Opsional)</label>
                        <textarea name="notes" id="notes" rows="3"
                                  class="w-full border-gray-300 rounded-lg shadow-sm focus:border-teal-500 focus:ring-teal-500"
                                  placeholder="Contoh: Barang rusak, hilang, atau keterangan lain...">{{ $opname->notes }}</textarea>
                    </div>

                    <div class="flex items-center gap-4 pt-4 border-t">
                        <button type="submit" name="status" value="draft"
                                class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors font-medium">
                            Simpan Draft
                        </button>
                        <button type="submit" name="status" value="submitted"
                                class="px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition-colors font-medium">
                            Submit ke Kepala Gudang
                        </button>
                        <a href="{{ route('stok-opname.index') }}" class="text-gray-500 hover:text-gray-700 ml-auto">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('item_id').addEventListener('change', function() {
            const selected = this.options[this.selectedIndex];
            const stock = selected.getAttribute('data-stock') || '-';
            document.getElementById('system-qty-display').textContent = stock;
        });
    </script>
</x-app-layout>
