<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Page Header -->
            <div style="display: flex; flex-direction: column; gap: 0.5rem; margin-bottom: 1.5rem;">
                <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.75rem; color: #6B7280;">
                    <a href="{{ route('dashboard') }}" style="color: #6B7280; text-decoration: none;" onmouseover="this.style.color='#3B82F6'" onmouseout="this.style.color='#6B7280'">Dashboard</a>
                    <svg style="width: 0.875rem; height: 0.875rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    <span style="color: #111827; font-weight: 500;">Manajemen User</span>
                </div>
                <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
                    <div>
                        <h1 style="font-size: 1.75rem; font-weight: 700; color: #111827; margin: 0; letter-spacing: -0.025em;">Manajemen User</h1>
                        <p style="font-size: 0.875rem; color: #6B7280; margin: 0.25rem 0 0;">Kelola pengguna sistem dan hak akses</p>
                    </div>
                    <a href="{{ route('users.create') }}" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.625rem 1rem; background: linear-gradient(135deg, #EC4899, #DB2777); color: white; text-decoration: none; border-radius: 0.5rem; font-size: 0.875rem; font-weight: 600; box-shadow: 0 2px 6px rgba(236,72,153,0.3); transition: all 0.15s;" onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(236,72,153,0.4)'" onmouseout="this.style.transform='none'; this.style.boxShadow='0 2px 6px rgba(236,72,153,0.3)'">
                        <svg style="width: 1rem; height: 1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        Tambah User
                    </a>
                </div>
            </div>

            <!-- Stats Quick Cards -->
            @php
                $totalUsers = $users->total();
                $activeUsers = collect($users->items())->where('is_active', true)->count();
                $kepalaCount = collect($users->items())->where('role.name', 'kepala_gudang')->count();
            @endphp
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 0.875rem; margin-bottom: 1.5rem;">
                <div style="background: white; border: 1px solid #E5E7EB; border-radius: 0.75rem; padding: 1rem; box-shadow: 0 1px 3px rgba(0,0,0,0.04); display: flex; align-items: center; gap: 0.75rem;">
                    <div style="width: 2.5rem; height: 2.5rem; border-radius: 0.625rem; background: linear-gradient(135deg, #3B82F6, #2563EB); display: flex; align-items: center; justify-content: center;">
                        <svg style="width: 1.25rem; height: 1.25rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <div>
                        <p style="font-size: 0.75rem; color: #6B7280; margin: 0;">Total Users</p>
                        <p style="font-size: 1.25rem; font-weight: 700; color: #111827; margin: 0;">{{ $totalUsers }}</p>
                    </div>
                </div>
                <div style="background: white; border: 1px solid #E5E7EB; border-radius: 0.75rem; padding: 1rem; box-shadow: 0 1px 3px rgba(0,0,0,0.04); display: flex; align-items: center; gap: 0.75rem;">
                    <div style="width: 2.5rem; height: 2.5rem; border-radius: 0.625rem; background: linear-gradient(135deg, #10B981, #059669); display: flex; align-items: center; justify-content: center;">
                        <svg style="width: 1.25rem; height: 1.25rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <p style="font-size: 0.75rem; color: #6B7280; margin: 0;">Aktif</p>
                        <p style="font-size: 1.25rem; font-weight: 700; color: #111827; margin: 0;">{{ $activeUsers }}</p>
                    </div>
                </div>
                <div style="background: white; border: 1px solid #E5E7EB; border-radius: 0.75rem; padding: 1rem; box-shadow: 0 1px 3px rgba(0,0,0,0.04); display: flex; align-items: center; gap: 0.75rem;">
                    <div style="width: 2.5rem; height: 2.5rem; border-radius: 0.625rem; background: linear-gradient(135deg, #8B5CF6, #7C3AED); display: flex; align-items: center; justify-content: center;">
                        <svg style="width: 1.25rem; height: 1.25rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg>
                    </div>
                    <div>
                        <p style="font-size: 0.75rem; color: #6B7280; margin: 0;">Kepala Gudang</p>
                        <p style="font-size: 1.25rem; font-weight: 700; color: #111827; margin: 0;">{{ $kepalaCount }}</p>
                    </div>
                </div>
            </div>

            <!-- Table Card -->
            <div style="background: white; border: 1px solid #E5E7EB; border-radius: 0.75rem; box-shadow: 0 1px 3px rgba(0,0,0,0.05); overflow: hidden;">
                <div style="padding: 1rem 1.25rem; border-bottom: 1px solid #E5E7EB; display: flex; align-items: center; gap: 0.625rem; background: #F9FAFB;">
                    <div style="width: 2rem; height: 2rem; border-radius: 0.5rem; background: linear-gradient(135deg, #EC4899, #DB2777); display: flex; align-items: center; justify-content: center;">
                        <svg style="width: 1rem; height: 1rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <div>
                        <h3 style="font-size: 0.9375rem; font-weight: 600; color: #111827; margin: 0;">Daftar User</h3>
                        <p style="font-size: 0.75rem; color: #6B7280; margin: 0;">Pengguna sistem terdaftar</p>
                    </div>
                </div>

                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: #F9FAFB; border-bottom: 1px solid #E5E7EB;">
                                <th style="padding: 0.75rem 1rem; text-align: left; font-weight: 600; font-size: 0.6875rem; text-transform: uppercase; letter-spacing: 0.05em; color: #6B7280;">User</th>
                                <th style="padding: 0.75rem 1rem; text-align: left; font-weight: 600; font-size: 0.6875rem; text-transform: uppercase; letter-spacing: 0.05em; color: #6B7280;">Role</th>
                                <th style="padding: 0.75rem 1rem; text-align: center; font-weight: 600; font-size: 0.6875rem; text-transform: uppercase; letter-spacing: 0.05em; color: #6B7280;">Status</th>
                                <th style="padding: 0.75rem 1rem; text-align: left; font-weight: 600; font-size: 0.6875rem; text-transform: uppercase; letter-spacing: 0.05em; color: #6B7280;">Bergabung</th>
                                <th style="padding: 0.75rem 1rem; text-align: center; font-weight: 600; font-size: 0.6875rem; text-transform: uppercase; letter-spacing: 0.05em; color: #6B7280;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                                @php
                                    $isKepala = $user->role->name === 'kepala_gudang';
                                    $roleColor = $isKepala ? ['bg' => '#F5F3FF', 'text' => '#6D28D9', 'border' => '#DDD6FE'] : ['bg' => '#ECFDF5', 'text' => '#059669', 'border' => '#A7F3D0'];
                                    $avatarBg = $isKepala ? 'linear-gradient(135deg, #8B5CF6, #6D28D9)' : 'linear-gradient(135deg, #10B981, #059669)';
                                @endphp
                                <tr style="border-bottom: 1px solid #F3F4F6; transition: background 0.15s;" onmouseover="this.style.background='#F9FAFB'" onmouseout="this.style.background='transparent'">
                                    <td style="padding: 0.875rem 1rem;">
                                        <div style="display: flex; align-items: center; gap: 0.75rem;">
                                            <div style="width: 2.5rem; height: 2.5rem; min-width: 2.5rem; flex-shrink: 0; border-radius: 9999px; background: {{ $avatarBg }}; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 0.875rem; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <div style="font-weight: 600; color: #111827; font-size: 0.875rem;">{{ $user->name }}</div>
                                                <div style="font-size: 0.75rem; color: #6B7280;">{{ $user->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="padding: 0.875rem 1rem;">
                                        <span style="display: inline-flex; align-items: center; gap: 0.25rem; padding: 0.25rem 0.625rem; background: {{ $roleColor['bg'] }}; color: {{ $roleColor['text'] }}; border: 1px solid {{ $roleColor['border'] }}; border-radius: 9999px; font-size: 0.75rem; font-weight: 600;">
                                            @if($isKepala)
                                                <svg style="width: 0.75rem; height: 0.75rem;" fill="currentColor" viewBox="0 0 20 20"><path d="M5 4a2 2 0 012-2h6a2 2 0 012 2v14l-5-2.5L5 18V4z"></path></svg>
                                            @else
                                                <svg style="width: 0.75rem; height: 0.75rem;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
                                            @endif
                                            {{ $user->role->display_name }}
                                        </span>
                                    </td>
                                    <td style="padding: 0.875rem 1rem; text-align: center;">
                                        @if($user->is_active)
                                            <span style="display: inline-flex; align-items: center; gap: 0.25rem; padding: 0.25rem 0.625rem; background: #ECFDF5; color: #059669; border-radius: 9999px; font-size: 0.75rem; font-weight: 600;">
                                                <span style="width: 0.5rem; height: 0.5rem; border-radius: 9999px; background: #10B981;"></span>
                                                Aktif
                                            </span>
                                        @else
                                            <span style="display: inline-flex; align-items: center; gap: 0.25rem; padding: 0.25rem 0.625rem; background: #FEF2F2; color: #DC2626; border-radius: 9999px; font-size: 0.75rem; font-weight: 600;">
                                                <span style="width: 0.5rem; height: 0.5rem; border-radius: 9999px; background: #EF4444;"></span>
                                                Non-aktif
                                            </span>
                                        @endif
                                    </td>
                                    <td style="padding: 0.875rem 1rem; color: #6B7280; font-size: 0.8125rem;">
                                        {{ $user->created_at->format('d M Y') }}
                                    </td>
                                    <td style="padding: 0.875rem 0.75rem;">
                                        <div style="display: flex; justify-content: center; gap: 0.25rem;">
                                            <form action="{{ route('users.toggle-status', $user) }}" method="POST" style="display: inline; margin: 0;">
                                                @csrf
                                                <button type="submit" style="display: inline-flex; align-items: center; justify-content: center; width: 2rem; height: 2rem; color: {{ $user->is_active ? '#D97706' : '#059669' }}; background: {{ $user->is_active ? '#FEF3C7' : '#D1FAE5' }}; border: 1px solid {{ $user->is_active ? '#FDE68A' : '#A7F3D0' }}; border-radius: 0.375rem; cursor: pointer;" title="{{ $user->is_active ? 'Non-aktifkan' : 'Aktifkan' }}">
                                                    @if($user->is_active)
                                                        <svg style="width: 0.875rem; height: 0.875rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29-3.29"></path></svg>
                                                    @else
                                                        <svg style="width: 0.875rem; height: 0.875rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                                    @endif
                                                </button>
                                            </form>
                                            @if($user->id !== auth()->id())
                                                <form action="{{ route('users.destroy', $user) }}" method="POST" style="display: inline; margin: 0;" onsubmit="return confirm('Yakin ingin menghapus user {{ $user->name }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" style="display: inline-flex; align-items: center; justify-content: center; width: 2rem; height: 2rem; color: #DC2626; background: #FEF2F2; border: 1px solid #FECACA; border-radius: 0.375rem; cursor: pointer;" title="Hapus">
                                                        <svg style="width: 0.875rem; height: 0.875rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" style="padding: 4rem 2rem; text-align: center;">
                                        <div style="width: 5rem; height: 5rem; margin: 0 auto 1rem; border-radius: 9999px; background: linear-gradient(135deg, #FCE7F3, #FBCFE8); display: flex; align-items: center; justify-content: center;">
                                            <svg style="width: 2.5rem; height: 2.5rem; color: #DB2777;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                        </div>
                                        <h3 style="font-size: 1rem; font-weight: 600; color: #111827; margin: 0 0 0.25rem;">Belum Ada User</h3>
                                        <p style="font-size: 0.875rem; color: #6B7280; margin: 0 0 1rem;">Tambahkan user pertama untuk mulai menggunakan sistem</p>
                                        <a href="{{ route('users.create') }}" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.625rem 1.25rem; background: linear-gradient(135deg, #EC4899, #DB2777); color: white; text-decoration: none; border-radius: 0.5rem; font-weight: 600; font-size: 0.875rem;">
                                            <svg style="width: 1rem; height: 1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                            Tambah User Pertama
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($users->hasPages())
                <div style="margin-top: 1.5rem; display: flex; justify-content: center;">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
