<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-2xl font-bold text-gray-900 mb-6">Review Stok Opname (Kepala Gudang)</h1>

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-4">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-4">{{ session('error') }}</div>
            @endif

            @if($opnames->count())
                <div class="bg-white shadow-lg rounded-xl border border-gray-200 overflow-hidden">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Staf</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Barang</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Sistem</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Fisik</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Selisih</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($opnames as $op)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 text-sm text-gray-600">{{ $op->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900">{{ $op->user->name }}</td>
                                    <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $op->item->nama_barang }}</td>
                                    <td class="px-4 py-3 text-sm text-center text-gray-600">{{ $op->system_qty }}</td>
                                    <td class="px-4 py-3 text-sm text-center font-bold text-gray-900">{{ $op->physical_qty }}</td>
                                    <td class="px-4 py-3 text-sm text-center">
                                        @if($op->difference() > 0)
                                            <span class="text-green-600 font-semibold bg-green-50 px-2 py-1 rounded">+{{ $op->difference() }}</span>
                                        @elseif($op->difference() < 0)
                                            <span class="text-red-600 font-semibold bg-red-50 px-2 py-1 rounded">{{ $op->difference() }}</span>
                                        @else
                                            <span class="text-gray-500 bg-gray-50 px-2 py-1 rounded">0</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <form method="POST" action="{{ route('stok-opname.approve', $op) }}" onsubmit="return confirm('Yakin setujui opname ini? Stok akan diperbarui.')">
                                                @csrf
                                                <button type="submit" class="px-3 py-1 bg-green-600 text-white text-xs rounded hover:bg-green-700 transition-colors">Setujui</button>
                                            </form>
                                            <form method="POST" action="{{ route('stok-opname.reject', $op) }}" onsubmit="return confirm('Yakin tolak opname ini?')">
                                                @csrf
                                                <button type="submit" class="px-3 py-1 bg-red-600 text-white text-xs rounded hover:bg-red-700 transition-colors">Tolak</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="bg-white rounded-xl border border-gray-200 p-8 text-center">
                    <p class="text-gray-500">Tidak ada opname yang menunggu persetujuan.</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
