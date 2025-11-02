<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f3f6fa;
      font-family: 'Segoe UI', sans-serif;
    }
    .navbar {
      background: linear-gradient(90deg, #007bff, #00bfff);
    }
    .navbar-brand {
      font-weight: 600;
      color: white !important;
    }
    .logout-btn {
      border-radius: 25px;
      padding: 6px 15px;
    }
  </style>
</head>

<body>
  <nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">Panel Admin</a>
      <div class="ms-auto">
        <form action="{{ route('admin.logout') }}" method="POST">
          @csrf
          <button type="submit" class="btn btn-outline-light btn-sm logout-btn">Logout</button>
        </form>
      </div>
    </div>
  </nav>

  <div class="container mt-5 text-center">
    <h2 class="text-primary fw-bold mb-3">Selamat Datang di Dashboard Admin </h2>
  </div>
</body>
</html>
