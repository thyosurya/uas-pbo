<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Presma - Pencatatan Prestasi Mahasiswa</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        /* Menggunakan font sistem yang modern */
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background: linear-gradient(180deg, #89d8ff, #f2f8ff);
            background-repeat: no-repeat;
            min-height: 100vh;
            color: #333;
            /* Garis putus-putus biru di tepi */
            border: 2px dotted #0d6efd;
            margin: 0;
            padding: 10px; /* Jarak untuk garis putus-putus */
            box-sizing: border-box;
        }

        .container {
            max-width: 500px; /* Menyesuaikan dengan tampilan mobile */
        }

        /* Header / Navbar */
        .navbar {
            background-color: transparent;
            padding: 1rem 0;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            font-size: 1.5rem;
            font-weight: 700;
            color: #222;
        }

        .logo-icon {
            display: inline-block;
            background-color: #0d6efd;
            color: white;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            text-align: center;
            line-height: 40px;
            font-size: 1.2rem;
            margin-right: 0.75rem;
        }

        /* Tombol Hamburger Menu */
        .navbar-toggler {
            border: none;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        }

        /* Konten Utama */
        .main-content {
            padding-top: 2rem;
        }

        .main-content h1 {
            font-size: 1.75rem;
            font-weight: 700;
            color: #222;
            margin-bottom: 1rem;
        }

        .main-content p {
            font-size: 1rem;
            color: #555;
            line-height: 1.6;
            margin-bottom: 2rem;
        }

        /* Tombol Login */
        .login-btn {
            background-color: #0d6efd;
            color: white;
            font-weight: 700;
            font-size: 1rem;
            padding: 0.8rem 2rem;
            border-radius: 50px; /* Tombol pil */
            text-decoration: none;
            transition: background-color 0.3s ease;
        }

        .login-btn:hover {
            background-color: #0b5ed7;
            color: white;
        }

        /* Card Kaca (Glassmorphism) */
        .glass-card {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.5), rgba(255, 255, 255, 0.2));
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border-radius: 30px;
            padding: 1.5rem;
            margin-top: 3rem;
            position: relative;
            height: 350px; /* Beri ketinggian tetap untuk penempatan ikon */
            border: 1px solid rgba(255, 255, 255, 0.6);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.1);
        }

        /* Logo UNG di tengah */
        .glass-card .ung-logo {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 150px;
            height: 150px;
            opacity: 0.9;
        }

        /* Ikon-ikon mengambang */
        .floating-icon {
            position: absolute;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        /* Atur posisi, ukuran, dan warna setiap ikon */
        .icon-medal {
            top: 1.5rem;
            left: 2rem;
            width: 60px;
            height: 60px;
            color: #ffc107; /* Kuning Emas */
        }

        .icon-person {
            top: 7rem;
            left: 1rem;
            width: 45px;
            height: 45px;
            color: #adb5bd; /* Abu-abu */
            background: transparent; /* Ikon ini transparan di gambar */
            box-shadow: none;
            font-size: 2.5rem;
            opacity: 0.6;
        }

        .icon-graph {
            bottom: 1.5rem;
            left: 2.5rem;
            width: 70px;
            height: 70px;
            color: #198754; /* Hijau */
        }

        .icon-star {
            top: 4rem;
            right: 2rem;
            width: 55px;
            height: 55px;
            color: white;
            background-color: #0d6efd; /* Biru */
            border-radius: 50%; /* Bulat */
        }

        .icon-square {
            bottom: 4rem;
            right: 2.5rem;
            width: 40px;
            height: 40px;
            background-color: #0dcaf0; /* Biru Cyan */
        }

    </style>
</head>
<body>

    <div class="container">
    <nav class="navbar navbar-light">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">
                    <span class="logo-icon"><i class="bi bi-person-bounding-box"></i></span>
                    Presma
                </a>
                
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto align-items-lg-center gap-2">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="#">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Tentang</a>
                        </li>

                        @if (Auth::guard('admin')->check())
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a>
                            </li>
                            <li class="nav-item">
                                <form method="POST" action="{{ route('admin.logout') }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Logout</button>
                                </form>
                            </li>
                        @elseif (Auth::guard('mahasiswa')->check())
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('mahasiswa.dashboard') }}">Dashboard</a>
                            </li>
                            <li class="nav-item">
                                <form method="POST" action="{{ route('mahasiswa.logout') }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Logout</button>
                                </form>
                            </li>
                        @else
                            <li class="nav-item d-flex gap-2">
                                <a class="nav-link" href="{{ route('admin.login') }}">Login Admin</a>
                                <a class="nav-link" href="{{ route('mahasiswa.login') }}">Login Mahasiswa</a>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
        </nav>

        <main class="main-content">
            <h1>Catat dan kelola prestasi mahasiswa dengan mudah</h1>
            <p>
                Presma adalah platform digital untuk pendataan prestasi mahasiswa. Memudahkan pencatatan,
                validasi, dan pelaporan prestasi akademik maupun non-akademik.
            </p>

            @if (Auth::guard('admin')->check())
                <a href="{{ route('admin.dashboard') }}" class="btn login-btn me-2">Buka Dashboard</a>
                <form method="POST" action="{{ route('admin.logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger rounded-pill px-4">Logout</button>
                </form>
            @elseif (Auth::guard('mahasiswa')->check())
                <a href="{{ route('mahasiswa.dashboard') }}" class="btn login-btn me-2">Buka Dashboard</a>
                <form method="POST" action="{{ route('mahasiswa.logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger rounded-pill px-4">Logout</button>
                </form>
            @else
                <a class="btn login-btn me-2" href="{{ route('admin.login') }}">Login Admin</a>
                <a class="btn login-btn" href="{{ route('mahasiswa.login') }}">Login Mahasiswa</a>
            @endif

            <div class="glass-card">
                <img src="{{ asset('images/logo.png') }}" alt="Logo UNG" class="ung-logo">
                
                <div class="floating-icon icon-medal"><i class="bi bi-award-fill"></i></div>
                <div class="floating-icon icon-person"><i class="bi bi-person"></i></div>
                <div class="floating-icon icon-graph"><i class="bi bi-graph-up-arrow"></i></div>
                <div class="floating-icon icon-star"><i class="bi bi-star-fill"></i></div>
                <div class="floating-icon icon-square"></div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>