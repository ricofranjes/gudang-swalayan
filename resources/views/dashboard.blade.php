<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg text-sm flex items-center shadow-sm">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('warning'))
                <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded-lg text-sm flex items-center shadow-sm">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                    </svg>
                    {{ session('warning') }}
                </div>
            @endif

            <!-- Welcome Section -->
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-900 mb-4">Selamat Datang Administrator</h1>
                <div class="bg-white shadow-md rounded-lg p-6 border border-gray-200">
                    <p class="text-xl font-semibold text-gray-900 mb-2">Hello, {{ auth()->user()->name }}</p>
                    <p class="text-gray-600">Informasi ini ditunjukan untuk administrator atau staff yang menjalankan data dalam sistem.</p>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="flex flex-wrap gap-4 mb-6">
                <!-- Total Barang -->
                <div class="bg-white rounded-lg p-4 border border-gray-200 shadow-md flex-1 min-w-[200px]">
                    <div class="flex items-center">
                        <div class="bg-blue-100 rounded-lg p-3 mr-4">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Total Barang</p>
                            <p class="text-xl font-bold text-gray-900">{{ $items->count() }}</p>
                        </div>
                    </div>
                </div>

                <!-- Total Stok -->
                <div class="bg-white rounded-lg p-4 border border-gray-200 shadow-md flex-1 min-w-[200px]">
                    <div class="flex items-center">
                        <div class="bg-green-100 rounded-lg p-3 mr-4">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Total Stok</p>
                            <p class="text-xl font-bold text-gray-900">{{ $items->sum(function($item) { return $item->getCurrentStock(); }) }}</p>
                        </div>
                    </div>
                </div>

                @if(auth()->user()->isKepalaGudang())
                <!-- Kategori -->
                <div class="bg-white rounded-lg p-4 border border-gray-200 shadow-md flex-1 min-w-[200px]">
                    <div class="flex items-center">
                        <div class="bg-purple-100 rounded-lg p-3 mr-4">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Kategori</p>
                            <p class="text-xl font-bold text-gray-900">{{ \App\Models\Category::count() }}</p>
                        </div>
                    </div>
                </div>

                <!-- Jumlah User -->
                <div class="bg-white rounded-lg p-4 border border-gray-200 shadow-md flex-1 min-w-[200px]">
                    <div class="flex items-center">
                        <div class="bg-orange-100 rounded-lg p-3 mr-4">
                            <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Jumlah User</p>
                            <p class="text-xl font-bold text-gray-900">{{ \App\Models\User::count() }}</p>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            @if(auth()->user()->isKepalaGudang())
            <!-- Auto Deduct Near Expiry Button -->
            <div class="mb-6">
                <form method="POST" action="{{ route('expiry.auto-deduct') }}" onsubmit="return confirm('Yakin ingin mengeksekusi auto-deduct? Sistem akan mengurangi stok barang yang mendekati expiry (<=90 hari).')">
                    @csrf
                    <button type="submit" class="inline-flex items-center px-4 py-3 bg-red-600 text-white font-medium rounded-lg hover:bg-red-700 transition-colors shadow-sm">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                        </svg>
                        Auto Deduct Expired / Overdue / Near Expiry (<=90 hari)
                    </button>
                    <p class="text-xs text-gray-500 mt-2">Tombol ini akan langsung mengurangi stok batch yang sudah expired, overdue, atau expiry-nya dalam 90 hari ke depan.</p>
                </form>
            </div>
            @endif

            @if(auth()->user()->isUserBiasa())
                <!-- User Requests Table -->
                <div class="bg-white shadow-lg rounded-xl border border-gray-200 overflow-hidden">
                    <div class="bg-gradient-to-r from-green-500 to-green-600 px-6 py-4">
                        <h3 class="text-lg font-semibold text-black flex items-center justify-between">
                            <span class="flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                                </svg>
                                RIWAYAT PERMINTAAN BARANG
                            </span>
                            <span class="bg-white/20 px-2 py-1 rounded text-sm">
                                {{ auth()->user()->requests()->count() }} permintaan
                            </span>
                        </h3>
                    </div>
                    
                    @php
                        $userRequests = auth()->user()->requests()->with(['item'])->latest()->get();
                    @endphp
                    
                    @if($userRequests->count())
                        <div class="overflow-x-auto">
                            <table class="w-full" style="table-layout: fixed; border-collapse: collapse; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                                <thead>
                                    <tr style="background: #f9fafb; border-bottom: 1px solid #e5e7eb;">
                                        <th style="width: 15%; padding: 12px 16px; text-align: left; font-weight: 500; font-size: 12px; text-transform: uppercase; color: #374151;">Tanggal</th>
                                        <th style="width: 25%; padding: 12px 16px; text-align: left; font-weight: 500; font-size: 12px; text-transform: uppercase; color: #374151;">Barang</th>
                                        <th style="width: 15%; padding: 12px 16px; text-align: center; font-weight: 500; font-size: 12px; text-transform: uppercase; color: #374151;">Jumlah</th>
                                        <th style="width: 15%; padding: 12px 16px; text-align: center; font-weight: 500; font-size: 12px; text-transform: uppercase; color: #374151;">Status</th>
                                        <th style="width: 30%; padding: 12px 16px; text-align: left; font-weight: 500; font-size: 12px; text-transform: uppercase; color: #374151;">Catatan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($userRequests as $request)
                                        <tr style="border-bottom: 1px solid #f3f4f6;" class="hover:bg-gray-50">
                                            <td style="padding: 16px; color: #6b7280; white-space: nowrap;">
                                                {{ $request->created_at->format('d M Y') }}
                                                <br>
                                                <span style="font-size: 12px; color: #9ca3af;">{{ $request->created_at->format('H:i') }}</span>
                                            </td>
                                            <td style="padding: 16px; font-weight: 500; color: #111827; white-space: nowrap;">
                                                {{ $request->item->nama_barang }}
                                                <br>
                                                <span style="font-size: 12px; color: #6b7280;">{{ $request->item->barcode ?? $request->item->kode_barang }}</span>
                                            </td>
                                            <td style="padding: 16px; font-weight: 500; color: #111827; text-align: center; white-space: nowrap;">
                                                {{ $request->quantity_requested }} {{ $request->item->satuan }}
                                            </td>
                                            <td style="padding: 16px; text-align: center; white-space: nowrap;">
                                                @if($request->status === 'pending')
                                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                        Menunggu
                                                    </span>
                                                @elseif($request->status === 'approved')
                                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                        Disetujui
                                                    </span>
                                                @elseif($request->status === 'rejected')
                                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                        Ditolak
                                                    </span>
                                                @endif
                                            </td>
                                            <td style="padding: 16px; color: #6b7280;">
                                                @if($request->notes)
                                                    {{ $request->notes }}
                                                @else
                                                    <span style="color: #9ca3af;">-</span>
                                                @endif
                                                @if($request->rejection_reason)
                                                    <br>
                                                    <span style="font-size: 12px; color: #ef4444;">
                                                        Alasan: {{ $request->rejection_reason }}
                                                    </span>
                                                @endif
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
                            <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada permintaan</h3>
                            <p class="mt-1 text-sm text-gray-500">Anda belum mengajukan permintaan barang.</p>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Data dari database
            const stockMovements = {{ json_encode($stockMovements ?? []) }};
            const requests = {{ json_encode($requests ?? []) }};

            let chart1, chart2;

            // Line Chart - Data Masuk & Keluar dari Database
            const ctx1 = document.getElementById('stockMovementChart');
            if (ctx1) {
                if (stockMovements.length > 0) {
                    // Group data by date
                    const groupedData = {};
                    stockMovements.forEach(movement => {
                        const date = movement.created_at ? movement.created_at.split(' ')[0] : 'Unknown';
                        if (!groupedData[date]) {
                            groupedData[date] = { masuk: 0, keluar: 0 };
                        }
                        if (movement.type === 'in') {
                            groupedData[date].masuk += movement.quantity;
                        } else if (movement.type === 'out') {
                            groupedData[date].keluar += movement.quantity;
                        }
                    });

                    // Add permintaan data from requests
                    const permintaanData = {};
                    requests.forEach(req => {
                        const date = req.created_at ? req.created_at.split(' ')[0] : 'Unknown';
                        if (!permintaanData[date]) {
                            permintaanData[date] = 0;
                        }
                        permintaanData[date] += req.quantity_requested || 0;
                    });

                    // Merge data
                    Object.keys(permintaanData).forEach(date => {
                        if (!groupedData[date]) {
                            groupedData[date] = { masuk: 0, keluar: 0 };
                        }
                        groupedData[date].permintaan = permintaanData[date];
                    });

                    const labels = Object.keys(groupedData).slice(-30);
                    const dataMasuk = labels.map(date => groupedData[date].masuk);
                    const dataKeluar = labels.map(date => groupedData[date].keluar);
                    const dataPermintaan = labels.map(date => groupedData[date].permintaan || 0);

                    chart1 = new Chart(ctx1, {
                        type: 'line',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Barang Masuk',
                                data: dataMasuk,
                                borderColor: '#10B981',
                                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                                borderWidth: 2,
                                fill: true,
                                tension: 0.4,
                                pointRadius: 0,
                                pointHoverRadius: 5
                            }, {
                                label: 'Barang Keluar',
                                data: dataKeluar,
                                borderColor: '#EF4444',
                                backgroundColor: 'rgba(239, 68, 68, 0.1)',
                                borderWidth: 2,
                                fill: true,
                                tension: 0.4,
                                pointRadius: 0,
                                pointHoverRadius: 5
                            }, {
                                label: 'Permintaan Barang',
                                data: dataPermintaan,
                                borderColor: '#F59E0B',
                                backgroundColor: 'rgba(245, 158, 11, 0.1)',
                                borderWidth: 2,
                                fill: true,
                                tension: 0.4,
                                pointRadius: 0,
                                pointHoverRadius: 5
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: true,
                            aspectRatio: 2,
                            plugins: {
                                legend: {
                                    position: 'top',
                                    display: true
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true
                                }
                            }
                        }
                    });
                } else {
                    ctx1.parentElement.innerHTML = '<div class="text-center text-gray-500 py-8">Belum ada data stock movement</div>';
                }
            }

            // Bar Chart - Permintaan Barang dari Database
            const ctx2 = document.getElementById('requestsChart');
            if (ctx2) {
                if (requests.length > 0) {
                    // Group by item name
                    const itemRequests = {};
                    requests.forEach(req => {
                        const itemName = req.item && req.item.nama_barang ? req.item.nama_barang : 'Unknown';
                        if (!itemRequests[itemName]) {
                            itemRequests[itemName] = 0;
                        }
                        itemRequests[itemName] += req.quantity_requested || 0;
                    });

                    const labels = Object.keys(itemRequests).slice(0, 10);
                    const data = labels.map(item => itemRequests[item]);

                    chart2 = new Chart(ctx2, {
                        type: 'bar',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Jumlah',
                                data: data,
                                backgroundColor: '#3B82F6',
                                borderRadius: 4
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: true,
                            aspectRatio: 2,
                            plugins: {
                                legend: {
                                    display: false
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true
                                }
                            }
                        }
                    });
                } else {
                    ctx2.parentElement.innerHTML = '<div class="text-center text-gray-500 py-8">Belum ada data permintaan barang</div>';
                }
            }
        });
    </script>
</x-app-layout>
