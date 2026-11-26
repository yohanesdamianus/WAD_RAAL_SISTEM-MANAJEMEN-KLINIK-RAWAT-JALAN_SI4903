<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Ruang Poliklinik</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Data Ruang Poliklinik</h2>
            <p class="text-muted mb-0">
                Sistem Informasi Klinik Rawat Jalan
            </p>
        </div>

        <div class="text-end">
            <div class="mb-2">
                Login sebagai:
                <strong>{{ Auth::user()->name }}</strong>
                <span class="badge bg-info text-dark">
                    {{ ucfirst(Auth::user()->role) }}
                </span>
            </div>

        @if (Auth::user()->role === 'admin')
            <a href="{{ route('ruang.create') }}"
               class="btn btn-primary btn-sm">
                + Tambah Ruang
            </a>
        @endif

        <form action="{{ route('logout') }}"
              method="POST"
              class="d-inline">
            @csrf
            <button type="submit" class="btn btn-danger btn-sm">
                Logout
            </button>
        </form>
    </div>  
</div>
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th>No.</th>
                            <th>Nama Ruang</th>
                            <th>Jenis Poli</th>
                            <th>Lokasi Gedung</th>
                            <th>Inventaris Alat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($ruangPoli as $ruang)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $ruang->nama_ruang }}</td>
                                <td>{{ $ruang->jenis_poli }}</td>
                                <td>{{ $ruang->lokasi_gedung }}</td>
                                <td>
                                    {{ $ruang->inventaris_alat ?: '-' }}
                                </td>
                                <td>
                                     @if (Auth::user()->role === 'admin')
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('ruang.edit', $ruang->id) }}"
                                                class="btn btn-warning btn-sm">
                                                Edit
                                            </a>

                                            <form action="{{ route('ruang.destroy', $ruang->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-muted">Hanya lihat</span>
                                     @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">
                                    Belum ada data ruang poli.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>