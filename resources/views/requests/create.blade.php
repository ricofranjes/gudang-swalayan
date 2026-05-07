<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Search and Actions for User Biasa -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-6">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <div class="flex flex-wrap gap-4">
                        <div class="inline-flex items-center px-3 py-2 bg-green-600 text-black text-sm font-medium rounded-lg shadow-sm">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                            Request Barang
                        </div>
                    </div>
                    
                    <div class="flex flex-wrap gap-3 items-center">
                        <!-- Search Bar -->
                        <div class="relative flex-1 min-w-[300px]">
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                </div>
                                <input type="text" 
                                       id="searchInput"
                                       name="q" 
                                       value="{{ request('q') }}" 
                                       placeholder="Cari barang berdasarkan nama, barcode, atau kode..." 
                                       class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-2xl bg-gray-50 focus:bg-white focus:ring-2 focus:ring-green-500 focus:border-green-500 text-sm placeholder-gray-500 transition-all duration-200">
                            </div>
                        </div>
                        
                        <!-- Category Filter -->
                        <div class="relative">
                            <div class="flex items-center space-x-2">
                                <select id="categoryFilter" 
                                        name="category" 
                                        class="appearance-none bg-white border border-gray-300 rounded-2xl px-4 py-2.5 pr-8 text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 hover:bg-gray-50 transition-all duration-200 cursor-pointer">
                                    <option value="">Semua Kategori</option>
                                    @foreach(\App\Models\Category::all() as $category)
                                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none">
                                    <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Success Message -->
            @if(session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
                    <div class="flex">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            <!-- Data Table -->
            <div class="bg-white shadow-lg rounded-xl border border-gray-200 overflow-hidden">
                <div class="bg-gradient-to-r from-green-500 to-green-600 px-6 py-4">
                    <h3 class="text-lg font-semibold text-black flex items-center justify-between">
                        <span class="flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                            </svg>
                            DATA BARANG 
                        </span>
                        <span class="bg-white/20 px-2 py-1 rounded text-sm">
                            {{ $items->count() }} barang tersedia
                        </span>
                    </h3>
                </div>
                
                @if($items->count())
                    <div class="overflow-x-auto">
                        <table class="w-full" style="table-layout: fixed; border-collapse: collapse; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                            <thead>
                                <tr style="background: #f9fafb; border-bottom: 1px solid #e5e7eb;">
                                    <th style="width: 15%; padding: 12px 16px; text-align: left; font-weight: 500; font-size: 12px; text-transform: uppercase; color: #374151;">Barcode</th>
                                    <th style="width: 18%; padding: 12px 16px; text-align: left; font-weight: 500; font-size: 12px; text-transform: uppercase; color: #374151;">Nama Barang</th>
                                    <th style="width: 20%; padding: 12px 16px; text-align: left; font-weight: 500; font-size: 12px; text-transform: uppercase; color: #374151;">Supplier</th>
                                    <th style="width: 10%; padding: 12px 16px; text-align: left; font-weight: 500; font-size: 12px; text-transform: uppercase; color: #374151;">Kategori</th>
                                    <th style="width: 10%; padding: 12px 16px; text-align: left; font-weight: 500; font-size: 12px; text-transform: uppercase; color: #374151;">Satuan</th>
                                    <th style="width: 6%; padding: 12px 16px; text-align: left; font-weight: 500; font-size: 12px; text-transform: uppercase; color: #374151;">Stok</th>
                                    <th style="width: 5%; padding: 12px 16px; text-align: center; font-weight: 500; font-size: 12px; text-transform: uppercase; color: #374151;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($items as $item)
                                    <tr style="border-bottom: 1px solid #f3f4f6;" class="hover:bg-gray-50">
                                        <td style="padding: 16px; color: #6b7280;">
                                            @if($item->barcode)
                                                <span style="font-family: monospace; background: #f3f4f6; padding: 4px 8px; border-radius: 6px; font-size: 12px; display: inline-block;">{{ $item->barcode }}</span>
                                            @else
                                                <span style="color: #9ca3af;">-</span>
                                            @endif
                                        </td>
                                        <td style="padding: 14px; font-weight: 500; color: #111827;">{{ $item->nama_barang }}</td>
                                        <td style="padding: 14px; color: #6b7280;">{{ $item->supplier ?? '-' }}</td>
                                        <td style="padding: 14px; color: #6b7280;">{{ $item->category?->name ?? '-' }}</td>
                                        <td style="padding: 14px; color: #6b7280;">{{ $item->satuan }}</td>
                                        <td style="padding: 14px; font-weight: 500; color: #111827;">
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $item->getCurrentStock() <= 10 ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                                                {{ $item->getCurrentStock() }}
                                            </span>
                                        </td>
                                        <td style="padding: 16px 20px;">
                                            <div style="display: flex; justify-content: center; align-items: center;">
                                                <button onclick="selectItem({{ $item->id }})" 
                                                        class="inline-flex items-center px-2 py-1 bg-red-600 text-white text-xs font-medium rounded-lg hover:bg-red-700 transition-colors duration-200">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                                    </svg>
                                                    Request
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="p-8 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada barang tersedia</h3>
                        <p class="mt-1 text-sm text-gray-500">Belum ada barang yang tersedia untuk request.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        function selectItem(itemId) {
            window.location.href = `/requests/form/${itemId}`;
        }

        // Real-time search functionality
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const categoryFilter = document.getElementById('categoryFilter');
            
            // Debounce function untuk delay search
            function debounce(func, wait) {
                let timeout;
                return function executedFunction(...args) {
                    const later = () => {
                        clearTimeout(timeout);
                        func(...args);
                    };
                    clearTimeout(timeout);
                    timeout = setTimeout(later, wait);
                };
            }
            
            // Real-time search
            const performSearch = debounce(function() {
                const searchValue = searchInput.value.toLowerCase();
                const categoryValue = categoryFilter.value;
                const rows = document.querySelectorAll('tbody tr');
                
                rows.forEach(row => {
                    const name = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
                    const barcode = row.querySelector('td:nth-child(1)').textContent.toLowerCase();
                    const category = row.querySelector('td:nth-child(4)').textContent.toLowerCase();
                    
                    const nameMatch = name.includes(searchValue);
                    const barcodeMatch = barcode.includes(searchValue);
                    const categoryMatch = !categoryValue || category.includes(categoryValue.toLowerCase());
                    
                    const matchesSearch = nameMatch || barcodeMatch;
                    const matchesCategory = !categoryValue || category.includes(categoryValue.toLowerCase());
                    
                    row.style.display = (matchesSearch && matchesCategory) ? '' : 'none';
                });
            }, 500); // 500ms delay
            
            // Event listeners
            searchInput.addEventListener('input', performSearch);
            categoryFilter.addEventListener('change', performSearch);
        });
    </script>
</x-app-layout>
