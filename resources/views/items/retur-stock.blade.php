<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-red-600 uppercase">Retur Stok Barang (Bulk Input)</h2>
            </div>

            <!-- Messages -->
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded text-sm font-bold">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded text-sm font-bold">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('stock.retur.commit') }}" class="space-y-6">
                @csrf

                <!-- Info Header (ERP Style) -->
                <div class="bg-gray-100 px-4 py-2 text-sm text-gray-700 border border-gray-300">
                    <div class="flex gap-8">
                        <span><strong>Halaman</strong> : Retur Barang</span>
                        <span><strong>Total Barang</strong> : {{ number_format($items->count(), 0, ',', '.') }}, <strong>Terisi</strong> : <span id="filledCount" class="text-red-700 font-bold">0</span></span>
                        @if($selectedSupplierName ?? false)
                            <span class="text-red-600"><strong>Filter Supplier</strong> : {{ $selectedSupplierName }}</span>
                            <input type="hidden" name="global_supplier_id" value="{{ $selectedSupplierId }}">
                        @endif
                    </div>
                </div>

                <!-- Form Metadata Fields -->
                <div class="bg-white border border-gray-300 p-6">
                    <div class="grid grid-cols-2 gap-6">
                        <!-- Left Column -->
                        <div class="space-y-4">
                            <div class="flex items-center">
                                <label class="w-40 text-sm font-medium text-gray-700">Tanggal Retur</label>
                                <input type="text" value="{{ now()->format('d/m/Y') }}" readonly
                                       class="flex-1 bg-gray-50 border border-gray-400 px-3 py-2 text-sm font-bold">
                            </div>
                            <div class="flex items-center">
                                <label class="w-40 text-sm font-medium text-gray-700"><span class="text-red-500">*</span> No. Transaksi</label>
                                <input type="text" name="no_transaksi" value="OUT{{ now()->format('YmdHis') }}" readonly
                                       class="flex-1 bg-gray-50 border border-gray-400 px-3 py-2 text-sm font-mono font-bold text-red-700">
                            </div>
                        </div>

                        <!-- Right Column -->
                        <div class="space-y-4">
                            <div class="flex items-center">
                                <label class="w-40 text-sm font-medium text-gray-700"><span class="text-red-500">*</span> Pelaksana</label>
                                <input type="text" value="{{ auth()->user()->name }}" readonly
                                       class="flex-1 bg-yellow-50 border border-yellow-400 px-3 py-2 text-sm font-bold uppercase">
                            </div>
                            <div class="flex items-center">
                                <label class="w-40 text-sm font-medium text-gray-700"><span class="text-red-500">*</span> Gudang</label>
                                <select name="gudang" class="flex-1 bg-white border border-gray-400 px-3 py-2 text-sm font-bold">
                                    <option value="Gudang Utama - UD MJS">Gudang Utama - UD MJS</option>
                                    <option value="Gudang Retail">Gudang Retail</option>
                                </select>
                            </div>
                            <div class="flex items-center">
                                <label class="w-40 text-sm font-medium text-gray-700"><span class="text-red-500">*</span> Supplier</label>
                                <select name="supplier_name" id="supplier_filter"
                                        class="flex-1 bg-white border border-gray-400 px-3 py-2 text-sm font-bold text-red-900">
                                    <option value="">-- Pilih Supplier --</option>
                                    @foreach($suppliers as $supplier)
                                        <option value="{{ $supplier->nama_supplier }}" {{ ($selectedSupplierName ?? '') == $supplier->nama_supplier ? 'selected' : '' }}>
                                            {{ $supplier->nama_supplier }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Smart Search & Scan Box -->
                <div class="bg-white border border-gray-300 p-4">
                    <div class="flex items-center gap-4">
                        <label class="text-sm font-bold text-gray-700 tracking-wider text-red-700 w-48 uppercase flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            Cari / Scan:
                        </label>
                        <div class="flex-1 relative">
                            <input type="text" id="smartInput" oninput="liveSearch()"
                                   placeholder="Ketik nama untuk filter ATAU Scan barcode untuk langsung input jumlah retur..."
                                   class="w-full border-2 border-red-500 px-4 py-3 text-sm font-black text-red-900 focus:ring-4 focus:ring-red-100 uppercase">
                            <div class="absolute right-3 top-3 text-[10px] text-red-500 font-bold italic hidden md:block">
                                Tekan Enter / Scan untuk fokus ke baris
                            </div>
                        </div>
                        <div class="flex items-center gap-3 px-4 border-l border-gray-200">
                            <input type="checkbox" id="hideEmptyToggle" onchange="liveSearch()" class="rounded border-red-400 text-red-600 focus:ring-red-500">
                            <label for="hideEmptyToggle" class="text-xs font-bold text-red-700 uppercase cursor-pointer">Sembunyikan Kosong</label>
                            
                            <button type="button" onclick="resetSmartInput()"
                                    class="ml-4 px-4 py-2 bg-gray-100 text-gray-600 text-xs font-bold hover:bg-gray-200 border border-gray-300 uppercase">
                                Clear
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Daftar Barang Table -->
                <div class="bg-white border border-gray-300 shadow-sm overflow-hidden">
                    <div class="bg-gray-200 px-4 py-2 border-b border-gray-300 flex justify-between items-center">
                        <h3 class="text-sm font-bold text-gray-700 uppercase">Daftar Barang Untuk Retur</h3>
                        @if($selectedSupplierName ?? false)
                            <span class="text-[10px] font-black text-red-600 bg-red-50 px-2 py-1 border border-red-100 rounded uppercase">
                                SUPPLIER: {{ $selectedSupplierName }}
                            </span>
                        @endif
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-gray-100 border-b border-gray-300">
                                    <th class="px-3 py-3 text-center border-r border-gray-300 w-12 text-[10px] font-black text-gray-500">NO</th>
                                    <th class="px-3 py-3 text-left border-r border-gray-300 w-40 text-[10px] font-black text-gray-500 uppercase">Barcode</th>
                                    <th class="px-3 py-3 text-left border-r border-gray-300 text-[10px] font-black text-gray-500 uppercase">Nama Barang</th>
                                    <th class="px-3 py-3 text-left border-r border-gray-300 w-32 text-[10px] font-black text-gray-500 uppercase">Supplier</th>
                                    <th class="px-3 py-3 text-center border-r border-gray-300 w-24 text-[10px] font-black text-gray-500 uppercase">Satuan</th>
                                    <th class="px-3 py-3 text-center border-r border-gray-300 w-24 text-[10px] font-black text-gray-500 uppercase">Stok Sistem</th>
                                    <th class="px-3 py-3 text-center w-36 bg-red-50 text-red-700 text-[10px] font-black uppercase tracking-widest"><span class="text-red-500">*</span> Jml Retur</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($items as $index => $item)
                                    @php
                                        $stokSistem = $item->getCurrentStock();
                                    @endphp
                                    <tr class="hover:bg-red-50/20 transition-colors">
                                        <td class="px-3 py-2 text-center border-r border-gray-200 text-gray-400 font-mono">{{ $index + 1 }}</td>
                                        <td class="px-3 py-2 border-r border-gray-200 font-mono text-xs font-bold text-gray-700">{{ $item->barcode ?? '-' }}</td>
                                        <td class="px-3 py-2 border-r border-gray-200">
                                            <div class="font-bold text-gray-900 uppercase text-xs">{{ $item->nama_barang }}</div>
                                        </td>
                                        <td class="px-3 py-2 border-r border-gray-200 text-[10px] text-gray-600 font-bold uppercase italic">
                                            {{ $item->supplier?->nama_supplier ?? '-' }}
                                        </td>
                                        <td class="px-3 py-2 text-center border-r border-gray-200 text-gray-500 font-bold uppercase text-[10px]">{{ $item->satuan ?? '-' }}</td>
                                        <td class="px-3 py-2 text-center border-r border-gray-200 font-bold text-gray-700">{{ $stokSistem }}</td>
                                        <td class="px-3 py-2 bg-red-50/30">
                                            <input type="number" name="items[{{ $index }}][jumlah]" min="1" max="{{ $stokSistem > 0 ? $stokSistem : 0 }}" oninput="updateFilledCount()"
                                                   class="w-full border-2 border-red-500 px-2 py-1.5 text-center text-sm font-black text-red-900 focus:ring-2 focus:ring-red-400 rounded-sm"
                                                   placeholder="0" {{ $stokSistem <= 0 ? 'disabled title="Stok kosong"' : '' }}>
                                            <input type="hidden" name="items[{{ $index }}][item_id]" value="{{ $item->id }}">
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-3 py-24 text-center text-gray-400 italic">Tidak ada data barang untuk ditampilkan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Footer Summary -->
                <div class="bg-gray-100 border border-gray-300 p-4">
                    <label class="block text-sm font-bold text-gray-700 mb-2 uppercase">Catatan Transaksi (Opsional)</label>
                    <textarea name="notes" rows="2" class="w-full border border-gray-400 px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 font-bold"
                              placeholder="Masukkan keterangan retur stok..."></textarea>
                </div>

                <!-- Submit Buttons -->
                <div class="flex items-center gap-3 pt-4 mb-10">
                    <button type="submit"
                            class="px-8 py-3 bg-red-600 border border-red-700 text-white text-sm font-black uppercase hover:bg-red-700 transition-colors shadow-lg flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        Simpan Retur Stok
                    </button>
                    <a href="{{ route('dashboard') }}"
                       class="px-8 py-3 bg-gray-100 border border-gray-400 text-gray-700 text-sm font-black uppercase hover:bg-gray-200 ml-auto transition-colors shadow-sm">
                        Batal / Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function liveSearch() {
            const search = document.getElementById('smartInput').value.toLowerCase();
            const hideEmpty = document.getElementById('hideEmptyToggle').checked;
            const rows = document.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                const text = row.innerText.toLowerCase();
                const qtyInput = row.querySelector('input[type="number"]');
                const hasQty = qtyInput && qtyInput.value !== '' && parseInt(qtyInput.value) > 0;
                
                const matchesSearch = text.includes(search);
                const shouldShow = matchesSearch && (!hideEmpty || hasQty);

                if (shouldShow) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        function resetSmartInput() {
            document.getElementById('smartInput').value = '';
            liveSearch();
            document.getElementById('smartInput').focus();
        }

        // Smart Logic: Enter to Focus row
        document.getElementById('smartInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const val = this.value.trim().toUpperCase();
                if (!val) return;

                const rows = document.querySelectorAll('tbody tr');
                let foundRow = null;

                // Priority 1: Exact Barcode Match
                rows.forEach(row => {
                    if (row.cells[1].innerText.trim() === val) foundRow = row;
                });

                // Priority 2: If only 1 row is currently visible (due to live search)
                if (!foundRow) {
                    const visibleRows = Array.from(rows).filter(r => r.style.display !== 'none');
                    if (visibleRows.length === 1) foundRow = visibleRows[0];
                }

                if (foundRow) {
                    // Reset search so we can see the item clearly
                    this.value = ''; 
                    liveSearch();

                    // Focus
                    foundRow.classList.add('bg-yellow-100');
                    foundRow.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    const qtyInput = foundRow.querySelector('input[type="number"]');
                    if (qtyInput) {
                        qtyInput.focus();
                        qtyInput.select();
                    }
                    setTimeout(() => foundRow.classList.remove('bg-yellow-100'), 2000);
                }
            }
        });

        function performFilter() {
            const supplier = document.getElementById('supplier_filter').value;
            const url = new URL(window.location.href);
            
            if (supplier) {
                url.searchParams.set('supplier_name', supplier);
            } else {
                url.searchParams.delete('supplier_name');
            }
            
            url.searchParams.delete('q');
            window.location.href = url.toString();
        }

        document.getElementById('supplier_filter').addEventListener('change', performFilter);

        function updateFilledCount() {
            const inputs = document.querySelectorAll('input[name^="items"][name$="[jumlah]"]');
            let count = 0;
            inputs.forEach(input => {
                if (input.value !== '' && input.value > 0) {
                    count++;
                    input.closest('tr').classList.add('bg-red-50');
                } else {
                    input.closest('tr').classList.remove('bg-red-50');
                }
            });
            document.getElementById('filledCount').innerText = count;
        }

        // Run once on load
        document.addEventListener('DOMContentLoaded', updateFilledCount);
    </script>
</x-app-layout>
