<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Pengaduan Sarana</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container-fluid px-4">
            <a class="navbar-brand" href="#">Panel Admin - Pengaduan Sekolah</a>
            <div class="d-flex">
                <span class="navbar-text me-3 text-white">
                    Halo, {{ Auth::guard('admin')->user()->username }}
                </span>
                <a href="{{ route('logout') }}" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container-fluid px-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white">
                <h6 class="mb-0 fw-bold">Filter Pencarian Laporan</h6>
            </div>
            <div class="card-body bg-light">
                <form action="{{ route('admin.dashboard') }}" method="GET" class="row g-3 align-items-end">
                    
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">Per Tanggal</label>
                        <input type="date" name="tanggal" class="form-control form-control-sm" value="{{ request('tanggal') }}">
                    </div>
                    
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">Per Bulan</label>
                        <input type="month" name="bulan" class="form-control form-control-sm" value="{{ request('bulan') }}">
                    </div>
                    
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Per Siswa (NIS)</label>
                        <input type="number" name="nis" class="form-control form-control-sm" placeholder="Ketik NIS Siswa..." value="{{ request('nis') }}">
                    </div>
                    
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Per Kategori</label>
                        <select name="id_kategori" class="form-select form-select-sm">
                            <option value="">Semua Kategori</option>
                            @if(isset($kategoris))
                                @foreach($kategoris as $k)
                                    <option value="{{ $k->id_kategori }}" {{ request('id_kategori') == $k->id_kategori ? 'selected' : '' }}>
                                        {{ $k->ket_kategori }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm w-100">Cari Data</button>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary btn-sm">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Daftar Seluruh Aspirasi Siswa</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-secondary text-center">
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>NIS</th>
                                <th>Kelas</th>
                                <th>Kategori</th>
                                <th>Bukti Foto</th> 
                                <th>Lokasi</th>
                                <th>Keterangan</th>
                                <th>Status</th>
                                <th>Feedback</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($aspirasis as $index => $a)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td class="text-center">{{ $a->created_at->format('d-m-Y H:i') }}</td>
                                    <td class="text-center">{{ $a->nis }}</td>
                                    <td class="text-center">{{ $a->kelas }}</td>
                                    <td>{{ $a->ket_kategori }}</td>
                                    
                                    <td class="text-center">
                                        @if($a->foto)
                                            <a href="{{ asset('storage/' . $a->foto) }}" target="_blank" title="Klik untuk perbesar">
                                                <img src="{{ asset('storage/' . $a->foto) }}" alt="Bukti" class="img-thumbnail" style="max-height: 60px; object-fit: cover;">
                                            </a>
                                        @else
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </td>

                                    <td>{{ $a->lokasi }}</td>
                                    <td>{{ $a->ket }}</td>
                                    <td class="text-center">
                                        @if($a->status == 'Menunggu')
                                            <span class="badge bg-warning text-dark px-2 py-1">{{ $a->status }}</span>
                                        @elseif($a->status == 'Proses')
                                            <span class="badge bg-info text-dark px-2 py-1">{{ $a->status }}</span>
                                        @else
                                            <span class="badge bg-success px-2 py-1">{{ $a->status }}</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($a->feedback == '0' || $a->feedback == null)
                                            <span class="text-muted small">-</span>
                                        @else
                                            <span class="fw-bold text-success">{{ $a->feedback }}</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editModal{{ $a->id_aspirasi }}">
                                            Tindak Lanjuti
                                        </button>

                                        <div class="modal fade" id="editModal{{ $a->id_aspirasi }}" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content text-start border-0 shadow">
                                                    <div class="modal-header bg-dark text-white">
                                                        <h5 class="modal-title fw-bold">Tindak Lanjuti Laporan</h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <form action="{{ route('admin.aspirasi.update', $a->id_aspirasi) }}" method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="modal-body p-4">
                                                            <div class="mb-3">
                                                                <label class="form-label fw-bold">Ubah Status</label>
                                                                <select name="status" class="form-select" required>
                                                                    <option value="Menunggu" {{ $a->status == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                                                                    <option value="Proses" {{ $a->status == 'Proses' ? 'selected' : '' }}>Proses</option>
                                                                    <option value="Selesai" {{ $a->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                                                </select>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label fw-bold">Feedback (Maks 5 Karakter)</label>
                                                                <input type="text" name="feedback" class="form-control" value="{{ $a->feedback != '0' ? $a->feedback : '' }}" maxlength="5" placeholder="Cth: OK, Baik" required>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer bg-light">
                                                            <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-success px-4">Simpan Perubahan</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="text-center text-muted py-5">Belum ada data aspirasi masuk yang sesuai.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>