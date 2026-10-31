<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ShopKu')</title>
    <link rel="stylesheet" href="{{ asset('css/data_pelanggan.css') }}">
    <style>
        .alert { padding: 15px; background-color: #d4edda; color: #155724;
                 border: 1px solid #c3e6cb; border-radius: 5px; margin-bottom: 20px; }
        .error { color: #c0392b; font-size: 13px; }
    </style>
</head>
<body>
    <div class="container">
        @if (session('success'))
            <div class="alert"><strong>Sukses!</strong> {{ session('success') }}</div>
        @endif

        @yield('content')
    </div>
</body>
</html>