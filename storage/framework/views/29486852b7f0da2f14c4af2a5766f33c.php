<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - PPLG</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --teal: #3aaea0;
            --teal-dark: #2b8f83;
            --ink: #1f2d3d;
            --muted: #6b7280;
        }

        body {
            background: #e5e7eb;
            font-family: 'Segoe UI', system-ui, sans-serif;
            color: var(--ink);
            margin: 0;
        }

        .app {
            display: flex;
            min-height: 100vh;
            background: #ffffff;
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Sidebar */
        .sidebar {
            width: 220px;
            border-right: 1px solid #e5e7eb;
            padding: 24px 16px;
            display: flex;
            flex-direction: column;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 6px 24px;
        }

        .brand-text strong {
            display: block;
            font-size: 20px;
            color: var(--teal-dark);
            line-height: 1;
        }

        .brand-text small {
            font-size: 9px;
            color: var(--muted);
        }

        .nav-item-custom {
            display: block;
            padding: 9px 12px;
            border-radius: 6px;
            color: var(--ink);
            text-decoration: none;
            font-size: 13px;
            margin-bottom: 4px;
        }

        .nav-item-custom:hover {
            background: #f3f4f6;
        }

        .nav-item-custom.active {
            background: #e3f0fb;
            color: #0d6efd;
            font-weight: 600;
        }

        .sidebar-footer {
            margin-top: auto;
            font-size: 12px;
            color: var(--muted);
        }

        .btn-logout {
            width: 100%;
            font-size: 13px;
            margin-top: 8px;
        }

        /* Konten utama */
        .main {
            flex: 1;
            padding: 28px 32px;
        }

        .page-title {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 2px;
        }

        .page-subtitle {
            font-size: 11px;
            color: var(--muted);
            margin-bottom: 20px;
        }

        .hero {
            background: linear-gradient(135deg, #46b8a8, var(--teal-dark));
            color: #ffffff;
            border-radius: 12px;
            padding: 28px 32px;
            margin-bottom: 20px;
        }

        .hero-label {
            font-size: 10px;
            letter-spacing: 1px;
            opacity: 0.85;
            margin-bottom: 4px;
        }

        .hero-title {
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .hero-desc {
            font-size: 16px;
            margin: 0;
        }

        .section-title {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .info-card {
            background: #ffffff;
            border: 1px solid #f0f0f0;
            border-radius: 10px;
            padding: 18px 22px;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.05);
            font-size: 12px;
            line-height: 1.7;
            color: #374151;
            margin-bottom: 22px;
        }

        .facility-img {
            width: 100%;
            height: 110px;
            object-fit: cover;
            border-radius: 8px;
            background: #f3f4f6;
        }

        @media (max-width: 768px) {
            .app {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
                border-right: none;
                border-bottom: 1px solid #e5e7eb;
            }
        }
    </style>
</head>

<body>

<div class="app">

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="brand">
            <svg width="44" height="44" viewBox="0 0 44 44" aria-hidden="true">
                <circle cx="22" cy="22" r="20" fill="#3aaea0"/>
                <path d="M6 30 Q22 2 38 14 Q28 18 22 30 Q14 40 6 30 Z" fill="#1f5c73" opacity="0.85"/>
            </svg>
            <div class="brand-text">
                <strong>PPLG</strong>
                <small>Jurusan PPLG</small>
            </div>
        </div>

        <a href="<?php echo e(route('dashboard')); ?>" class="nav-item-custom <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">Dashboard</a>
        <a href="<?php echo e(route('data-guru')); ?>" class="nav-item-custom <?php echo e(request()->routeIs('data-guru') ? 'active' : ''); ?>">Data Guru</a>
        <a href="<?php echo e(route('tentang')); ?>" class="nav-item-custom <?php echo e(request()->routeIs('tentang') ? 'active' : ''); ?>">Tentang Pembuat</a>

        <div class="sidebar-footer">
            <div>Login sebagai:</div>
            <strong><?php echo e(auth()->user()->name); ?></strong>

            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-outline-danger btn-sm btn-logout">Logout</button>
            </form>
        </div>
    </aside>

    <!-- Konten utama -->
    <main class="main">

        <h1 class="page-title">Dashboard</h1>
        <p class="page-subtitle">Informasi Jurusan Pengembangan Perangkat Lunak dan Gim</p>

        <!-- Banner selamat datang -->
        <div class="hero">
            <div class="hero-label">SELAMAT DATANG DI</div>
            <div class="hero-title">Jurusan PPLG</div>
            <p class="hero-desc">Pengembangan Perangkat Lunak dan Gim</p>
        </div>

        <!-- Profil singkat -->
        <div class="section-title">Profil Singkat Jurusan</div>
        <div class="info-card">
            PPLG merupakan jurusan yang mempelajari pemrograman, pengembangan aplikasi,
            website, dan teknologi digital.
        </div>

        <!-- Fasilitas -->
        <div class="section-title">Fasilitas Jurusan</div>
        <div class="row g-3">
            <div class="col-6 col-md-3">
                <img src="<?php echo e(asset('images/fasilitas-1.jpg')); ?>" alt="Fasilitas 1" class="facility-img">
            </div>
            <div class="col-6 col-md-3">
                <img src="<?php echo e(asset('images/fasilitas-2.jpg')); ?>" alt="Fasilitas 2" class="facility-img">
            </div>
            <div class="col-6 col-md-3">
                <img src="<?php echo e(asset('images/fasilitas-3.png')); ?>" alt="Fasilitas 3" class="facility-img">
            </div>
            <div class="col-6 col-md-3">
                <img src="<?php echo e(asset('images/fasilitas-4.png')); ?>" alt="Fasilitas 4" class="facility-img">
            </div>
        </div>

    </main>

</div>

</body>
</html><?php /**PATH C:\laragon\www\project-ujnfaiz-laravel13\resources\views/portofolio/dashboard.blade.php ENDPATH**/ ?>