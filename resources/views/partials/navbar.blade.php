{{-- <nav class="navbar navbar-expand-lg navbar-dark bg-secondary">
    <div class="container">
        <a class="navbar-brand">
            <img src="{{ asset('img/design-vark.png') }}" class="rounded" alt="VARK_design" width="60" height="40">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
      <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
        <ul class="navbar-nav mx-auto text-center">
          <li class="nav-item">
            <a class="nav-link {{ ($active === "home") ? 'active' : '' }} fw-semibold" href="/">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ ($active === "about") ? 'active' : '' }} fw-semibold" href="/about">About</a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ ($active === "posts") ? 'active' : '' }} fw-semibold" href="/posts">Blog</a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ ($active === "categories") ? 'active' : '' }} fw-semibold" href="/categories">Categories</a>
          </li>
        </ul>

        <ul class="navbar-nav ms-auto">
            @auth
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                  Welcome back, {{ auth()->user()->name }}
                </a>
                <ul class="dropdown-menu">
                  <li><a class="dropdown-item" href="/dashboard">
                    <i class="bi bi-speedometer2"></i> My Dashboard</a>
                  </li>
                  <li><hr class="dropdown-divider"></li>
                  <li>
                    <form action="/logout" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item">
                            <i class="bi bi-box-arrow-in-right"></i>
                            Logout
                        </button>
                    </form>
                  </li>
                </ul>
            </li>
            @else
                <li class="nav-item">
                    <a href="/login" class="nav-link {{ ($active === "login") ? 'active' : '' }} fw-semibold">
                        <i class="bi bi-box-arrow-in-right"></i>
                        Login
                    </a>
                </li>
            @endauth
        </ul>


      </div>
    </div>
</nav> --}}

<nav class="navbar navbar-expand-lg navbar-dark bg-secondary">
    <div class="container">
        <a class="navbar-brand">
            <img src="{{ asset('img/design-vark.png') }}" class="rounded" alt="VARK_design" width="60" height="40">
        </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
        <ul class="navbar-nav mx-auto text-center px-2">
              <li class="nav-item">
                <a class="nav-link {{ ($active === "home") ? 'active' : '' }} fw-semibold px-3" href="/">Home</a>
              </li>
              <li class="nav-item">
                <a class="nav-link {{ ($active === "about") ? 'active' : '' }} fw-semibold px-3" href="/about">About</a>
              </li>
              <li class="nav-item">
                <a class="nav-link {{ ($active === "posts") ? 'active' : '' }} fw-semibold px-3" href="/posts">Blog</a>
              </li>
              <li class="nav-item">
                <a class="nav-link {{ ($active === "categories") ? 'active' : '' }} fw-semibold px-3" href="/categories">Categories</a>
              </li>
        </ul>
      </div>

      <ul class="navbar-nav ms-auto px-2">
        @auth
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Welcome back, {{ auth()->user()->name }}
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="/dashboard">
                <i class="bi bi-speedometer2"></i> My Dashboard</a>
              </li>
              <li><hr class="dropdown-divider"></li>
              <li>
                <form action="/logout" method="POST">
                    @csrf
                    <button type="submit" class="dropdown-item">
                        <i class="bi bi-box-arrow-in-right"></i>
                        Logout
                    </button>
                </form>
              </li>
            </ul>
        </li>
        @else
            <li class="nav-item">
                <a href="/login" class="nav-link {{ ($active === "login") ? 'active' : '' }} fw-semibold">
                    <i class="bi bi-box-arrow-in-right"></i>
                    Login
                </a>
            </li>
        @endauth
     </ul>

    </div>
</nav>

