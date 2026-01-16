<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <!-- Brand -->
        <a class="navbar-brand fw-bold" href="{{ route('disabilitas.index') }}">
            Data Disabilitas
        </a>

        <!-- Toggler -->
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Nav -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link px-3 {{ request()->routeIs('disabilitas.index') ? 'active fw-bold' : '' }}" 
                       href="{{ route('disabilitas.index') }}">
                        <i class="fas fa-table me-1"></i>Data Publik
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 {{ request()->routeIs('disabilitas.create') ? 'active fw-bold' : '' }}" 
                       href="{{ route('disabilitas.create') }}">
                        <i class="fas fa-user-plus me-1"></i>Daftar Baru
                    </a>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto">
                @auth
                    <!-- Admin Dashboard -->
                    <li class="nav-item">
                        <a class="nav-link px-3" href="{{ route('admin.index') }}">
                            <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                        </a>
                    </li>

                    <!-- User Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" 
                           id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=random&rounded=true&size=32" 
                                 class="rounded-circle me-2" alt="Avatar">
                            <span>{{ Str::limit(Auth::user()->name, 12) }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="userDropdown">
                            <li>
                                <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                    <i class="fas fa-user-cog me-2"></i>Profil
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="fas fa-sign-out-alt me-2"></i>Keluar
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <!-- Login / Register -->
                    <li class="nav-item">
                        <a class="nav-link px-3" href="{{ route('login') }}">
                            <i class="fas fa-sign-in-alt me-1"></i>Masuk
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 btn btn-outline-light rounded-pill ms-2" href="{{ route('register') }}">
                            <i class="fas fa-user-plus me-1"></i>Daftar
                        </a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<!-- Optional CSS for extra polish -->
<style>
.navbar-brand {
    letter-spacing: .5px;
}
.nav-link {
    transition: all .2s;
}
.nav-link:hover {
    transform: translateY(-1px);
}
.dropdown-menu {
    border: none;
}
@media (max-width: 991px) {
    .navbar-nav.ms-auto {
        border-top: 1px solid rgba(255,255,255,.2);
        margin-top: .5rem;
        padding-top: .5rem;
    }
}
</style>