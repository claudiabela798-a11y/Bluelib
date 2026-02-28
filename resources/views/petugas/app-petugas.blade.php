<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title') — BlueLib</title>
</head>
<body>

    @include('petugas.sidebar')
    @vite('resources/css/petugas.css')
    <div class="main">
        @yield('content')
    </div>

</body>
</html>