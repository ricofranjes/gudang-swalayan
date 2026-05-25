<x-app-layout>
    <div class="py-6 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Main Card -->
            <div class="bg-white shadow-2xl rounded-2xl border border-gray-100 overflow-hidden transform transition-all">
                
                <!-- Header Section with Gradient (Blue/Indigo like Notifications) -->
                <div class="bg-gradient-to-r from-blue-600 to-indigo-700 px-6 py-4 flex items-center justify-between">
                    <div class="flex items-center gap-5">
                        <div class="w-10 h-10 bg-white/20 backdrop-blur-md rounded-lg flex items-center justify-center text-white shadow-inner">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-lg font-bold text-white tracking-tight">Review Permintaan Barang</h2>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="text-blue-100 text-sm font-medium">No. Laporan:</span>
                                <span class="bg-white/20 px-2 py-0.5 rounded text-xs font-bold text-white uppercase tracking-wider">{{ $stockRequest->no_permintaan }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="hidden md:block">
                        <a href="{{ route('requests.index') }}" class="text-blue-100 hover:text-white transition-colors flex items-center gap-2 font-semibold">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                            Kembali ke Daftar
                        </a>
                    </div>
                </div>

                <div class="p-6 space-y-5">
                    <!-- Info Grid -->
                    <div class="grid grid-cols-3 gap-3">
                        <div class="bg-blue-50 border border-blue-100 rounded-lg p-3">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-[10px] font-bold text-blue-500 uppercase tracking-widest">Pemohon</span>
                            </div>
                            <p class="text-sm font-bold text-blue-900 leading-tight">{{ $stockRequest->user->name }}</p>
                            <p class="text-[10px] text-blue-600 font-medium mt-0.5">{{ $stockRequest->divisi ?? 'Operasional Swalayan' }}</p>
                        </div>

                        <div class="bg-purple-50 border border-purple-100 rounded-lg p-3">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-[10px] font-bold text-purple-600 uppercase tracking-widest">Waktu Input</span>
                            </div>
                            <p class="text-sm font-bold text-purple-900 leading-tight">{{ $stockRequest->created_at->format('d M Y') }}</p>
                            <p class="text-[10px] text-purple-600 font-medium mt-0.5">{{ $stockRequest->created_at->format('H:i') }} WIB</p>
                        </div>

                        <div class="bg-blue-50 border border-blue-100 rounded-lg p-3">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-[10px] font-bold text-blue-600 uppercase tracking-widest">Status Saat Ini</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase tracking-widest 
                                    {{ $stockRequest->status === 'approved' ? 'bg-green-500 text-white shadow-lg shadow-green-500/30' : 
                                       ($stockRequest->status === 'completed' ? 'bg-gradient-to-r from-emerald-400 to-teal-500 text-white shadow-lg shadow-teal-500/40 ring-1 ring-teal-300' :
                                       ($stockRequest->status === 'pending' ? 'bg-yellow-500 text-white shadow-lg shadow-yellow-500/30' : 'bg-red-500 text-white shadow-lg shadow-red-500/30')) }}">
                                    {{ $stockRequest->status === 'completed' ? 'Done' : $stockRequest->status }}
                                </span>
                            </div>
                        </div>
                    </div>

                    @if($stockRequest->notes)
                    <div class="bg-amber-50 border-l-4 border-amber-400 rounded-r-2xl p-6">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-amber-100 rounded-xl flex items-center justify-center text-amber-600 flex-shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path></svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-amber-800 uppercase tracking-wider mb-1">Catatan Keperluan</h4>
                                <p class="text-amber-900 leading-relaxed italic">"{{ $stockRequest->notes }}"</p>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Items Table -->
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                                <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                Rincian Barang Permintaan
                            </h3>
                            <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-xs font-bold">{{ $stockRequest->items->count() }} Jenis Barang</span>
                        </div>

                        <div class="border border-gray-200 rounded-2xl overflow-hidden shadow-sm">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="bg-gray-50 border-b border-gray-200">
                                    <th class="px-3 py-2.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-widest text-center w-12">No</th>
                                    <th class="px-3 py-2.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-widest">Barang</th>
                                    <th class="px-3 py-2.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-widest text-center">Stok Gudang</th>
                                    <th class="px-3 py-2.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-widest text-center">Jumlah Diminta</th>
                                    <th class="px-3 py-2.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-widest text-center w-20">Satuan</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach($stockRequest->items as $index => $reqItem)
                                        @php $currentStock = $reqItem->system_stock ?? $reqItem->item->getCurrentStock(); @endphp
                                        <tr class="hover:bg-gray-50/50 transition-colors">
                                        <td class="px-3 py-2.5 text-center font-bold text-gray-400">{{ $index + 1 }}</td>
                                        <td class="px-3 py-2.5">
                                            <div class="font-bold text-gray-900">{{ $reqItem->item->nama_barang }}</div>
                                            <div class="text-[10px] text-gray-400 font-mono tracking-tighter mt-0.5">BC: {{ $reqItem->item->barcode ?? 'N/A' }}</div>
                                        </td>
                                        <td class="px-3 py-2.5 text-center">
                                            <span class="px-2 py-0.5 rounded text-xs font-black {{ $currentStock < $reqItem->quantity_requested ? 'bg-red-100 text-red-600' : 'bg-blue-100 text-blue-600' }}">
                                                {{ $currentStock }}
                                            </span>
                                        </td>
                                        <td class="px-3 py-2.5 text-center">
                                            <div class="text-sm font-black text-gray-800 bg-gray-50 inline-block px-3 py-0.5 rounded border border-gray-100">
                                                {{ $reqItem->quantity_requested }}
                                            </div>
                                        </td>
                                        <td class="px-3 py-2.5 text-center font-bold text-gray-500">{{ $reqItem->item->satuan }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    @if($stockRequest->status == 'pending')
                    <div class="flex flex-col md:flex-row items-center gap-4 pt-8 border-t border-gray-100">
                        @if(auth()->user()->isKepalaGudang())
                        <form action="{{ route('requests.approve', $stockRequest->id) }}" method="POST" class="w-full md:w-auto" onsubmit="return confirm('Apakah Anda yakin ingin menyetujui permintaan ini?')">
                            @csrf
                            <button type="submit" class="w-full px-10 py-4 bg-blue-600 text-white rounded-2xl font-black text-lg hover:bg-blue-700 shadow-xl shadow-blue-600/30 transition-all transform hover:-translate-y-1 flex items-center justify-center gap-3">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                SETUJUI SEKARANG
                            </button>
                        </form>
                        
                        <button type="button" onclick="showRejectModal()" 
                                class="w-full md:w-auto px-10 py-4 bg-white text-red-600 border-2 border-red-100 rounded-2xl font-black text-lg hover:bg-red-50 transition-all flex items-center justify-center gap-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            TOLAK PERMINTAAN
                        </button>
                        @endif

                        <a href="{{ auth()->user()->isKepalaGudang() ? route('requests.index') : (auth()->user()->isStafGudang() ? route('notifications.index') : route('requests.my')) }}" class="md:ml-auto text-gray-400 font-bold hover:text-gray-600 transition-colors">
                            Batalkan & Kembali
                        </a>
                    </div>
                    @elseif($stockRequest->status == 'approved')
                        @if(auth()->user()->isStafGudang())
                        <div class="flex flex-col md:flex-row items-center justify-center gap-4 pt-8 border-t border-gray-100">
                            <form action="{{ route('requests.complete', $stockRequest->id) }}" method="POST" class="w-full md:w-auto" onsubmit="return confirm('Tandai permintaan ini sebagai selesai/sudah diberikan?')">
                                @csrf
                                <button type="submit" class="w-full px-12 py-4 bg-emerald-500 text-black rounded-2xl font-black text-xl hover:bg-emerald-600 shadow-lg shadow-emerald-500/30 transition-all transform hover:-translate-y-1 flex items-center justify-center gap-4">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                    Eksekusi
                                </button>
                            </form>
                        </div>
                        @else
                        <div class="pt-8 border-t border-gray-100 text-center">
                            <p class="text-gray-400 font-medium mb-4 italic">Permintaan telah disetujui dan sedang disiapkan oleh Staf Gudang.</p>
                            <a href="{{ auth()->user()->isKepalaGudang() ? route('requests.index') : route('requests.my') }}" class="inline-flex items-center gap-2 px-8 py-3 bg-gray-100 text-gray-600 rounded-xl font-bold hover:bg-gray-200 transition-all">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                                Kembali ke Daftar
                            </a>
                        </div>
                        @endif
                    @else
                    <div class="pt-8 border-t border-gray-100 text-center">
                        @if($stockRequest->status == 'completed')
                            <div class="bg-gradient-to-r from-emerald-500 to-teal-600 rounded-2xl p-6 mb-6 shadow-xl shadow-teal-500/30 text-white flex items-center gap-4 transform transition-all hover:-translate-y-1">
                                <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                                <div class="text-left">
                                    <p class="font-black text-xl uppercase tracking-widest mb-1">Permintaan Selesai / Done</p>
                                    <p class="text-teal-50 font-medium text-sm">Barang telah dieksekusi oleh tim gudang dan transaksi ini ditutup.</p>
                                </div>
                            </div>
                        @else
                            <p class="text-gray-400 font-medium mb-4 italic italic italic">Permintaan ini sudah diproses dan tidak dapat diubah lagi.</p>
                        @endif

                        <a href="{{ auth()->user()->isKepalaGudang() ? route('requests.index') : (auth()->user()->isStafGudang() ? route('notifications.index') : route('requests.my')) }}" class="inline-flex items-center gap-2 px-8 py-3 bg-gray-100 text-gray-600 rounded-xl font-bold hover:bg-gray-200 transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                            Kembali ke Daftar
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Reject Modal Premium -->
    <div id="rejectModal" class="fixed inset-0 bg-black/70 backdrop-blur-md hidden z-[100] items-center justify-center p-4 transition-all duration-300">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden transform scale-95 opacity-0 transition-all duration-300" id="modalContainer">
            <!-- Modal Header -->
            <div class="bg-gradient-to-r from-red-600 to-red-800 px-8 py-6 text-white flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path></svg>
                    </div>
                    <h3 class="text-xl font-black tracking-tight">Tolak Permintaan</h3>
                </div>
                <button onclick="hideRejectModal()" class="text-white/70 hover:text-white transition-colors">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            
            <form action="{{ route('requests.reject', $stockRequest->id) }}" method="POST" class="p-8">
                @csrf
                <div class="space-y-4">
                    <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Alasan Penolakan</label>
                    <textarea name="rejection_reason" rows="4" required 
                              class="w-full border-2 border-gray-100 rounded-2xl p-4 text-gray-700 font-medium focus:ring-4 focus:ring-red-100 focus:border-red-500 transition-all outline-none" 
                              placeholder="Tuliskan alasan penolakan secara jelas agar pemohon dapat mengetahuinya..."></textarea>
                    
                    <div class="bg-red-50 p-4 rounded-xl flex gap-3 items-start border border-red-100">
                        <svg class="w-5 h-5 text-red-400 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zm-1 9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                        <p class="text-xs text-red-800 font-medium leading-relaxed">Tindakan ini tidak dapat dibatalkan. Notifikasi penolakan akan langsung dikirim ke pemohon.</p>
                    </div>
                </div>

                <div class="mt-8 flex gap-3">
                    <button type="button" onclick="hideRejectModal()" class="flex-1 py-4 text-gray-500 font-bold hover:bg-gray-50 rounded-2xl transition-colors text-lg">Batal</button>
                    <button type="submit" class="flex-[2] py-4 bg-red-600 text-white rounded-2xl font-black text-lg hover:bg-red-700 shadow-xl shadow-red-600/30 transition-all transform hover:-translate-y-1">
                        KIRIM PENOLAKAN
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function showRejectModal() {
            const modal = document.getElementById('rejectModal');
            const container = document.getElementById('modalContainer');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            setTimeout(() => {
                container.classList.remove('scale-95', 'opacity-0');
                container.classList.add('scale-100', 'opacity-100');
            }, 10);
        }

        function hideRejectModal() {
            const modal = document.getElementById('rejectModal');
            const container = document.getElementById('modalContainer');
            container.classList.add('scale-95', 'opacity-0');
            container.classList.remove('scale-100', 'opacity-100');
            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }, 300);
        }

        // Close on outside click
        window.onclick = function(event) {
            const modal = document.getElementById('rejectModal');
            if (event.target == modal) hideRejectModal();
        }
    </script>
</x-app-layout>
