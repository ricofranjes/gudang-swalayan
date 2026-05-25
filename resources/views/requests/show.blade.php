<x-app-layout>
    <div class="min-h-screen py-12 bg-gray-50 flex flex-col justify-center">
        <div class="max-w-4xl mx-auto w-full px-4">
            
            <!-- Modal-like Container -->
            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden border border-gray-100 transform transition-all">
                @include('requests.partials.detail-content')
            </div>

            <!-- Bottom Illustration/Watermark -->
            <div class="mt-8 text-center">
                <p class="text-xs text-gray-300 font-bold uppercase tracking-[0.3em]">Sistem Manajemen Gudang - Swalayan v2.0</p>
            </div>

        </div>
    </div>
</x-app-layout>
