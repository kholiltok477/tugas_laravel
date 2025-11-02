<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Aktivitas - Portofolio</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  @include('layout.header')

  <div class="container text-center mt-5">
    <h2 class="text-info fw-bold mb-4">Aktivitas</h2>
    <div class="row justify-content-center">
      <div class="col-md-4 mb-3">
        <div class="card shadow-sm p-3">
          <h5>🧠 Belajar Pemrograman Web</h5>
          <p>Mendalami Laravel, PHP, dan JavaScript.</p>
        </div>
      </div>
      <div class="col-md-4 mb-3">
        <div class="card shadow-sm p-3">
          <h5>💻 Membuat Proyek Laravel</h5>
          <p>Membangun portofolio dengan struktur MVC Laravel.</p>
        </div>
      </div>
      <div class="col-md-4 mb-3">
        <div class="card shadow-sm p-3">
          <h5>📚 Membaca Buku Teknologi</h5>
          <p>Belajar konsep logika & pengembangan web modern.</p>
        </div>
      </div>
    </div>
  </div>

  @include('layout.footer')
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
