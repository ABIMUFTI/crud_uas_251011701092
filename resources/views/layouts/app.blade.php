<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AKTIVA - Portal Ekstrakurikuler')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #0e0e12;
            background-image:
                radial-gradient(at 15% 10%, rgba(245, 158, 11, 0.20) 0px, transparent 45%),
                radial-gradient(at 85% 30%, rgba(217, 119, 6, 0.14) 0px, transparent 50%),
                radial-gradient(at 50% 95%, rgba(251, 191, 36, 0.12) 0px, transparent 50%),
                radial-gradient(rgba(255, 255, 255, 0.06) 1px, transparent 1px);
            background-size: 100% 100%, 100% 100%, 100% 100%, 24px 24px;
            background-attachment: fixed;
            color: #f4f4f5;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .navbar-custom {
            background-color: rgba(18, 18, 23, 0.92);
            backdrop-filter: blur(10px);
            border-bottom: 2px solid #f59e0b;
        }
        .nav-link-custom {
            color: #d4d4d8 !important;
            font-weight: 500;
            transition: color 0.2s;
        }
        .nav-link-custom:hover, .nav-link-custom.active {
            color: #fbbf24 !important;
        }
        .text-gold { color: #fbbf24 !important; }
        .bg-gold-soft {
            background-color: rgba(245, 158, 11, 0.15);
            color: #fbbf24;
            border: 1px solid rgba(245, 158, 11, 0.3);
        }
        .btn-gold {
            background-color: #f59e0b;
            border-color: #f59e0b;
            color: #18181b;
            font-weight: 700;
        }
        .btn-gold:hover {
            background-color: #fbbf24;
            border-color: #fbbf24;
            color: #18181b;
        }
        .hero-box {
            background: linear-gradient(135deg, #18181f 0%, #272730 55%, #78350f 100%);
            border-radius: 20px;
            border: 1px solid rgba(245, 158, 11, 0.35);
            border-bottom: 4px solid #f59e0b;
            color: #fff;
        }
        .card-modern, .card {
            background-color: #18181f !important;
            color: #f4f4f5 !important;
            border: 1px solid rgba(255, 255, 255, 0.08) !important;
            border-radius: 16px;
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.35);
        }
        .card-modern:hover {
            transform: translateY(-5px);
            box-shadow: 0 16px 32px rgba(245, 158, 11, 0.15);
            border-color: rgba(245, 158, 11, 0.6) !important;
        }
        .bg-white { background-color: #18181f !important; color: #f4f4f5 !important; }
        .bg-light { background-color: #272732 !important; color: #e4e4e7 !important; border-color: #3f3f46 !important; }
        .text-muted, .text-secondary { color: #a1a1aa !important; }
        .btn-outline-dark { color: #fbbf24; border-color: #f59e0b; }
        .btn-outline-dark:hover { background-color: #f59e0b; color: #18181b; }
        .form-control, .form-select, .dataTables_wrapper .form-control {
            background-color: #22222a !important;
            border-color: #3f3f46 !important;
            color: #f4f4f5 !important;
        }
        .form-control:focus, .form-select:focus {
            border-color: #f59e0b !important;
            box-shadow: 0 0 0 0.2rem rgba(245, 158, 11, 0.25) !important;
        }
        .form-control::placeholder { color: #71717a; }
        .table {
            --bs-table-bg: #18181f;
            --bs-table-color: #f4f4f5;
            --bs-table-hover-bg: #23232d;
            --bs-table-hover-color: #fff;
            border-color: #2e2e38;
        }
        .badge-jadwal {
            background-color: rgba(245, 158, 11, 0.18);
            color: #fbbf24;
            border: 1px solid rgba(245, 158, 11, 0.4);
            font-weight: 600;
        }
        footer {
            margin-top: auto;
            background-color: #09090b;
            color: #a1a1aa;
            border-top: 2px solid #f59e0b;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top shadow-sm py-3">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4 d-flex align-items-center gap-2" href="{{ route('home') }}">
            <img src="{{ asset('images/logo.png') }}" width="36" height="36" style="object-fit: contain;" class="rounded-2 bg-white p-1" alt="Logo">
            <span>AKTI<span class="text-gold">VA</span></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav mx-auto gap-lg-3">
                <li class="nav-item">
                    <a class="nav-link nav-link-custom {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                        <i class="bi bi-house-door me-1"></i>Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-custom {{ request()->routeIs('public.daftar') ? 'active' : '' }}" href="{{ route('public.daftar') }}">
                        <i class="bi bi-grid me-1"></i>Daftar Kegiatan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-custom {{ request()->routeIs('public.profil') ? 'active' : '' }}" href="{{ route('public.profil') }}">
                        <i class="bi bi-info-circle me-1"></i>Profil & Kontak
                    </a>
                </li>
            </ul>
            <div class="d-flex align-items-center gap-2 mt-2 mt-lg-0">
                @auth
                    <a href="{{ route('kegiatan.index') }}" class="btn btn-outline-warning btn-sm px-3">
                        <i class="bi bi-speedometer2 me-1"></i>Dashboard
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button class="btn btn-danger btn-sm px-3">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-gold btn-sm px-3">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Login Admin
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<main class="container py-4">
    @yield('content')
</main>

<footer class="pt-5 pb-3 mt-5">
    <div class="container">
        <div class="row g-4 pb-4 border-bottom border-secondary">
            <div class="col-md-5">
                <h5 class="text-white fw-bold mb-2">AKTI<span class="text-gold">VA</span></h5>
                <p class="small mb-0">Portal informasi terpadu untuk pengelolaan jadwal, pembina, dan kegiatan ekstrakurikuler secara transparan dan modern.</p>
            </div>
            <div class="col-md-3">
                <h6 class="text-white fw-semibold mb-2">Menu Utama</h6>
                <ul class="list-unstyled small mb-0">
                    <li><a href="{{ route('home') }}" class="text-decoration-none text-secondary">Beranda</a></li>
                    <li><a href="{{ route('public.daftar') }}" class="text-decoration-none text-secondary">Daftar Kegiatan</a></li>
                    <li><a href="{{ route('public.profil') }}" class="text-decoration-none text-secondary">Profil & Kontak</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h6 class="text-white fw-semibold mb-2">Sekretariat</h6>
                <p class="small mb-1"><i class="bi bi-clock text-warning me-2"></i>Senin - Sabtu, 08:00 - 17:00 WIB</p>
                <p class="small mb-0"><i class="bi bi-envelope text-warning me-2"></i>info@aktiva-ekskul.id</p>
            </div>
        </div>
        <div class="text-center small pt-3">
            &copy; {{ date('Y') }} AKTIVA — Sistem Informasi Ekstrakurikuler • Abi Mufti Narvani Iztihadi
        </div>
    </div>
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
@stack('scripts')
</body>
</html>