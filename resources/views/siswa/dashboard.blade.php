<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa - Pengaduan Sarana</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Aplikasi Pengaduan Sekolah</a>
            <div class="d-flex">
                <span class="navbar-text me-3 text-white">
                    Halo, NIS: <strong>{{ Auth::guard('siswa')->user()->nis }}</strong>
                </span>
                <a href="{{ route('logout') }}" class="btn btn-danger btn-sm px-3">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                Gagal mengirim aspirasi. Pastikan form diisi dengan benar dan foto maksimal 2MB (JPG/PNG)!
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                        <h5 class="mb-0 fw-bold">Histori Aspirasi Saya</h5>
                        
                        <button type="button" class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahAspirasi">
                            + Buat Aspirasi Baru
                        </button>
                    </div>
                    
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle">
                                <thead class="table-light text-center">
                                    <tr>
                                        <th width="5%">No</th>
                                        <th width="15%">Tanggal</th>
                                        <th width="15%">Bukti Foto</th> <th width="15%">Lokasi</th>
                                        <th width="25%">Keterangan</th>
                                        <th width="10%">Status</th>
                                        <th width="15%">Feedback Admin</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($riwayat as $index => $r)
                                        <tr>
                                            <td class="text-center">{{ $index + 1 }}</td>
                                            <td class="text-center">{{ $r->created_at->format('d-m-Y H:i') }}</td>
                                            
                                            <td class="text-center">
                                                @if($r->foto)
                                                    <a href="{{ asset('storage/' . $r->foto) }}" target="_blank">
                                                        <img src="{{ asset('storage/' . $r->foto) }}" alt="Bukti" class="img-thumbnail" style="max-height: 70px; object-fit: cover;">
                                                    </a>
                                                @else
                                                    <span class="text-muted small">Tidak ada foto</span>
                                                @endif
                                            </td>

                                            <td>{{ $r->lokasi }}</td>
                                            <td>{{ $r->ket }}</td>
                                            <td class="text-center">
                                                @if($r->status == 'Menunggu')
                                                    <span class="badge bg-warning text-dark px-3 py-2">{{ $r->status }}</span>
                                                @elseif($r->status == 'Proses')
                                                    <span class="badge bg-info text-dark px-3 py-2">{{ $r->status }}</span>
                                                @else
                                                    <span class="badge bg-success px-3 py-2">{{ $r->status }}</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if($r->feedback == '0' || $r->feedback == null)
                                                    <em class="text-muted small">Belum ada tanggapan</em>
                                                @else
                                                    <span class="fw-bold text-success">{{ $r->feedback }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-5">Belum ada riwayat aspirasi yang Anda buat.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalTambahAspirasi" tabindex="-1" aria-labelledby="modalTambahAspirasiLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold" id="modalTambahAspirasiLabel">Form Aspirasi Siswa</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <form action="{{ route('siswa.aspirasi.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label for="id_kategori" class="form-label fw-bold">Kategori Laporan</label>
                            <select class="form-select" name="id_kategori" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($kategoris as $k)
                                    <option value="{{ $k->id_kategori }}">{{ $k->ket_kategori }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="lokasi" class="form-label fw-bold">Lokasi</label>
                            <input type="text" class="form-control" name="lokasi" placeholder="Cth: Lab Komputer 1, Toilet Lt 2" required>
                        </div>

                        <div class="mb-3">
                            <label for="ket" class="form-label fw-bold">Keterangan / Detail Laporan</label>
                            <textarea class="form-control" name="ket" rows="3" placeholder="Jelaskan kerusakan/keluhan secara singkat dan jelas..." required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Unggah Foto Bukti <span class="text-muted fw-normal">(Opsional)</span></label>
                            <input type="file" class="form-control" name="foto" accept="image/jpeg,image/png,image/jpg">
                            <small class="text-muted d-block mt-1">Format: JPG/PNG. Maksimal 2MB.</small>
                        </div>
                    </div>
                    
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary px-4">Kirim Aspirasi</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>