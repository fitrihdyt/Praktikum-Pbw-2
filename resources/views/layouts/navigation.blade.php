<nav class="navbar navbar-expand-lg bg-light border-bottom">
    <div class="container-fluid">

        <a class="navbar-brand" href="{{ url('#') }}">
            Manajemen Buku
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <!-- LEFT MENU -->
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="#">Landing Page</a>
                </li>

                @auth
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}" 
                           href="{{ route('dashboard') }}">Dashboard</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('buku*') ? 'active' : '' }}" href="/buku">Buku</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('category*') ? 'active' : '' }}" href="/category">Kategori</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('penulis*') ? 'active' : '' }}" href="/penulis">Penulis</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('penerbit*') ? 'active' : '' }}" href="/penerbit">Penerbit</a>
                    </li>
                @endauth
            </ul>

            <!-- RIGHT MENU -->
            <ul class="navbar-nav ms-auto">

                @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" 
                           role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Halo, {{ Auth::user()->name }}
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <li>
                                <a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a>
                            </li>
                            <li><hr class="dropdown-divider"></li>

                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item" type="submit">
                                        Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="btn btn-outline-primary btn-sm" href="{{ route('login') }}">Login</a>
                    </li>
                @endauth

            </ul>
        </div>
    </div>
</nav>
