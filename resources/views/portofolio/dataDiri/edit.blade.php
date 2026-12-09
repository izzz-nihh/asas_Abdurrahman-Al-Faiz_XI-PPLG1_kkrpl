<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Diri - PPLG</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f8fc;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }
    </style>
</head>
<body>

<div class="container py-4" style="max-width: 760px;">

    <a href="{{ route('tentang') }}" class="btn btn-outline-secondary btn-sm mb-3">&larr; Kembali</a>

    @if (session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Profil & Data Diri</h5>
        </div>

        <div class="card-body">

            <form action="{{ route('dataDiri.update', $dataDiri->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Foto -->
                <div class="text-center mb-4">
                    @if ($dataDiri->foto && \Storage::disk('public')->exists($dataDiri->foto))
                        <img src="{{ asset('storage/' . $dataDiri->foto) }}" id="img-preview" alt="Foto Profil"
                             class="rounded-circle img-thumbnail mb-3" style="width:150px;height:150px;object-fit:cover;">
                    @else
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&size=150" id="img-preview" alt="Foto Profil"
                             class="rounded-circle img-thumbnail mb-3" style="width:150px;height:150px;object-fit:cover;">
                    @endif

                    <div class="col-md-6 mx-auto">
                        <label for="foto" class="form-label fw-bold">Ubah Foto Profil</label>
                        <input type="file" name="foto" id="foto"
                               class="form-control @error('foto') is-invalid @enderror"
                               onchange="previewImage()">
                        @error('foto')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Format: JPG, JPEG, PNG (Maks. 2MB)</small>
                    </div>
                </div>

                <hr>

                <!-- Tentang Saya -->
                <div class="mb-3">
                    <label for="tentang_saya" class="form-label">Tentang Saya</label>
                    <textarea name="tentang_saya" id="tentang_saya" rows="4"
                              class="form-control @error('tentang_saya') is-invalid @enderror">{{ old('tentang_saya', $dataDiri->tentang_saya) }}</textarea>
                    @error('tentang_saya')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Kontak -->
                <div class="mb-3">
                    <label for="kontak" class="form-label">Kontak</label>
                    <input type="text" name="kontak" id="kontak"
                           class="form-control @error('kontak') is-invalid @enderror"
                           value="{{ old('kontak', $dataDiri->kontak) }}">
                    @error('kontak')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <hr>

                <!-- Alamat -->
                <div class="mb-3">
                    <label for="alamat" class="form-label">Alamat Lengkap</label>
                    <textarea name="alamat" id="alamat" rows="3"
                              class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $dataDiri->alamat) }}</textarea>
                    @error('alamat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <!-- Jenis Kelamin -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror">
                            <option value="">-- Pilih --</option>
                            <option value="L" {{ old('jenis_kelamin', $dataDiri->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin', $dataDiri->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('jenis_kelamin')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Agama -->
                    <div class="col-md-6 mb-3">
                        <label for="agama" class="form-label">Agama</label>
                        <input type="text" name="agama" id="agama"
                               class="form-control @error('agama') is-invalid @enderror"
                               value="{{ old('agama', $dataDiri->agama) }}">
                        @error('agama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <!-- Kewarganegaraan -->
                    <div class="col-md-6 mb-3">
                        <label for="kewarganegaraan" class="form-label">Kewarganegaraan</label>
                        <input type="text" name="kewarganegaraan" id="kewarganegaraan"
                               class="form-control @error('kewarganegaraan') is-invalid @enderror"
                               value="{{ old('kewarganegaraan', $dataDiri->kewarganegaraan ?? 'WNI') }}">
                        @error('kewarganegaraan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div class="col-md-6 mb-3">
                        <label for="status" class="form-label">Status Perkawinan</label>