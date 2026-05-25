<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-2xl font-bold text-gray-900 mb-6">Permintaan Barang</h1>

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-4">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-4">{{ session('error') }}</div>
            @endif

            @if($requests->count())
                <div class="bg-white shadow-lg rounded-xl border border-gray-200 overflow-hidden mb-8">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. Permintaan</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pemohon</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Divisi</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Jumlah Barang</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($requests as $req)
                                <tr class="hover:bg-gray-50 cursor-pointer" onclick="openRequestModal({{ $req->id }})">
                                    <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $req->no_permintaan }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900 font-semibold">{{ $req->user->name }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-600">{{ $req->divisi ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-600">{{ $req->created_at->format('d/m/Y') }}</td>
                                    <td class="px-4 py-3 text-sm text-center text-gray-600 font-bold">{{ $req->items->count() }} item</td>
                                    <td class="px-4 py-3 text-center">
                                        @if($req->status === 'pending')
                                            <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700">Menunggu</span>
                                        @elseif($req->status === 'approved')
                                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">Disetujui</span>
                                        @elseif($req->status === 'completed')
                                            <span class="px-3 py-1 text-xs rounded-full bg-green-100 text-green-700">Done</span>
                                        @elseif($req->status === 'rejected')
                                            <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-700">Ditolak</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <button onclick="event.stopPropagation(); openRequestModal({{ $req->id }})" class="text-blue-600 hover:text-blue-800 text-sm">Lihat Detail</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

        </div>
    </div>

    {{-- ===== MODAL DETAIL (COPY EXACT FROM manager-index.blade.php) ===== --}}
    @foreach($requests as $req)
    <div id="modal-{{ $req->id }}" class="fixed inset-0 bg-black/50 z-40 hidden items-center justify-center p-4" onclick="closeRequestModal({{ $req->id }})">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col overflow-hidden animate-modal" onclick="event.stopPropagation()">
            <!-- Modal Header -->
            <div class="bg-gradient-to-r from-blue-600 to-indigo-700 px-6 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-white">Review Permintaan Barang</h2>
                        <p class="text-xs text-blue-200">No. {{ $req->no_permintaan }}</p>
                    </div>
                </div>
                <button onclick="closeRequestModal({{ $req->id }})" class="w-8 h-8 flex items-center justify-center rounded-lg bg-white/10 hover:bg-white/20 text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="overflow-y-auto flex-1 p-6 space-y-5">
                <!-- Header Info Cards (Exact same classes as Stok Opname) -->
                <div class="grid grid-cols-3 gap-3">
                    <div class="bg-blue-50 border border-blue-100 rounded-lg p-3">
                        <p class="text-xs text-blue-500 font-medium mb-0.5">Pemohon</p>
                        <p class="text-sm font-semibold text-blue-900">{{ $req->user->name }}</p>
                    </div>
                    <div class="bg-indigo-50 border border-indigo-100 rounded-lg p-3">
                        <p class="text-xs text-indigo-500 font-medium mb-0.5">Divisi</p>
                        <p class="text-sm font-semibold text-indigo-900">{{ $req->divisi ?? '-' }}</p>
                    </div>
                    <div class="bg-purple-50 border border-purple-100 rounded-lg p-3">
                        <p class="text-xs text-purple-500 font-medium mb-0.5">Waktu Pengajuan</p>
                        <p class="text-sm font-semibold text-purple-900">{{ $req->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    @php
                        $categories = $req->items->map(fn($ri) => $ri->item->category->name ?? null)->filter()->unique();
                        $categoryLabel = $categories->count() == 1 ? $categories->first() : ($categories->count() > 1 ? 'Campuran' : '-');
                    @endphp
                    <div class="bg-teal-50 border border-teal-100 rounded-lg p-3">
                        <p class="text-xs text-teal-500 font-medium mb-0.5">Kategori</p>
                        <p class="text-sm font-semibold text-teal-900">{{ $categoryLabel }}</p>
                    </div>
                    @php
                        $statusColors = [
                            'pending' => ['bg' => 'bg-amber-50 border border-amber-100', 'title' => 'text-amber-500', 'text' => 'text-amber-600'],
                            'approved' => ['bg' => 'bg-green-50 border border-green-100', 'title' => 'text-green-500', 'text' => 'text-green-600'],
                            'completed' => ['bg' => 'bg-teal-50 border border-teal-200', 'title' => 'text-teal-500', 'text' => 'text-teal-700 font-black'],
                            'rejected' => ['bg' => 'bg-red-50 border border-red-100', 'title' => 'text-red-500', 'text' => 'text-red-600'],
                        ];
                        $sc = $statusColors[$req->status] ?? ['bg' => 'bg-gray-50 border border-gray-200', 'title' => 'text-gray-500', 'text' => 'text-gray-600'];
                        $containerClass = $sc['bg'];
                        $titleClass = $sc['title'];
                        $textClass = $sc['text'];
                    @endphp
                    <div class="{{ $containerClass }} rounded-lg p-3">
                        <p class="text-xs {{ $titleClass }} font-medium mb-0.5">Status</p>
                        <p class="text-sm font-semibold {{ $textClass }}">{{ $req->status === 'completed' ? 'Done' : ucfirst($req->status) }}</p>
                    </div>
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-3">
                        <p class="text-xs text-gray-500 font-medium mb-0.5">Tanggal Input</p>
                        <p class="text-sm font-semibold text-gray-900">{{ $req->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>

                @if($req->notes)
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3">
                    <p class="text-xs text-yellow-600 font-medium mb-1">Catatan</p>
                    <p class="text-sm text-yellow-900">{{ $req->notes }}</p>
                </div>
                @endif

                <!-- Table Barang -->
                <div>
                    <h3 class="text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                        </svg>
                        Daftar Barang ({{ $req->items->count() }})
                    </h3>
                    <div class="overflow-x-auto rounded-lg border border-gray-200">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-gray-50">
                                    <th class="px-3 py-2.5 text-left text-xs font-semibold text-gray-500 uppercase">No</th>
                                    <th class="px-3 py-2.5 text-left text-xs font-semibold text-gray-500 uppercase">Barcode</th>
                                    <th class="px-3 py-2.5 text-left text-xs font-semibold text-gray-500 uppercase">Nama Barang</th>
                                    <th class="px-3 py-2.5 text-center text-xs font-semibold text-gray-500 uppercase">Stok Sistem</th>
                                    <th class="px-3 py-2.5 text-center text-xs font-semibold text-gray-500 uppercase">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($req->items as $index => $ri)
                                    @php $currentStock = $ri->system_stock ?? $ri->item->getCurrentStock(); @endphp
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-3 py-2.5 text-center text-gray-500">{{ $index + 1 }}</td>
                                        <td class="px-3 py-2.5 font-mono text-xs text-gray-600">{{ $ri->item->barcode }}</td>
                                        <td class="px-3 py-2.5 font-medium text-gray-900">{{ $ri->item->nama_barang }}</td>
                                        <td class="px-3 py-2.5 text-center text-gray-600">{{ $currentStock }}</td>
                                        <td class="px-3 py-2.5 text-center font-bold text-gray-900">{{ $ri->quantity_requested }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="border-t border-gray-200 px-6 py-4 bg-gray-50 flex items-center justify-between">
                <button onclick="closeRequestModal({{ $req->id }})" class="px-7 py-2.5 bg-red-600  border border-gray-300 text-black-700 rounded-lg  font-medium text-sm transition-colors flex items-center gap-2">
                    <svg class="w-6 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Kembali
                </button>
                @if($req->status === 'pending')
                    @if(auth()->user()->isKepalaGudang())
                    <div class="flex gap-2">
                        <form method="POST" action="{{ route('requests.approve', $req->id) }}">
                            @csrf
                            <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-lg hover:from-green-600 hover:to-emerald-700 font-medium text-sm transition-all shadow-lg flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Setujui
                            </button>
                        </form>
                    </div>
                    @endif
                @elseif($req->status === 'approved')
                    @if(auth()->user()->isStafGudang())
                    <div class="flex gap-2">
                        <form method="POST" action="{{ route('requests.complete', $req->id) }}" onsubmit="return confirm('Tandai permintaan ini sebagai selesai/sudah diberikan?')">
                            @csrf
                            <button type="submit" class="px-6 py-2.5 bg-green-600 from-emerald-500 to-teal-600 text-black rounded-lg hover:from-emerald-600 hover:to-teal-700 font-medium text-sm transition-all shadow-lg flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                                Eksekusi
                            </button>
                        </form>
                    </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
    @endforeach

    <style>
        .animate-modal { animation: modalIn 0.25s ease-out; }
        @keyframes modalIn { from { opacity: 0; transform: scale(0.95) translateY(10px); } to { opacity: 1; transform: scale(1) translateY(0); } }
    </style>

    <script>
        function openRequestModal(id) {
            const m = document.getElementById('modal-' + id);
            m.classList.remove('hidden');
            m.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }
        function closeRequestModal(id) {
            const m = document.getElementById('modal-' + id);
            m.classList.add('hidden');
            m.classList.remove('flex');
            document.body.style.overflow = 'auto';
        }
    </script>
</x-app-layout>
