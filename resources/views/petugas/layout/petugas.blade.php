<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title') — BlueLib</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/petugas.css') }}">
</head>
<body>

    @include('petugas.layout.sidebar')

    <div class="main" id="main">
        @yield('content')
    </div>

    <script src="{{ asset('js/sidebar.js') }}"></script>
</body>
</html>