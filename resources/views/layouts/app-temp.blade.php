<!-- Laporan Expired (Operasional) -->
                    <li>
                        <a href="{{ route('reports.expired') }}"
                               style="display: flex; align-items: center; gap: 0.75rem; padding: 0.625rem 0.875rem; border-radius: 0.5rem; text-decoration: none; transition: all 0.2s; {{ request()->routeIs('reports.expired') ? 'background: linear-gradient(90deg, rgba(239,68,68,0.2), rgba(244,63,94,0.1)); color: white; border-left: 3px solid #DC2626;' : 'color: #CBD5E1;' }}"
                               @if(!request()->routeIs('reports.expired'))
                               onmouseover="this.style.background='rgba(255,255,255,0.05)'; this.style.color='white'" 
                               onmouseout="this.style.background='transparent'; this.style.color='#CBD5E1'" 
                               @endif
                                <svg style="width: 1.125rem; height: 1.125rem; color: #DC2626; flex-shrink: 0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3L-3 3m0 4l-3-3m6 3l-3-3m-9 6h6m-6 0v6m0-6v6m0-6h9"></path>
                                </svg>
                                <span style="font-size: 0.875rem; font-weight: 500;">Laporan Expired</span>
                            </a>
                        </li>
