@extends('layouts/layoutMaster')

@section('title', 'Portal')

@section('content')
    <div class="container mt-4">
        <div class="row">
            <div class="col-12 mb-4">
                <h2 class="fw-bold">Portal Menu</h2>
                <p class="text-muted">Selamat datang di Portal. Silakan pilih menu di bawah ini.</p>
            </div>
            <!-- Contoh menu portal, referensi dari oss_module -->
            <div class="col-md-4 mb-3">
                <a href="http://localhost:1331" class="card text-decoration-none shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-speedometer2 fs-1 text-primary"></i>
                        <h5 class="card-title mt-2">Dashboard OSS</h5>
                        <p class="card-text text-muted">Lihat ringkasan dan statistik OSS.</p>
                    </div>
                </a>
            </div>
            <div class="col-md-4 mb-3">
                <a href="#" class="card text-decoration-none shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-file-earmark-text fs-1 text-success"></i>
                        <h5 class="card-title mt-2">Perizinan</h5>
                        <p class="card-text text-muted">Kelola data perizinan Anda.</p>
                    </div>
                </a>
            </div>
            <div class="col-md-4 mb-3">
                <a href="#" class="card text-decoration-none shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-gear fs-1 text-warning"></i>
                        <h5 class="card-title mt-2">Pengaturan</h5>
                        <p class="card-text text-muted">Atur preferensi dan profil Anda.</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
@endsection
