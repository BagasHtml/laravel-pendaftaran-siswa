<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit - Siswa</title>
    {{-- bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    {{-- Poppins --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

    {{-- Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    {{-- style --}}
    <style>
        body {
            background-color: #222222; 
            font-family: 'Poppins', sans-serif;
        }

        #judul {
            position: relative;
            top: -50px;
        }

        .container {
            display: grid;
            justify-content: center;
            align-items: center;
            text-align: center;
            margin: 0 auto;
            padding: 100px;
            background-color: #333344; 
            color: white;
            position: relative;
            top: 60px;
            border-radius: 8px;
            max-width: 600px;
        }

        button {
            border-radius: 8px;
            box-shadow: 0px 0px 10px blue;
            transition: 0.25s ease-in-out;
            border: none;
        }

        button:hover {
            background-color: brown; 
        }

        .line {
            background: white;
            height: 10px;
            width: 550px;
            position: relative;
            top: -60px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px black;
        }

        .wrapper {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .wrapper input {
            padding: 10px;
            border-radius: 5px;
            border: none;
            background-color: #444;
            color: white;
        }

        .wrapper label {
            text-align: left;
            font-weight: 500;
        }

        .back-btn {
            margin: 20px 0 0 20px;
        }

        .back-btn a {
            text-decoration: none;
            color: white;
        }
    </style>
</head>
<body>
    <div class="back-btn">
        <button type="button" class="btn btn-danger">
            <a href="{{ route('siswa') }}">Kembali</a>
        </button>
    </div>

    <form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="container">
            <div id="judul">
                <h1>Form Edit Siswa <i class="bi bi-person-plus"></i></h1>
            </div>
            <div class="line"></div>
            
            <div class="wrapper">
                <div>
                    <label for="nama"><i class="bi bi-person-circle"></i> Nama Siswa: </label>
                    <input type="text" name="nama" id="nama" value="{{ $siswa->nama }}" required>
                </div>

                <div>
                    <label for="email"><i class="bi bi-envelope-at"></i> Email Siswa: </label>
                    <input type="email" name="email" id="email" value="{{ $siswa->email }}" required>
                </div>

                <div>
                    <label for="telp"><i class="bi bi-telephone"></i> No Telp Siswa: </label>
                    <input type="number" name="telp" id="telp" value="{{ $siswa->no_telp }}" required>
                </div>

                <button type="submit" class="btn btn-primary"><i class="bi bi-person-fill-add"></i> Edit</button>
            </div>
        </div>
    </form>
</body>
</html>