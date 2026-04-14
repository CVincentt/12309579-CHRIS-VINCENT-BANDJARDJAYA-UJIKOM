<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Inventaris • Inventaris</title>
    <!-- Bootstrap 5 + Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Font: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background: radial-gradient(circle at top left, rgba(59, 130, 246, 0.2), transparent 20%),
                        radial-gradient(circle at bottom right, rgba(59, 130, 246, 0.16), transparent 18%),
                        #eff6ff;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            color: #0f172a;
        }

        /* Navbar clean */
        .navbar {
            background: rgba(15, 23, 42, 0.94) !important;
            padding: 1rem 0;
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.12);
            backdrop-filter: blur(12px);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.35rem;
            color: #eff6ff !important;
            letter-spacing: -0.3px;
        }

        /* Hero section */
        .hero-section {
            padding: 4rem 0 2rem;
        }

        .hero-card {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.16), rgba(37, 99, 235, 0.08));
            border: 1px solid rgba(59, 130, 246, 0.18);
            border-radius: 28px;
            padding: 3rem;
            box-shadow: 0 30px 60px rgba(15, 23, 42, 0.08);
            position: relative;
            overflow: hidden;
        }

        .hero-card::before {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(59, 130, 246, 0.18);
            top: -80px;
            right: -80px;
            filter: blur(40px);
        }

        .hero-icon {
            font-size: 3.4rem;
            color: #2563eb;
            margin-bottom: 1.25rem;
        }

        h1.display-1 {
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.04em;
            line-height: 1.05;
            font-size: clamp(2.8rem, 5vw, 4.2rem);
        }

        .lead {
            color: #334155;
            font-weight: 400;
            font-size: 1.1rem;
            max-width: 720px;
            margin-top: 1rem;
            margin-bottom: 2rem;
        }

        /* Button utama - modern simple */
        .btn-primary-custom {
            background-color: #2563eb;
            border: none;
            color: white;
            font-weight: 600;
            padding: 0.85rem 2.4rem;
            border-radius: 999px;
            box-shadow: 0 18px 40px rgba(37, 99, 235, 0.18);
            transition: transform 0.2s ease, background-color 0.2s ease;
            font-size: 1.05rem;
        }

        .btn-primary-custom:hover {
            background-color: #1d4ed8;
            transform: translateY(-1px);
            color: white;
        }

        .btn-primary-custom i {
            margin-right: 0.85rem;
            font-size: 1.1rem;
        }

        .btn-login-top {
            background-color: #2563eb;
            border: none;
            color: white;
            font-weight: 500;
            padding: 0.5rem 1.4rem;
            border-radius: 999px;
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.16);
            transition: background-color 0.15s ease, transform 0.15s ease;
            font-size: 0.95rem;
        }

        .btn-login-top:hover {
            background-color: #1d4ed8;
            transform: translateY(-1px);
            color: white;
        }

        /* Modal styling - simple & clean */
        .modal-content {
            border: none;
            border-radius: 24px;
            box-shadow: 0 20px 35px -8px rgba(0, 0, 0, 0.12);
        }

        .modal-header {
            border-bottom: 1px solid #eef2f6;
            padding: 1.5rem 2rem 0.75rem;
        }

        .modal-title {
            font-weight: 650;
            color: #0f172a;
            font-size: 1.6rem;
            letter-spacing: -0.3px;
        }

        .modal-body {
            padding: 1.2rem 2rem 0.5rem;
        }

        .modal-footer {
            border-top: 1px solid #eef2f6;
            padding: 1.5rem 2rem 2rem;
        }

        .form-label {
            font-weight: 550;
            color: #334155;
            margin-bottom: 0.3rem;
            font-size: 0.95rem;
        }

        .form-control {
            border-radius: 16px;
            padding: 0.7rem 1.2rem;
            border: 1.5px solid #e2e8f0;
            background-color: #ffffff;
            font-size: 0.95rem;
        }

        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        /* Tombol modal */
        .btn-outline-secondary {
            border-radius: 40px;
            padding: 0.55rem 1.8rem;
            font-weight: 500;
            border: 1.5px solid #cbd5e1;
            color: #475569;
            background-color: white;
        }

        .btn-outline-secondary:hover {
            background-color: #f8fafc;
            border-color: #94a3b8;
            color: #1e293b;
        }

        .btn-primary {
            border-radius: 40px;
            padding: 0.55rem 2rem;
            font-weight: 500;
            background-color: #2563eb;
            border: none;
        }

        .btn-primary:hover {
            background-color: #1d4ed8;
        }

        .btn-close {
            opacity: 0.5;
        }

        .btn-close:hover {
            opacity: 0.8;
        }

        /* Alert */
        .alert {
            border-radius: 18px;
            border: none;
            font-weight: 500;
            background-color: #fee2e2;
            color: #b91c1c;
            padding: 0.9rem 1.2rem;
            font-size: 0.9rem;
        }

        /* Footer kecil */
        .footer-note {
            margin-top: auto;
            color: #64748b;
            font-size: 0.85rem;
            padding: 2.5rem 0 1.5rem;
        }

        /* Responsive */
        @media (max-width: 576px) {
            h1.display-4 { font-size: 2.5rem; }
            .hero-icon { font-size: 2.8rem; }
            .modal-content { margin: 0 10px; }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand" href="#">
                <i class="bi bi-box-seam me-2" style="font-size: 1.4rem;"></i>IncenTaris
            </a>
            <button type="button" class="btn btn-login-top d-inline-flex align-items-center" data-bs-toggle="modal" data-bs-target="#loginModal">
                <i class="bi bi-box-arrow-in-right me-2"></i> Login
            </button>
        </div>
    </nav>

    <!-- Hero Content -->
    <div class="container hero-section">
        <div class="hero-card mx-auto">
            <div class="row align-items-center gy-4">
                <div class="col-lg-7 text-center text-lg-start">
                    <div class="hero-icon">
                        <i class="bi bi-archive"></i>
                    </div>
                    <h1 class="display-1">Selamat Datang di Sistem IncenTaris</h1>
                    <p class="lead">Hentikan kebingungan inventaris. Buat pencatatan, pinjaman, dan pengembalian menjadi lebih cepat dan terkontrol.</p>
                    <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center justify-content-lg-start">
                        <button type="button" class="btn btn-primary-custom btn-lg" data-bs-toggle="modal" data-bs-target="#loginModal">
                            <i class="bi bi-box-arrow-in-right"></i> Login ke Sistem
                        </button>
                        <a href="#fitur" class="btn btn-outline-primary btn-lg" style="border-radius: 999px; padding: 0.85rem 2.2rem;">Lihat Fitur</a>
                    </div>
                </div>
                <div class="col-lg-5 text-center">
                    <div style="position: relative; display: inline-block;">
                        <div style="width: 260px; height: 260px; border-radius: 2rem; background: rgba(37, 99, 235, 0.14);"></div>
                        <div style="position: absolute; top: 20px; left: 20px; width: 220px; height: 220px; border-radius: 2rem; background: #fff; box-shadow: 0 25px 45px rgba(15, 23, 42, 0.08); border: 1px solid rgba(37, 99, 235, 0.12);"></div>
                        <div style="position: absolute; top: 40px; left: 40px; width: 180px; height: 180px; border-radius: 1.8rem; background: linear-gradient(135deg, #2563eb, #60a5fa); display: flex; align-items: center; justify-content: center; color: white; font-size: 4rem;">
                            <i class="bi bi-bar-chart-line"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section id="fitur" class="container py-5">
        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">Inventaris Terorganisir</h5>
                        <p class="card-text">Kategori, barang, dan peminjaman disimpan rapi dalam satu sistem yang mudah dicari.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">Proses Peminjaman Cepat</h5>
                        <p class="card-text">Bayar waktu proses manual. Cetak laporan dan pantau status pengembalian dalam sekejap.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">Monitoring Kondisi</h5>
                        <p class="card-text">Catat barang rusak saat kembali dan lihat update stok langsung dari dashboard.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal Login -->
    <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="loginModalLabel">
                        <i class="bi bi-shield-lock me-2" style="color: #2563eb;"></i>Login Sistem
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form action="{{ route('login.process') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        @if($errors->any())
                            <div class="alert">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                {{ $errors->first('email') }}
                            </div>
                        @endif

                        <div class="mb-3">
                            <label for="email" class="form-label">Alamat Email</label>
                            <input type="email" class="form-control" id="email" name="email"
                                   placeholder="nama@perusahaan.com" value="{{ old('email') }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password"
                                   placeholder="••••••••" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-lg me-1"></i>Tutup
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Login
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Footer kecil -->
    <div class="container text-center footer-note">
        <span>© 2026 Inventaris • Sistem Manajemen Aset</span>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    @if ($errors->any())
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                var myModal = new bootstrap.Modal(document.getElementById('loginModal'));
                myModal.show();
            });
        </script>
    @endif

</body>
</html>
