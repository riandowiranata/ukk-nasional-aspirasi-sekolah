<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Siswa - Pengaduan Sarana</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center mt-5 pt-3">
            <div class="col-md-5">
                <div class="card shadow-sm">
                    <div class="card-header text-center bg-primary text-white">
                        <h4 class="mb-0">Pendaftaran Siswa Baru</h4>
                    </div>
                    <div class="card-body p-4">
                        
                        <form action="{{ route('register.process') }}" method="POST">
                            @csrf
                            
                            <div class="mb-3">
                                <label for="nis" class="form-label fw-bold">Nomor Induk Siswa (NIS)</label>
                                <input type="number" class="form-control @error('nis') is-invalid @enderror" name="nis" value="{{ old('nis') }}" autofocus placeholder="Masukkan NIS">
                                @error('nis') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label for="kelas" class="form-label fw-bold">Kelas</label>
                                <input type="text" class="form-control @error('kelas') is-invalid @enderror" name="kelas" value="{{ old('kelas') }}" placeholder="Cth: XII RPL 1">
                                @error('kelas') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            
                            <div class="mb-3">
                                <label for="password" class="form-label fw-bold">Password</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="Buat Password">
                                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label fw-bold">Ulangi Password</label>
                                <input type="password" class="form-control" name="password_confirmation" placeholder="Ketik ulang password">
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100 py-2 mb-3">Daftar Sekarang</button>
                            
                            <div class="text-center">
                                <span class="text-muted">Sudah punya akun?</span> 
                                <a href="{{ route('login') }}" class="text-decoration-none text-primary fw-bold">Login di sini</a>
                            </div>
                        </form>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>