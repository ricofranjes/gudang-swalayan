<x-app-layout>
    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div style="background: #F9FAFB; border-radius: 1rem; overflow: hidden; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04); display: flex; flex-direction: column;">
                <!-- Header with Gradient -->
                <div style="background: linear-gradient(135deg, #3B82F6, #2563EB); padding: 1rem 1.5rem; color: white; position: relative;">
                    <div style="display: flex; align-items: center; gap: 1.5rem; margin-bottom: 0.5rem;">
                        <div style="background: rgba(255,255,255,0.2); padding: 0.75rem; border-radius: 1rem;">
                            <svg style="width: 2rem; height: 2rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                        </div>
                        <div>
                            <h2 style="font-size: 1.125rem; font-weight: 800; margin: 0; letter-spacing: -0.025em;">Review Pengurangan Stok EXP</h2>
                            <p style="font-size: 1rem; opacity: 0.9; margin: 0; font-weight: 500;">No. OP{{ $movement->created_at->format('Ymd') }}{{ str_pad($movement->id, 3, '0', STR_PAD_LEFT) }}</p>
                        </div>
                    </div>
                </div>

                <div style="padding: 2rem; display: grid; grid-template-columns: repeat(3, 1fr); gap: 0.75rem;">
                    <!-- Info Cards -->
                    <div style="background: #EFF6FF; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid #DBEAFE;">
                        <label style="display: block; font-size: 0.625rem; font-weight: 700; color: #3B82F6; margin-bottom: 0.25rem; text-transform: uppercase; letter-spacing: 0.025em;">Pelaksana</label>
                        <p style="font-size: 0.875rem; font-weight: 800; color: #1E40AF; margin: 0;">Sistem</p>
                    </div>
                    <div style="background: #F5F3FF; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid #EDE9FE;">
                        <label style="display: block; font-size: 0.625rem; font-weight: 700; color: #8B5CF6; margin-bottom: 0.25rem; text-transform: uppercase; letter-spacing: 0.025em;">Gudang</label>
                        <p style="font-size: 0.875rem; font-weight: 800; color: #5B21B6; margin: 0;">Gudang UD Maju Sejahtera</p>
                    </div>
                    <div style="background: #FFF7ED; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid #FFEDD5;">
                        <label style="display: block; font-size: 0.625rem; font-weight: 700; color: #F59E0B; margin-bottom: 0.25rem; text-transform: uppercase; letter-spacing: 0.025em;">Tanggal Pelaksanaan</label>
                        <p style="font-size: 0.875rem; font-weight: 800; color: #9A3412; margin: 0;">{{ $movement->created_at->format('d/m/Y') }}</p>
                    </div>
                    <div style="background: white; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid #E5E7EB;">
                        <label style="display: block; font-size: 0.625rem; font-weight: 700; color: #6B7280; margin-bottom: 0.25rem; text-transform: uppercase; letter-spacing: 0.025em;">Supplier</label>
                        <p style="font-size: 0.875rem; font-weight: 800; color: #111827; margin: 0;">{{ $movement->items->first()->item->supplier->nama_supplier ?? '-' }}</p>
                    </div>
                    <div style="background: white; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid #E5E7EB;">
                        <label style="display: block; font-size: 0.625rem; font-weight: 700; color: #6B7280; margin-bottom: 0.25rem; text-transform: uppercase; letter-spacing: 0.025em;">Tanggal Input</label>
                        <p style="font-size: 0.875rem; font-weight: 800; color: #111827; margin: 0;">{{ $movement->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <div style="background: white; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid #E5E7EB;">
                        <label style="display: block; font-size: 0.625rem; font-weight: 700; color: #6B7280; margin-bottom: 0.25rem; text-transform: uppercase; letter-spacing: 0.025em;">Status</label>
                        <p style="font-size: 0.875rem; font-weight: 800; color: #F59E0B; margin: 0;">Approved</p>
                    </div>
                </div>

                <div style="padding: 0 2rem 2rem;">
                    <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.5rem;">
                        <svg style="width: 1.5rem; height: 1.5rem; color: #6B7280;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                        <h3 style="font-size: 1.25rem; font-weight: 800; color: #111827; margin: 0;">Daftar Barang ({{ $movement->items->count() }})</h3>
                    </div>
                    
                    <div style="border: 1px solid #E5E7EB; border-radius: 1rem; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
                        <table style="width: 100%; border-collapse: collapse; font-size: 1rem;">
                            <thead style="background: #F9FAFB;">
                                <tr>
                                    <th style="padding: 1rem; text-align: left; color: #6B7280; font-weight: 700; border-bottom: 1px solid #E5E7EB; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em;">NO</th>
                                    <th style="padding: 1rem; text-align: left; color: #6B7280; font-weight: 700; border-bottom: 1px solid #E5E7EB; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em;">BARCODE</th>
                                    <th style="padding: 1rem; text-align: left; color: #6B7280; font-weight: 700; border-bottom: 1px solid #E5E7EB; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em;">NAMA BARANG</th>
                                    <th style="padding: 1rem; text-align: center; color: #6B7280; font-weight: 700; border-bottom: 1px solid #E5E7EB; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em;">STOK SISTEM</th>
                                    <th style="padding: 1rem; text-align: center; color: #6B7280; font-weight: 700; border-bottom: 1px solid #E5E7EB; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em;">STOK FISIK</th>
                                    <th style="padding: 1rem; text-align: center; color: #6B7280; font-weight: 700; border-bottom: 1px solid #E5E7EB; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em;">SELISIH</th>
                                    <th style="padding: 1rem; text-align: left; color: #6B7280; font-weight: 700; border-bottom: 1px solid #E5E7EB; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em;">CATATAN</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($movement->items as $index => $item)
                                    <tr style="background: white;">
                                        <td style="padding: 1.25rem 1rem; border-bottom: 1px solid #F3F4F6;">{{ $index + 1 }}</td>
                                        <td style="padding: 1.25rem 1rem; border-bottom: 1px solid #F3F4F6; font-family: monospace; color: #374151;">{{ $item->item->barcode ?? '-' }}</td>
                                        <td style="padding: 1.25rem 1rem; border-bottom: 1px solid #F3F4F6; font-weight: 700; color: #111827;">{{ $item->item->nama_barang ?? '-' }}</td>
                                        <td style="padding: 1.25rem 1rem; border-bottom: 1px solid #F3F4F6; text-align: center; color: #4B5563;">{{ number_format($item->system_qty, 0, ',', '.') }}</td>
                                        <td style="padding: 1.25rem 1rem; border-bottom: 1px solid #F3F4F6; text-align: center; font-weight: 800; color: #111827;">{{ number_format($item->physical_qty, 0, ',', '.') }}</td>
                                        <td style="padding: 1.25rem 1rem; border-bottom: 1px solid #F3F4F6; text-align: center;">
                                            <span style="background: #FEE2E2; color: #991B1B; padding: 0.375rem 0.75rem; border-radius: 0.5rem; font-weight: 700;">{{ number_format($item->physical_qty - $item->system_qty, 0, ',', '.') }}</span>
                                        </td>
                                        <td style="padding: 1.25rem 1rem; border-bottom: 1px solid #F3F4F6; color: #6B7280; font-size: 0.875rem;">{{ $item->notes }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div style="padding: 1.5rem 2rem; background: white; border-top: 1px solid #E5E7EB; display: flex; justify-content: space-between; align-items: center;">
                    <a href="{{ route('notifications.system.expired') }}" style="padding: 0.75rem 1.5rem; background: #F3F4F6; color: #374151; border: none; border-radius: 0.75rem; font-size: 1rem; font-weight: 600; text-decoration: none; display: flex; align-items: center; gap: 0.75rem; transition: all 0.2s;">
                        <svg style="width: 1.25rem; height: 1.25rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        Kembali
                    </a>
                    <div style="display: flex; align-items: center; gap: 0.75rem; color: #059669; font-weight: 700; font-size: 1rem; background: #ECFDF5; padding: 0.75rem 1.5rem; border-radius: 0.75rem; border: 1px solid #A7F3D0;">
                        <svg style="width: 1.5rem; height: 1.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Sudah Disetujui
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
