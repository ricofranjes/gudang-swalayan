<!-- User Biasa Menu -->
@if(auth()->user()->isUserBiasa())
    <x-nav-link href="{{ route('requests.create') }}" class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">
        <svg class="w-5 h-5 mr-2">...</svg>
        Request Barang
    </x-nav-link>
@endif

<!-- Kepala Gudang Menu -->
@if(auth()->user()->isKepalaGudang())
    <x-nav-link href="{{ route('requests.index') }}" class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">
        <svg class="w-5 h-5 mr-2">...</svg>
        Approval Request
    </x-nav-link>
@endif