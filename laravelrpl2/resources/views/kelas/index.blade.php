<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Kelas</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <style>
        body {
            background-color: #f5f7fb;
            font-family: 'Segoe UI', sans-serif;
        }

        /* Navbar */
        .navbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e5e7eb;
        }

        .navbar-brand {
            font-weight: 700;
            color: #1f2937;
        }

        .nav-link {
            color: #374151;
            font-weight: 500;
        }

        .nav-link:hover {
            color: #2563eb;
        }

        /* Card */
        .card-box {
            background: #ffffff;
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }

        h3 {
            font-weight: 700;
            color: #1f2937;
        }

        /* Table */
        table thead {
            background-color: #f1f5f9;
        }

        table th {
            font-weight: 600;
            color: #374151;
        }

        table tbody tr:hover {
            background-color: #f8fafc;
        }

        .btn-primary {
            background-color: #2563eb;
            border: none;
        }

        .btn-primary:hover {
            background-color: #1d4ed8;
        }
    </style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="#">Smkn 1 Kawali</a>

        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('siswa.index') }}">
                        Data Siswa
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('kelas.index') }}">
                        Data Kelas
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Content -->
<div class="container mt-5">
    <div class="card-box">
        <h3 class="mb-3">Data Kelas</h3>

        <a href="{{ route('kelas.create') }}" class="btn btn-primary mb-3">
            Tambah Kelas
        </a>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kelas</th>
                        <th>Jurusan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($data as $dt)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $dt->nama_kelas }}</td>
                        <td>{{ $dt->jurusan }}</td>
                        <td class="d-flex gap-1">
                            <a href="{{ route('kelas.edit', $dt->id) }}"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form method="POST"
                                  action="{{ route('kelas.destroy', $dt->id) }}"
                                  onsubmit="return confirm('Yakin ingin menghapus kelas ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger btn-sm">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
