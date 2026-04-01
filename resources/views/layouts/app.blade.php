<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Portfolio</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }

        nav {
            display: flex;
            justify-content: space-between;
            padding: 20px 50px;
            background: white;
        }

        nav a {
            text-decoration: none;
            margin: 0 15px;
            color: #333;
        }

        .brand {
            color: purple;
            font-weight: bold;
        }

        .container {
            padding: 50px;
        }

        .btn {
            background: purple;
            color: white;
            padding: 10px 20px;
            border-radius: 20px;
            text-decoration: none;
        }
    </style>
</head>
<body>

<nav>
    <div class="brand">anandasatria</div>
    <div>
        <a href="/">Beranda</a>
        <a href="/tentang">Tentang Saya</a>
        <a href="/kegiatan">Kegiatan</a>
        <a href="/kontak">Kontak</a>
    </div>
</nav>

<div class="container">
    @yield('content')
</div>

</body>
</html>