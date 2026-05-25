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

            <!-- Hero Welcome Section -->
            <div class="rounded-2xl shadow-xl mb-6" style="background: linear-gradient(135deg, #2563EB 0%, #4F46E5 50%, #7E22CE 100%); position: relative; overflow: hidden;">
                <div style="position: relative; padding: 2rem 2rem; display: flex; flex-direction: column; gap: 1rem; color: white;" class="md:flex-row md:items-center md:justify-between">
                    <div>
                        <p style="color: #DBEAFE; font-size: 0.75rem; font-weight: 500; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 0.25rem;">{{ now()->format('l, d F Y') }}</p>
                        <h1 style="font-size: 2rem; font-weight: 700; margin-bottom: 0.5rem; color: white;">Hello, {{ auth()->user()->name }} 👋</h1>
                        <p style="color: #DBEAFE; max-width: 36rem; margin: 0;">
                            @if(auth()->user()->isKepalaGudang())
                                Selamat datang di dashboard Kepala Gudang. Kelola stok, review permintaan, dan pantau performa gudang.
                            @elseif(auth()->user()->isPegawai() || auth()->user()->isStafGudang())
                                Selamat datang. Anda dapat melihat stok dan beraktivitas dari sini.
                            @else
                                Selamat datang di sistem manajemen gudang.
                            @endif
                        </p>
                    </div>
                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                        <div style="width: 5rem; height: 5rem; background: rgba(255,255,255,0.2); border-radius: 9999px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.875rem; font-weight: 700; border: 2px solid rgba(255,255,255,0.3);">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div style="color: white;">
                            <p style="font-weight: 600; margin: 0;">{{ auth()->user()->role->display_name ?? 'User' }}</p>
                            <p style="font-size: 0.75rem; color: #DBEAFE; margin: 0;">{{ auth()->user()->email }}</p>
                        </div>
                    </div>
                </div>
            </div>

            @if(auth()->user()->isKepalaGudang())
            <!-- Main Statistics Cards -->
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
                <!-- Total Barang -->
                <div class="group bg-white rounded-xl p-5 border border-gray-100 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                    <div class="flex items-start justify-between mb-3">
                        <div class="rounded-xl p-3 shadow-md" style="background: linear-gradient(135deg, #3B82F6, #2563EB);">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                        </div>
                        <span class="text-xs text-blue-600 font-medium bg-blue-50 px-2 py-1 rounded-full">Items</span>
                    </div>
                    <p class="text-gray-500 text-sm font-medium">Total Barang</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ number_format($items->count(), 0, ',', '.') }}</p>
                </div>

                <!-- Total Stok -->
                <div class="group bg-white rounded-xl p-5 border border-gray-100 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                    <div class="flex items-start justify-between mb-3">
                        <div class="rounded-xl p-3 shadow-md" style="background: linear-gradient(135deg, #10B981, #059669);">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                        </div>
                        <span class="text-xs text-green-600 font-medium bg-green-50 px-2 py-1 rounded-full">Stock</span>
                    </div>
                    <p class="text-gray-500 text-sm font-medium">Total Stok</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ number_format($items->sum(function($item) { return $item->getCurrentStock(); }), 0, ',', '.') }}</p>
                </div>

                <!-- Kategori -->
                <div class="group bg-white rounded-xl p-5 border border-gray-100 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                    <div class="flex items-start justify-between mb-3">
                        <div class="rounded-xl p-3 shadow-md" style="background: linear-gradient(135deg, #A855F7, #9333EA);">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                        </div>
                        <span class="text-xs text-purple-600 font-medium bg-purple-50 px-2 py-1 rounded-full">Category</span>
                    </div>
                    <p class="text-gray-500 text-sm font-medium">Kategori</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ number_format(\App\Models\Category::count(), 0, ',', '.') }}</p>
                </div>

                <!-- Total Supplier -->
                <a href="{{ route('suppliers.index') }}" class="group bg-white rounded-xl p-5 border border-gray-100 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                    <div class="flex items-start justify-between mb-3">
                        <div class="rounded-xl p-3 shadow-md" style="background: linear-gradient(135deg, #F59E0B, #D97706);">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                        </div>
                        <span class="text-xs text-amber-600 font-medium bg-amber-50 px-2 py-1 rounded-full">Supplier</span>
                    </div>
                    <p class="text-gray-500 text-sm font-medium">Total Supplier</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ number_format($analytics['supplierCount'], 0, ',', '.') }}</p>
                </a>

                <!-- Jumlah User -->
                <div class="group bg-white rounded-xl p-5 border border-gray-100 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                    <div class="flex items-start justify-between mb-3">
                        <div class="rounded-xl p-3 shadow-md" style="background: linear-gradient(135deg, #F97316, #EF4444);">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                        </div>
                        <span class="text-xs text-orange-600 font-medium bg-orange-50 px-2 py-1 rounded-full">Users</span>
                    </div>
                    <p class="text-gray-500 text-sm font-medium">Jumlah User</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ number_format(\App\Models\User::count(), 0, ',', '.') }}</p>
                </div>
            </div>
            @endif

            @if(auth()->user()->isKepalaGudang())
            <!-- Section Title -->
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-xl font-bold text-gray-900">Analytics & Monitoring</h2>
                    <p class="text-sm text-gray-500">Ringkasan aktivitas & status stok real-time</p>
                </div>
                <span class="hidden md:inline-flex items-center gap-2 text-xs text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                    </span>
                    Live data
                </span>
            </div>

            <!-- Analytics Quick Stats -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                <div class="rounded-xl p-5 shadow-lg" style="background: linear-gradient(135deg, #6366F1 0%, #4338CA 100%); color: white;">
                    <svg style="width: 2rem; height: 2rem; opacity: 0.85; margin-bottom: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <p style="font-size: 0.875rem; opacity: 0.9; font-weight: 500; margin: 0;">Transaksi Hari Ini</p>
                    <p style="font-size: 2.25rem; font-weight: 700; margin: 0.25rem 0 0; color: white;">{{ number_format($analytics['totalMovementsToday'], 0, ',', '.') }}</p>
                    <p style="font-size: 0.75rem; opacity: 0.8; margin: 0.25rem 0 0;">stock movements</p>
                </div>

                <div class="rounded-xl p-5 shadow-lg" style="background: linear-gradient(135deg, #F59E0B 0%, #CA8A04 100%); color: white;">
                    <svg style="width: 2rem; height: 2rem; opacity: 0.85; margin-bottom: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p style="font-size: 0.875rem; opacity: 0.9; font-weight: 500; margin: 0;">Permintaan Pending</p>
                    <p style="font-size: 2.25rem; font-weight: 700; margin: 0.25rem 0 0; color: white;">{{ number_format($analytics['pendingRequests'], 0, ',', '.') }}</p>
                    <p style="font-size: 0.75rem; opacity: 0.8; margin: 0.25rem 0 0;">menunggu approval</p>
                </div>

                <div class="rounded-xl p-5 shadow-lg" style="background: linear-gradient(135deg, #F97316 0%, #C2410C 100%); color: white;">
                    <svg style="width: 2rem; height: 2rem; opacity: 0.85; margin-bottom: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                    <p style="font-size: 0.875rem; opacity: 0.9; font-weight: 500; margin: 0;">Near Expiry</p>
                    <p style="font-size: 2.25rem; font-weight: 700; margin: 0.25rem 0 0; color: white;">{{ number_format($analytics['nearExpiryCount'], 0, ',', '.') }}</p>
                    <p style="font-size: 0.75rem; opacity: 0.8; margin: 0.25rem 0 0;">batch ≤90 hari</p>
                </div>

                <div class="rounded-xl p-5 shadow-lg" style="background: linear-gradient(135deg, #EF4444 0%, #B91C1C 100%); color: white;">
                    <svg style="width: 2rem; height: 2rem; opacity: 0.85; margin-bottom: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p style="font-size: 0.875rem; opacity: 0.9; font-weight: 500; margin: 0;">Sudah Expired</p>
                    <p style="font-size: 2.25rem; font-weight: 700; margin: 0.25rem 0 0; color: white;">{{ number_format($analytics['expiredCount'], 0, ',', '.') }}</p>
                    <p style="font-size: 0.75rem; opacity: 0.8; margin: 0.25rem 0 0;">batch expired</p>
                </div>
            </div>

            <!-- Charts Section Title -->
            <div class="mb-4">
                <h2 class="text-xl font-bold text-gray-900">Grafik & Visualisasi</h2>
                <p class="text-sm text-gray-500">Analisis pergerakan stok dalam bentuk visual</p>
            </div>

            <!-- Charts Row 1: Line Chart -->
            <div class="bg-white shadow-sm rounded-xl border border-gray-100 p-6 mb-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Trend Stok Masuk & Keluar (30 Hari Terakhir)</h3>
                        <p class="text-sm text-gray-500">Pergerakan stok harian</p>
                    </div>
                    <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-semibold">Line Chart</span>
                </div>
                <div style="height: 300px;">
                    <canvas id="stockMovementChart"></canvas>
                </div>
            </div>

            <!-- Charts Row 2: Bar Chart + Doughnut -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <div class="bg-white shadow-sm rounded-xl border border-gray-100 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">Top 10 Barang Keluar</h3>
                            <p class="text-sm text-gray-500">30 hari terakhir</p>
                        </div>
                        <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">Bar Chart</span>
                    </div>
                    <div style="height: 320px;">
                        <canvas id="topItemsChart"></canvas>
                    </div>
                </div>

                <div class="bg-white shadow-sm rounded-xl border border-gray-100 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">Distribusi Stok per Kategori</h3>
                            <p class="text-sm text-gray-500">Total stok per kategori</p>
                        </div>
                        <span class="px-3 py-1 bg-purple-100 text-purple-800 rounded-full text-xs font-semibold">Doughnut</span>
                    </div>
                    <div style="height: 320px;">
                        <canvas id="categoryChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Charts Row 3: Request Status + Summary -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
                <div class="bg-white shadow-sm rounded-xl border border-gray-100 p-6 lg:col-span-1">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">Status Permintaan</h3>
                            <p class="text-sm text-gray-500">Distribusi status request</p>
                        </div>
                        <span class="px-3 py-1 bg-pink-100 text-pink-800 rounded-full text-xs font-semibold">Pie</span>
                    </div>
                    <div style="height: 280px;">
                        <canvas id="requestStatusChart"></canvas>
                    </div>
                </div>

                <div class="bg-white shadow-sm rounded-xl border border-gray-100 p-6 lg:col-span-2">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Ringkasan 30 Hari Terakhir</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="border border-gray-200 rounded-lg p-4 bg-green-50">
                            <p class="text-sm text-gray-600">Total Barang Masuk</p>
                            <p class="text-2xl font-bold text-green-600 mt-1">{{ number_format(array_sum($analytics['dataIn']), 0, ',', '.') }} <span class="text-sm font-normal">unit</span></p>
                        </div>
                        <div class="border border-gray-200 rounded-lg p-4 bg-red-50">
                            <p class="text-sm text-gray-600">Total Barang Keluar</p>
                            <p class="text-2xl font-bold text-red-600 mt-1">{{ number_format(array_sum($analytics['dataOut']), 0, ',', '.') }} <span class="text-sm font-normal">unit</span></p>
                        </div>
                        <div class="border border-gray-200 rounded-lg p-4 bg-blue-50">
                            <p class="text-sm text-gray-600">Net Movement</p>
                            <p class="text-2xl font-bold text-blue-600 mt-1">{{ number_format(array_sum($analytics['dataIn']) - array_sum($analytics['dataOut']), 0, ',', '.') }} <span class="text-sm font-normal">unit</span></p>
                        </div>
                        <div class="border border-gray-200 rounded-lg p-4 bg-purple-50">
                            <p class="text-sm text-gray-600">Rata-rata Keluar/Hari</p>
                            <p class="text-2xl font-bold text-purple-600 mt-1">{{ number_format(array_sum($analytics['dataOut']) / 30, 1, ',', '.') }} <span class="text-sm font-normal">unit</span></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Auto Deduct Near Expiry Section -->
            <div class="border border-red-200 rounded-xl p-5 mb-6" style="background: linear-gradient(to right, #FEF2F2, #FFF7ED);">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div class="flex items-start gap-3">
                        <div class="bg-red-500 rounded-lg p-3 shadow-md">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900">Auto Deduct Stock Expired</h3>
                            <p class="text-sm text-gray-600 mt-0.5 max-w-xl">Kurangi otomatis stok batch yang sudah expired, overdue, atau mendekati expiry (≤90 hari).</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('expiry.auto-deduct') }}" onsubmit="return confirm('Yakin ingin mengeksekusi auto-deduct? Sistem akan mengurangi stok barang yang mendekati expiry (≤90 hari).')">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 text-white font-semibold rounded-lg transition-all shadow-md hover:shadow-lg whitespace-nowrap" style="background: linear-gradient(to right, #DC2626, #B91C1C);">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                            Eksekusi Auto Deduct
                        </button>
                    </form>
                </div>
            </div>
            @endif

            @if(auth()->user()->isPegawai())

                @php
                    $allCategories = \App\Models\Category::with('items')->orderBy('name')->get();
                    $selectedCategory = request('category');
                    $searchQuery = request('q');
                @endphp

                {{-- ===== DAFTAR BARANG (READ-ONLY) ===== --}}
                <div class="mb-6">
                    <div class="flex items-center justify-between mb-3">
                        <div>
                            <h2 class="text-xl font-bold text-gray-900">Daftar Barang</h2>
                            <p class="text-sm text-gray-500">Total {{ number_format($items->count(), 0, ',', '.') }} item terdaftar</p>
                        </div>
                        <a href="{{ route('requests.create') }}"
                           class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium hover:bg-green-700 border border-green-700 transition-colors rounded">
                            + Buat Permintaan Barang
                        </a>
                    </div>

                    {{-- Search & Filter --}}
                    <form method="GET" action="{{ route('dashboard') }}" class="flex flex-wrap gap-2 mb-0">
                        <div class="flex-1 min-w-52">
                            <input type="text" name="q" value="{{ $searchQuery }}"
                                   placeholder="🔍 Cari berdasarkan nama, barcode, atau kode..."
                                   class="w-full border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-green-400">
                        </div>
                        <div>
                            <select name="category"
                                    class="border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400">
                                <option value="">📁 Semua Kategori</option>
                                @foreach($allCategories as $cat)
                                    <option value="{{ $cat->id }}" {{ $selectedCategory == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit"
                                class="px-4 py-2 bg-gray-700 text-white text-sm font-medium hover:bg-gray-800 transition-colors">
                            Tampilkan
                        </button>
                        @if($searchQuery || $selectedCategory)
                            <a href="{{ route('dashboard') }}"
                               class="px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium border border-gray-300 hover:bg-gray-200 transition-colors">
                                Reset
                            </a>
                        @endif
                    </form>

                    {{-- Info bar --}}
                    <div class="bg-gray-100 px-4 py-2 text-sm text-gray-700 border border-gray-300">
                        <span><strong>Total data:</strong> {{ number_format($items->count(), 0, ',', '.') }} barang
                            @if($searchQuery) · Pencarian: "<strong>{{ $searchQuery }}</strong>"@endif
                            @if($selectedCategory) · Kategori: <strong>{{ $allCategories->firstWhere('id', $selectedCategory)?->name }}</strong>@endif
                        </span>
                    </div>

                    <div class="bg-white border border-t-0 border-gray-300 overflow-x-auto">
                        <table class="w-full text-sm border-collapse">
                            <thead>
                                <tr class="bg-gray-100 border-b border-gray-300">
                                    <th class="px-3 py-2 text-center border-r border-gray-300 w-10">No</th>
                                    <th class="px-3 py-2 text-left border-r border-gray-300">Barcode</th>
                                    <th class="px-3 py-2 text-left border-r border-gray-300">Nama Barang</th>
                                    <th class="px-3 py-2 text-left border-r border-gray-300">Supplier</th>
                                    <th class="px-3 py-2 text-left border-r border-gray-300">Kategori</th>
                                    <th class="px-3 py-2 text-center border-r border-gray-300">Satuan</th>
                                    <th class="px-3 py-2 text-center">Stok</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($items as $index => $item)
                                    <tr class="border-b border-gray-200 hover:bg-gray-50">
                                        <td class="px-3 py-2 text-center border-r border-gray-200">{{ number_format($index + 1, 0, ',', '.') }}</td>
                                        <td class="px-3 py-2 border-r border-gray-200 font-mono text-xs">{{ $item->barcode ?? '-' }}</td>
                                        <td class="px-3 py-2 border-r border-gray-200">
                                            <div class="font-medium text-gray-900">{{ $item->nama_barang }}</div>
                                        </td>
                                        <td class="px-3 py-2 border-r border-gray-200 text-gray-600">{{ $item->supplier->nama_supplier ?? '-' }}</td>
                                        <td class="px-3 py-2 border-r border-gray-200 text-gray-600">{{ $item->category->name ?? '-' }}</td>
                                        <td class="px-3 py-2 text-center border-r border-gray-200">{{ $item->satuan }}</td>
                                        <td class="px-3 py-2 text-center">
                                            @php $stok = $item->getCurrentStock(); @endphp
                                            <span class="inline-flex flex-col items-center">
                                                <span class="font-semibold {{ $stok <= 0 ? 'text-red-600' : ($stok <= 10 ? 'text-yellow-600' : 'text-gray-800') }}">
                                                    {{ number_format($stok, 0, ',', '.') }}
                                                </span>
                                                <span class="text-xs {{ $stok <= 0 ? 'text-red-400' : 'text-green-500' }}">
                                                    {{ $stok <= 0 ? 'Habis' : 'Tersedia' }}
                                                </span>
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-3 py-8 text-center text-gray-400">
                                            Tidak ada data barang.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="bg-gray-200 px-4 py-2 border border-t-0 border-gray-300">
                        <span class="text-sm font-medium">Total data = {{ number_format($items->count(), 0, ',', '.') }}</span>
                    </div>
                </div>


            @endif
        </div>
    </div>

    @if(auth()->user()->isKepalaGudang())
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const analytics = @json($analytics);

            const palette = [
                '#3B82F6', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6',
                '#EC4899', '#06B6D4', '#F97316', '#84CC16', '#6366F1',
                '#14B8A6', '#A855F7', '#F43F5E', '#22C55E', '#0EA5E9'
            ];

            // 1. Line Chart - Stock Movement Trend
            const ctxLine = document.getElementById('stockMovementChart');
            if (ctxLine) {
                new Chart(ctxLine, {
                    type: 'line',
                    data: {
                        labels: analytics.labels,
                        datasets: [
                            {
                                label: 'Barang Masuk',
                                data: analytics.dataIn,
                                borderColor: '#10B981',
                                backgroundColor: 'rgba(16, 185, 129, 0.15)',
                                borderWidth: 2,
                                fill: true,
                                tension: 0.4,
                                pointRadius: 3,
                                pointHoverRadius: 6
                            },
                            {
                                label: 'Barang Keluar',
                                data: analytics.dataOut,
                                borderColor: '#EF4444',
                                backgroundColor: 'rgba(239, 68, 68, 0.15)',
                                borderWidth: 2,
                                fill: true,
                                tension: 0.4,
                                pointRadius: 3,
                                pointHoverRadius: 6
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'top' },
                            tooltip: { mode: 'index', intersect: false }
                        },
                        scales: {
                            y: { beginAtZero: true, ticks: { precision: 0 } }
                        }
                    }
                });
            }

            // 2. Bar Chart - Top 10 Items
            const ctxBar = document.getElementById('topItemsChart');
            if (ctxBar) {
                if (analytics.topItemsLabels.length > 0) {
                    new Chart(ctxBar, {
                        type: 'bar',
                        data: {
                            labels: analytics.topItemsLabels,
                            datasets: [{
                                label: 'Jumlah Keluar',
                                data: analytics.topItemsData,
                                backgroundColor: palette.slice(0, analytics.topItemsLabels.length),
                                borderRadius: 6
                            }]
                        },
                        options: {
                            indexAxis: 'y',
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: { legend: { display: false } },
                            scales: { x: { beginAtZero: true, ticks: { precision: 0 } } }
                        }
                    });
                } else {
                    ctxBar.parentElement.innerHTML = '<div class="text-center text-gray-500 py-12">Belum ada data transaksi keluar</div>';
                }
            }

            // 3. Doughnut Chart - Stock per Category
            const ctxDoughnut = document.getElementById('categoryChart');
            if (ctxDoughnut) {
                if (analytics.categoryLabels.length > 0) {
                    new Chart(ctxDoughnut, {
                        type: 'doughnut',
                        data: {
                            labels: analytics.categoryLabels,
                            datasets: [{
                                data: analytics.categoryData,
                                backgroundColor: palette.slice(0, analytics.categoryLabels.length),
                                borderWidth: 2,
                                borderColor: '#fff'
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { position: 'right' }
                            }
                        }
                    });
                } else {
                    ctxDoughnut.parentElement.innerHTML = '<div class="text-center text-gray-500 py-12">Belum ada data kategori</div>';
                }
            }

            // 4. Pie Chart - Request Status
            const ctxPie = document.getElementById('requestStatusChart');
            if (ctxPie) {
                const total = analytics.requestData.reduce((a, b) => a + b, 0);
                if (total > 0) {
                    new Chart(ctxPie, {
                        type: 'pie',
                        data: {
                            labels: analytics.requestLabels,
                            datasets: [{
                                data: analytics.requestData,
                                backgroundColor: ['#F59E0B', '#10B981', '#EF4444'],
                                borderWidth: 2,
                                borderColor: '#fff'
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { position: 'bottom' }
                            }
                        }
                    });
                } else {
                    ctxPie.parentElement.innerHTML = '<div class="text-center text-gray-500 py-12">Belum ada permintaan</div>';
                }
            }
        });
    </script>
    @endif
</x-app-layout>
