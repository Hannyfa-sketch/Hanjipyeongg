<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <i class="fas fa-newspaper"></i> Portal Berita
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                        Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('articles.index') ? 'active' : '' }}" href="{{ route('articles.index') }}">
                        Semua Berita
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="categoryDropdown" role="button" data-bs-toggle="dropdown">
                        Kategori
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('categories.show', 'politik') }}">Politik</a></li>
                        <li><a class="dropdown-item" href="{{ route('categories.show', 'ekonomi') }}">Ekonomi</a></li>
                        <li><a class="dropdown-item" href="{{ route('categories.show', 'teknologi') }}">Teknologi</a></li>
                        <li><a class="dropdown-item" href="{{ route('categories.show', 'olahraga') }}">Olahraga</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('categories.show', 'budaya') }}">Budaya</a></li>
                        <li><a class="dropdown-item" href="{{ route('categories.show', 'kesehatan') }}">Kesehatan</a></li>
                        <li><a class="dropdown-item" href="{{ route('categories.show', 'hiburan') }}">Hiburan</a></li>
                        <li><a class="dropdown-item" href="{{ route('categories.show', 'pendidikan') }}">Pendidikan</a></li>
                        <li><a class="dropdown-item" href="{{ route('categories.show', 'lingkungan') }}">Lingkungan</a></li>
                    </ul>
                </li>
            </ul>
            <form class="d-flex ms-3" action="{{ route('articles.index') }}" method="GET">
                <input class="form-control me-2" type="search" name="search" placeholder="Cari berita..." value="{{ request('search') }}">
                <button class="btn btn-outline-light" type="submit">
                    <i class="fas fa-search"></i>
                </button>
            </form>
        </div>
    </div>
</nav>
