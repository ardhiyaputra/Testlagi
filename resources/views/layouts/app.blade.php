<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TicketCall</title>

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
            transition: background 0.3s, color 0.3s;
        }

        .navbar {
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        .navbar-brand {
            font-weight: bold;
            font-size: 1.3rem;
        }

        .nav-link {
            transition: 0.3s;
        }

        .nav-link:hover {
            color: #ffc107 !important; /* kuning */
        }

        .btn-custom {
            border-radius: 20px;
            padding: 6px 16px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .btn-custom:hover {
            transform: translateY(-2px);
        }

        .dashboard-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }

        .dashboard-card:hover {
            transform: translateY(-3px);
        }

        /* Dark Mode */
        body.dark-mode {
            background-color: #121212;
            color: #eaeaea;
        }

        body.dark-mode .navbar {
            background-color: #1f1f1f !important;
        }

        body.dark-mode .dashboard-card {
            background: #1e1e1e;
            color: #eaeaea;
            box-shadow: 0 4px 8px rgba(255,255,255,0.05);
        }

        body.dark-mode .nav-link:hover {
            color: #ffc107 !important;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">🎫 Ticketour</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-between" id="navbarNav">
                <!-- Left Menu -->
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ route('home') }}"></a>
                    </li>
                </ul>

                <!-- Right Menu -->
                <ul class="navbar-nav align-items-center gap-2">
                    <!-- Dark Mode Toggle -->
                    <li class="nav-item">
                        <button class="btn btn-outline-warning btn-sm btn-custom" id="toggleDark">⏾</button>
                    </li>

                    @guest
                        <li class="nav-item">
                            <a class="btn btn-outline-primary btn-sm btn-custom" href="{{ route('login') }}">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-primary btn-sm btn-custom" href="{{ route('register') }}">Register</a>
                        </li>
                    @else
                        @if(auth()->user()->is_admin)
                            <li class="nav-item">
                                <a class="btn btn-outline-light btn-sm btn-custom" href="{{ route('admin.dashboard') }}">Dashboard</a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="btn btn-outline-light btn-sm btn-custom" href="{{ route('tickets.my') }}">My Tickets</a>
                            </li>
                        @endif

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle fw-semibold" href="#" role="button" data-bs-toggle="dropdown">
                                👤 {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <main class="container mb-5">
        @yield('content')
    </main>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Dark Mode Script --}}
    <script>
        const toggleBtn = document.getElementById("toggleDark");
        const body = document.body;

        if (localStorage.getItem("theme") === "dark") {
            body.classList.add("dark-mode");
            toggleBtn.textContent = "☀︎";
        }

        toggleBtn.addEventListener("click", () => {
            body.classList.toggle("dark-mode");
            if (body.classList.contains("dark-mode")) {
                toggleBtn.textContent = "☀︎";
                localStorage.setItem("theme", "dark");
            } else {
                toggleBtn.textContent = "⏾";
                localStorage.setItem("theme", "light");
            }
        });
    </script>

    {{-- Tambahan Script per halaman --}}
    @stack('scripts')   <!-- ✅ FIX disini -->
</body>
</html>
