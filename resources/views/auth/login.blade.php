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
        <form method="POST" action="/login">
            @csrf
            <h2>Login</h2>
            <input type="email" name="email" placeholder="Email"><br>
            <input type="password" name="password" placeholder="Password"><br>
            <button type="submit">Login</button>
            <p>Don't have any accout? <a href="/register">Sign Up</a></p>
        </form>
    </div>
</body>
</html>