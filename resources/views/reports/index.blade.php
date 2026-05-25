<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Page Header -->
            <div style="display: flex; flex-direction: column; gap: 0.5rem; margin-bottom: 1.5rem;">
                <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.75rem; color: #6B7280;">
                    <a href="{{ route('dashboard') }}" style="color: #6B7280; text-decoration: none;" onmouseover="this.style.color='#3B82F6'" onmouseout="this.style.color='#6B7280'">Dashboard</a>
                    <svg style="width: 0.875rem; height: 0.875rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    <span style="color: #111827; font-weight: 500;">Laporan</span>
                </div>
                <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
                    <div>
                        <h1 style="font-size: 1.75rem; font-weight: 700; color: #111827; margin: 0; letter-spacing: -0.025em;">Laporan Transaksi & Notifikasi</h1>
                        <p style="font-size: 0.875rem; color: #6B7280; margin: 0.25rem 0 0;">Riwayat lengkap transaksi barang, stok opname, dan semua notifikasi sistem.</p>
                    </div>
                    @auth
                    @if(auth()->user()->isKepalaGudang())
                    <a href="{{ route('reports.export', request()->all()) }}" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.625rem 1rem; background: linear-gradient(135deg, #10B981, #059669); color: white; text-decoration: none; border-radius: 0.5rem; font-size: 0.875rem; font-weight: 600; box-shadow: 0 2px 6px rgba(16,185,129,0.3); transition: all 0.15s;" onmouseover="this.style.transform='translateY(-1px)'" onmouseout="this.style.transform='none'">
                        <svg style="width: 1rem; height: 1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        Export Excel
                    </a>
                    @endif
                    @endauth
                </div>
            </div>

            <!-- Filter Card -->
            <div style="background: white; border: 1px solid #E5E7EB; border-radius: 0.75rem; padding: 1.25rem; margin-bottom: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
                <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem;">
                    <svg style="width: 1rem; height: 1rem; color: #6366F1;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                    <h3 style="font-size: 0.875rem; font-weight: 600; color: #111827; margin: 0;">Filter Laporan</h3>
                </div>
                <form method="GET" action="{{ route('reports.index') }}" style="display: flex; flex-wrap: wrap; gap: 0.875rem; align-items: end;">
                    <div style="flex: 1; min-width: 160px;">
                        <label style="display: block; font-size: 0.75rem; font-weight: 600; color: #374151; margin-bottom: 0.375rem;">Dari Tanggal</label>
                        <input type="date" name="from" value="{{ request('from') }}" style="width: 100%; padding: 0.5rem 0.75rem; border: 1px solid #E5E7EB; border-radius: 0.5rem; font-size: 0.875rem; outline: none;" onfocus="this.style.borderColor='#6366F1'; this.style.boxShadow='0 0 0 3px rgba(99,102,241,0.1)'" onblur="this.style.borderColor='#E5E7EB'; this.style.boxShadow='none'">
                    </div>
                    <div style="flex: 1; min-width: 160px;">
                        <label style="display: block; font-size: 0.75rem; font-weight: 600; color: #374151; margin-bottom: 0.375rem;">Sampai Tanggal</label>
                        <input type="date" name="to" value="{{ request('to') }}" style="width: 100%; padding: 0.5rem 0.75rem; border: 1px solid #E5E7EB; border-radius: 0.5rem; font-size: 0.875rem; outline: none;" onfocus="this.style.borderColor='#6366F1'; this.style.boxShadow='0 0 0 3px rgba(99,102,241,0.1)'" onblur="this.style.borderColor='#E5E7EB'; this.style.boxShadow='none'">
                    </div>
                    <div style="flex: 1; min-width: 140px;">
                        <label style="display: block; font-size: 0.75rem; font-weight: 600; color: #374151; margin-bottom: 0.375rem;">Jenis Transaksi</label>
                        <select name="type" style="width: 100%; padding: 0.5rem 0.75rem; border: 1px solid #E5E7EB; border-radius: 0.5rem; font-size: 0.875rem; background: white; cursor: pointer; outline: none;">
                            <option value="">Semua Transaksi</option>
                            <option value="in" {{ request('type') == 'in' ? 'selected' : '' }}>📥 Barang Masuk</option>
                            <option value="out" {{ request('type') == 'out' ? 'selected' : '' }}>📤 Barang Keluar</option>
                        </select>
                    </div>
                    <div style="display: flex; gap: 0.5rem;">
                        <button type="submit" style="display: inline-flex; align-items: center; gap: 0.375rem; padding: 0.5rem 1rem; background: linear-gradient(135deg, #6366F1, #4F46E5); color: white; border: none; border-radius: 0.5rem; font-size: 0.875rem; font-weight: 600; cursor: pointer; box-shadow: 0 2px 6px rgba(99,102,241,0.3);">
                            <svg style="width: 1rem; height: 1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                            Filter
                        </button>
                        @if(request('from') || request('to') || request('type'))
                        <a href="{{ route('reports.index') }}" style="display: inline-flex; align-items: center; padding: 0.5rem 1rem; background: white; color: #6B7280; border: 1px solid #E5E7EB; border-radius: 0.5rem; font-size: 0.875rem; font-weight: 500; text-decoration: none;">
                            Reset
                        </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Data Table Card -->
            <div style="background: white; border: 1px solid #E5E7EB; border-radius: 0.75rem; box-shadow: 0 1px 3px rgba(0,0,0,0.05); overflow: hidden;">
                <div style="padding: 1rem 1.25rem; border-bottom: 1px solid #E5E7EB; display: flex; align-items: center; gap: 0.625rem; background: #F9FAFB;">
                    <div style="width: 2rem; height: 2rem; border-radius: 0.5rem; background: linear-gradient(135deg, #6366F1, #4F46E5); display: flex; align-items: center; justify-content: center;">
                        <svg style="width: 1rem; height: 1rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v1a1 1 0 001 1h4a1 1 0 001-1v-1m3-2V8a2 2 0 00-2-2H8a2 2 0 00-2 2v7m3-2h6"></path></svg>
                    </div>
                    <div>
                        <h3 style="font-size: 0.9375rem; font-weight: 600; color: #111827; margin: 0;">Data Pergerakan Stok</h3>
                        <p style="font-size: 0.75rem; color: #6B7280; margin: 0;">{{ $movements->total() ?? $movements->count() }} transaksi tercatat</p>
                    </div>
                </div>

                @if($movements->count() > 0)
                    <div style="overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse;">
                            <thead>
                                <tr style="background: #F9FAFB; border-bottom: 1px solid #E5E7EB;">
                                    <th style="padding: 0.75rem 1rem; text-align: left; font-weight: 600; font-size: 0.6875rem; text-transform: uppercase; letter-spacing: 0.05em; color: #6B7280;">Tanggal</th>
                                    <th style="padding: 0.75rem 1rem; text-align: left; font-weight: 600; font-size: 0.6875rem; text-transform: uppercase; letter-spacing: 0.05em; color: #6B7280;">Barang</th>
                                    <th style="padding: 0.75rem 1rem; text-align: left; font-weight: 600; font-size: 0.6875rem; text-transform: uppercase; letter-spacing: 0.05em; color: #6B7280;">Supplier</th>
                                    <th style="padding: 0.75rem 1rem; text-align: center; font-weight: 600; font-size: 0.6875rem; text-transform: uppercase; letter-spacing: 0.05em; color: #6B7280;">Jenis</th>
                                    <th style="padding: 0.75rem 1rem; text-align: center; font-weight: 600; font-size: 0.6875rem; text-transform: uppercase; letter-spacing: 0.05em; color: #6B7280;">Jumlah</th>
                                    <th style="padding: 0.75rem 1rem; text-align: center; font-weight: 600; font-size: 0.6875rem; text-transform: uppercase; letter-spacing: 0.05em; color: #6B7280;">Stok (Awal → Akhir)</th>
                                    <th style="padding: 0.75rem 1rem; text-align: left; font-weight: 600; font-size: 0.6875rem; text-transform: uppercase; letter-spacing: 0.05em; color: #6B7280;">User/Sumber</th>
                                    <th style="padding: 0.75rem 1rem; text-align: left; font-weight: 600; font-size: 0.6875rem; text-transform: uppercase; letter-spacing: 0.05em; color: #6B7280;">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($movements as $log)
                                    @if(isset($log->log_type) && $log->log_type === 'notification')
                                        {{-- Notification Row --}}
                                        <tr style="border-bottom: 1px solid #F3F4F6; background: #FFFBEB; transition: background 0.15s;" onmouseover="this.style.background='#FEF3C7'" onmouseout="this.style.background='#FFFBEB'">
                                            <td style="padding: 0.875rem 1rem;">
                                                <div style="font-size: 0.8125rem; color: #111827; font-weight: 500;">{{ $log->created_at->format('d M Y') }}</div>
                                                <div style="font-size: 0.6875rem; color: #9CA3AF;">{{ $log->created_at->format('H:i') }}</div>
                                            </td>
                                            <td style="padding: 0.875rem 1rem;" colspan="2">
                                                <div style="font-weight: 700; color: #92400E; font-size: 0.875rem;">🔔 {{ $log->title }}</div>
                                                <div style="font-size: 0.75rem; color: #B45309;">Sistem Notifikasi</div>
                                            </td>
                                            <td style="padding: 0.875rem 1rem; text-align: center;">
                                                <span style="display: inline-flex; align-items: center; gap: 0.25rem; padding: 0.25rem 0.625rem; background: #FDE68A; color: #92400E; border-radius: 9999px; font-size: 0.6875rem; font-weight: 700; text-transform: uppercase;">
                                                    Event
                                                </span>
                                            </td>
                                            <td style="padding: 0.875rem 1rem; text-align: center;" colspan="2">
                                                <span style="color: #9CA3AF;">—</span>
                                            </td>
                                            <td style="padding: 0.875rem 1rem;">
                                                <div style="display: flex; align-items: center; gap: 0.5rem;">
                                                    <div style="width: 1.75rem; height: 1.75rem; min-width: 1.75rem; flex-shrink: 0; border-radius: 9999px; background: linear-gradient(135deg, #F59E0B, #D97706); display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 0.6875rem;">
                                                        {{ strtoupper(substr($log->user?->name ?? 'S', 0, 1)) }}
                                                    </div>
                                                    <div style="font-size: 0.8125rem; color: #111827;">{{ $log->user?->name ?? 'Sistem' }}</div>
                                                </div>
                                            </td>
                                            <td style="padding: 0.875rem 1rem; color: #92400E; font-size: 0.8125rem; max-width: 280px; font-style: italic;">
                                                {{ $log->message }}
                                            </td>
                                        </tr>
                                    @else
                                        {{-- Movement Row --}}
                                        <tr style="border-bottom: 1px solid #F3F4F6; transition: background 0.15s;" onmouseover="this.style.background='#F9FAFB'" onmouseout="this.style.background='transparent'">
                                            <td style="padding: 0.875rem 1rem;">
                                                <div style="font-size: 0.8125rem; color: #111827; font-weight: 500;">{{ $log->created_at->format('d M Y') }}</div>
                                                <div style="font-size: 0.6875rem; color: #9CA3AF;">{{ $log->created_at->format('H:i') }}</div>
                                            </td>
                                            <td style="padding: 0.875rem 1rem;">
                                                <div style="font-weight: 600; color: #111827; font-size: 0.875rem;">{{ $log->item->nama_barang }}</div>
                                            </td>
                                            <td style="padding: 0.875rem 1rem;">
                                                <div style="font-size: 0.8125rem; color: #4B5563; font-weight: 500;">{{ $log->batch?->supplier?->nama_supplier ?? '-' }}</div>
                                                @if($log->batch?->supplier?->kode_supplier)
                                                    <div style="font-size: 0.625rem; color: #9CA3AF; font-family: 'Courier New', monospace; text-transform: uppercase;">{{ $log->batch->supplier->kode_supplier }}</div>
                                                @endif
                                            </td>
                                            <td style="padding: 0.875rem 1rem; text-align: center;">
                                                @if($log->type == 'in')
                                                    <span style="display: inline-flex; align-items: center; gap: 0.25rem; padding: 0.25rem 0.625rem; background: #D1FAE5; color: #059669; border-radius: 9999px; font-size: 0.75rem; font-weight: 600;">
                                                        <svg style="width: 0.75rem; height: 0.75rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
                                                        Masuk
                                                    </span>
                                                @else
                                                    <span style="display: inline-flex; align-items: center; gap: 0.25rem; padding: 0.25rem 0.625rem; background: #FEE2E2; color: #DC2626; border-radius: 9999px; font-size: 0.75rem; font-weight: 600;">
                                                        <svg style="width: 0.75rem; height: 0.75rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
                                                        Keluar
                                                    </span>
                                                @endif
                                            </td>
                                            <td style="padding: 0.875rem 1rem; text-align: center;">
                                                <span style="font-weight: 700; color: #111827; font-size: 0.875rem;">{{ number_format($log->quantity, 0, ',', '.') }}</span>
                                                <span style="font-size: 0.6875rem; color: #9CA3AF;"> {{ $log->item->satuan ?? '' }}</span>
                                            </td>
                                            <td style="padding: 0.875rem 1rem; text-align: center;">
                                                <div style="font-size: 0.75rem; color: #6B7280;">
                                                    {{ number_format($log->stock_before, 0, ',', '.') }} → <span style="font-weight: 600; color: #111827;">{{ number_format($log->stock_after, 0, ',', '.') }}</span>
                                                </div>
                                            </td>
                                            <td style="padding: 0.875rem 1rem;">
                                                @if($log->reference_type === 'request' && $log->requestUser())
                                                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                                                        <div style="width: 1.75rem; height: 1.75rem; min-width: 1.75rem; flex-shrink: 0; border-radius: 9999px; background: linear-gradient(135deg, #F97316, #EA580C); display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 0.6875rem;">
                                                            {{ strtoupper(substr($log->requestUser()->name, 0, 1)) }}
                                                        </div>
                                                        <div>
                                                            <div style="font-size: 0.8125rem; color: #111827; font-weight: 500;">{{ $log->requestUser()->name }}</div>
                                                            <div style="font-size: 0.625rem; color: #F97316; font-weight: 600;">REQ: {{ $log->reference_code }}</div>
                                                        </div>
                                                    </div>
                                                @elseif($log->reference_type === 'opname')
                                                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                                                        <div style="width: 1.75rem; height: 1.75rem; min-width: 1.75rem; flex-shrink: 0; border-radius: 9999px; background: linear-gradient(135deg, #14B8A6, #0D9488); display: flex; align-items: center; justify-content: center;">
                                                            <svg style="width: 0.875rem; height: 0.875rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"></path></svg>
                                                        </div>
                                                        <div>
                                                            <div style="font-size: 0.8125rem; color: #111827; font-weight: 500;">Sistem</div>
                                                            <div style="font-size: 0.625rem; color: #14B8A6; font-weight: 600;">OPNAME: {{ $log->reference_code }}</div>
                                                        </div>
                                                    </div>
                                                @elseif($log->reference_type === 'expiry_deduction')
                                                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                                                        <div style="width: 1.75rem; height: 1.75rem; min-width: 1.75rem; flex-shrink: 0; border-radius: 9999px; background: linear-gradient(135deg, #6366F1, #4F46E5); display: flex; align-items: center; justify-content: center;">
                                                            <svg style="width: 0.875rem; height: 0.875rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                                        </div>
                                                        <div>
                                                            <div style="font-size: 0.8125rem; color: #111827; font-weight: 500;">Sistem</div>
                                                            <div style="font-size: 0.625rem; color: #6366F1; font-weight: 600;">AUTO: {{ $log->reference_code }}</div>
                                                        </div>
                                                    </div>
                                                @elseif($log->reference_type === 'retur')
                                                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                                                        <div style="width: 1.75rem; height: 1.75rem; min-width: 1.75rem; flex-shrink: 0; border-radius: 9999px; background: linear-gradient(135deg, #EF4444, #B91C1C); display: flex; align-items: center; justify-content: center;">
                                                            <svg style="width: 0.875rem; height: 0.875rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 15v-1a4 4 0 00-4-4H8m0 0l3 3m-3-3l3-3"></path></svg>
                                                        </div>
                                                        <div>
                                                            <div style="font-size: 0.8125rem; color: #111827; font-weight: 500;">{{ $log->user?->name ?? 'Sistem' }}</div>
                                                            <div style="font-size: 0.625rem; color: #EF4444; font-weight: 600;">RETUR</div>
                                                        </div>
                                                    </div>
                                                @else
                                                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                                                        <div style="width: 1.75rem; height: 1.75rem; min-width: 1.75rem; flex-shrink: 0; border-radius: 9999px; background: linear-gradient(135deg, #3B82F6, #2563EB); display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 0.6875rem;">
                                                            {{ strtoupper(substr($log->user?->name ?? 'S', 0, 1)) }}
                                                        </div>
                                                        <div style="font-size: 0.8125rem; color: #111827;">{{ $log->user?->name ?? 'Sistem' }}</div>
                                                    </div>
                                                @endif
                                            </td>
                                            <td style="padding: 0.875rem 1rem; color: #6B7280; font-size: 0.8125rem; max-width: 280px;">
                                                {{ $log->description ?? '—' }}
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div style="padding: 0.875rem 1.25rem; border-top: 1px solid #E5E7EB; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.75rem; background: #F9FAFB;">
                        <p style="font-size: 0.8125rem; color: #6B7280; margin: 0;">
                            Menampilkan <strong style="color: #111827;">{{ $movements->firstItem() }}</strong> – <strong style="color: #111827;">{{ $movements->lastItem() }}</strong> dari <strong style="color: #111827;">{{ $movements->total() }}</strong> hasil
                        </p>
                        <div>
                            {{ $movements->links() }}
                        </div>
                    </div>
                @else
                    <div style="padding: 4rem 2rem; text-align: center;">
                        <div style="width: 5rem; height: 5rem; margin: 0 auto 1rem; border-radius: 9999px; background: linear-gradient(135deg, #EEF2FF, #DBEAFE); display: flex; align-items: center; justify-content: center;">
                            <svg style="width: 2.5rem; height: 2.5rem; color: #6366F1;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v1a1 1 0 001 1h4a1 1 0 001-1v-1m3-2V8a2 2 0 00-2-2H8a2 2 0 00-2 2v7m3-2h6"></path></svg>
                        </div>
                        <h3 style="font-size: 1rem; font-weight: 600; color: #111827; margin: 0 0 0.25rem;">Belum Ada Data Laporan</h3>
                        <p style="font-size: 0.875rem; color: #6B7280; margin: 0 0 1rem;">{{ request('from') || request('to') || request('type') ? 'Tidak ada transaksi yang sesuai dengan filter Anda.' : 'Belum ada transaksi barang masuk atau keluar.' }}</p>
                        <a href="{{ route('dashboard') }}" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.625rem 1.25rem; background: linear-gradient(135deg, #6366F1, #4F46E5); color: white; text-decoration: none; border-radius: 0.5rem; font-weight: 600; font-size: 0.875rem;">
                            <svg style="width: 1rem; height: 1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3"></path></svg>
                            Kembali ke Dashboard
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
