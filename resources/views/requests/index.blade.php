<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Header -->
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold text-gray-800">Daftar Permintaan Barang</h2>
                <span class="text-sm text-gray-500">Kelola permintaan dari Pegawai</span>
            </div>

            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">{{ session('error') }}</div>
            @endif

            <!-- Filter Tabs -->
            <div class="flex gap-0 mb-0 border-b border-gray-300">
                <a href="{{ request()->fullUrlWithQuery(['status' => '']) }}"
                   class="px-5 py-2 text-sm font-medium border border-b-0 border-gray-300 {{ !request('status') || request('status') == '' ? 'bg-white text-green-700 border-b-white -mb-px z-10' : 'bg-gray-100 text-gray-600 hover:bg-gray-50' }}">
                    Semua
                </a>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'pending']) }}"
                   class="px-5 py-2 text-sm font-medium border border-b-0 border-gray-300 {{ request('status') == 'pending' ? 'bg-white text-yellow-700 border-b-white -mb-px z-10' : 'bg-gray-100 text-gray-600 hover:bg-gray-50' }}">
                    Menunggu
                    @if($pendingCount > 0)
                        <span class="ml-1 px-1.5 py-0.5 text-xs bg-yellow-500 text-white rounded-full">{{ $pendingCount }}</span>
                    @endif
                </a>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'approved']) }}"
                   class="px-5 py-2 text-sm font-medium border border-b-0 border-gray-300 {{ request('status') == 'approved' ? 'bg-white text-green-700 border-b-white -mb-px z-10' : 'bg-gray-100 text-gray-600 hover:bg-gray-50' }}">
                    Disetujui
                </a>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'rejected']) }}"
                   class="px-5 py-2 text-sm font-medium border border-b-0 border-gray-300 {{ request('status') == 'rejected' ? 'bg-white text-red-700 border-b-white -mb-px z-10' : 'bg-gray-100 text-gray-600 hover:bg-gray-50' }}">
                    Ditolak
                </a>
            </div>

            <!-- Info bar -->
            <div class="bg-gray-100 px-4 py-2 text-sm text-gray-700 border border-gray-300 border-t-0">
                <span><strong>Total:</strong> {{ $requests->count() }} laporan permintaan</span>
            </div>

            <!-- Table -->
            <div class="bg-white border border-t-0 border-gray-300 overflow-x-auto">
                <table class="w-full text-sm border-collapse">
                    <thead>
                        <tr class="bg-gray-100 border-b border-gray-300">
                            <th class="px-3 py-2 text-center border-r border-gray-300 w-10">No</th>
                            <th class="px-3 py-2 text-left border-r border-gray-300">No. Permintaan</th>
                            <th class="px-3 py-2 text-left border-r border-gray-300">Pemohon</th>
                            <th class="px-3 py-2 text-left border-r border-gray-300">Divisi</th>
                            <th class="px-3 py-2 text-center border-r border-gray-300">Tanggal</th>
                            <th class="px-3 py-2 text-center border-r border-gray-300">Jumlah Barang</th>
                            <th class="px-3 py-2 text-center border-r border-gray-300">Status</th>
                            <th class="px-3 py-2 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($requests as $index => $req)
                            <tr class="border-b border-gray-200 hover:bg-gray-50">
                                <td class="px-3 py-2 text-center border-r border-gray-200">{{ $index + 1 }}</td>
                                <td class="px-3 py-2 border-r border-gray-200 font-mono font-semibold text-green-700">
                                    {{ $req->no_permintaan }}
                                </td>
                                <td class="px-3 py-2 border-r border-gray-200">{{ $req->user->name }}</td>
                                <td class="px-3 py-2 border-r border-gray-200 text-gray-600">{{ $req->divisi ?? '-' }}</td>
                                <td class="px-3 py-2 text-center border-r border-gray-200">{{ $req->created_at->format('d/m/Y') }}</td>
                                <td class="px-3 py-2 text-center border-r border-gray-200">
                                    {{ $req->items->count() }} barang
                                </td>
                                <td class="px-3 py-2 text-center border-r border-gray-200">
                                    @if($req->status == 'pending')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800 border border-yellow-300">
                                            Menunggu
                                        </span>
                                    @elseif($req->status == 'approved')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800 border border-green-300">
                                            Disetujui
                                        </span>
                                    @elseif($req->status == 'completed')
                                        <span class="inline-flex items-center px-3 py-0.5 rounded text-xs font-black bg-gradient-to-r from-emerald-400 to-teal-500 text-white shadow-md shadow-teal-500/30 ring-1 ring-teal-300">
                                            Done
                                        </span>
                                    @elseif($req->status == 'rejected')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800 border border-red-300">
                                            Ditolak
                                        </span>
                                    @endif
                                </td>
                                <td class="px-3 py-2 text-center">
                                    <div class="flex items-center justify-center gap-1">
                                        <a href="{{ route('requests.detail', $req->id) }}"
                                           class="inline-flex items-center px-2 py-1 text-xs font-medium text-blue-700 bg-blue-50 border border-blue-300 hover:bg-blue-100 transition-colors">
                                            Lihat Detail
                                        </a>
                                        @if($req->status == 'pending')
                                            <form method="POST" action="{{ route('requests.approve', $req->id) }}" class="inline m-0">
                                                @csrf
                                                <button type="submit"
                                                        class="inline-flex items-center px-2 py-1 text-xs font-medium text-green-700 bg-green-50 border border-green-300 hover:bg-green-100 transition-colors">
                                                    ✓ Setujui
                                                </button>
                                            </form>
                                            <button onclick="showRejectForm({{ $req->id }})"
                                                    class="inline-flex items-center px-2 py-1 text-xs font-medium text-red-700 bg-red-50 border border-red-300 hover:bg-red-100 transition-colors">
                                                ✗ Tolak
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-3 py-8 text-center text-gray-500">
                                    Tidak ada data permintaan barang.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Footer bar -->
            <div class="bg-gray-200 px-4 py-2 border border-t-0 border-gray-300">
                <span class="text-sm font-medium">Total data = {{ $requests->count() }}</span>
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
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Alasan Penolakan</label>
                        <textarea name="rejection_reason" required rows="3"
                                  class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-red-500"
                                  placeholder="Masukkan alasan penolakan..."></textarea>
                    </div>
                    <div class="flex justify-end gap-3">
                        <button type="button" onclick="hideRejectForm()"
                                class="px-4 py-2 bg-gray-100 text-gray-700 border border-gray-300 rounded hover:bg-gray-200">Batal</button>
                        <button type="submit"
                                class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">Tolak</button>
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
</x-app-layout>
