<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Aktivitas - Portofolio</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">
  @include('layout.header')

  <div class="container mt-5 mb-5">
    <h2 class="text-center text-info fw-bold mb-4">Daftar Aktivitas</h2>

    {{-- Tombol tambah --}}
    <div class="mb-3 text-end">
      <a href="{{ route('aktivitas.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah Aktivitas
      </a>
    </div>

    {{-- Tabel aktivitas --}}
    <div class="card shadow-sm">
      <div class="card-body">
        <table class="table table-striped align-middle text-center">
          <thead class="table-info">
            <tr>
              <th>No</th>
              <th>Nama Aktivitas</th>
              <th>Deskripsi</th>
              <th>Tanggal</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($data as $a)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td class="fw-semibold">{{ $a->nama_aktivitas }}</td>
                <td>{{ $a->deskripsi }}</td>
                <td>{{ \Carbon\Carbon::parse($a->tanggal)->format('d M Y') }}</td>
                <td>
                  @if ($a->status === 'Selesai')
                    <span class="badge bg-success">Selesai</span>
                  @else
                    <span class="badge bg-secondary">Belum Selesai</span>
                  @endif
                </td>
                <td>
                  <a href="{{ route('aktivitas.edit', $a->id) }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil-square"></i> Edit
                  </a>
                  <form action="{{ route('aktivitas.destroy', $a->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm"
                      onclick="return confirm('Yakin ingin menghapus data ini?')">
                      <i class="bi bi-trash"></i> Hapus
                    </button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="text-center text-muted">Belum ada aktivitas</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  @include('layout.footer')

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
