<x-app-layout>
    <div class="py-4">
        <div class="max-w-4xl mx-auto px-4">
            <div class="bg-white rounded border border-gray-200">
                <div class="p-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="font-medium text-gray-900">{{ $item->nama_barang }}</h3>
                    <p class="text-sm text-gray-600">Stok: {{ $item->getCurrentStock() }} {{ $item->satuan }}</p>
                </div>
 
                <form method="POST" action="{{ route('requests.store') }}" class="p-4">
                    @csrf
                    <input type="hidden" name="item_id" value="{{ $item->id }}">
 
                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Permintaan</label>
                        <input type="number" name="quantity_requested" required min="1" max="{{ $item->getCurrentStock() }}" value="1"
                               class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-red-500 focus:border-red-500">
                        <p class="text-xs text-gray-500 mt-1">Maksimal: {{ $item->getCurrentStock() }} {{ $item->satuan }}</p>
                    </div>
 
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Catatan</label>
                        <textarea name="notes" rows="2" placeholder="Catatan..."
                                  class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-red-500 focus:border-red-500"></textarea>
                    </div>
 
                    <div class="flex justify-between">
                        <a href="{{ route('dashboard') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded hover:bg-gray-50">
                            Kembali
                        </a>
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                            Ajukan Permintaan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>