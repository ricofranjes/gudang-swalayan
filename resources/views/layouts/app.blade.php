<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="font-sans antialiased bg-gray-100 min-h-screen" >
    <div class="flex h-screen">
        <!-- Sidebar Navigation -->
        @php
            $menuItem = function($route, $routePattern, $icon, $label, $iconColor = '#60A5FA', $badge = null) {
                $isActive = request()->routeIs($routePattern);
                return compact('route', 'icon', 'label', 'iconColor', 'badge', 'isActive');
            };
        @endphp
        <aside style="width: 17rem; background: linear-gradient(180deg, #0F172A 0%, #1E293B 100%); flex-shrink: 0; display: flex; flex-direction: column; box-shadow: 4px 0 24px rgba(0,0,0,0.08); position: relative;">
            <!-- Logo Section -->
            <div style="padding: 1.25rem 1rem; border-bottom: 1px solid rgba(255,255,255,0.08);">
                <div style="display: flex; align-items: center; gap: 0.75rem;">
                    <div style="width: 2.5rem; height: 2.5rem; min-width: 2.5rem; background: linear-gradient(135deg, #3B82F6, #8B5CF6); border-radius: 0.625rem; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(139, 92, 246, 0.3);">
                        <svg style="width: 1.375rem; height: 1.375rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 style="font-size: 1rem; font-weight: 700; color: white; margin: 0; letter-spacing: -0.02em;">Gudang Swalayan</h1>
                        <p style="font-size: 0.6875rem; color: #94A3B8; margin: 0; letter-spacing: 0.05em; text-transform: uppercase;">Inventory System</p>
                    </div>
                </div>
            </div>

            <!-- Navigation Menu -->
            <nav style="flex: 1; padding: 1rem 0.75rem; overflow-y: auto;">
                <!-- Section: Main -->
                <p style="font-size: 0.6875rem; font-weight: 600; color: #64748B; text-transform: uppercase; letter-spacing: 0.1em; padding: 0 0.75rem; margin: 0 0 0.5rem;">Main</p>
                <ul style="list-style: none; padding: 0; margin: 0 0 1.25rem; display: flex; flex-direction: column; gap: 0.25rem;">
                    @php $active = request()->routeIs('dashboard'); @endphp
                    <li>
                        <a href="{{ route('dashboard') }}"
                           style="display: flex; align-items: center; gap: 0.75rem; padding: 0.625rem 0.875rem; border-radius: 0.5rem; text-decoration: none; transition: all 0.2s; {{ $active ? 'background: linear-gradient(90deg, rgba(59,130,246,0.2), rgba(139,92,246,0.1)); color: white; border-left: 3px solid #3B82F6;' : 'color: #CBD5E1;' }}"
                           @if(!$active) onmouseover="this.style.background='rgba(255,255,255,0.05)'; this.style.color='white'" onmouseout="this.style.background='transparent'; this.style.color='#CBD5E1'" @endif>
                            <svg style="width: 1.125rem; height: 1.125rem; color: #3B82F6; flex-shrink: 0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                            </svg>
                            <span style="font-size: 0.875rem; font-weight: 500;">Dashboard</span>
                        </a>
                    </li>
                </ul>

                @if(auth()->user()->isKepalaGudang())
                <!-- Section: Master Data -->
                <p style="font-size: 0.6875rem; font-weight: 600; color: #64748B; text-transform: uppercase; letter-spacing: 0.1em; padding: 0 0.75rem; margin: 0 0 0.5rem;">Master Data</p>
                <ul style="list-style: none; padding: 0; margin: 0 0 1.25rem; display: flex; flex-direction: column; gap: 0.25rem;">
                    @php $active = request()->routeIs('items.*'); @endphp
                    <li>
                        <a href="{{ route('items.index') }}"
                           style="display: flex; align-items: center; gap: 0.75rem; padding: 0.625rem 0.875rem; border-radius: 0.5rem; text-decoration: none; transition: all 0.2s; {{ $active ? 'background: linear-gradient(90deg, rgba(34,197,94,0.2), rgba(16,185,129,0.1)); color: white; border-left: 3px solid #22C55E;' : 'color: #CBD5E1;' }}"
                           @if(!$active) onmouseover="this.style.background='rgba(255,255,255,0.05)'; this.style.color='white'" onmouseout="this.style.background='transparent'; this.style.color='#CBD5E1'" @endif>
                            <svg style="width: 1.125rem; height: 1.125rem; color: #22C55E; flex-shrink: 0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                            <span style="font-size: 0.875rem; font-weight: 500;">Data Barang</span>
                        </a>
                    </li>
                    @php $active = request()->routeIs('categories.*'); @endphp
                    <li>
                        <a href="{{ route('categories.index') }}"
                           style="display: flex; align-items: center; gap: 0.75rem; padding: 0.625rem 0.875rem; border-radius: 0.5rem; text-decoration: none; transition: all 0.2s; {{ $active ? 'background: linear-gradient(90deg, rgba(168,85,247,0.2), rgba(139,92,246,0.1)); color: white; border-left: 3px solid #A855F7;' : 'color: #CBD5E1;' }}"
                           @if(!$active) onmouseover="this.style.background='rgba(255,255,255,0.05)'; this.style.color='white'" onmouseout="this.style.background='transparent'; this.style.color='#CBD5E1'" @endif>
                            <svg style="width: 1.125rem; height: 1.125rem; color: #A855F7; flex-shrink: 0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                            <span style="font-size: 0.875rem; font-weight: 500;">Kategori</span>
                        </a>
                    </li>
                    @php $active = request()->routeIs('suppliers.*'); @endphp
                    <li>
                        <a href="{{ route('suppliers.index') }}"
                           style="display: flex; align-items: center; gap: 0.75rem; padding: 0.625rem 0.875rem; border-radius: 0.5rem; text-decoration: none; transition: all 0.2s; {{ $active ? 'background: linear-gradient(90deg, rgba(245,158,11,0.2), rgba(217,119,6,0.1)); color: white; border-left: 3px solid #F59E0B;' : 'color: #CBD5E1;' }}"
                           @if(!$active) onmouseover="this.style.background='rgba(255,255,255,0.05)'; this.style.color='white'" onmouseout="this.style.background='transparent'; this.style.color='#CBD5E1'" @endif>
                            <svg style="width: 1.125rem; height: 1.125rem; color: #F59E0B; flex-shrink: 0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                            <span style="font-size: 0.875rem; font-weight: 500;">Supplier</span>
                        </a>
                    </li>
                </ul>
                @endif

                @if(auth()->user()->isPegawai() || auth()->user()->isStafGudang())
                <!-- Section: Aktivitas -->
                <p style="font-size: 0.6875rem; font-weight: 600; color: #64748B; text-transform: uppercase; letter-spacing: 0.1em; padding: 0 0.75rem; margin: 0 0 0.5rem;">Aktivitas</p>
                <ul style="list-style: none; padding: 0; margin: 0 0 1.25rem; display: flex; flex-direction: column; gap: 0.25rem;">
                    @if(auth()->user()->isPegawai())
                    @php $active = request()->routeIs('requests.my', 'requests.create', 'requests.show'); @endphp
                    <li>
                        <a href="{{ route('requests.my') }}"
                           style="display: flex; align-items: center; gap: 0.75rem; padding: 0.625rem 0.875rem; border-radius: 0.5rem; text-decoration: none; transition: all 0.2s; {{ $active ? 'background: linear-gradient(90deg, rgba(249,115,22,0.2), rgba(239,68,68,0.1)); color: white; border-left: 3px solid #F97316;' : 'color: #CBD5E1;' }}"
                           @if(!$active) onmouseover="this.style.background='rgba(255,255,255,0.05)'; this.style.color='white'" onmouseout="this.style.background='transparent'; this.style.color='#CBD5E1'" @endif>
                            <svg style="width: 1.125rem; height: 1.125rem; color: #F97316; flex-shrink: 0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                            <span style="font-size: 0.875rem; font-weight: 500;">Request Barang</span>
                        </a>
                    </li>
                    @endif
                    @if(auth()->user()->isStafGudang())
                    @php 
                        $activeOpname = request()->routeIs('stok-opname.*'); 
                        $activePersiapan = request()->routeIs('notifications.index');
                        $unreadPersiapan = auth()->user()->unreadNotificationsCount();
                    @endphp
                    <li>
                        <a href="{{ route('stok-opname.index') }}"
                           style="display: flex; align-items: center; gap: 0.75rem; padding: 0.625rem 0.875rem; border-radius: 0.5rem; text-decoration: none; transition: all 0.2s; {{ $activeOpname ? 'background: linear-gradient(90deg, rgba(20,184,166,0.2), rgba(6,182,212,0.1)); color: white; border-left: 3px solid #14B8A6;' : 'color: #CBD5E1;' }}"
                           @if(!$activeOpname) onmouseover="this.style.background='rgba(255,255,255,0.05)'; this.style.color='white'" onmouseout="this.style.background='transparent'; this.style.color='#CBD5E1'" @endif>
                            <svg style="width: 1.125rem; height: 1.125rem; color: #14B8A6; flex-shrink: 0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                            </svg>
                            <span style="font-size: 0.875rem; font-weight: 500;">Stok Opname</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('notifications.index') }}"
                           style="display: flex; align-items: center; gap: 0.75rem; padding: 0.625rem 0.875rem; border-radius: 0.5rem; text-decoration: none; transition: all 0.2s; {{ $activePersiapan ? 'background: linear-gradient(90deg, rgba(239,68,68,0.2), rgba(244,63,94,0.1)); color: white; border-left: 3px solid #EF4444;' : 'color: #CBD5E1;' }}"
                           @if(!$activePersiapan) onmouseover="this.style.background='rgba(255,255,255,0.05)'; this.style.color='white'" onmouseout="this.style.background='transparent'; this.style.color='#CBD5E1'" @endif>
                            <svg style="width: 1.125rem; height: 1.125rem; color: #EF4444; flex-shrink: 0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                            </svg>
                            <span style="font-size: 0.875rem; font-weight: 500; flex: 1;">Persiapan Barang</span>
                            @if($unreadPersiapan > 0)
                                <span style="background: #EF4444; color: white; font-size: 0.625rem; font-weight: 700; padding: 0.125rem 0.4rem; border-radius: 9999px; min-width: 1.25rem; text-align: center;">{{ $unreadPersiapan }}</span>
                            @endif
                        </a>
                    </li>
                    @endif
                </ul>
                @endif

                @if(auth()->user()->isStafGudang() || auth()->user()->isKepalaGudang())
                <!-- Section: Laporan Sistem -->
                <p style="font-size: 0.6875rem; font-weight: 600; color: #64748B; text-transform: uppercase; letter-spacing: 0.1em; padding: 0 0.75rem; margin: 0 0 0.5rem;">Laporan Sistem</p>
                <ul style="list-style: none; padding: 0; margin: 0 0 1.25rem; display: flex; flex-direction: column; gap: 0.25rem;">
                    @php 
                        $isNotifSystemActive = request()->routeIs('notifications.system.*') || request()->routeIs('reports.supplier-transactions'); 
                    @endphp
                    <li x-data="{ expanded: {{ $isNotifSystemActive ? 'true' : 'false' }} }">
                        <button @click="expanded = !expanded"
                           style="width: 100%; display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; padding: 0.625rem 0.875rem; border-radius: 0.5rem; text-decoration: none; transition: all 0.2s; border: none; cursor: pointer; {{ $isNotifSystemActive ? 'background: linear-gradient(90deg, rgba(220,38,38,0.2), rgba(239,68,68,0.1)); color: white; border-left: 3px solid #DC2626;' : 'background: transparent; color: #CBD5E1;' }}"
                           @if(!$isNotifSystemActive) onmouseover="this.style.background='rgba(255,255,255,0.05)'; this.style.color='white'" onmouseout="this.style.background='transparent'; this.style.color='#CBD5E1'" @endif>
                            <div style="display: flex; align-items: center; gap: 0.75rem; flex: 1;">
                                <svg style="width: 1.125rem; height: 1.125rem; color: #DC2626; flex-shrink: 0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span style="font-size: 0.875rem; font-weight: 500;">Laporan Sistem</span>
                            </div>
                        </button>
                        
                        <ul x-show="expanded" style="list-style: none; padding: 0.5rem 0 0 2.5rem; margin: 0; display: flex; flex-direction: column; gap: 0.25rem;" x-cloak>
                            @if(auth()->user()->isKepalaGudang())
                            @php $isInputActive = request()->routeIs('reports.supplier-transactions'); @endphp
                            <li>
                                <a href="{{ route('reports.supplier-transactions') }}" style="display: block; padding: 0.5rem; font-size: 0.8125rem; color: {{ $isInputActive ? 'white' : '#94A3B8' }}; text-decoration: none; transition: color 0.2s; font-weight: {{ $isInputActive ? '600' : '500' }};" onmouseover="this.style.color='white'" onmouseout="this.style.color='{{ $isInputActive ? 'white' : '#94A3B8' }}'">
                                Laporan Input Barang
                                </a>
                            </li>
                            @endif
                            @php $isKeluarActive = request()->routeIs('notifications.system.expired'); @endphp
                            <li>
                                <a href="{{ route('notifications.system.expired') }}" style="display: flex; align-items: center; justify-content: space-between; padding: 0.5rem; font-size: 0.8125rem; color: {{ $isKeluarActive ? 'white' : '#94A3B8' }}; text-decoration: none; transition: color 0.2s; font-weight: {{ $isKeluarActive ? '600' : '500' }};" onmouseover="this.style.color='white'" onmouseout="this.style.color='{{ $isKeluarActive ? 'white' : '#94A3B8' }}'">
                                <span>Laporan Barang exp</span>
                                @php $unreadSystem = auth()->user()->unreadNotificationsCountByType('auto_deduct_near_expiry'); @endphp
                                @if($unreadSystem > 0)
                                    <span style="background: #EF4444; color: white; font-size: 0.5rem; font-weight: 700; padding: 0.1rem 0.3rem; border-radius: 9999px; min-width: 1rem; text-align: center;">{{ $unreadSystem }}</span>
                                @endif
                                </a>
                            </li>
                        </ul>
                    </li>
                    @endif
                </ul>

                @if(auth()->user()->isKepalaGudang())
                <!-- Section: Operasional -->
                <p style="font-size: 0.6875rem; font-weight: 600; color: #64748B; text-transform: uppercase; letter-spacing: 0.1em; padding: 0 0.75rem; margin: 0 0 0.5rem;">Operasional</p>
                <ul style="list-style: none; padding: 0; margin: 0 0 1.25rem; display: flex; flex-direction: column; gap: 0.25rem;">
                    @php $active = request()->routeIs('stok-opname.*'); @endphp
                    <li>
                        <a href="{{ route('stok-opname.index') }}"
                           style="display: flex; align-items: center; gap: 0.75rem; padding: 0.625rem 0.875rem; border-radius: 0.5rem; text-decoration: none; transition: all 0.2s; {{ $active ? 'background: linear-gradient(90deg, rgba(20,184,166,0.2), rgba(6,182,212,0.1)); color: white; border-left: 3px solid #14B8A6;' : 'color: #CBD5E1;' }}"
                           @if(!$active) onmouseover="this.style.background='rgba(255,255,255,0.05)'; this.style.color='white'" onmouseout="this.style.background='transparent'; this.style.color='#CBD5E1'" @endif>
                            <svg style="width: 1.125rem; height: 1.125rem; color: #14B8A6; flex-shrink: 0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                            </svg>
                            <span style="font-size: 0.875rem; font-weight: 500; flex: 1;">Stok Opname</span>
                            @php $unreadOpname = auth()->user()->unreadNotificationsCountByType('stock_opname_submitted'); @endphp
                            @if($unreadOpname > 0)
                                <span style="background: #14B8A6; color: white; font-size: 0.625rem; font-weight: 700; padding: 0.125rem 0.4rem; border-radius: 9999px; min-width: 1.25rem; text-align: center;">{{ $unreadOpname }}</span>
                            @endif
                        </a>
                    </li>
                    <!-- Permintaan Barang (Standalone) -->
                    @php $activePermintaan = request()->routeIs('notifications.index') && !request()->routeIs('notifications.system.*'); $unread = auth()->user()->unreadNotificationsCount(); @endphp
                    <li>
                        <a href="{{ route('notifications.index') }}"
                           style="display: flex; align-items: center; gap: 0.75rem; padding: 0.625rem 0.875rem; border-radius: 0.5rem; text-decoration: none; transition: all 0.2s; {{ $activePermintaan ? 'background: linear-gradient(90deg, rgba(239,68,68,0.2), rgba(244,63,94,0.1)); color: white; border-left: 3px solid #EF4444;' : 'color: #CBD5E1;' }}"
                           @if(!$activePermintaan) onmouseover="this.style.background='rgba(255,255,255,0.05)'; this.style.color='white'" onmouseout="this.style.background='transparent'; this.style.color='#CBD5E1'" @endif>
                            <svg style="width: 1.125rem; height: 1.125rem; color: #EF4444; flex-shrink: 0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                            </svg>
                            <span style="font-size: 0.875rem; font-weight: 500; flex: 1;">Permintaan Barang</span>
                            @if($unread > 0)
                                <span style="background: #EF4444; color: white; font-size: 0.625rem; font-weight: 700; padding: 0.125rem 0.4rem; border-radius: 9999px; min-width: 1.25rem; text-align: center;">{{ $unread }}</span>
                            @endif
                        </a>
                    </li>


                    
                                    </ul>

                <!-- Section: Manajemen -->
                <p style="font-size: 0.6875rem; font-weight: 600; color: #64748B; text-transform: uppercase; letter-spacing: 0.1em; padding: 0 0.75rem; margin: 0 0 0.5rem;">Manajemen</p>
                <ul style="list-style: none; padding: 0; margin: 0 0 1.25rem; display: flex; flex-direction: column; gap: 0.25rem;">
                    @php $active = request()->routeIs('users.*'); @endphp
                    <li>
                        <a href="{{ route('users.index') }}"
                           style="display: flex; align-items: center; gap: 0.75rem; padding: 0.625rem 0.875rem; border-radius: 0.5rem; text-decoration: none; transition: all 0.2s; {{ $active ? 'background: linear-gradient(90deg, rgba(236,72,153,0.2), rgba(244,114,182,0.1)); color: white; border-left: 3px solid #EC4899;' : 'color: #CBD5E1;' }}"
                           @if(!$active) onmouseover="this.style.background='rgba(255,255,255,0.05)'; this.style.color='white'" onmouseout="this.style.background='transparent'; this.style.color='#CBD5E1'" @endif>
                            <svg style="width: 1.125rem; height: 1.125rem; color: #EC4899; flex-shrink: 0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                            <span style="font-size: 0.875rem; font-weight: 500;">Manajemen User</span>
                        </a>
                    </li>
                </ul>
                   <!-- Section: Laporan -->
                <p style="font-size: 0.6875rem; font-weight: 600; color: #64748B; text-transform: uppercase; letter-spacing: 0.1em; padding: 0 0.75rem; margin: 0 0 0.5rem;">Reporting</p>
                <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 0.25rem;">
                    @php $active = request()->routeIs('reports.*') && !request()->routeIs('reports.supplier-transactions'); @endphp
                    <li>
                        <a href="{{ route('reports.index') }}"
                           style="display: flex; align-items: center; gap: 0.75rem; padding: 0.625rem 0.875rem; border-radius: 0.5rem; text-decoration: none; transition: all 0.2s; {{ $active ? 'background: linear-gradient(90deg, rgba(99,102,241,0.2), rgba(139,92,246,0.1)); color: white; border-left: 3px solid #6366F1;' : 'color: #CBD5E1;' }}"
                           @if(!$active) onmouseover="this.style.background='rgba(255,255,255,0.05)'; this.style.color='white'" onmouseout="this.style.background='transparent'; this.style.color='#CBD5E1'" @endif>
                            <svg style="width: 1.125rem; height: 1.125rem; color: #6366F1; flex-shrink: 0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v1a1 1 0 001 1h4a1 1 0 001-1v-1m3-2V8a2 2 0 00-2-2H8a2 2 0 00-2 2v7m3-2h6"></path>
                            </svg>
                            <span style="font-size: 0.875rem; font-weight: 500;">Laporan</span>
                        </a>
                    </li>
                </ul>
                @endif

                                </ul>
            </nav>

            <!-- User Profile Footer -->
            <div style=
            "padding: 0.875rem; border-top: 1px solid rgba(255,255,255,0.08); background: rgba(0,0,0,0.2);">
                <div style="display: flex; align-items: center; gap: 0.625rem;">
                    <div style="width: 2.25rem; height: 2.25rem; min-width: 2.25rem; flex-shrink: 0; border-radius: 9999px; background: linear-gradient(135deg, #FBBF24, #F59E0B); display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 8px rgba(245,158,11,0.3);">
                        <span style="color: white; font-weight: 700; font-size: 0.875rem;">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                    </div>
                    <div style="flex: 1; min-width: 0;">
                        <p style="font-size: 0.8125rem; font-weight: 600; color: white; margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ Auth::user()->name }}</p>
                        <p style="font-size: 0.6875rem; color: #94A3B8; margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ Auth::user()->role->display_name ?? 'User' }}</p>
                    </div>
                    <div style="width: 0.5rem; height: 0.5rem; border-radius: 9999px; background: #22C55E; box-shadow: 0 0 0 2px rgba(34,197,94,0.2);"></div>
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col">
            <!-- Top Header -->
            <header style="background: linear-gradient(135deg, #1E3A8A 0%, #3730A3 50%, #6D28D9 100%); border-bottom: 3px solid rgba(255,255,255,0.1); box-shadow: 0 4px 12px rgba(0,0,0,0.08);">
                <div style="padding: 1rem 1.5rem;">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <!-- Brand Section -->
                        <div style="display: flex; align-items: center; gap: 0.875rem;">
                            <div style="width: 2.75rem; height: 2.75rem; background: rgba(255,255,255,0.15); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(8px); border: 1px solid rgba(255,255,255,0.2);">
                                <svg style="width: 1.5rem; height: 1.5rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                            </div>
                            <div>
                                <h1 style="font-size: 1.25rem; font-weight: 700; color: white; margin: 0; letter-spacing: -0.025em;">Sistem Inventory Management</h1>
                                <p style="font-size: 0.75rem; color: rgba(219, 234, 254, 0.85); margin: 0; letter-spacing: 0.05em;">Gudang Swalayan</p>
                            </div>
                        </div>

                        <!-- Right Section: Notif + User -->
                        <div style="display: flex; align-items: center; gap: 1rem;">
                            @auth
                            @if(auth()->user()->isKepalaGudang())
                            <a href="{{ route('notifications.index') }}" style="position: relative; display: inline-flex; align-items: center; justify-content: center; width: 2.5rem; height: 2.5rem; background: rgba(255,255,255,0.15); border-radius: 0.5rem; color: white; transition: background 0.2s;" onmouseover="this.style.background='rgba(255,255,255,0.25)'" onmouseout="this.style.background='rgba(255,255,255,0.15)'">
                                <svg style="width: 1.25rem; height: 1.25rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                                </svg>
                                @if(auth()->user()->unreadNotificationsCount() > 0)
                                <span style="position: absolute; top: -4px; right: -4px; min-width: 1.25rem; height: 1.25rem; background: #EF4444; color: white; font-size: 0.625rem; font-weight: 700; border-radius: 9999px; display: flex; align-items: center; justify-content: center; padding: 0 4px; border: 2px solid white;">
                                    {{ auth()->user()->unreadNotificationsCount() }}
                                </span>
                                @endif
                            </a>
                            @endif

                            <!-- User Dropdown -->
                            <div x-data="{ open: false }" style="position: relative;">
                                <button @click="open = !open" style="display: flex; align-items: center; gap: 0.625rem; padding: 0.375rem 0.875rem 0.375rem 0.375rem; background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.2); border-radius: 9999px; color: white; cursor: pointer; transition: background 0.2s;" onmouseover="this.style.background='rgba(255,255,255,0.25)'" onmouseout="this.style.background='rgba(255,255,255,0.15)'">
                                    <div style="width: 2rem; height: 2rem; min-width: 2rem; flex-shrink: 0; background: linear-gradient(135deg, #FBBF24, #F59E0B); border-radius: 9999px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 0.875rem;">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </div>
                                    <div style="text-align: left; line-height: 1.2;">
                                        <p style="font-size: 0.8125rem; font-weight: 600; margin: 0;">{{ Auth::user()->name }}</p>
                                        <p style="font-size: 0.6875rem; opacity: 0.8; margin: 0;">{{ Auth::user()->role->display_name ?? 'User' }}</p>
                                    </div>
                                    <svg style="width: 1rem; height: 1rem; transition: transform 0.2s;" :style="open ? 'transform: rotate(180deg)' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>

                                <div x-show="open"
                                     x-transition:enter="transition ease-out duration-150"
                                     x-transition:enter-start="transform opacity-0 scale-95"
                                     x-transition:enter-end="transform opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-100"
                                     x-transition:leave-start="transform opacity-100 scale-100"
                                     x-transition:leave-end="transform opacity-0 scale-95"
                                     @click.away="open = false"
                                     style="position: absolute; right: 0; top: 100%; margin-top: 0.5rem; width: 16rem; background: white; border-radius: 0.75rem; box-shadow: 0 10px 25px rgba(0,0,0,0.15); border: 1px solid #E5E7EB; z-index: 50; overflow: hidden;"
                                     x-cloak>
                                    <!-- Header info -->
                                    <div style="padding: 1rem; background: linear-gradient(135deg, #F3F4F6, #E5E7EB); border-bottom: 1px solid #E5E7EB;">
                                        <p style="font-size: 0.875rem; font-weight: 600; color: #111827; margin: 0;">{{ Auth::user()->name }}</p>
                                        <p style="font-size: 0.75rem; color: #6B7280; margin: 0.125rem 0 0;">{{ Auth::user()->email }}</p>
                                    </div>
                                    <!-- Menu items -->
                                    <div style="padding: 0.375rem;">
                                        <a href="{{ route('profile.edit') }}" style="display: flex; align-items: center; gap: 0.625rem; padding: 0.625rem 0.75rem; font-size: 0.875rem; color: #374151; border-radius: 0.5rem; text-decoration: none; transition: background 0.15s;" onmouseover="this.style.background='#F3F4F6'" onmouseout="this.style.background='transparent'">
                                            <svg style="width: 1.125rem; height: 1.125rem; color: #6B7280;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                            </svg>
                                            Profile Saya
                                        </a>
                                        <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                                            @csrf
                                            <button type="submit" style="width: 100%; display: flex; align-items: center; gap: 0.625rem; padding: 0.625rem 0.75rem; font-size: 0.875rem; color: #DC2626; border: none; background: transparent; border-radius: 0.5rem; cursor: pointer; text-align: left; transition: background 0.15s;" onmouseover="this.style.background='#FEF2F2'" onmouseout="this.style.background='transparent'">
                                                <svg style="width: 1.125rem; height: 1.125rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                                </svg>
                                                Keluar
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @endauth
                        </div>
                    </div>
                </div>
            </header>

                <!-- Page Content -->
                <main class="flex-1 p-6 overflow-auto">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </div>
</body>
</html>
