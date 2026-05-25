<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Page Header -->
            <div style="display: flex; flex-direction: column; gap: 0.5rem; margin-bottom: 1.5rem;">
                <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.75rem; color: #6B7280;">
                    <a href="{{ route('dashboard') }}" style="color: #6B7280; text-decoration: none; transition: color 0.15s;" onmouseover="this.style.color='#3B82F6'" onmouseout="this.style.color='#6B7280'">Dashboard</a>
                    <svg style="width: 0.875rem; height: 0.875rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    <span style="color: #111827; font-weight: 500;">Data Barang</span>
                </div>
                <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
                    <div>
                        <h1 style="font-size: 1.75rem; font-weight: 700; color: #111827; margin: 0; letter-spacing: -0.025em;">Data Barang</h1>
                        <p style="font-size: 0.875rem; color: #6B7280; margin: 0.25rem 0 0;">Kelola seluruh barang dan stok di gudang</p>
                    </div>
                    <div style="display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1rem; background: white; border: 1px solid #E5E7EB; border-radius: 0.625rem; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                        <div style="width: 0.5rem; height: 0.5rem; border-radius: 9999px; background: #3B82F6;"></div>
                        <span style="font-size: 0.875rem; color: #374151; font-weight: 500;">{{ number_format($items->count(), 0, ',', '.') }}</span>
                        <span style="font-size: 0.875rem; color: #6B7280;">items</span>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 0.75rem; margin-bottom: 1.25rem;">
                <button onclick="openCreateModal()" style="display: flex; align-items: center; gap: 0.625rem; padding: 0.875rem 1rem; background: linear-gradient(135deg, #3B82F6, #2563EB); color: white; border: none; border-radius: 0.625rem; font-weight: 600; font-size: 0.875rem; box-shadow: 0 2px 6px rgba(59,130,246,0.3); transition: transform 0.15s, box-shadow 0.15s; cursor: pointer;" onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(59,130,246,0.4)'" onmouseout="this.style.transform='none'; this.style.boxShadow='0 2px 6px rgba(59,130,246,0.3)'">
                    <div style="background: rgba(255,255,255,0.2); padding: 0.375rem; border-radius: 0.375rem;">
                        <svg style="width: 1rem; height: 1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                    </div>
                    <div style="line-height: 1.2;">
                        <div>Input Barang</div>
                        <div style="font-size: 0.6875rem; opacity: 0.85; font-weight: 400;">Tambah barang baru</div>
                    </div>
                </button>

                <a href="{{ route('stock.form') }}" style="display: flex; align-items: center; gap: 0.625rem; padding: 0.875rem 1rem; background: linear-gradient(135deg, #10B981, #059669); color: white; text-decoration: none; border-radius: 0.625rem; font-weight: 600; font-size: 0.875rem; box-shadow: 0 2px 6px rgba(16,185,129,0.3); transition: transform 0.15s, box-shadow 0.15s;" onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(16,185,129,0.4)'" onmouseout="this.style.transform='none'; this.style.boxShadow='0 2px 6px rgba(16,185,129,0.3)'">
                    <div style="background: rgba(255,255,255,0.2); padding: 0.375rem; border-radius: 0.375rem;">
                        <svg style="width: 1rem; height: 1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                    </div>
                    <div style="line-height: 1.2;">
                        <div>Tambah Stok</div>
                        <div style="font-size: 0.6875rem; opacity: 0.85; font-weight: 400;">Stok masuk</div>
                    </div>
                </a>

                <a href="{{ route('stock.retur.form') }}" style="display: flex; align-items: center; gap: 0.625rem; padding: 0.875rem 1rem; background: linear-gradient(135deg, #F97316, #EA580C); color: white; text-decoration: none; border-radius: 0.625rem; font-weight: 600; font-size: 0.875rem; box-shadow: 0 2px 6px rgba(249,115,22,0.3); transition: transform 0.15s, box-shadow 0.15s;" onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(249,115,22,0.4)'" onmouseout="this.style.transform='none'; this.style.boxShadow='0 2px 6px rgba(249,115,22,0.3)'">
                    <div style="background: rgba(255,255,255,0.2); padding: 0.375rem; border-radius: 0.375rem;">
                        <svg style="width: 1rem; height: 1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path></svg>
                    </div>
                    <div style="line-height: 1.2;">
                        <div>Retur Barang</div>
                        <div style="font-size: 0.6875rem; opacity: 0.85; font-weight: 400;">Stok keluar</div>
                    </div>
                </a>

                <a href="{{ route('items.export') }}" style="display: flex; align-items: center; gap: 0.625rem; padding: 0.875rem 1rem; background: linear-gradient(135deg, #14B8A6, #0D9488); color: white; text-decoration: none; border-radius: 0.625rem; font-weight: 600; font-size: 0.875rem; box-shadow: 0 2px 6px rgba(20,184,166,0.3); transition: transform 0.15s, box-shadow 0.15s;" onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(20,184,166,0.4)'" onmouseout="this.style.transform='none'; this.style.boxShadow='0 2px 6px rgba(20,184,166,0.3)'">
                    <div style="background: rgba(255,255,255,0.2); padding: 0.375rem; border-radius: 0.375rem;">
                        <svg style="width: 1rem; height: 1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <div style="line-height: 1.2;">
                        <div>Export Excel</div>
                        <div style="font-size: 0.6875rem; opacity: 0.85; font-weight: 400;">Download laporan</div>
                    </div>
                </a>

            </div>

            <!-- Filter Section -->
            <div style="background: white; border: 1px solid #E5E7EB; border-radius: 0.75rem; padding: 1rem; margin-bottom: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
                <div style="display: flex; flex-wrap: wrap; gap: 0.75rem; align-items: center;">
                    <div style="position: relative; flex: 1; min-width: 280px;">
                        <svg style="position: absolute; left: 0.875rem; top: 50%; transform: translateY(-50%); width: 1rem; height: 1rem; color: #9CA3AF;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        <input type="text"
                               id="searchInput"
                               name="q"
                               value="{{ request('q') }}"
                               placeholder="Cari berdasarkan nama, barcode, atau kode..."
                               style="width: 100%; padding: 0.625rem 0.875rem 0.625rem 2.5rem; background: #F9FAFB; border: 1px solid #E5E7EB; border-radius: 0.5rem; font-size: 0.875rem; color: #111827; outline: none; transition: all 0.15s;"
                               onfocus="this.style.background='white'; this.style.borderColor='#3B82F6'; this.style.boxShadow='0 0 0 3px rgba(59,130,246,0.1)'"
                               onblur="this.style.background='#F9FAFB'; this.style.borderColor='#E5E7EB'; this.style.boxShadow='none'">
                    </div>

                    <div style="position: relative;">
                        <select id="categoryFilter"
                                name="category"
                                style="appearance: none; background: white; border: 1px solid #E5E7EB; border-radius: 0.5rem; padding: 0.625rem 2.25rem 0.625rem 0.875rem; font-size: 0.875rem; color: #111827; cursor: pointer; outline: none;">
                            <option value="">📁 Semua Kategori</option>
                            @foreach(\App\Models\Category::all() as $category)
                                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        <svg style="position: absolute; right: 0.625rem; top: 50%; transform: translateY(-50%); width: 1rem; height: 1rem; color: #9CA3AF; pointer-events: none;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>

                    @if(request('q') || request('category'))
                    <a href="{{ route('items.index') }}" style="display: inline-flex; align-items: center; gap: 0.375rem; padding: 0.5rem 0.875rem; color: #6B7280; font-size: 0.8125rem; text-decoration: none; border-radius: 0.5rem; transition: background 0.15s;" onmouseover="this.style.background='#F3F4F6'" onmouseout="this.style.background='transparent'">
                        <svg style="width: 0.875rem; height: 0.875rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        Clear filter
                    </a>
                    @endif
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
            <div style="background: white; border: 1px solid #E5E7EB; border-radius: 0.75rem; box-shadow: 0 1px 3px rgba(0,0,0,0.05); overflow: hidden;">
                <!-- Card Header -->
                <div style="padding: 1rem 1.25rem; border-bottom: 1px solid #E5E7EB; display: flex; align-items: center; justify-content: space-between; background: #F9FAFB;">
                    <div style="display: flex; align-items: center; gap: 0.625rem;">
                        <div style="width: 2rem; height: 2rem; border-radius: 0.5rem; background: linear-gradient(135deg, #3B82F6, #2563EB); display: flex; align-items: center; justify-content: center;">
                            <svg style="width: 1rem; height: 1rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        </div>
                        <div>
                            <h3 style="font-size: 0.9375rem; font-weight: 600; color: #111827; margin: 0;">Daftar Barang</h3>
                            <p style="font-size: 0.75rem; color: #6B7280; margin: 0;">Total {{ number_format($items->count(), 0, ',', '.') }} item terdaftar</p>
                        </div>
                    </div>
                </div>

                @if($items->count())
                    <div style="overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse;">
                            <thead>
                                <tr style="background: #F9FAFB; border-bottom: 1px solid #E5E7EB;">
                                    <th style="padding: 0.75rem 1rem; text-align: left; font-weight: 600; font-size: 0.6875rem; text-transform: uppercase; letter-spacing: 0.05em; color: #6B7280;">Barcode</th>
                                    <th style="padding: 0.75rem 1rem; text-align: left; font-weight: 600; font-size: 0.6875rem; text-transform: uppercase; letter-spacing: 0.05em; color: #6B7280;">Nama Barang</th>
                                    <th style="padding: 0.75rem 1rem; text-align: left; font-weight: 600; font-size: 0.6875rem; text-transform: uppercase; letter-spacing: 0.05em; color: #6B7280;">Supplier</th>
                                    <th style="padding: 0.75rem 1rem; text-align: left; font-weight: 600; font-size: 0.6875rem; text-transform: uppercase; letter-spacing: 0.05em; color: #6B7280;">Kategori</th>
                                    <th style="padding: 0.75rem 1rem; text-align: center; font-weight: 600; font-size: 0.6875rem; text-transform: uppercase; letter-spacing: 0.05em; color: #6B7280;">Satuan</th>
                                    <th style="padding: 0.75rem 1rem; text-align: center; font-weight: 600; font-size: 0.6875rem; text-transform: uppercase; letter-spacing: 0.05em; color: #6B7280;">Stok</th>
                                    <th style="padding: 0.75rem 1rem; text-align: center; font-weight: 600; font-size: 0.6875rem; text-transform: uppercase; letter-spacing: 0.05em; color: #6B7280;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($items as $item)
                                    @php
                                        $stock = $item->getCurrentStock();
                                        if ($stock <= 0) { $stockColor = '#DC2626'; $stockBg = '#FEE2E2'; $stockLabel = 'Habis'; }
                                        elseif ($stock < 10) { $stockColor = '#D97706'; $stockBg = '#FEF3C7'; $stockLabel = 'Rendah'; }
                                        else { $stockColor = '#059669'; $stockBg = '#D1FAE5'; $stockLabel = 'Tersedia'; }
                                    @endphp
                                    <tr style="border-bottom: 1px solid #F3F4F6; transition: background 0.15s;" onmouseover="this.style.background='#F9FAFB'" onmouseout="this.style.background='transparent'">
                                        <td style="padding: 0.875rem 1rem;">
                                            @if($item->barcode)
                                                <span style="font-family: 'Courier New', monospace; background: #F3F4F6; color: #374151; padding: 0.25rem 0.5rem; border-radius: 0.375rem; font-size: 0.75rem; font-weight: 500; display: inline-block; border: 1px solid #E5E7EB;">{{ $item->barcode }}</span>
                                            @else
                                                <span style="color: #9CA3AF; font-size: 0.875rem;">—</span>
                                            @endif
                                        </td>
                                        <td style="padding: 0.875rem 1rem;">
                                            <div style="font-weight: 600; color: #111827; font-size: 0.875rem;">{{ $item->nama_barang }}</div>
                                        </td>
                                        <td style="padding: 0.875rem 1rem; color: #6B7280; font-size: 0.875rem;">{{ $item->supplier?->nama_supplier ?? '—' }}</td>
                                        <td style="padding: 0.875rem 1rem;">
                                            @if($item->category?->name)
                                                <span style="display: inline-block; padding: 0.125rem 0.5rem; background: #EEF2FF; color: #4338CA; border-radius: 0.375rem; font-size: 0.75rem; font-weight: 500;">{{ $item->category->name }}</span>
                                            @else
                                                <span style="color: #9CA3AF; font-size: 0.875rem;">—</span>
                                            @endif
                                        </td>
                                        <td style="padding: 0.875rem 1rem; text-align: center; color: #6B7280; font-size: 0.875rem;">{{ $item->satuan }}</td>
                                        <td style="padding: 0.875rem 1rem; text-align: center;">
                                            <div style="display: inline-flex; flex-direction: column; align-items: center; gap: 0.125rem;">
                                                <span style="display: inline-flex; align-items: center; gap: 0.25rem; padding: 0.25rem 0.625rem; background: {{ $stockBg }}; color: {{ $stockColor }}; border-radius: 9999px; font-size: 0.8125rem; font-weight: 700;">
                                                    {{ number_format($stock, 0, ',', '.') }}
                                                </span>
                                                <span style="font-size: 0.625rem; color: {{ $stockColor }}; font-weight: 500;">{{ $stockLabel }}</span>
                                            </div>
                                        </td>
                                        <td style="padding: 0.875rem 0.75rem;">
                                            <div style="display: flex; justify-content: center; gap: 0.25rem;">
                                                <button type="button" onclick="openBatchModal({{ $item->id }})" style="display: inline-flex; align-items: center; justify-content: center; width: 2rem; height: 2rem; color: #7C3AED; background: #F5F3FF; border: 1px solid #DDD6FE; border-radius: 0.375rem; cursor: pointer; transition: all 0.15s;" title="Lihat Batch & Expiry" onmouseover="this.style.background='#7C3AED'; this.style.color='white'" onmouseout="this.style.background='#F5F3FF'; this.style.color='#7C3AED'">
                                                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                </button>
                                                <a href="{{ route('items.edit', $item->id) }}" style="display: inline-flex; align-items: center; justify-content: center; width: 2rem; height: 2rem; color: #2563EB; background: #EFF6FF; border: 1px solid #BFDBFE; border-radius: 0.375rem; text-decoration: none; transition: all 0.15s;" title="Edit" onmouseover="this.style.background='#2563EB'; this.style.color='white'" onmouseout="this.style.background='#EFF6FF'; this.style.color='#2563EB'">
                                                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                                </a>
                                                <form action="{{ route('items.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus item ini?')" style="display: inline; margin: 0;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" style="display: inline-flex; align-items: center; justify-content: center; width: 2rem; height: 2rem; color: #DC2626; background: #FEF2F2; border: 1px solid #FECACA; border-radius: 0.375rem; cursor: pointer; transition: all 0.15s;" title="Hapus" onmouseover="this.style.background='#DC2626'; this.style.color='white'" onmouseout="this.style.background='#FEF2F2'; this.style.color='#DC2626'">
                                                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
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
                    <div style="padding: 4rem 2rem; text-align: center;">
                        <div style="width: 5rem; height: 5rem; margin: 0 auto 1rem; border-radius: 9999px; background: linear-gradient(135deg, #EEF2FF, #DBEAFE); display: flex; align-items: center; justify-content: center;">
                            <svg style="width: 2.5rem; height: 2.5rem; color: #6366F1;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                            </svg>
                        </div>
                        <h3 style="font-size: 1rem; font-weight: 600; color: #111827; margin: 0 0 0.25rem;">Tidak Ada Data Barang</h3>
                        <p style="font-size: 0.875rem; color: #6B7280; margin: 0 0 1.25rem;">{{ request('q') || request('category') ? 'Tidak ada barang yang sesuai dengan filter Anda.' : 'Belum ada barang yang terdaftar di sistem.' }}</p>
                        <button onclick="openCreateModal()" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.625rem 1.25rem; background: linear-gradient(135deg, #3B82F6, #2563EB); color: white; border: none; border-radius: 0.5rem; font-weight: 600; font-size: 0.875rem; box-shadow: 0 2px 6px rgba(59,130,246,0.3); cursor: pointer;">
                            <svg style="width: 1rem; height: 1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            Tambah Barang Baru
                        </button>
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
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Supplier</th>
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

    <!-- MODAL CREATE ITEM -->
    <div id="createModalOverlay" class="fixed inset-0 bg-black/50 z-40 hidden backdrop-blur-sm transition-opacity"></div>
    <div id="createModal" class="fixed inset-0 z-50 flex items-center justify-center hidden pointer-events-none">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl mx-4 max-h-[90vh] overflow-y-auto pointer-events-auto border border-gray-200">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4 rounded-t-xl flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-white flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Tambah Barang Baru
                    </h3>
                    <p class="text-blue-100 text-sm mt-1">Masukkan data barang baru ke sistem</p>
                </div>
                <button onclick="closeCreateModal()" class="text-white/80 hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Form -->
            <div class="p-6">
                <div id="createErrorContainer" class="hidden mb-4 bg-red-50 border border-red-200 rounded-lg p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-red-800">Terjadi kesalahan</h3>
                            <div class="mt-2 text-sm text-red-700" id="createErrorList"></div>
                        </div>
                    </div>
                </div>

                <form id="createItemForm" onsubmit="submitCreateForm(event)">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Barcode -->
                        <div>
                            <label for="modalBarcode" class="block text-sm font-medium text-gray-700 mb-2">
                                Barcode <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="modalBarcode" name="barcode" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                placeholder="Masukkan barcode" required autofocus>
                        </div>

                        <!-- Nama Barang -->
                        <div>
                            <label for="modalNamaBarang" class="block text-sm font-medium text-gray-700 mb-2">
                                Nama Barang <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="modalNamaBarang" name="nama_barang" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                placeholder="Masukkan nama barang" required>
                        </div>

                        <!-- Kategori -->
                        <div>
                            <label for="modalCategory" class="block text-sm font-medium text-gray-700 mb-2">
                                Kategori
                            </label>
                            <select id="modalCategory" name="category_id" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Satuan -->
                        <div>
                            <label for="modalSatuan" class="block text-sm font-medium text-gray-700 mb-2">
                                Satuan <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="modalSatuan" name="satuan" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                placeholder="Contoh: pcs, box, dus" required>
                        </div>


                    </div>

                    <!-- Form Actions -->
                    <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                        <button type="button" onclick="closeCreateModal()" 
                            class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200">
                            Batal
                        </button>
                        <button type="submit" id="submitBtn"
                            class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200 shadow-sm flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span id="submitBtnText">Simpan</span>
                        </button>
                    </div>
                </form>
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
        document.getElementById('modalTotalStock').textContent = data.total_stock.toLocaleString('id-ID');

        // Summary cards
        document.getElementById('expiredStock').textContent = (data.expired_stock || 0).toLocaleString('id-ID') + ' ' + data.item.satuan;
        document.getElementById('expiredCount').textContent = (data.expired_count || 0).toLocaleString('id-ID') + ' batch';
        document.getElementById('nearExpiryStock').textContent = (data.near_expiry_stock || 0).toLocaleString('id-ID') + ' ' + data.item.satuan;
        document.getElementById('nearExpiryCount').textContent = (data.near_expiry_count || 0).toLocaleString('id-ID') + ' batch';
        document.getElementById('goodStock').textContent = (data.good_stock || 0).toLocaleString('id-ID') + ' ' + data.item.satuan;
        document.getElementById('goodCount').textContent = (data.good_count || 0).toLocaleString('id-ID') + ' batch';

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
                    '<td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600"><div class="font-bold">' + (b.supplier_name || '-') + '</div><div class="text-[10px] text-gray-400 font-mono uppercase">' + (b.supplier_kode || '') + '</div></td>' +
                    '<td class="px-4 py-3 whitespace-nowrap text-sm">' + expiryText + '</td>' +
                    '<td class="px-4 py-3 whitespace-nowrap text-center text-sm text-gray-600">' + b.quantity.toLocaleString('id-ID') + ' ' + data.item.satuan + '</td>' +
                    '<td class="px-4 py-3 whitespace-nowrap text-center"><span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold ' + (b.is_expired ? 'bg-red-100 text-red-800' : (b.is_near_expiry ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800')) + '">' + b.quantity_remaining.toLocaleString('id-ID') + ' ' + data.item.satuan + '</span></td>' +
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
    if (e.key === 'Escape') {
        closeBatchModal();
        closeCreateModal();
    }
});

// === MODAL CREATE ITEM ===
function openCreateModal() {
    const modal = document.getElementById('createModal');
    const overlay = document.getElementById('createModalOverlay');
    
    // Reset form
    document.getElementById('createItemForm').reset();
    document.getElementById('createErrorContainer').classList.add('hidden');
    
    // Show modal
    modal.classList.remove('hidden');
    overlay.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    
    // Focus on barcode input
    setTimeout(() => {
        document.getElementById('modalBarcode').focus();
    }, 100);
}

function closeCreateModal() {
    const modal = document.getElementById('createModal');
    const overlay = document.getElementById('createModalOverlay');
    
    modal.classList.add('hidden');
    overlay.classList.add('hidden');
    document.body.style.overflow = '';
}

function submitCreateForm(event) {
    event.preventDefault();
    
    const form = document.getElementById('createItemForm');
    const formData = new FormData(form);
    const submitBtn = document.getElementById('submitBtn');
    const submitBtnText = document.getElementById('submitBtnText');
    const errorContainer = document.getElementById('createErrorContainer');
    const errorList = document.getElementById('createErrorList');
    
    // Show loading state
    submitBtn.disabled = true;
    submitBtnText.textContent = 'Menyimpan...';
    errorContainer.classList.add('hidden');
    
    fetch('/items', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Show success message and reload
            const successDiv = document.createElement('div');
            successDiv.className = 'fixed top-4 right-4 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg shadow-lg z-50';
            successDiv.innerHTML = `
                <div class="flex">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    ${data.message}
                </div>
            `;
            document.body.appendChild(successDiv);
            
            // Close modal and reload page
            closeCreateModal();
            setTimeout(() => {
                window.location.reload();
            }, 1000);
        } else {
            // Show errors
            errorList.innerHTML = Object.values(data.errors || {}).map(error => `<li>${error}</li>`).join('');
            errorContainer.classList.remove('hidden');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        errorList.innerHTML = '<li>Terjadi kesalahan server. Silakan coba lagi.</li>';
        errorContainer.classList.remove('hidden');
    })
    .finally(() => {
        // Reset button state
        submitBtn.disabled = false;
        submitBtnText.textContent = 'Simpan';
    });
}

// Close on overlay click
document.getElementById('createModalOverlay').addEventListener('click', closeCreateModal);
</script>
