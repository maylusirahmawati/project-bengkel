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
        <form method="POST" action="/register">
            @csrf
            <h2>Create Account</h2>
            <input type="text" name="name" placeholder="Nama">
            <input type="email" name="email" placeholder="Email">
            <input type="password" name="password" placeholder="Password"> <br>
            <button type="submit">Daftar</button>
            <p>Already have an account? <a href="/register">Login</a></p>
        </form>
    </div>
</body>
</html>