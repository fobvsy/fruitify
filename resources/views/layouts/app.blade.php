<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fruitify - Toko Buah</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f8f2;
            color: #333;
        }

        header {
            background: #2e7d32;
            color: white;
            padding: 20px 40px;
        }

        header h2 {
            margin: 0;
        }

        nav {
            margin-top: 15px;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-right: 20px;
        }

        main {
            max-width: 1100px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .content {
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        button, .btn {
            background: #2e7d32;
            color: white;
            border: none;
            padding: 10px 16px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }

        input, textarea, select {
            width: 100%;
            padding: 10px;
            margin: 8px 0 16px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #e8f5e9;
        }

        .success {
            background: #d4edda;
            padding: 12px;
            margin-bottom: 15px;
        }

        .error {
            color: red;
            font-size: 14px;
        }
    </style>
</head>
<body>

<header>
    <h2>Fruitify</h2>
    <nav>
        <a href="{{ route('products.index') }}">Produk Buah</a>
        <a href="{{ route('categories.index') }}">Kategori</a>
    </nav>
</header>

<main>
    <div class="content">
        @if(session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </div>
</main>

</body>
</html>
