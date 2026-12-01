
<nav class="navbar navbar-expand-md navbar-dark bg-primary">
    <div class="container">

        <a href="{{ route('home') }}" class="navbar-brand mb-0 h1">
            <i class="bi-hexagon-fill me-2"></i> Data Master
        </a>

        <button
            type="button"
            class="navbar-toggler"
            data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">

            <hr class="d-lg-none text-white-50">

            @auth
                <ul class="navbar-nav flex-row flex-wrap">

                    <li class="nav-item col-6 col-md-auto">
                        <a href="{{ route('home') }}" class="nav-link">
                            Home
                        </a>
                    </li>

                    <li class="nav-item col-6 col-md-auto">
                        <a href="{{ route('employees.index') }}" class="nav-link">
                            Employee
                        </a>
                    </li>

                </ul>

                <hr class="d-lg-none text-white-50">

                <div class="d-flex align-items-center ms-md-auto gap-2">

                    <a href="{{ route('profile') }}"
                       class="btn btn-outline-light">
                        <i class="bi-person-circle me-1"></i>
                        {{ Auth::user()->name }}
                    </a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit" class="btn btn-light">
                            Logout
                        </button>
                    </form>

                </div>
            @endauth

            @guest
                <div class="ms-md-auto">
                    <a href="{{ route('login') }}" class="btn btn-outline-light">
                        Login
                    </a>
                </div>
            @endguest

        </div>
    </div>
</nav>
