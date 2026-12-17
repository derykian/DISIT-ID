<!-- NAVBAR ATAS UTAMA -->
<nav>
            <a href="/" class="nav-logo">
                <img src="{{ asset('logo.png') }}" alt="Logo DISIT ID" style="height: 40px; width: auto; object-fit: contain; display: block;">
            </a>
            <div class="nav-user" style="display: flex; align-items: center;">
                @if (Route::has('login'))
                    @auth
                        <a href="/" style="color: #ffffff; text-decoration: none; font-size: 14px; font-weight: 600; margin-right: 25px;">HOME</a>
                        <a href="{{ route('keranjang') }}" style="text-decoration: none; display: flex; align-items: center; gap: 8px; margin-right: 25px;">
                            <img src="{{ asset('cart.png') }}" alt="Cart" style="height: 20px; width: auto; object-fit: contain; filter: brightness(0) invert(1);">
                            <span style="color: #a4b0be; font-size: 14px; font-weight: 600;">({{ count(session()->get('cart', [])) }})</span>
                        </a>
                        <a href="{{ route('akun') }}" style="text-decoration: none; display: flex; align-items: center; margin-right: 8px;">
                            <img src="{{ asset('akun.png') }}" alt="Akun" style="height: 20px; width: auto; object-fit: contain; filter: brightness(0) invert(1);">
                        </a>
                        <span class="user-name" style="margin-right: 15px; color: #ffffff; font-size: 14px; font-weight: 600;">{{ Auth::user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}" style="display: inline; margin: 0;">
                            @csrf
                            <button type="submit" class="btn-auth btn-logout">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn-auth btn-login" style="margin-right: 10px;">Login Masuk</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn-auth btn-register">Daftar Akun</a>
                        @endif
                    @endauth
                @endif
            </div>
        </nav>