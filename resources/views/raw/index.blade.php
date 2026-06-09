<!DOCTYPE html>
<html>
<head>
    <title>CRUD Dosen Raw SQL</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f4f7fc;
        }

        .box{
            background:white;
            padding:30px;
            margin-top:30px;
            border-radius:15px;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
        }

        .table thead{
            background:#1565c0;
            color:white;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="box">

        <h2 class="text-primary mb-4">
            CRUD DOSEN - RAW SQL
        </h2>

        <form action="/raw/store" method="POST">
            @csrf

            <input type="text" name="nidn"
                   class="form-control mb-2"
                   placeholder="NIDN">

            <input type="text" name="nama"
                   class="form-control mb-2"
                   placeholder="Nama Dosen">

            <input type="text" name="matakuliah"
                   class="form-control mb-3"
                   placeholder="Mata Kuliah">

            <button class="btn btn-primary">
                Simpan
            </button>

        </form>

        <hr>

        <table class="table table-bordered">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>NIDN</th>
                    <th>Nama</th>
                    <th>Mata Kuliah</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

            @forelse($dosen as $d)

                <tr>
                    <td>{{ $d->id }}</td>
                    <td>{{ $d->nidn }}</td>
                    <td>{{ $d->nama }}</td>
                    <td>{{ $d->matakuliah }}</td>

                    <td>
                        <a href="/raw/delete/{{ $d->id }}"
                           class="btn btn-danger btn-sm">
                            Hapus
                        </a>
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="5" class="text-center">
                        Belum ada data dosen
                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

</body>
</html>