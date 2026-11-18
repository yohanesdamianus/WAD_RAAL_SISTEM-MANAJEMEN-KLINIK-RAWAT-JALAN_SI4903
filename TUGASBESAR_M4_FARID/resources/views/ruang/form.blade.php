<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($ruang) ? 'Edit' : 'Tambah' }} Ruang Poli</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow-sm mx-auto" style="max-width: 700px;">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">
                {{ isset($ruang) ? 'Edit Ruang Poli' : 'Tambah Ruang Poli' }}
            </h4>
        </div>

        <div class="card-body">
            <form
                action="{{ isset($ruang) ? route('ruang.update', $ruang->id) : route('ruang.store') }}"
                method="POST">

                @csrf

                @if (isset($ruang))
                    @method('PUT')
                @endif

                <div class="mb-3">
                    <label class="form-label">Nama Ruang</label>
                    <input type="text"
                           name="nama_ruang"
                           class="form-control @error('nama_ruang') is-invalid @enderror"
                           value="{{ old('nama_ruang', $ruang->nama_ruang ?? '') }}"
                           required>
                    @error('nama_ruang')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Poli</label>
                    <select name="jenis_poli"
                            class="form-select @error('jenis_poli') is-invalid @enderror"
                            required>
                        <option value="">-- Pilih Jenis Poli --</option>

                        @foreach ([
                            'Poli Umum',
                            'Poli Gigi',
                            'Poli Anak',
                            'Poli Mata',
                            'Poli Penyakit Dalam',
                            'Poli Lainnya'
                        ] as $jenis)
                            <option value="{{ $jenis }}"
                                {{ old('jenis_poli', $ruang->jenis_poli ?? '') == $jenis ? 'selected' : '' }}>
                                {{ $jenis }}
                            </option>
                        @endforeach
                    </select>
                    @error('jenis_poli')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Lokasi Gedung</label>
                    <input type="text"
                           name="lokasi_gedung"
                           class="form-control @error('lokasi_gedung') is-invalid @enderror"
                           value="{{ old('lokasi_gedung', $ruang->lokasi_gedung ?? '') }}"
                           required>
                    @error('lokasi_gedung')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Inventaris Alat</label>
                    <textarea name="inventaris_alat"
                              class="form-control @error('inventaris_alat') is-invalid @enderror"
                              rows="4">{{ old('inventaris_alat', $ruang->inventaris_alat ?? '') }}</textarea>
                    @error('inventaris_alat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        {{ isset($ruang) ? 'Simpan Perubahan' : 'Simpan Data' }}
                    </button>

                    <a href="{{ route('ruang.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>