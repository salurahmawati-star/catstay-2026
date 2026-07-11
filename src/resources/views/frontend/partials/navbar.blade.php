<!-- ========== NAVBAR ========== -->
<nav class="navbar" id="publicNavbar">

    <div class="container">

        {{-- Logo --}}
        <a class="navbar-brand" href="{{ route('home') }}">

            <div class="brand-icon">

                @if(isset($websiteSetting) && $websiteSetting->logo)

                    <img
                        src="{{ asset('storage/'.$websiteSetting->logo) }}"
                        alt="Logo"
                        style="width:40px;height:40px;border-radius:10px;object-fit:cover;">

                @else

                    🐱

                @endif

            </div>

            <span class="brand-name">
                {{ $websiteSetting->site_name ?? 'CatStay' }}
            </span>

        </a>

        {{-- Menu --}}
        <ul class="navbar-nav">

            <li>
                <a href="{{ route('home') }}#hero" class="nav-link">
                    Beranda
                </a>
            </li>

            <li>
                <a href="{{ route('home') }}#layanan" class="nav-link">
                    Layanan
                </a>
            </li>

            <li>
                <a href="{{ route('home') }}#cara-kerja" class="nav-link">
                    Cara Kerja
                </a>
            </li>

            <li>
                <a href="{{ route('home') }}#testimoni" class="nav-link">
                    Testimoni
                </a>
            </li>

        </ul>

        {{-- Action --}}
        <div class="navbar-actions">

            @guest

                <a href="{{ route('login') }}" class="btn btn-ghost">
                    Masuk
                </a>

                <a href="{{ route('register') }}" class="btn btn-primary">
                    Daftar Sekarang
                </a>

            @else

                <span style="margin-right:16px;font-weight:600;">
                    Halo, {{ auth()->user()->name }}
                </span>

                @if(auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('admin'))

                    <a href="{{ url('/admin') }}" class="btn btn-primary">
                        Dashboard Admin
                    </a>

                @else

                    <a href="{{ route('customer.dashboard') }}" class="btn btn-primary">
                        Dashboard Saya
                    </a>

                @endif

                <form
                    action="{{ route('logout') }}"
                    method="POST"
                    style="display:inline-block;margin-left:12px;">

                    @csrf

                    <button type="submit" class="btn btn-ghost">
                        Logout
                    </button>

                </form>

            @endguest

        </div>

    </div>

</nav>