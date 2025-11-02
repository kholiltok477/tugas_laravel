<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Beranda - Portofolio</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: url('{{ asset('images/background.jpg') }}') no-repeat center center fixed;
      background-size: cover;
      color: white;
      backdrop-filter: brightness(0.9);
    }
    .hero {
      min-height: 80vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-shadow: 2px 2px 5px rgba(0,0,0,0.6);
    }
    .btn-custom {
      background-color: #3B82F6;
      color: white;
      border: none;
      transition: all 0.3s ease;
    }
    .btn-custom:hover {
      background-color: #1E3A8A;
      transform: scale(1.05);
    }
  </style>
</head>
<body>
  @include('layout.header')

  <div class="hero text-center">
    <h1 class="fw-bold mb-3 animate__animated animate__fadeInDown">Selamat Datang di Portofolio Saya</h1>
    <p class="fs-5 mb-4 animate__animated animate__fadeInUp">Website ini berisi informasi tentang saya, aktivitas, dan cara menghubungi saya.</p>
    <a href="{{ route('datadiri') }}" class="btn btn-custom btn-lg shadow">Lihat Profil Saya</a>
  </div>

  @include('layout.footer')

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
</body>
</html>
