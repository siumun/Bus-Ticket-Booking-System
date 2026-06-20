<nav class="navbar navbar-expand-lg navbar-dark" style="background-color:#7B3F00;">

    <div class="container">

        <!-- Logo -->
        <a class="navbar-brand fw-bold" href="/home">
            <img src="{{ asset('images/logo.png') }}" alt="BusTicket System" height="40">
        </a>

        <!-- Toggle -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Center Menu -->
        <div class="collapse navbar-collapse justify-content-center" id="navbarNav">

            <ul class="navbar-nav">

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'fw-bold active' : '' }}" href="/home">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('about') ? 'fw-bold active' : '' }}" href="/about">About</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('contact') ? 'fw-bold active' : '' }}" href="/contact">Contact</a>
                </li>


                <li class="nav-item">
                    <a class="nav-link {{ request()->is('buses*') ? 'fw-bold active' : '' }}" href="{{ route('company.bus.index') }}">Manage Buses</a>
                </li>

                <li class="nav-item">
    <a class="nav-link {{ request()->is('company/route*') ? 'fw-bold active' : '' }}" 
       href="{{ route('company.route.index') }}">
        Manage Routes
    </a>
</li>

                <li class="nav-item">
        <a class="nav-link {{ request()->is('company/trip*') ? 'fw-bold active' : '' }}" 
           href="{{ route('company.trip.index') }}">
            Manage Trips
        </a>
    </li>


            </ul>
        </div>

        <!-- Profile Dropdown -->
        <div class="dropdown ms-auto">

            <a class="text-white dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">

                <i class="bi bi-person-circle fs-4"></i>
            </a>

            <ul class="dropdown-menu dropdown-menu-end">

                <li>
                    <a class="dropdown-item" href="{{ route('company.profile') }}">Profile</a>
                </li>

                <li>
                    <hr class="dropdown-divider">
                </li>

                <li>
                    <form method="POST" action="/logout">
                        @csrf
                        <button class="dropdown-item text-danger">Logout</button>
                    </form>
                </li>

            </ul>

        </div>

    </div>
</nav>