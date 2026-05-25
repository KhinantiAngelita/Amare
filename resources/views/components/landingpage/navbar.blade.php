<nav class="navbar" id="mainNavbar">
    <div class="nav-container">

        {{-- Logo --}}
        <a href="{{ route('home') }}" class="nav-logo">Ama<span>re</span></a>

        {{-- Nav links --}}
        <ul class="nav-links" id="navLinks">
            <li><a href="#about"     class="nav-link">Tentang Kami</a></li>
            <li><a href="#features"  class="nav-link">Fitur</a></li>
            <li><a href="#templates" class="nav-link">Template</a></li>
            <li><a href="#pricing"   class="nav-link">Harga</a></li>
        </ul>

        {{-- Auth area --}}
        <div class="nav-auth">
            @auth
                <div class="nav-user" id="navUserBtn" role="button"
                     aria-haspopup="true" aria-expanded="false">
                    <div class="nav-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <span class="nav-username">
                        {{ explode(' ', auth()->user()->name)[0] }}
                    </span>
                    <svg class="nav-caret" width="12" height="12" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M6 9l6 6 6-6"/>
                    </svg>
                </div>

                <div class="nav-dropdown" id="navDropdown">
                    <a href="{{ route('dashboard') }}" class="nav-drop-item">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2">
                            <rect x="3"  y="3"  width="7" height="7" rx="1"/>
                            <rect x="14" y="3"  width="7" height="7" rx="1"/>
                            <rect x="3"  y="14" width="7" height="7" rx="1"/>
                            <rect x="14" y="14" width="7" height="7" rx="1"/>
                        </svg>
                        Dashboard
                    </a>
                    <div class="nav-drop-divider"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="nav-drop-item nav-drop-logout">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="2">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                <polyline points="16 17 21 12 16 7"/>
                                <line x1="21" y1="12" x2="9" y2="12"/>
                            </svg>
                            Keluar
                        </button>
                    </form>
                </div>
            @else
                <a href="{{ route('login') }}"    class="nav-login">Masuk</a>
                <a href="{{ route('register') }}" class="nav-cta">Daftar Gratis</a>
            @endauth
        </div>

        {{-- Hamburger --}}
        <button class="nav-hamburger" id="navHamburger"
                aria-label="Buka menu" aria-expanded="false">
            <span></span>
            <span></span>
            <span></span>
        </button>

    </div>
</nav>
