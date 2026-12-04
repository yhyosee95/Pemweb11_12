<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pegawai</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 40px;
        }

        .container {
            max-width: 500px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 8px 0 18px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            background: #2563eb;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        a {
            color: #2563eb;
            text-decoration: none;
        }

        .error {
            color: red;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Tambah Pegawai</h1>

        @if($errors->any())
            <div class="error">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/simpan" method="POST">
            @csrf

            <label>Nama Pegawai</label>
            <input
                type="text"
                name="nama"
                placeholder="Masukkan nama pegawai"
                value="{{ old('nama') }}"
                required
            >

            <label>Posisi</label>
            <input
                type="text"
                name="posisi"
                placeholder="Masukkan posisi pegawai"
                value="{{ old('posisi') }}"
                required
            >

            <label>Gaji</label>
            <input
                type="number"
                name="gaji"
                placeholder="Masukkan gaji pegawai"
                min="0"
                value="{{ old('gaji') }}"
                required
            >

            <button type="submit">Simpan</button>
        </form>

        <br>
        <a href="/">Kembali ke halaman utama</a>
    </div>
</body>
</html>