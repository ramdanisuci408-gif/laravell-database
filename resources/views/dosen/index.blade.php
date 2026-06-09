<!DOCTYPE html>
<html>
<head>
    <title>Data Dosen</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h3>CRUD Data Dosen</h3>
        </div>

        <div class="card-body">

            <form action="/dosen/store" method="POST">
                @csrf

                <div class="mb-3">
                    <input type="text" name="nidn" class="form-control" placeholder="NIDN">
                </div>

                <div class="mb-3">
                    <input type="text" name="nama" class="form-control" placeholder="Nama Dosen">
                </div>

                <div class="mb-3">
                    <input type="text" name="matakuliah" class="form-control" placeholder="Mata Kuliah">
                </div>

                <button class="btn btn-success">
                    Simpan
                </button>

            </form>

            <hr>

            <table class="table table-bordered">
                <tr>
                    <th>ID</th>
                    <th>NIDN</th>
                    <th>Nama</th>
                    <th>Mata Kuliah</th>
                    <th>Aksi</th>
                </tr>

                @foreach($dosen as $d)

                <tr>
                    <td>{{ $d->id }}</td>
                    <td>{{ $d->nidn }}</td>
                    <td>{{ $d->nama }}</td>
                    <td>{{ $d->matakuliah }}</td>

                    <td>
                        <a href="/dosen/delete/{{ $d->id }}"
                           class="btn btn-danger btn-sm">
                           Hapus
                        </a>
                    </td>
                </tr>

                @endforeach

            </table>

        </div>
    </div>

</div>

</body>
</html>