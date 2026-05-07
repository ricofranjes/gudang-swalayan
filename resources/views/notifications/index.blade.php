<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-lg rounded-xl border border-gray-200 overflow-hidden">
                <div class="bg-gradient-to-r from-orange-500 to-orange-600 px-6 py-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-black">Notifikasi</h3>
                        <div class="flex items-center space-x-3">
                            <span class="bg-white/20 px-3 py-1 rounded-full text-sm text-black">
                                {{ auth()->user()->unreadNotificationsCount() }} Permintaaan Barang
                            </span>
                           
                        </div>
                    </div>
                </div>
                
                <div class="p-6">
                    @if($notifications->count())
                        <div class="space-y-4">
                            @foreach($notifications as $notification)
                                <div class="border rounded-lg p-4 bg-blue-50 border-blue-200 hover:shadow-md transition-shadow">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <div class="flex items-center space-x-2 mb-2">
                                                <h4 class="font-semibold text-gray-900">{{ $notification->title }}</h4>
                                                <span class="bg-blue-500 text-white text-xs px-2 py-1 rounded-full">Baru</span>
                                            </div>
                                            
                                            <p class="text-gray-700 mb-2">{{ $notification->message }}</p>
                                            
                                            @if($notification->request)
                                                <div class="bg-white rounded p-3 border border-gray-200">
                                                    <div class="flex items-center justify-between">
                                                        <div>
                                                            <span class="font-medium">{{ $notification->request->item->nama_barang }}</span>
                                                            <span class="text-gray-500 ml-2">({{ $notification->request->quantity_requested }} {{ $notification->request->item->satuan }})</span>
                                                        </div>
                                                        <div class="flex items-center space-x-2">
                                                            @if($notification->request->status === 'pending')
                                                                <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs font-medium">Menunggu</span>
                                                                <div class="flex space-x-1">
                                                                    <form method="POST" action="{{ route('requests.approve', $notification->request->id) }}" class="inline">
                                                                        @csrf
                                                                        <button type="submit" class="bg-green-500 hover:bg-green-600 text-black px-3 py-1 rounded text-xs">Setujui</button>
                                                                    </form>
                                                                    <button onclick="showRejectForm({{ $notification->request->id }})" class="bg-red-500 hover:bg-red-600 text-black px-3 py-1 rounded text-xs">Tolak</button>
                                                                </div>
                                                            @elseif($notification->request->status === 'approved')
                                                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs font-medium">Disetujui</span>
                                                            @elseif($notification->request->status === 'rejected')
                                                                <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs font-medium">Ditolak</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    @if($notification->request->rejection_reason)
                                                        <p class="text-sm text-red-600 mt-2">Alasan: {{ $notification->request->rejection_reason }}</p>
                                                    @endif
                                                </div>
                                            @endif
                                            
                                            <div class="flex items-center justify-between mt-3">
                                                <p class="text-xs text-gray-500">
                                                    {{ $notification->created_at->format('d M Y H:i') }}
                                                </p>
                                                <div class="flex items-center space-x-2">
                                                    @if($notification->type === 'stock_opname')
                                                        <button type="button" class="text-xs text-blue-600 hover:text-blue-800 font-medium preview-opname" data-opids="{{ implode(',', json_decode($notification->extra ?? '[]')) ?: '' }}">Lihat Daftar Barang</button>
                                                    @endif
                                                    <form method="POST" action="{{ route('notifications.read', $notification->id) }}" class="inline">
                                                    @csrf
                                                    <button type="submit" class="text-xs text-blue-600 hover:text-blue-800 font-medium flex items-center">
                                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                        </svg>
                                                        Tandai sudah dibaca
                                                    </button>
                                                </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada notifikasi</h3>
                            <p class="mt-1 text-sm text-gray-500">Belum ada notifikasi untuk Anda.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <!-- Reject Modal -->
    <div id="rejectModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-lg bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium text-gray-900">Tolak Permintaan</h3>
                <form method="POST" id="rejectForm" class="mt-4">
                    @csrf
                    <input type="hidden" name="_method" value="POST">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Alasan Penolakan</label>
                        <textarea name="rejection_reason" required rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="Masukkan alasan penolakan..."></textarea>
                    </div>
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="hideRejectForm()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">Tolak</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        function showRejectForm(requestId) {
            document.getElementById('rejectModal').classList.remove('hidden');
            document.getElementById('rejectForm').action = '/requests/' + requestId + '/reject';
        }
        
        function hideRejectForm() {
            document.getElementById('rejectModal').classList.add('hidden');
            document.getElementById('rejectForm').reset();
        }
    </script>
    <script>
        // slide-in preview panel
        document.querySelectorAll('.preview-opname').forEach(function(btn){
            btn.addEventListener('click', function(){
                var opids = this.dataset.opids;
                if (!opids) return alert('Tidak ada data opname terlampir.');
                fetch('/stock-opname/batch-items?ids='+encodeURIComponent(opids))
                    .then(r=>r.json()).then(data=>{
                        showSlide(data.data);
                    });
            });
        });

        function showSlide(rows){
            var panel = document.getElementById('slidePanel');
            if (!panel){
                panel = document.createElement('div');
                panel.id = 'slidePanel';
                panel.className = 'fixed right-0 top-0 h-full w-96 bg-white shadow-lg z-50 p-4 overflow-auto';
                document.body.appendChild(panel);
            }
            var html = '<h3 class="font-semibold mb-3">Daftar Barang (Opname)</h3>';
            html += '<table class="w-full text-sm"><thead><tr><th class="text-left">Nama</th><th>System</th><th>Fisik</th><th>Notes</th></tr></thead><tbody>';
            rows.forEach(function(r){
                html += '<tr><td>'+ (r.item||'') +'</td><td>'+ (r.system_qty ?? '') +'</td><td>'+ (r.physical_qty ?? '') +'</td><td>'+ (r.notes ?? '') +'</td></tr>';
            });
            html += '</tbody></table>';
            html += '<div class="mt-4"><button onclick="closeSlide()" class="px-3 py-1 bg-gray-200 rounded">Tutup</button></div>';
            panel.innerHTML = html;
            panel.style.display = 'block';
        }

        function closeSlide(){
            var panel = document.getElementById('slidePanel');
            if (panel) panel.style.display = 'none';
        }
    </script>
</x-app-layout>
