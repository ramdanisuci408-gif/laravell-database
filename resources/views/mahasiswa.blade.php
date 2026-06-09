<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Data Mahasiswa ({{ $teknik }})</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
        }
        .custom-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            padding: 40px;
        }
        .btn-green {
            background-color: #0f8b53;
            color: white;
        }
        .btn-green:hover {
            background-color: #0c7545;
            color: white;
        }
        .table-green-header th {
            background-color: #0f8b53 !important;
            color: white !important;
            border-color: #0f8b53;
            font-weight: 600;
        }
        .text-title {
            color: #2c3e50;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            
            <div class="custom-card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="text-title m-0">CRUD Data Mahasiswa ({{ $teknik }})</h2>
                    <div>
                        @if($teknik == 'Query Builder')
                            <a href="{{ route('mahasiswa.raw.index') }}" class="btn btn-outline-secondary btn-sm me-2">Ganti ke Raw SQL</a>
                        @else
                            <a href="{{ route('mahasiswa.qb.index') }}" class="btn btn-outline-secondary btn-sm me-2">Ganti ke Query Builder</a>
                        @endif
                        <a href="#" class="btn btn-secondary btn-sm">Kembali ke Menu</a>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-alert="close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form action="{{ $teknik == 'Raw SQL' ? route('mahasiswa.raw.store') : route('mahasiswa.qb.store') }}" method="POST" class="mb-5">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary">NIM</label>
                        <input type="text" name="nim" class="form-control" placeholder="Masukkan NIM" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary">Nama Mahasiswa</label>
                        <input type="text" name="nama" class="form-control" placeholder="Masukkan Nama Mahasiswa" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary">Program Studi</label>
                        <input type="text" name="program_studi" class="form-control" placeholder="Masukkan Program Studi" required>
                    </div>

                    <button type="submit" class="btn btn-green px-4 py-2">Simpan Data</button>
                </form>

                <h4 class="text-title mb-3">Daftar Mahasiswa</h4>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle text-center">
                        <thead>
                            <tr class="table-green-header">
                                <th style="width: 8%;">ID</th>
                                <th style="width: 20%;">NIM</th>
                                <th style="width: 30%;">Nama</th>
                                <th style="width: 30%;">Program Studi</th>
                                <th style="width: 12%;">Hapus</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(count($mahasiswa) > 0)
                                @foreach($mahasiswa as $row)
                                    <tr>
                                        <td>{{ $row->id }}</td>
                                        <td>{{ $row->nim }}</td>
                                        <td>{{ $row->nama }}</td>
                                        <td>{{ $row->program_studi }}</td>
                                        <td>
                                            <a href="{{ $teknik == 'Raw SQL' ? route('mahasiswa.raw.destroy', $row->id) : route('mahasiswa.qb.destroy', $row->id) }}" 
                                               class="text-danger fw-semibold" 
                                               onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                               Hapus
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="5" class="text-center text-danger fw-semibold py-4">
                                        Belum ada data mahasiswa
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>