<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Search and Actions for Kepala Gudang -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-6">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('items.create') }}" class="inline-flex items-center px-3 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition-colors duration-200 shadow-sm">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            Input Barang
                        </a>
                        <a href="{{ route('stock.add-form') }}" class="inline-flex items-center px-3 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition-colors duration-200 shadow-sm">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                            </svg>
                            Tambah Stok
                        </a>
                        <a href="{{ route('stock.retur.form') }}" class="inline-flex items-center px-3 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition-colors duration-200 shadow-sm">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5H9m2 0V9a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2 2v3M4 7h16"></path>
                            </svg>
                            Retur Barang
                        </a>
                        <a href="{{ route('items.export') }}" class="inline-flex items-center px-3 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition-colors duration-200 shadow-sm">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Export Excel
                        </a>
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
                                       class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-2xl bg-gray-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm placeholder-gray-500 transition-all duration-200">
                            </div>
                        </div>
                        
                        <!-- Category Filter -->
                        <div class="relative">
                            <div class="flex items-center space-x-2">
                                <select id="categoryFilter" 
                                        name="category" 
                                        class="appearance-none bg-white border border-gray-300 rounded-2xl px-4 py-2.5 pr-8 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 hover:bg-gray-50 transition-all duration-200 cursor-pointer">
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
                <div class="bg-gradient-to-r from-red-500 to-red-600 px-6 py-4">
                    <h3 class="text-lg font-semibold text-black flex items-center justify-between">
                        <span class="flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                            </svg>
                            DATA BARANG 
                        </span>
                        <span class="bg-white/20 px-2 py-1 rounded text-sm">
                            {{ $items->count() }} barang
                        </span>
                    </h3>
                </div>
                
                @if($items->count())
                    <div class="overflow-x-auto">
                        <table class="w-full" style="table-layout: fixed; border-collapse: collapse; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                            <thead>
                                <tr style="background: #f9fafb; border-bottom: 1px solid #e5e7eb;">
                                    <th style="width: 15%; padding: 12px 16px; text-align: left; font-weight: 500; font-size: 12px; text-transform: uppercase; color: #374151;">Barcode</th>
                                    <th style="width: 30%; padding: 12px 16px; text-align: left; font-weight: 500; font-size: 12px; text-transform: uppercase; color: #374151;">Nama Barang</th>
                                    <th style="width: 15%; padding: 12px 16px; text-align: left; font-weight: 500; font-size: 12px; text-transform: uppercase; color: #374151;">Supplier</th>
                                    <th style="width: 12%; padding: 12px 16px; text-align: left; font-weight: 500; font-size: 12px; text-transform: uppercase; color: #374151;">Kategori</th>
                                    <th style="width: 10%; padding: 12px 16px; text-align: left; font-weight: 500; font-size: 12px; text-transform: uppercase; color: #374151;">Satuan</th>
                                    <th style="width: 10%; padding: 12px 16px; text-align: left; font-weight: 500; font-size: 12px; text-transform: uppercase; color: #374151;">Stok</th>
                                    <th style="width: 10%; padding: 12px 16px; text-align: center; font-weight: 500; font-size: 12px; text-transform: uppercase; color: #374151;">Aksi</th>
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
                                        <td style="padding: 16px; font-weight: 500; color: #111827;">{{ $item->nama_barang }}</td>
                                        <td style="padding: 16px; color: #6b7280;">{{ $item->supplier ?? '-' }}</td>
                                        <td style="padding: 16px; color: #6b7280;">{{ $item->category?->name ?? '-' }}</td>
                                        <td style="padding: 16px; color: #6b7280;">{{ $item->satuan }}</td>
                                        <td style="padding: 16px; font-weight: 500; color: #111827;">{{ $item->getCurrentStock() }}</td>
                                        <td style="padding: 10px;">
                                            <div style="display: flex; justify-content: center; gap: 3px;">
                                                <button type="button" onclick="openBatchModal({{ $item->id }})" style="color: #7c3aed; background: none; border: none; cursor: pointer; padding: 0;" title="Lihat Batch & Expiry">
                                                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                    </svg>
                                                </button>
                                                <a href="{{ route('items.edit', $item->id) }}" style="color: #2563eb; text-decoration: none;" title="Edit">
                                                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                                    </svg>
                                                </a>
                                                <form action="{{ route('items.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus item ini?')" style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" style="color: #dc2626; background: none; border: none; cursor: pointer; padding: 0;" title="Hapus">
                                                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                        </svg>
                                                    </button>
                                                </form>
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
                        <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada data barang</h3>
                        <p class="mt-1 text-sm text-gray-500">Belum ada barang yang tersedia.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- MODAL BATCH POPUP -->
    <div id="batchModalOverlay" class="fixed inset-0 bg-black/50 z-40 hidden backdrop-blur-sm transition-opacity"></div>
    <div id="batchModal" class="fixed inset-0 z-50 flex items-center justify-center hidden pointer-events-none">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-4xl mx-4 max-h-[90vh] overflow-y-auto pointer-events-auto border border-gray-200">
            <!-- Header -->
            <div class="bg-gradient-to-r from-indigo-500 to-indigo-600 px-6 py-4 rounded-t-xl flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-white flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                        Detail Batch & Expiry
                    </h3>
                    <p class="text-indigo-100 text-sm mt-1">Informasi stok per tanggal expiry</p>
                </div>
                <button onclick="closeBatchModal()" class="text-white/80 hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Item Info -->
            <div class="p-6 bg-gradient-to-r from-blue-50 to-indigo-50 border-b border-gray-200">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div>
                        <span class="text-xs text-gray-500 uppercase tracking-wider">Nama Barang</span>
                        <p id="modalItemName" class="text-lg font-bold text-gray-900">-</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500 uppercase tracking-wider">Barcode</span>
                        <p id="modalBarcode" class="font-mono text-sm font-semibold text-gray-800 bg-white px-3 py-1 rounded border border-gray-200 inline-block">-</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500 uppercase tracking-wider">Kategori</span>
                        <p id="modalCategory" class="text-sm font-medium text-gray-800">-</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500 uppercase tracking-wider">Total Stok</span>
                        <div class="flex items-baseline">
                            <span id="modalTotalStock" class="text-2xl font-bold text-indigo-600">-</span>
                            <span id="modalSatuan" class="ml-1 text-sm text-gray-600">-</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Summary Cards -->
            <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-4" id="summaryCards">
                <div id="expiredCard" class="bg-red-50 border border-red-200 rounded-xl p-4 hidden">
                    <div class="flex items-center">
                        <div class="bg-red-100 rounded-lg p-3 mr-4">
                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-red-600 font-medium">Sudah Expired</p>
                            <p id="expiredStock" class="text-2xl font-bold text-red-700">-</p>
                            <p id="expiredCount" class="text-xs text-red-500">-</p>
                        </div>
                    </div>
                </div>

                <div id="nearExpiryCard" class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 hidden">
                    <div class="flex items-center">
                        <div class="bg-yellow-100 rounded-lg p-3 mr-4">
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-yellow-600 font-medium">Akan Expired (&lt;90 hari)</p>
                            <p id="nearExpiryStock" class="text-2xl font-bold text-yellow-700">-</p>
                            <p id="nearExpiryCount" class="text-xs text-yellow-500">-</p>
                        </div>
                    </div>
                </div>

                <div class="bg-green-50 border border-green-200 rounded-xl p-4">
                    <div class="flex items-center">
                        <div class="bg-green-100 rounded-lg p-3 mr-4">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-green-600 font-medium">Stok Baik</p>
                            <p id="goodStock" class="text-2xl font-bold text-green-700">-</p>
                            <p id="goodCount" class="text-xs text-green-500">-</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Batch Table -->
            <div class="px-6 pb-6">
                <div class="overflow-x-auto border border-gray-200 rounded-xl">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Batch #</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Expiry</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Qty Masuk</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Sisa Stok</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Input</th>
                            </tr>
                        </thead>
                        <tbody id="batchTableBody" class="bg-white divide-y divide-gray-200">
                            <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">Klik tombol kalender untuk melihat batch</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<script>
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
        const searchValue = searchInput.value;
        const categoryValue = categoryFilter.value;
        
        // Build URL
        const url = new URL(window.location);
        if (searchValue) {
            url.searchParams.set('q', searchValue);
        } else {
            url.searchParams.delete('q');
        }
        if (categoryValue) {
            url.searchParams.set('category', categoryValue);
        } else {
            url.searchParams.delete('category');
        }
        
        // Redirect ke URL baru
        window.location.href = url.toString();
    }, 500); // 500ms delay
    
    // Event listeners
    searchInput.addEventListener('input', performSearch);
    categoryFilter.addEventListener('change', performSearch);
});

