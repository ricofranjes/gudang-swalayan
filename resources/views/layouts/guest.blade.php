<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Masuk - Gudang Swalayan</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-slate-50 min-h-screen">
        <div class="min-h-screen lg:grid lg:grid-cols-2">

            <!-- ============ LEFT: BRANDING PANEL ============ -->
            <aside class="relative hidden lg:flex flex-col justify-between overflow-hidden bg-gradient-to-br from-indigo-700 via-purple-700 to-slate-900 text-white p-12">
                <!-- decorative blobs -->
                <div class="pointer-events-none absolute inset-0 overflow-hidden">
                    <div class="absolute -top-32 -right-32 w-96 h-96 bg-fuchsia-500/30 rounded-full blur-3xl animate-blob"></div>
                    <div class="absolute -bottom-40 -left-24 w-[28rem] h-[28rem] bg-cyan-400/20 rounded-full blur-3xl animate-blob animation-delay-2000"></div>
                    <div class="absolute top-1/3 left-1/2 w-80 h-80 bg-indigo-400/20 rounded-full blur-3xl animate-blob animation-delay-4000"></div>
                    <!-- subtle dot grid -->
                    <div class="absolute inset-0 opacity-[0.08]" style="background-image: radial-gradient(circle at 1px 1px, white 1px, transparent 0); background-size: 28px 28px;"></div>
                </div>

                <!-- top: logo -->
                <div class="relative z-10 flex items-center gap-3">
                    <div class="flex items-center justify-center w-12 h-12 rounded-xl bg-white/15 backdrop-blur-sm ring-1 ring-white/20">
                        <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M12 1.5L22.5 7.5V16.5L12 22.5L1.5 16.5V7.5L12 1.5ZM12 3.75L3.75 8.25V15.75L12 20.25L20.25 15.75V8.25L12 3.75ZM12 8.25L17.25 11.25L12 14.25L6.75 11.25L12 8.25ZM12 15.75L17.25 12.75V9.75L12 6.75L6.75 9.75V12.75L12 15.75Z" fill="currentColor"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-lg font-bold leading-tight">Gudang Swalayan</p>
                        <p class="text-xs text-indigo-200">Inventory Management System</p>
                    </div>
                </div>

                <!-- middle: headline + features -->
                <div class="relative z-10 max-w-md">
                    <h2 class="text-4xl xl:text-5xl font-extrabold leading-tight tracking-tight">
                        Kelola stok gudang<br/>
                        <span class="bg-clip-text text-transparent bg-gradient-to-r from-amber-300 to-pink-300">lebih cepat &amp; akurat.</span>
                    </h2>
                    <p class="mt-4 text-indigo-100/80 text-base leading-relaxed">
                        Pantau pergerakan barang, setujui permintaan, dan hasilkan laporan dalam satu dashboard.
                    </p>

                    <ul class="mt-8 space-y-4">
                        <li class="flex items-start gap-3">
                            <span class="flex-shrink-0 mt-0.5 inline-flex items-center justify-center w-8 h-8 rounded-lg bg-white/10 ring-1 ring-white/20">
                                <svg class="w-4 h-4 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </span>
                            <div>
                                <p class="font-semibold">Pelacakan Stok Real-time</p>
                                <p class="text-sm text-indigo-200/80">Setiap mutasi tercatat otomatis di riwayat.</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="flex-shrink-0 mt-0.5 inline-flex items-center justify-center w-8 h-8 rounded-lg bg-white/10 ring-1 ring-white/20">
                                <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            </span>
                            <div>
                                <p class="font-semibold">Approval Permintaan Aman</p>
                                <p class="text-sm text-indigo-200/80">Hak akses berbasis peran user &amp; admin.</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="flex-shrink-0 mt-0.5 inline-flex items-center justify-center w-8 h-8 rounded-lg bg-white/10 ring-1 ring-white/20">
                                <svg class="w-4 h-4 text-cyan-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19a3 3 0 11-6 0 3 3 0 016 0zm12-3a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </span>
                            <div>
                                <p class="font-semibold">Laporan &amp; Insight</p>
                                <p class="text-sm text-indigo-200/80">Ringkasan stok masuk, keluar, dan retur.</p>
                            </div>
                        </li>
                    </ul>
                </div>

                <!-- bottom: footer -->
                <div class="relative z-10 text-xs text-indigo-200/70">
                    &copy; {{ date('Y') }} Gudang Swalayan. All rights reserved.
                </div>
            </aside>

            <!-- ============ RIGHT: FORM PANEL ============ -->
            <main class="flex flex-col justify-center px-6 py-12 sm:px-12 lg:px-16">
                <div class="w-full max-w-md mx-auto">
                    <!-- mobile logo -->
                    <div class="lg:hidden flex items-center gap-3 mb-8">
                        <div class="flex items-center justify-center w-11 h-11 rounded-xl bg-gradient-to-br from-indigo-600 to-purple-600 text-white">
                            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M12 1.5L22.5 7.5V16.5L12 22.5L1.5 16.5V7.5L12 1.5ZM12 3.75L3.75 8.25V15.75L12 20.25L20.25 15.75V8.25L12 3.75ZM12 8.25L17.25 11.25L12 14.25L6.75 11.25L12 8.25ZM12 15.75L17.25 12.75V9.75L12 6.75L6.75 9.75V12.75L12 15.75Z" fill="currentColor"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-base font-bold text-slate-900 leading-tight">Gudang Swalayan</p>
                            <p class="text-xs text-slate-500">Inventory Management</p>
                        </div>
                    </div>

                    {{ $slot }}
                </div>
            </main>
        </div>
    </body>

    <style>
        @keyframes blob {
            0%   { transform: translate(0px, 0px) scale(1); }
            33%  { transform: translate(30px, -50px) scale(1.1); }
            66%  { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        .animate-blob { animation: blob 12s infinite ease-in-out; }
        .animation-delay-2000 { animation-delay: 2s; }
        .animation-delay-4000 { animation-delay: 4s; }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(12px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-up { animation: fadeInUp .5s ease-out both; }
    </style>
</html>
