<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Dokter</title>
</head>
<body>

    <h1>Data Dokter</h1>

    @auth
        <p>
            Login sebagai: <strong>{{ auth()->user()->name }}</strong>
            ({{ auth()->user()->role }})
        </p>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
    @endauth

    <br>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @if (auth()->user()->role === 'admin')
        <a href="{{ route('dokters.create') }}">+ Tambah Dokter</a>
    @endif

    <br><br>

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Dokter</th>
                <th>Spesialisasi</th>
                <th>No. Telepon</th>

                @if (auth()->user()->role === 'admin')
                    <th>Aksi</th>
                @endif
            </tr>
        </thead>

        <tbody>
            @forelse ($dokters as $dokter)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $dokter->nama_dokter }}</td>
                    <td>{{ $dokter->spesialisasi }}</td>
                    <td>{{ $dokter->no_telepon }}</td>

                    @if (auth()->user()->role === 'admin')
                        <td>
                            <a href="{{ route('dokters.edit', $dokter->id) }}">
                                Edit
                            </a>

                            <form action="{{ route('dokters.destroy', $dokter->id) }}"
                                  method="POST"
                                  style="display:inline">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    onclick="return confirm('Yakin ingin menghapus data?')">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    @endif
                </tr>

            @empty
                <tr>
                    <td colspan="5">Belum ada data dokter.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>