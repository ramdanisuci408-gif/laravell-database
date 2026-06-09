```html
<!DOCTYPE html>
<html>
<head>
    <title>CRUD Data Dosen (Query Builder)</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f4f7fc;
        }

        .container-box{
            background:white;
            margin-top:30px;
            padding:30px;
            border-radius:15px;
            box-shadow:0 3px 10px rgba(0,0,0,0.1);
        }

        .judul{
            color:#0d47a1;
            font-weight:bold;
        }

        .btn-simpan{
            background:#1565c0;
            color:white;
            border:none;
        }

        .btn-simpan:hover{
            background:#0d47a1;
            color:white;
        }

        .table thead{
            background:#1565c0;
            color:white;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="container-box">

        <h1 class="judul mb-4">
            CRUD Data Dosen (Query Builder)
        </h1>

        <form action="/qb/store" method="POST">
            @csrf

            <div class="mb-3">
                <label>NIDN</label>
                <input type="text"
                       name="nidn"
                       class="form-control"
                       placeholder="Masukkan NIDN">
            </div>

            <div class="mb-3">
                <label>Nama Dosen</label>
                <input type="text"
                       name="nama"
                       class="form-control"
                       placeholder="Masukkan Nama Dosen">
            </div>

            <div class="mb-3">
                <label>Mata Kuliah</label>
                <input type="text"
                       name="matakuliah"
                       class="form-control"
                       placeholder="Masukkan Mata Kuliah">
            </div>

            <button type="submit" class="btn btn-simpan">
                Simpan Data
            </button>

        </form>

        <hr>

        <h3 class="text-primary">
            Daftar Dosen
        </h3>

        <table class="table table-bordered">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>NIDN</th>
                    <th>Nama Dosen</th>
                    <th>Mata Kuliah</th>
                    <th>Hapus</th>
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
                        <a href="/qb/delete/{{ $d->id }}"
                           class="btn btn-danger btn-sm">
                           Hapus
                        </a>
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="5" class="text-center text-danger">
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
```
