<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>@yield('title') | BlueLib</title>
<link rel="stylesheet" href="{{ asset('css/petugas.css') }}">
</head>
<body>
  <!-- NAVBAR -->
  <nav class="navbar">
    <div class="navbar-left">
      <span class="logo">BlueLib</span>
    </div>
    <div class="navbar-right">
      <a href="{{ route('petugas.dashboard') }}" class="nav-item">🏠 Dashboard</a>
      <a href="#" class="nav-item">🔔</a>
      <a href="#" class="nav-item">👤</a>
    </div>
  </nav>

  <main class="main-content">
    @yield('content')
  </main>

  <script src="{{ asset('js/petugas.js') }}"></script>
</body>
</html>