<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Dokter</title>
</head>
<body>
    <h1>{{ isset($dokter) ? 'Edit Dokter' : 'Tambah Dokter' }}</h1>

    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    @endif

    <form action="{{ isset($dokter) ? route('dokters.update', $dokter->id) : route('dokters.store') }}"
          method="POST">
        @csrf

        @if (isset($dokter))
            @method('PUT')
        @endif

        <label>Nama Dokter:</label><br>
        <input type="text" name="nama_dokter"
               value="{{ old('nama_dokter', $dokter->nama_dokter ?? '') }}" required>
        <br><br>

        <label>Spesialisasi:</label><br>
        <input type="text" name="spesialisasi"
               value="{{ old('spesialisasi', $dokter->spesialisasi ?? '') }}" required>
        <br><br>

        <label>No. Telepon:</label><br>
        <input type="text" name="no_telepon"
               value="{{ old('no_telepon', $dokter->no_telepon ?? '') }}">
        <br><br>

        <button type="submit">Simpan</button>
        <a href="{{ route('dokters.index') }}">Kembali</a>
    </form>
</body>
</html>