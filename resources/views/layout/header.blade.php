<nav class="navbar navbar-expand-lg navbar-dark bg-gradient shadow-sm" style="background: linear-gradient(90deg, #1E3A8A, #3B82F6);">
  <div class="container">
    <a class="navbar-brand fw-bold text-black" href="{{ route('beranda') }}">PORTOFOLIO</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item"><a href="{{ route('beranda') }}" class="nav-link text-black">Beranda</a></li>
        <li class="nav-item"><a href="{{ route('datadiri') }}" class="nav-link text-black">Data Diri</a></li>
        <li class="nav-item"><a href="{{ route('aktivitas.index') }}" class="nav-link text-black">Aktivitas</a></li>
        <li class="nav-item"><a href="{{ route('kontak') }}" class="nav-link text-black">Kontak</a></li>
      </ul>
    </div>
  </div>
</nav>
