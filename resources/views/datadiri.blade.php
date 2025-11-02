<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Diri - Portofolio</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: url('{{ asset('images/background.jpg') }}') no-repeat center center fixed;
      background-size: cover;
      color: #fff;
    }

    .profile-card {
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(8px);
      border-radius: 15px;
      padding: 2rem;
      width: 70%;
      max-width: 600px;
      margin: 50px auto;
      box-shadow: 0 4px 20px rgba(0,0,0,0.3);
    }

    .profile-card table {
      width: 80%;
      margin: 20px auto;
      color: #3306fcff;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 10px;
    }

    .profile-card th {
      width: 40%;
      color: #070707ff;
    }

    img {
      border: 3px solid #fff;
    }
  </style>
</head>
<body>
  @include('layout.header')

  <div class="profile-card text-center">
    <h2 class="text-info fw-bold mb-3">Data Diri</h2>
    <img src="{{ asset('images/foto-saya.jpg') }}" alt="Foto Saya" class="rounded-circle shadow mb-3" width="150">
    <h4 class="fw-semibold">Muhammad Kholilurrohman</h4>
    <p class="text-light">Mahasiswa | Belajar Laravel & Web Development</p>

    <table class="table table-borderless mt-3 text-start">
      <tr><th>NIM</th><td>2023150046</td></tr>
      <tr><th>Prodi</th><td>Teknik Informatika</td></tr>
      <tr><th>Email</th><td>kholil@gmail.com</td></tr>
    </table>
  </div>

  @include('layout.footer')

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

