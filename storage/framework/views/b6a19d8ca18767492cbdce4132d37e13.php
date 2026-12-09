<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Pembuat - PPLG</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #e5e7eb;
            font-family: 'Segoe UI', system-ui, sans-serif;
            color: #1f2d3d;
            margin: 0;
        }
        .app {
            display: flex;
            min-height: 100vh;
            max-width: 1100px;
            margin: 0 auto;
            background: #f5f8fc;
        }
        .sidebar {
            width: 200px;
            background: #fff;
            border-right: 1px solid #e5e7eb;
            padding: 24px 16px;
        }
        .brand strong {
            display: block;
            font-size: 18px;
            font-weight: 700;
            color: #1d6fb8;
            line-height: 1;
        }
        .brand small {
            font-size: 9px;
            color: #6b7280;
        }
        .nav-item-custom {
            display: block;
            padding: 9px 12px;
            border-radius: 6px;
            color: #1f2d3d;
            text-decoration: none;
            font-size: 12px;
            margin-bottom: 4px;
        }
        .nav-item-custom:hover {
            background: #f3f4f6;
        }
        .nav-item-custom.active {
            background: #e3f0fb;
            color: #1d6fb8;
            font-weight: 600;
        }
        .main {
            flex: 1;
            padding: 28px 32px;
        }
        .page-title {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 2px;
        }
        .page-subtitle {
            font-size: 10px;
            color: #6b7280;
            margin-bottom: 22px;
        }
        .profile-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            overflow: hidden;
        }
        .profile-banner {
            background: #3aaea0;
            height: 120px;
        }
        .avatar-wrap {
            text-align: center;
            margin-top: -62px;
        }
        .avatar {
            width: 124px;
            height: 124px;
            border-radius: 50%;
            border: 4px solid #fff;
            background: #fff;
            object-fit: cover;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        }
        .profile-body {
            text-align: center;
            padding: 12px 28px 28px;
        }
        .profile-name {
            font-size: 16px;
            font-weight: 700;
            margin: 12px 0 2px;
        }
        .profile-class {
            font-size: 10px;
            color: #6b7280;
            margin-bottom: 18px;
        }
        .divider {
            border-top: 1px solid #e5e7eb;
            max-width: 380px;
            margin: 0 auto 18px;
        }
        .section {
            text-align: left;
            max-width: 380px;
            margin: 0 auto;
        }
        .section h6 {
            color: #1d6fb8;
            font-size: 11px;
            font-weight: 700;
            margin: 14px 0 6px;
        }
        .section p {
            font-size: 10px;
            color: #374151;
            line-height: 1.7;
            margin: 0;
        }
        @media (max-width: 768px) {
            .app {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="app">

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="brand mb-4">
            <strong>PPLG</strong>
            <small>Portal Jurusan</small>
        </div>

        <a href="<?php echo e(url('/dashboard')); ?>" class="nav-item-custom">Dashboard</a>
        <a href="<?php echo e(route('data-guru')); ?>" class="nav-item-custom">Data Guru</a>
        <a href="<?php echo e(route('tentang')); ?>" class="nav-item-custom active">Tentang Pembuat</a>

        <form method="POST" action="<?php echo e(route('logout')); ?>" class="mt-4">
            <?php echo csrf_field(); ?>
            <button type="submit" class="btn btn-outline-danger btn-sm w-100">Logout</button>
        </form>
    </aside>

    <!-- Konten utama -->
    <main class="main">

        <h1 class="page-title">Tentang Pembuat</h1>
        <p class="page-subtitle">Informasi singkat mengenai pembuat website</p>

        <?php if(session('success')): ?>
            <div class="alert alert-success py-2" role="alert">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <div class="profile-card">
            <div class="profile-banner"></div>

            <div class="avatar-wrap">
                <?php if($dataDiri->foto && \Storage::disk('public')->exists($dataDiri->foto)): ?>
                    <img src="<?php echo e(asset('storage/' . $dataDiri->foto)); ?>" alt="Foto Profil" class="avatar">
                <?php else: ?>
                    <!-- Foto default: ikon orang -->
                    <svg class="avatar" viewBox="0 0 124 124" xmlns="http://www.w3.org/2000/svg" aria-label="Foto Profil">
                        <circle cx="62" cy="62" r="62" fill="#ffffff"/>
                        <circle cx="62" cy="46" r="20" fill="#1d6fb8"/>
                        <path d="M24 108 Q62 64 100 108 Z" fill="#1d6fb8"/>
                    </svg>
                <?php endif; ?>
            </div>

            <div class="profile-body">
                <div class="profile-name"><?php echo e(auth()->user()->name); ?></div>
                <div class="profile-class">Gheas XI PPLG 1</div>

                <div class="divider"></div>

                <div class="section">
                    <h6>Tentang Saya</h6>
                    <p><?php echo nl2br(e($dataDiri->tentang_saya ?? 'Belum ada data.')); ?></p>

                    <h6>Kontak</h6>
                    <p><?php echo e($dataDiri->kontak ?? auth()->user()->email); ?></p>
                </div>

                <a href="<?php echo e(route('dataDiri.edit', $dataDiri->id)); ?>" class="btn btn-primary btn-sm mt-4">
                    Edit Profil
                </a>
            </div>
        </div>

    </main>

</div>

</body>
</html><?php /**PATH C:\laragon\www\project-ujnfaiz-laravel13\resources\views/portofolio/tentang.blade.php ENDPATH**/ ?>