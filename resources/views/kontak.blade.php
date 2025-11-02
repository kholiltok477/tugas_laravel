<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kontak - Portofolio</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: url('{{ asset('images/background.jpg') }}') no-repeat center center fixed;
      background-size: cover;
      color: white;
      backdrop-filter: brightness(0.9);
    }

    .container-form {
      background-color: rgba(0, 0, 0, 0.6);
      border-radius: 20px;
      padding: 2rem;
      margin-top: 100px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    }

    h3 {
      color: #38bdf8;
      font-weight: bold;
    }

    label {
      font-weight: 500;
    }

    .btn-send {
      background-color: #3B82F6;
      border: none;
      transition: all 0.3s ease;
    }

    .btn-send:hover {
      background-color: #1E3A8A;
      transform: scale(1.05);
    }

    footer {
      margin-top: 100px;
    }
  </style>
</head>
<body>
  {{-- Header --}}
  @include('layout.header')

  <div class="container container-form">
    <h3 class="text-center mb-4">Hubungi Saya</h3>
    <form id="whatsappForm">
      <div class="mb-3">
        <label for="nama" class="form-label">Nama Lengkap</label>
        <input type="text" id="nama" class="form-control" placeholder="Masukkan nama Anda" required>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" id="email" class="form-control" placeholder="Masukkan email Anda" required>
      </div>

      <div class="mb-3">
        <label for="pesan" class="form-label">Pesan</label>
        <textarea id="pesan" class="form-control" rows="3" placeholder="Tulis pesan Anda" required></textarea>
      </div>

      <div class="text-center mt-4">
        <button type="submit" class="btn btn-send text-white px-4 py-2">Kirim ke WhatsApp</button>
      </div>
    </form>
  </div>

  {{-- Footer --}}
  @include('layout.footer')

  <script>
    document.getElementById('whatsappForm').addEventListener('submit', function(e) {
      e.preventDefault();

      const nama = document.getElementById('nama').value.trim();
      const email = document.getElementById('email').value.trim();
      const pesan = document.getElementById('pesan').value.trim();

      if (!nama || !email || !pesan) {
        alert('Harap isi semua data dengan benar!');
        return;
      }

      const nomorWA = "6281327609847";
      const text = encodeURIComponent(`Halo, saya *${nama}*\nEmail: ${email}\n\nPesan:\n${pesan}`);

      const url = `https://wa.me/${nomorWA}?text=${text}`;
      window.open(url, '_blank');
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
