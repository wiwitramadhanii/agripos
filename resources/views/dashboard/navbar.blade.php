
<nav class="navbar navbar-expand-lg bg-white shadow-sm px-4 py-3">
    <div class="container-fluid">

        <!-- Search -->
        <form class="d-flex flex-grow-1 me-4"
              action="#" method="GET"
              style="max-width: 450px;">

            <div class="input-group">
                <span class="input-group-text bg-light border-end-0">
                    <i class="fas fa-search"></i>
                </span>

                <input type="text"
                       name="search"
                       class="form-control bg-light border-start-0"
                       placeholder="Cari sesuatu...">
            </div>
        </form>

        <!-- Profile -->
        <div class="dropdown">
            <button class="btn d-flex align-items-center gap-2 border-0"
                    type="button"
                    data-bs-toggle="dropdown">

                <img
                    src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'Admin') }}&background=198754&color=fff"
                    class="rounded-circle"
                    width="38"
                    height="38"
                    alt="Profile">

                <div class="text-start">
                    <div class="fw-semibold text-dark">
                        {{ Auth::user()->name ?? 'Admin' }}
                    </div>

                    <small class="text-muted">
                        {{ ucfirst(Auth::user()->role ?? 'Administrator') }}
                    </small>
                </div>

                <i class="fas fa-chevron-down text-muted ms-1"></i>
            </button>

            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">

                <li>
                    <a class="dropdown-item py-2"
                       href="#">
                        <i class="fas fa-user me-2"></i>
                        Profil Saya
                    </a>
                </li>

                <li>
                    <a class="dropdown-item py-2"
                       href="#">
                        <i class="fas fa-cog me-2"></i>
                        Pengaturan
                    </a>
                </li>

                <li><hr class="dropdown-divider"></li>

                <li>
                    <form action="{{ route('logout') }}" method="POST" class="logout-form">
                        @csrf
                    
                        <button type="submit" class="logout-button">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </li>

            </ul>
        </div>

    </div>
</nav>
