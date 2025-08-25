<nav class="navbar navbar-dark bg-dark fixed-top py-2">
  <div class="container">
    <!-- Logo + Brand -->
    <a class="navbar-brand me-5" href="/">
      <div class="d-flex align-items-center">
        <img src="{{ asset('images/cop-tabc.png') }}" alt="TABC-TL Logo" width="40" height="40" class="d-inline-block align-top me-2">
        <span class="fw-bold">TABC-TL</span>
      </div>
    </a>

    <!-- Desktop Navigation -->
    <div class="d-none d-lg-block">
      <ul class="navbar-nav mx-auto d-flex flex-row">
        <li class="nav-item mx-2">
          <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/">Baranda</a>
        </li>
        <li class="nav-item mx-2">
          <a class="nav-link {{ request()->is('konaba-ami') ? 'active' : '' }}" href="/konaba-ami">Konaba Ami</a>
        </li>
        <li class="nav-item mx-2">
          <a class="nav-link {{ request()->is('schedules') ? 'active' : '' }}" href="/schedules">Orariu Misa</a>
        </li>
        <li class="nav-item mx-2">
          <a class="nav-link {{ request()->is('articles*') ? 'active' : '' }}" href="/articles">Artigu Espiritual</a>
        </li>
        <li class="nav-item mx-2">
          <a class="nav-link {{ request()->is('lyrics') ? 'active' : '' }}" href="/lyrics">Letra Muzika</a>
        </li>
        <li class="nav-item mx-2">
          <a class="nav-link {{ request()->is('galleries') ? 'active' : '' }}" href="/galleries">Galeria Foto</a>
        </li>
    </div>

    <!-- Desktop User Dropdown / Login -->
    <div class="d-none d-lg-block ms-3">
      @auth
        <div class="dropdown">
          <button class="btn btn-outline-light dropdown-toggle" type="button" id="userMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
            {{ auth()->user()->username }}
          </button>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenuButton">
            <li><a class="dropdown-item" href="{{ route('dashboard') }}">Dashboard</a></li>
            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="dropdown-item">Logout</button>
              </form>
            </li>
          </ul>
        </div>
      @else
        <a href="{{ route('login') }}" class="btn btn-outline-light">Login</a>
      @endauth
    </div>

    <!-- Mobile Toggle Button -->
    <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Offcanvas Menu (Mobile) -->
    <div class="offcanvas offcanvas-end bg-dark text-white d-lg-none" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
      <div class="offcanvas-header border-bottom border-secondary">
        <h5 class="offcanvas-title" id="offcanvasNavbarLabel">TABC-TL</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body">
        <!-- Mobile Navigation Links -->
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/">Baranda</a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ request()->is('konaba-ami') ? 'active' : '' }}" href="/konaba-ami">Konaba Ami</a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ request()->is('schedules') ? 'active' : '' }}" href="/schedules">Orariu Misa</a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ request()->is('articles*') ? 'active' : '' }}" href="/articles">Artigu Espiritual</a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ request()->is('lyrics') ? 'active' : '' }}" href="/lyrics">Letra Muzika</a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ request()->is('galleries') ? 'active' : '' }}" href="/galleries">Galeria Foto</a>
          </li>
        </ul>

        <!-- Mobile User Buttons -->
        <div class="mt-4 pt-3 border-top border-secondary">
          @auth
            <a href="{{ route('dashboard') }}" class="btn btn-outline-light w-100 mb-2">Dashboard</a>
            <a href="{{ route('profile.edit') }}" class="btn btn-outline-light w-100 mb-2">Profile</a>
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="btn btn-outline-light w-100">Logout</button>
            </form>
          @else
            <a href="{{ route('login') }}" class="btn btn-outline-light w-100">Login</a>
          @endauth
        </div>
      </div>
    </div>
  </div>
</nav>

<!-- Custom CSS -->
<style>
  .nav-link {
    padding: 12px 15px;
    border-radius: 10px;
    margin-bottom: 2px;
  }
  @media (max-width: 991.98px) {
    .offcanvas {
      width: 280px;
    }
    .nav-link:hover, .nav-link.active {
      background-color: rgba(255, 255, 255, 0.1);
    }
  }
  .btn-close {
    filter: invert(1);
  }
</style>
