<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Guru - PPLG</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --teal: #3aaea0;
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
            background: #f5f8fc;
            max-width: 1200px;
            margin: 0 auto;
        }

        .sidebar {
            width: 220px;
            background: #ffffff;
            border-right: 1px solid #e5e7eb;
            padding: 24px 16px;
        }

        .brand {
            padding: 0 6px 24px;
        }

        .brand strong {
            display: block;
            font-size: 20px;
            color: #1d6fb8;
            line-height: 1;
        }

        .brand small {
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
            color: #1d6fb8;
            font-weight: 600;
        }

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

        .info-bar {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 14px 20px;
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 18px;
        }

        .table-header {
            background: var(--teal);
            color: #ffffff;
            border-radius: 8px;
            padding: 12px 20px;
            font-size: 12px;
            font-weight: 600;
            display: grid;
            grid-template-columns: 60px 2fr 1.5fr 2fr;
            gap: 12px;
            margin-bottom: 10px;
        }

        .table-row {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 18px 20px;
            font-size: 12px;
            display: grid;
            grid-template-columns: 60px 2fr 1.5fr 2fr;
            gap: 12px;
            align-items: center;
            margin-bottom: 10px;
        }

        .table-row .nama {
            font-weight: 700;
        }

        .empty {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 18px 20px;
            font-size: 12px;
            color: var(--muted);
            text-align: center;
        }

        @media (max-width: 768px) {
            .app {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
            }
            .table-header,
            .table-row {
                grid-template-columns: 40px 1fr 1fr;
            }
            .table-header .col-mapel,
            .table-row .col-mapel {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="app">

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="brand">
            <strong>PPLG</strong>
            <small>Portal Jurusan</small>
        </div>

        <a href="{{ route('dashboard') }}" class="nav-item-custom {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
        <a href="{{ route('data-guru') }}" class="nav-item-custom {{ request()->routeIs('data-guru') ? 'active' : '' }}">Data Guru</a>
        <a href="{{ route('tentang') }}" class="nav-item-custom {{ request()->routeIs('tentang') ? 'active' : '' }}">Tentang Pembuat</a>

        <form method="POST" action="{{ route('logout') }}" class="mt-4">
            @csrf
            <button type="submit" class="btn btn-outline-danger btn-sm w-100">Logout</button>
        </form>
    </aside>

    <!-- Konten utama -->
    <main class="main">

        <h1 class="page-title">Data Guru PPLG</h1>
        <p class="page-subtitle">Daftar identitas guru dan mata pelajaran yang diampu</p>

        <div class="info-bar">Daftar Guru PPLG</div>

        <!-- Header tabel -->
        <div class="table-header">
            <div>No.</div>
            <div>Nama Guru</div>
            <div>NIP</div>
            <div class="col-mapel">Mata Pelajaran</div>
        </div>

        <!-- Isi tabel -->
        @forelse ($gurus as $guru)
            <div class="table-row">
                <div>{{ $loop->iteration }}</div>
                <div class="nama">{{ $guru->nama_guru }}</div>
                <div>{{ $guru->nip ?? '-' }}</div>
                <div class="col-mapel">{{ $guru->mata_pelajaran }}</div>
            </div>
        @empty
            <div class="empty">Belum ada data guru.</div>
        @endforelse

    </main>

</div>

</body>
</html>