<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-gray-900">Daftar Stok Opname Saya</h1>
                <a href="{{ route('stok-opname.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Buat Opname Baru
                </a>
            </div>

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-4">{{ session('success') }}</div>
            @endif

            @if($opnames->count())
                <div class="bg-white shadow-lg rounded-xl border border-gray-200 overflow-hidden">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Barang</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Sistem</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Fisik</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Selisih</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($opnames as $op)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 text-sm text-gray-600">{{ $op->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $op->item->nama_barang }}</td>
                                    <td class="px-4 py-3 text-sm text-center text-gray-600">{{ $op->system_qty }}</td>
                                    <td class="px-4 py-3 text-sm text-center font-medium text-gray-900">{{ $op->physical_qty }}</td>
                                    <td class="px-4 py-3 text-sm text-center">
                                        @if($op->difference() > 0)
                                            <span class="text-green-600 font-semibold">+{{ $op->difference() }}</span>
                                        @elseif($op->difference() < 0)
                                            <span class="text-red-600 font-semibold">{{ $op->difference() }}</span>
                                        @else
                                            <span class="text-gray-500">0</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        @if($op->status === 'draft')
                                            <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-700">Draft</span>
                                        @elseif($op->status === 'submitted')
                                            <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700">Menunggu</span>
                                        @elseif($op->status === 'approved')
                                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">Disetujui</span>
                                        @elseif($op->status === 'rejected')
                                            <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-700">Ditolak</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('stok-opname.show', $op) }}" class="text-blue-600 hover:text-blue-800 text-sm">Detail</a>
                                            @if($op->status === 'draft')
                                                <a href="{{ route('stok-opname.edit', $op) }}" class="text-teal-600 hover:text-teal-800 text-sm">Edit</a>
                                                <form method="POST" action="{{ route('stok-opname.destroy', $op) }}" onsubmit="return confirm('Yakin hapus draft ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-800 text-sm">Hapus</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="bg-white rounded-xl border border-gray-200 p-8 text-center">
                    <p class="text-gray-500">Belum ada data stok opname.</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
