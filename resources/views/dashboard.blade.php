<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard OPD - SiLapor TIK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <span class="navbar-brand fw-bold">SiLapor TIK</span>

        <div class="d-flex">
            <span class="text-white me-3">
                {{ auth()->user()->name }}
            </span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-sm btn-light">Logout</button>
            </form>
        </div>
    </div>
</nav>

<div class="container mt-4">

    <div class="row mb-4">
        <div class="col">
            <h4>Dashboard OPD</h4>
            <p class="text-muted">
                Laporkan kendala jaringan & perangkat TIK ke Diskominfotik
            </p>
        </div>
    </div>

    {{-- FORM LAPORAN --}}
    <div class="card mb-4">
        <div class="card-header fw-bold">Buat Laporan Baru</div>
        <div class="card-body">

            <form action="/laporan" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Judul Laporan</label>
                    <input type="text" name="judul" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori" class="form-select" required>
                        <option value="">-- Pilih --</option>
                        <option value="Jaringan">Jaringan</option>
                        <option value="Komputer">Komputer</option>
                        <option value="Server">Server</option>
                        <option value="Aplikasi">Aplikasi</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi Masalah</label>
                    <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
                </div>

                <button class="btn btn-primary">Kirim Laporan</button>
            </form>

        </div>
    </div>

    {{-- DAFTAR LAPORAN --}}
    <div class="card">
        <div class="card-header fw-bold">Riwayat Laporan</div>
        <div class="card-body p-0">

            <table class="table table-bordered mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($laporans as $laporan)
                        <tr>
                            <td>{{ $laporan->judul }}</td>
                            <td>{{ $laporan->kategori }}</td>
                            <td>
                                <span class="badge bg-secondary">
                                    {{ $laporan->status ?? 'Open' }}
                                </span>
                            </td>
                            <td>{{ $laporan->created_at->format('d-m-Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">
                                Belum ada laporan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

</div>

</body>
</html>
