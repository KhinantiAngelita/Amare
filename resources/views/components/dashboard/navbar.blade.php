<div class="dash-topbar">
    <div class="topbar-title">
        {{-- Judul halaman dinamis, bisa di-set dari tiap view via @section('page-title') --}}
        @hasSection('page-title')
            @yield('page-title')
        @else
            Dashboard
        @endif
    </div>

    <div class="topbar-actions">
        <a href="{{ route('templates.index') }}" class="btn-ghost">
            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="3" width="18" height="18" rx="2"/>
                <path d="M3 9h18M9 21V9"/>
            </svg>
            Jelajahi Template
        </a>
        <a href="{{ route('order.create') }}" class="btn-primary">
            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <line x1="12" y1="5" x2="12" y2="19"/>
                <line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            Buat Undangan
        </a>
    </div>
</div>