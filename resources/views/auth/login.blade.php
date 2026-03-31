<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Aplikasi Pengaduan Sarana Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center mt-5 pt-4">
            <div class="col-md-5">
                
                <div class="text-center mb-4">
                    <h2 class="fw-bold text-primary mb-1">Pengaduan Sekolah</h2>
                    <p class="text-muted">Uji Kompetensi Keahlian RPL 2026</p>
                </div>
                <div class="card shadow-sm border-0">
                    <div class="card-header text-center bg-primary text-white py-3">
                        <h5 class="mb-0 fw-bold">Masuk ke Akun Anda</h5>
                    </div>
                    <div class="card-body p-4">
                        
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        @if(session()->has('loginError'))
                            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                                {{ session('loginError') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <form action="{{ route('login.process') }}" method="POST">
                            @csrf 
                            <div class="mb-3">
                                <label for="username_or_nis" class="form-label fw-bold">Username (Admin) / NIS (Siswa)</label>
                                <input type="text" class="form-control @error('username_or_nis') is-invalid @enderror" id="username_or_nis" name="username_or_nis" value="{{ old('username_or_nis') }}" autofocus placeholder="Ketik di sini...">
                                
                                @error('username_or_nis')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            
                            <div class="mb-4">
                                <label for="password" class="form-label fw-bold">Password</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Ketik password...">
                                
                                @error('password')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">MASUK</button>
                            
                            <div class="text-center mt-4 pt-3 border-top">
                                <span class="text-muted">Siswa belum punya akun?</span> 
                                <a href="{{ route('register') }}" class="text-decoration-none text-primary fw-bold ms-1">Daftar di sini</a>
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