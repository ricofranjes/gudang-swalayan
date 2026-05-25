<x-app-layout>
    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-teal-700 uppercase">Input Barang Masuk</h2>
            </div>

            <!-- Messages -->
            @if(session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded text-sm font-bold">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Info Header -->
            <div class="bg-gray-100 px-4 py-2 text-sm text-gray-700 border border-gray-300 mb-4">
                <div class="flex gap-8">
                    <span><strong>Proses</strong> : Pencarian & Validasi Barang</span>
                    <span><strong>Pelaksana</strong> : <span class="text-teal-700 font-bold uppercase">{{ auth()->user()->name }}</span></span>
                </div>
            </div>

            <!-- Search Form (Teal Style) -->
            <div class="bg-white border border-gray-300 p-10 shadow-sm text-center">
                <form action="{{ route('stock.find-item') }}" method="GET" id="scanForm" class="max-w-xl mx-auto">
                    <label for="barcode" class="block text-sm font-bold text-gray-600 uppercase mb-4 tracking-[0.2em]">Scan Barcode atau Masukkan Kode Barang</label>
                    <div class="relative">
                        <input type="text" id="barcode" name="barcode" 
                            class="w-full border-2 border-teal-500 px-6 py-4 text-2xl font-black text-teal-900 focus:ring-8 focus:ring-teal-500/5 focus:border-teal-600 transition-all font-mono tracking-tighter text-center"
                            placeholder="--- SCAN ---" required autofocus>
                    </div>
                    
                    <div class="mt-8 flex justify-center gap-4">
                        <button type="submit" class="px-10 py-3 bg-teal-600 border border-teal-700 text-white text-sm font-bold uppercase hover:bg-teal-700 transition-colors shadow-md">
                            Cari Barang
                        </button>
                        <a href="{{ route('dashboard') }}" class="px-10 py-3 bg-gray-100 border border-gray-400 text-gray-700 text-sm font-bold uppercase hover:bg-gray-200 transition-colors shadow-sm">
                            Kembali
                        </a>
                    </div>
                </form>
            </div>

            <div class="mt-6 text-center text-[10px] font-bold text-gray-400 uppercase tracking-widest italic">
                * Pastikan scanner barcode dalam keadaan aktif dan terhubung
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        window.onload = () => {
            document.getElementById('barcode').focus();
        };
    </script>
    @endpush
</x-app-layout>
