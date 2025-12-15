<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
            padding: 0;
            background: #f5f5f5;
        }
        header {
            background: rgba(255, 157, 0, 1);;
            padding: 20px;
            color: white;
        }
        nav a {
            color: white;
            margin-right: 15px;
            text-decoration: none;
            font-weight: bold;
        }
        nav a:hover { text-decoration: underline; }

        .container {
            width: 85%;
            margin: 20px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
        }

        footer {
            margin-top: 40px;
            padding: 15px;
            text-align: center;
            background: rgba(255, 157, 0, 1);
            color: white;
        }
    </style>
</head>

<body>
<header>
    <h1>MY WEBSITE</h1>
    <nav>
        <a href="/">Home</a>
        <a href="/about">About</a>
        <a href="/contact">Contact</a>
        <a href="/mahasiswa">Mahasiswa</a>
    </nav>
</header>

<div class="container">
    @yield('content')
</div>

<footer>
    &copy; 2025 My WEBSITE
</footer>

</body>
</html>