// === MODAL BATCH ===
function openBatchModal(itemId) {
    const modal = document.getElementById('batchModal');
    const overlay = document.getElementById('batchModalOverlay');
    const tbody = document.getElementById('batchTableBody');
    const modalTitle = document.getElementById('modalItemName');

    // Reset state
    tbody.innerHTML = '<tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">Memuat data...</td></tr>';
    modal.classList.remove('hidden');
    overlay.classList.remove('hidden');
    document.body.style.overflow = 'hidden';

    fetch('/items/' + itemId + '/batches', {
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(r => r.json())
    .then(data => {
        modalTitle.textContent = data.item.nama_barang;
        document.getElementById('modalBarcode').textContent = data.item.barcode || '-';
        document.getElementById('modalCategory').textContent = data.item.category || '-';
        document.getElementById('modalSatuan').textContent = data.item.satuan;
        document.getElementById('modalTotalStock').textContent = data.total_stock;

        // Summary cards
        document.getElementById('expiredStock').textContent = (data.expired_stock || 0) + ' ' + data.item.satuan;
        document.getElementById('expiredCount').textContent = (data.expired_count || 0) + ' batch';
        document.getElementById('nearExpiryStock').textContent = (data.near_expiry_stock || 0) + ' ' + data.item.satuan;
        document.getElementById('nearExpiryCount').textContent = (data.near_expiry_count || 0) + ' batch';
        document.getElementById('goodStock').textContent = (data.good_stock || 0) + ' ' + data.item.satuan;
        document.getElementById('goodCount').textContent = (data.good_count || 0) + ' batch';

        // Show/hide summary cards
        document.getElementById('expiredCard').style.display = (data.expired_count || 0) > 0 ? 'block' : 'none';
        document.getElementById('nearExpiryCard').style.display = (data.near_expiry_count || 0) > 0 ? 'block' : 'none';

        // Table rows
        if (data.batches.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">Belum ada batch stok</td></tr>';
        } else {
            tbody.innerHTML = data.batches.map(b => {
                let statusBadge, expiryText, expiryClass;
                if (!b.expiry_date) {
                    statusBadge = '<span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">Tidak ada expiry</span>';
                    expiryText = '<span class="text-gray-400">-</span>';
                } else if (b.is_expired) {
                    statusBadge = '<span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">Expired</span>';
                    expiryText = '<span class="text-red-600 font-medium">' + b.expiry_date + '</span> <span class="text-red-500 text-xs">(' + Math.abs(Math.floor(b.days_until_expiry)) + ' hari lalu)</span>';
                } else if (b.is_near_expiry) {
                    statusBadge = '<span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Hampir Expired</span>';
                    expiryText = '<span class="text-yellow-600 font-medium">' + b.expiry_date + '</span> <span class="text-yellow-500 text-xs">(' + Math.floor(b.days_until_expiry) + ' hari lagi)</span>';
                } else {
                    statusBadge = '<span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">Baik</span>';
                    expiryText = '<span class="text-gray-900 font-medium">' + b.expiry_date + '</span> <span class="text-gray-400 text-xs">(' + Math.floor(b.days_until_expiry) + ' hari lagi)</span>';
                }

                return '<tr class="hover:bg-gray-50">' +
                    '<td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">#' + b.id + '</td>' +
                    '<td class="px-4 py-3 whitespace-nowrap text-sm">' + expiryText + '</td>' +
                    '<td class="px-4 py-3 whitespace-nowrap text-center text-sm text-gray-600">' + b.quantity + ' ' + data.item.satuan + '</td>' +
                    '<td class="px-4 py-3 whitespace-nowrap text-center"><span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold ' + (b.is_expired ? 'bg-red-100 text-red-800' : (b.is_near_expiry ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800')) + '">' + b.quantity_remaining + ' ' + data.item.satuan + '</span></td>' +
                    '<td class="px-4 py-3 whitespace-nowrap">' + statusBadge + '</td>' +
                    '<td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">' + b.created_at + '</td>' +
                '</tr>';
            }).join('');
        }
    })
    .catch(err => {
        tbody.innerHTML = '<tr><td colspan="6" class="px-4 py-8 text-center text-red-500">Gagal memuat data: ' + err.message + '</td></tr>';
    });
}

function closeBatchModal() {
    document.getElementById('batchModal').classList.add('hidden');
    document.getElementById('batchModalOverlay').classList.add('hidden');
    document.body.style.overflow = '';
}

// Close on overlay click
document.getElementById('batchModalOverlay').addEventListener('click', closeBatchModal);
// Close on Escape key
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeBatchModal();
});
</script>
