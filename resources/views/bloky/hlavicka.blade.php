<header class="header">
    <div class="header-inner">
        <a href="{{ route('home') }}" class="logo">PC Builder</a>

        <nav class="nav">
            <a href="{{ route('builds.index') }}">Sestavit</a>
            <a href="{{ route('builds.mine') }}">Moje sestavy</a>

            @guest
                <a href="{{ route('login') }}">Přihlásit</a>
            @endguest

            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Odhlásit</button>
                </form>
            @endauth

            <span class="nav-divider"></span>

            {{-- rezim se prepina v PHP, bez JS --}}
            <form method="POST" action="{{ route('theme') }}">
                @csrf
                <button type="submit">Režim</button>
            </form>
        </nav>
    </div>
</header>
