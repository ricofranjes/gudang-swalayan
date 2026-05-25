<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-blue-600">Pengisian Stok Opnam</h2>
            </div>

            <!-- Error Message -->
            @if ($errors->any())
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Success Message -->
            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Error Message from session -->
            @if (session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('stok-opname.store') }}" class="space-y-6">
                @csrf

                <!-- Info Header -->
                <div class="bg-gray-100 px-4 py-2 text-sm text-gray-700 border border-gray-300">
                    <div class="flex gap-8">
                        <span><strong>Halaman</strong> : 0 dari 1</span>
                        <span><strong>Jumlah Data</strong> : {{ $items->count() }}, Jumlah Data Terisi : <span id="filledCount">0</span></span>
                    </div>
                </div>

                <!-- Form Fields -->
                <div class="bg-white border border-gray-300 p-6">
                    <div class="grid grid-cols-2 gap-6">
                        <!-- Left Column -->
                        <div class="space-y-4">
                            <div class="flex items-center">
                                <label class="w-40 text-sm font-medium text-gray-700">Tanggal Form Stok Opnam</label>
                                <input type="text" value="{{ now()->format('d/m/Y') }}" readonly
                                       class="flex-1 bg-gray-100 border border-gray-400 px-3 py-2 text-sm">
                            </div>
                            <div class="flex items-center">
                                <label class="w-40 text-sm font-medium text-gray-700"><span class="text-red-500">*</span> No Stok Opnam</label>
                                <input type="text" name="no_opnam" value="{{ 'OP' . now()->format('Ymd') . rand(100, 999) }}" readonly
                                       class="flex-1 bg-gray-100 border border-gray-400 px-3 py-2 text-sm font-mono">
                            </div>
                        </div>

                        <!-- Right Column -->
                        <div class="space-y-4">
                            <div class="flex items-center">
                                <label class="w-40 text-sm font-medium text-gray-700"><span class="text-red-500">*</span> Pelaksana</label>
                                <input type="text" value="{{ auth()->user()->name }}" readonly
                                       class="flex-1 bg-yellow-100 border border-yellow-400 px-3 py-2 text-sm">
                            </div>
                            <div class="flex items-center">
                                <label class="w-40 text-sm font-medium text-gray-700"><span class="text-red-500">*</span> Gudang</label>
                                <select name="gudang" class="flex-1 bg-white border border-gray-400 px-3 py-2 text-sm">
                                    <option value="Gudang UD Maju Sejahtera - UD MJS">Gudang UD Maju Sejahtera - UD MJS</option>
                                    <option value="Gudang Utama">Gudang Utama</option>
                                    <option value="Gudang Retail">Gudang Retail</option>
                                </select>
                            </div>
                            <input type="hidden" name="tanggal_pelaksanaan" value="{{ now()->format('Y-m-d') }}">
                        </div>
                    </div>
                </div>

                <!-- Filter Kategori -->
                <div class="bg-white border border-gray-300 p-4">
                    <div class="flex items-center gap-4">
                        <label class="text-sm font-medium text-gray-700"><span class="text-red-500">*</span> Pilih Kategori:</label>
                        <select name="category_id" id="category_id" onchange="filterByCategory(this.value)"
                                class="flex-1 max-w-md border border-gray-400 px-3 py-2 text-sm bg-white">
                            <option value="">-- Semua Kategori --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ $selectedCategory == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        <button type="button" onclick="filterByCategory(document.getElementById('category_id').value)"
                                class="px-4 py-2 bg-teal-600 text-white text-sm font-medium hover:bg-teal-700 border border-teal-700">
                            Tampilkan
                        </button>
                        @if($selectedCategory)
                            <a href="{{ route('stok-opname.create') }}"
                               class="px-4 py-2 bg-gray-200 text-gray-700 text-sm font-medium hover:bg-gray-300 border border-gray-400">
                                Reset
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Daftar Barang Table -->
                <div class="bg-white border border-gray-300">
                    <div class="bg-gray-200 px-4 py-2 border-b border-gray-300 flex justify-between items-center">
                        <h3 class="text-sm font-semibold text-gray-700">Daftar Barang</h3>
                        @if($selectedCategory)
                            <span class="text-xs text-teal-600 bg-teal-100 px-2 py-1 rounded">
                                Filter: {{ $categories->firstWhere('id', $selectedCategory)->name ?? '' }}
                            </span>
                        @endif
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-gray-100 border-b border-gray-300">
                                    <th class="px-3 py-2 text-center border-r border-gray-300 w-10">No</th>
                                    <th class="px-3 py-2 text-left border-r border-gray-300">Barcode</th>
                                    <th class="px-3 py-2 text-left border-r border-gray-300">Nama Barang</th>
                                    <th class="px-3 py-2 text-left border-r border-gray-300">Merek/Supplier</th>
                                    <th class="px-3 py-2 text-left border-r border-gray-300">Kategori</th>
                                    <th class="px-3 py-2 text-center border-r border-gray-300 w-24">Satuan</th>
                                    <th class="px-3 py-2 text-center w-32"><span class="text-red-500">*</span> Stok Aktual</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($items as $index => $item)
                                    <tr class="border-b border-gray-200 hover:bg-gray-50">
                                        <td class="px-3 py-2 text-center border-r border-gray-200">{{ $index + 1 }}</td>
                                        <td class="px-3 py-2 border-r border-gray-200 font-mono text-xs">{{ $item->barcode ?? '-' }}</td>
                                        <td class="px-3 py-2 border-r border-gray-200">
                                            <div class="font-medium text-gray-900">{{ $item->nama_barang }}</div>
                                        </td>
                                        <td class="px-3 py-2 border-r border-gray-200 text-gray-600">{{ $item->merek ?? ($item->supplier->nama_supplier ?? '-') }}</td>
                                        <td class="px-3 py-2 border-r border-gray-200">{{ $item->category->name ?? '-' }}</td>
                                        <td class="px-3 py-2 text-center border-r border-gray-200 text-gray-600">{{ $item->satuan ?? '-' }}</td>
                                        <td class="px-3 py-2 border-r border-gray-200 bg-teal-50/30">
                                            <input type="number" name="items[{{ $item->id }}][physical_qty]" min="0" oninput="updateFilledCount()"
                                                   class="w-full border border-gray-400 px-2 py-1 text-center text-sm focus:border-teal-600 focus:ring-1 focus:ring-teal-600 rounded-sm"
                                                   placeholder="0">
                                            <input type="hidden" name="items[{{ $item->id }}][item_id]" value="{{ $item->id }}">
                                            <input type="hidden" name="items[{{ $item->id }}][system_qty]" value="{{ $item->getCurrentStock() }}">
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="px-3 py-4 text-center text-gray-500">Tidak ada data barang</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Summary -->
                    <div class="bg-gray-200 px-4 py-2 border-t border-gray-300">
                        <span class="text-sm font-medium">Total data = {{ $items->count() }}</span>
                    </div>
                </div>

                <!-- Catatan -->
                <div class="bg-white border border-gray-300 p-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Catatan (Opsional)</label>
                    <textarea name="notes" rows="2" class="w-full border border-gray-400 px-3 py-2 text-sm focus:border-teal-500 focus:ring-1 focus:ring-teal-500"
                              placeholder="Contoh: Barang rusak, hilang, atau keterangan lain..."></textarea>
                </div>

                <!-- Buttons -->
                <div class="flex items-center gap-3 pt-4">
                    <button type="submit" name="status" value="submitted"
                            class="px-6 py-2 bg-teal-600 border border-teal-700 text-white text-sm font-medium hover:bg-teal-700 transition-colors">
                        Submit ke Kepala Gudang
                    </button>
                    <button type="submit" name="status" value="draft"
                            class="px-6 py-2 bg-gray-600 border border-gray-700 text-white text-sm font-medium hover:bg-gray-700 transition-colors">
                        Simpan sebagai Draft
                    </button>
                    <a href="{{ route('stok-opname.index') }}"
                       class="px-6 py-2 bg-gray-100 border border-gray-400 text-gray-700 text-sm font-medium hover:bg-gray-200 ml-auto transition-colors">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function updateFilledCount() {
            const inputs = document.querySelectorAll('input[name^="items"][name$="[physical_qty]"]');
            let count = 0;
            inputs.forEach(input => {
                if (input.value !== '' && input.value !== null) {
                    count++;
                }
            });
            document.getElementById('filledCount').innerText = count;
        }

        function filterByCategory(categoryId) {
            const url = new URL(window.location.href);
            if (categoryId) {
                url.searchParams.set('category_id', categoryId);
            } else {
                url.searchParams.delete('category_id');
            }
            window.location.href = url.toString();
        }

        // Run once on load
        document.addEventListener('DOMContentLoaded', updateFilledCount);
    </script>
</x-app-layout>
