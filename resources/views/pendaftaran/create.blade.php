<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <title>Document</title>
</head>
<body>
    <div class="wrapper">
        <form action="/pendaftaran/store" method="POST">
            @csrf
            <h2>Pendaftaran</h2>
            <label>Nama</label>
            <input type="text" name="nama"><br> <br>
        
            <label>Alamat</label>
            <textarea name="alamat"></textarea><br> <br>
        
            <label>No HP</label>
            <input type="text" name="no_tlp"><br> <br>
        
            <label>Service</label>
            <select name="service_id">
                @foreach($services as $service)
                    <option value="{{ $service->id }}">
                        {{ $service->jenis_service }}
                    </option>
                @endforeach
            </select> <br>
        
            <button type="submit">Daftar</button>
        </form>
    </div>
</body>
</html>