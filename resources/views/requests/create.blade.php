<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-[#009b85]">Form Permintaan Barang</h2>
            </div>

            <!-- Messages -->
            @if ($errors->any() || session('error') || session('success'))
                <div class="mb-4">
                    @if ($errors->any())
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-2">
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-2">
                            {{ session('error') }}
                        </div>
                    @endif
                    @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-2">
                            {{ session('success') }}
                        </div>
                    @endif
                </div>
            @endif

            <form method="POST" action="{{ route('requests.store') }}" class="space-y-6">
                @csrf

                <!-- Info Header -->
                <div class="bg-gray-100 px-4 py-2 text-sm text-gray-700 border border-gray-300">
                    <div class="flex gap-8">
                        <span><strong>Halaman</strong> : 0 dari 1</span>
                        <span><strong>Jumlah Data</strong> : {{ $items->count() }}</span>
                    </div>
                </div>

                <!-- Form Fields -->
                <div class="bg-white border border-gray-300 p-6 shadow-sm">
                    <div class="grid grid-cols-2 gap-6">
                        <!-- Left Column -->
                        <div class="space-y-4">
                            <div class="flex items-center">
                                <label class="w-40 text-sm font-medium text-gray-700">Tanggal Form Permintaan</label>
                                <input type="text" value="{{ now()->format('d/m/Y') }}" readonly
                                       class="flex-1 bg-gray-50 border border-gray-300 px-3 py-2 text-sm">
                            </div>
                            <div class="flex items-center">
                                <label class="w-40 text-sm font-medium text-gray-700"><span class="text-red-500">*</span> No Permintaan</label>
                                <input type="text" name="no_permintaan" value="{{ 'REQ' . now()->format('Ymd') . rand(100, 999) }}" readonly
                                       class="flex-1 bg-gray-50 border border-gray-300 px-3 py-2 text-sm font-mono">
                            </div>
                        </div>

                        <!-- Right Column -->
                        <div class="space-y-4">
                            <div class="flex items-center">
                                <label class="w-40 text-sm font-medium text-gray-700"><span class="text-red-500">*</span> Pemohon</label>
                                <input type="text" value="{{ auth()->user()->name }}" readonly
                                       class="flex-1 bg-yellow-50 border border-yellow-400 px-3 py-2 text-sm">
                            </div>
                            <div class="flex items-center">
                                <label class="w-40 text-sm font-medium text-gray-700"><span class="text-red-500">*</span> Divisi / Bagian</label>
                                <select name="divisi" class="flex-1 bg-white border border-gray-300 px-3 py-2 text-sm">
                                    <option value="Operasional Swalayan">Operasional Swalayan</option>
                                    <option value="Kasir">Kasir</option>
                                    <option value="Gudang Depan">Gudang Depan</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filter Kategori -->
                <div class="bg-white border border-gray-300 p-4 shadow-sm">
                    <div class="flex items-center gap-4">
                        <label class="text-sm font-medium text-gray-700 whitespace-nowrap"><span class="text-red-500">*</span> Pilih Kategori:</label>
                        <select id="category_select" onchange="filterByCategory(this.value)"
                                class="flex-1 max-w-md border border-gray-300 px-3 py-2 text-sm bg-white">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ $selectedCategory == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        <input type="hidden" name="category_id" value="{{ $selectedCategory }}">
                        <button type="button" onclick="filterByCategory(document.getElementById('category_select').value)"
                                class="px-4 py-2 bg-teal-600 text-white text-sm font-medium hover:bg-teal-700 border border-teal-700 transition-colors">
                            Tampilkan
                        </button>
                        @if($selectedCategory)
                            <a href="{{ route('requests.create') }}"
                               class="px-4 py-2 bg-gray-200 text-gray-700 text-sm font-medium hover:bg-gray-300 border border-gray-300">
                                Reset
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Daftar Barang Table -->
                <div class="bg-white border border-gray-300 shadow-sm">
                    <div class="bg-gray-100 px-4 py-2 border-b border-gray-300 flex justify-between items-center">
                        <h3 class="text-sm font-semibold text-gray-700">Daftar Barang Tersedia</h3>
                        @if($selectedCategory)
                            <span class="text-xs text-teal-600 bg-teal-50 px-2 py-1 border border-teal-200 rounded">
                                Filter: {{ $categories->firstWhere('id', $selectedCategory)->name ?? '' }}
                            </span>
                        @endif
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-300">
                                    <th class="px-3 py-2 text-center border-r border-gray-300 w-10 text-xs font-bold uppercase text-gray-500">No</th>
                                    <th class="px-3 py-2 text-left border-r border-gray-300 text-xs font-bold uppercase text-gray-500">Barcode</th>
                                    <th class="px-3 py-2 text-left border-r border-gray-300 text-xs font-bold uppercase text-gray-500">Nama Barang</th>
                                    <th class="px-3 py-2 text-center border-r border-gray-300 w-24 text-xs font-bold uppercase text-gray-500">Stok</th>
                                    <th class="px-3 py-2 text-center w-32 text-xs font-bold uppercase text-gray-500"><span class="text-red-500">*</span> Jumlah Diminta</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($selectedCategory)
                                    @forelse($items as $index => $item)
                                        @php $stok = $item->getCurrentStock(); @endphp
                                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                                            <td class="px-3 py-2 text-center border-r border-gray-200">{{ $index + 1 }}</td>
                                            <td class="px-3 py-2 border-r border-gray-200 font-mono text-xs text-gray-600">{{ $item->barcode ?? '-' }}</td>
                                            <td class="px-3 py-2 border-r border-gray-200">
                                                <div class="font-medium text-gray-900">{{ $item->nama_barang }}</div>
                                            </td>
                                            <td class="px-3 py-2 text-center border-r border-gray-200">
                                                <span class="font-bold {{ $stok <= 0 ? 'text-red-600' : ($stok <= 10 ? 'text-yellow-600' : 'text-teal-600') }}">
                                                    {{ $stok }}
                                                </span>
                                            </td>
                                            <td class="px-3 py-2 bg-teal-50/20">
                                                @if($stok > 0)
                                                    <input type="number" name="items[{{ $item->id }}][quantity_requested]" 
                                                           min="0" max="{{ $stok }}"
                                                           class="w-full border border-gray-300 px-2 py-1 text-center text-sm focus:border-teal-600 focus:ring-1 focus:ring-teal-600 rounded-sm"
                                                           placeholder="0"
                                                           oninput="validateStock(this, {{ $stok }})">
                                                @else
                                                    <span class="text-xs text-red-500 italic block text-center">Stok Kosong</span>
                                                @endif
                                                <input type="hidden" name="items[{{ $item->id }}][item_id]" value="{{ $item->id }}">
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-3 py-4 text-center text-gray-500">Tidak ada data barang di kategori ini</td>
                                        </tr>
                                    @endforelse
                                @else
                                    <tr>
                                        <td colspan="5" class="px-3 py-16 text-center">
                                            <div class="flex flex-col items-center justify-center text-gray-500">
                                                <svg class="w-12 h-12 mb-2 text-gray-400 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"></path>
                                                </svg>
                                                <p class="text-lg font-medium">Silakan Pilih Kategori Terlebih Dahulu</p>
                                                <p class="text-sm">Pilih kategori di atas untuk menampilkan daftar barang yang tersedia.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>

                    <!-- Summary -->
                    <div class="bg-gray-100 px-4 py-2 border-t border-gray-300">
                        <span class="text-sm font-medium">Total data = {{ $items->count() }}</span>
                    </div>
                </div>

                <!-- Catatan -->
                <div class="bg-white border border-gray-300 p-4 shadow-sm">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Catatan Keperluan (Opsional)</label>
                    <textarea name="notes" rows="2" class="w-full border border-gray-300 px-3 py-2 text-sm focus:border-teal-500 focus:ring-1 focus:ring-teal-500"
                              placeholder="Contoh: Keperluan etalase depan minggu ini..."></textarea>
                </div>

                <!-- Buttons -->
                <div class="flex items-center gap-3 pt-4">
                    <button type="submit" 
                            class="px-6 py-2 bg-green-600 border border-green-700 text-white text-sm font-medium hover:bg-green-700 transition-colors rounded">
                        Submit Permintaan Barang
                    </button>
                    <a href="{{ route('requests.my') }}"
                       class="px-6 py-2 bg-red-600 border border-red-700 text-white text-sm font-medium hover:bg-red-700 ml-auto transition-colors rounded">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function filterByCategory(categoryId) {
            const url = new URL(window.location.href);
            if (categoryId) {
                url.searchParams.set('category_id', categoryId);
            } else {
                url.searchParams.delete('category_id');
            }
            window.location.href = url.toString();
        }

        function validateStock(input, max) {
            if (input.value > max) {
                alert('Jumlah permintaan tidak boleh melebihi stok yang tersedia (' + max + ')');
                input.value = max;
            }
            if (input.value < 0) {
                input.value = 0;
            }
        }
    </script>
</x-app-layout>
