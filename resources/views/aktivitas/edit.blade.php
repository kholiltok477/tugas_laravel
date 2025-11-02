<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Aktivitas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
  @include('layout.header')

  <div class="container mt-5 mb-5">
    <h2 class="text-center text-primary fw-bold mb-4">Edit Aktivitas</h2>

    <div class="card shadow-sm">
      <div class="card-body">
        <form action="{{ route('aktivitas.update', $aktivitas->id) }}" method="POST">
          @csrf
          @method('PUT')

          <div class="mb-3">
            <label for="nama_aktivitas" class="form-label">Nama Aktivitas</label>
            <input type="text" name="nama_aktivitas" class="form-control"
                   value="{{ $aktivitas->nama_aktivitas }}" required>
          </div>

          <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3">{{ $aktivitas->deskripsi }}</textarea>
          </div>

          <div class="mb-3">
            <label for="tanggal" class="form-label">Tanggal</label>
            <input type="date" name="tanggal" class="form-control"
                   value="{{ $aktivitas->tanggal }}" required>
          </div>

          {{-- ✅ Checkbox dengan input tersembunyi agar status tersimpan benar --}}
          <div class="mb-3 form-check">
            <input type="hidden" name="status" value="Belum Selesai">
            <input type="checkbox" name="status" value="Selesai"
                   class="form-check-input" id="status"
                   {{ $aktivitas->status === 'Selesai' ? 'checked' : '' }}>
            <label class="form-check-label" for="status">Tandai sebagai selesai ✅</label>
          </div>

          <div class="d-flex justify-content-between">
            <a href="{{ route('aktivitas.index') }}" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-success">Perbarui</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  @include('layout.footer')
</body>
</html>
