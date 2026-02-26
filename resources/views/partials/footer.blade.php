{{-- <div class="b-example-divider"></div> --}}

<div class="container">
  <footer class="">
    <ul class="nav justify-content-center border-bottom pb-3 mb-3 py-5 my-4">
        <li class="nav-item">
            <a class="nav-link {{ ($active === "home") ? 'active' : '' }} fw-semibold px-2 text-body-secondary" href="/">Home</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ ($active === "about") ? 'active' : '' }} fw-semibold px-2 text-body-secondary" href="/about">About</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ ($active === "posts") ? 'active' : '' }} fw-semibold px-2 text-body-secondary" href="/posts">Blog</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ ($active === "categories") ? 'active' : '' }} fw-semibold px-2 text-body-secondary" href="/categories">Categories</a>
        </li>
    </ul>
  </footer>
  <footer class=" d-flex flex-wrap justify-content-between align-items-center mb-3">
    <div class="col-md-4 d-flex align-items-center">
    <span class="mb-3 mb-md-0 text-body-secondary">Created by annis.hryk</span>
    </div>
    <a href="/" class="mb-1 me-2 mb-md-0 text-body-secondary text-decoration-none">
    <img src="img/design-vark.png" width="35" class="img-thumbnail rounded">
    </a>

    <ul class="nav col-md-4 justify-content-end list-unstyled d-flex">
        <li class="ms-3">
            <a class="text-body-secondary" href="https://www.instagram.com/annis.hryk/" target="_blank"><img src="img/ig.png" width="35" class="img-thumbnail rounded-circle"></svg></a>
        </li>
        <li class="ms-3">
            <a class="text-body-secondary" href="https://github.com/annishryk" target="_blank"><img src="img/git.png" width="35" class="img-thumbnail rounded-circle"></svg></a>
        </li>
        <li class="ms-3">
            <a class="text-body-secondary" href="https://www.linkedin.com/in/annisaharyoko20/" target="_blank"><img src="img/in.png" width="35" class="img-thumbnail rounded-circle"></svg></a>
        </li>
    </ul>
  </footer>
</div>
