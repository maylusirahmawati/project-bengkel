<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Data Pendaftaran</h2>
    
    <table border="1" cellpadding="10">
        <tr>
            <th>Nama</th>
            <th>Service</th>
            <th>No HP</th>
        </tr>
    
        @foreach($pendaftaran as $data)
        <tr>
            <td>{{ $data->nama }}</td>
            <td>{{ $data->service->jenis_service }}</td>
            <td>{{ $data->no_tlp }}</td>
        </tr>
        @endforeach
    </table>
    
    <br>
    
    <a href="/pendaftaran/create">
        <button>Daftar Lagi</button>
    </a>
</body>
</html>