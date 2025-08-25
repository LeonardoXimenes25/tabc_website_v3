@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-center">
        <div style="max-width: 800px; width: 100%;">
            <!-- Profile Card -->
            <div class="card border-0 shadow-lg overflow-hidden mb-4">
                <div class="row g-0">
                    <div class="col-md-3 bg-gradient-primary d-flex align-items-center justify-content-center p-4">
                        @if($user->profile && $user->profile->photo)
                            <img src="{{ asset('storage/' . $user->profile->photo) }}" alt="Foto Profil" 
                                 class="rounded-circle shadow img-thumbnail border-white" width="160" height="160" 
                                 style="object-fit: cover; border-width: 3px;">
                        @else
                            <div class="bg-white text-primary rounded-circle d-flex align-items-center justify-content-center shadow" 
                                 style="width:160px; height:160px; font-size:3.5rem; font-weight:bold;">
                                {{ strtoupper(substr($user->username,0,1)) }}
                            </div>
                        @endif
                    </div>
                    
                    <div class="col-md-9">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h2 class="card-title mb-1">Halo, {{ $user->username }}!</h2>
                                    <p class="text-muted mb-3">Selamat datang di dashboard Anda</p>
                                </div>
                                <a href="{{ route('profile.edit') }}" class="btn btn-primary btn-sm rounded-pill px-3">
                                    <i class="bi bi-pencil-fill me-1"></i> Edit Profile
                                </a>
                            </div>
                            
                            <div class="row mt-3">
                                <div class="col-md-6 mb-3">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light rounded p-2 me-3">
                                            <i class="bi bi-person-fill text-primary"></i>
                                        </div>
                                        <div>
                                            <p class="mb-0 text-muted small">Nama Lengkap</p>
                                            <p class="mb-0 fw-bold">{{ $user->profile->full_name ?? '-' }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light rounded p-2 me-3">
                                            <i class="bi bi-telephone-fill text-primary"></i>
                                        </div>
                                        <div>
                                            <p class="mb-0 text-muted small">Telepon</p>
                                            <p class="mb-0 fw-bold">{{ $user->profile->phone ?? '-' }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-12 mb-3">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light rounded p-2 me-3">
                                            <i class="bi bi-geo-alt-fill text-primary"></i>
                                        </div>
                                        <div>
                                            <p class="mb-0 text-muted small">Alamat</p>
                                            <p class="mb-0 fw-bold">{{ $user->profile->address ?? '-' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            @if(!$user->profile || !$user->profile->full_name || !$user->profile->phone)
                                <div class="alert alert-warning d-flex align-items-center mt-3" role="alert">
                                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                    <div>
                                        Profil Anda belum lengkap. Silakan lengkapi data untuk pengalaman terbaik.
                                        <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-warning ms-3">Lengkapi Profil</a>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detail Profil Lengkap -->
            <div class="card mt-4 border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-3"><i class="bi bi-person-circle me-2"></i>Detail Profil Anda</h5>
                    <dl class="row">
                        <dt class="col-sm-4">Nama Lengkap</dt>
                        <dd class="col-sm-8">{{ $user->profile->full_name ?? '-' }}</dd>

                        <dt class="col-sm-4">Telepon</dt>
                        <dd class="col-sm-8">{{ $user->profile->phone ?? '-' }}</dd>

                        <dt class="col-sm-4">Alamat</dt>
                        <dd class="col-sm-8">{{ $user->profile->address ?? '-' }}</dd>

                        <dt class="col-sm-4">Tanggal Lahir</dt>
                        <dd class="col-sm-8">{{ $user->profile->birth_date ?? '-' }}</dd>
                    </dl>
                    <a href="{{ route('profile.edit') }}" class="btn btn-primary btn-sm">Edit Profil Lengkap</a>
                </div>
            </div>

            <!-- Quick Links Section -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-body">
                    <h5 class="card-title mb-4 d-flex align-items-center">
                        <i class="bi bi-lightning-charge-fill text-warning me-2"></i>
                        Akses Cepat
                    </h5>
                    
                    <div class="row g-3">
                        <div class="col-md-4">
                            <a href="{{ route('schedules.index') }}" class="card h-100 border-0 shadow-sm text-decoration-none hover-effect">
                                <div class="card-body text-center py-4">
                                    <div class="bg-primary bg-opacity-10 rounded-circle p-3 mb-3 mx-auto" style="width:60px; height:60px;">
                                        <i class="bi bi-calendar-check-fill text-primary fs-4"></i>
                                    </div>
                                    <h6 class="mb-1">Jadwal Misa</h6>
                                    <p class="text-muted small mb-0">Lihat jadwal misa terbaru</p>
                                </div>
                            </a>
                        </div>
                        
                        <div class="col-md-4">
                            <a href="{{ route('articles.index') }}" class="card h-100 border-0 shadow-sm text-decoration-none hover-effect">
                                <div class="card-body text-center py-4">
                                    <div class="bg-success bg-opacity-10 rounded-circle p-3 mb-3 mx-auto" style="width:60px; height:60px;">
                                        <i class="bi bi-book-fill text-success fs-4"></i>
                                    </div>
                                    <h6 class="mb-1">Artikel Rohani</h6>
                                    <p class="text-muted small mb-0">Baca artikel inspiratif</p>
                                </div>
                            </a>
                        </div>
                        
                        <div class="col-md-4">
                            <a href="{{ route('lyrics.index') }}" class="card h-100 border-0 shadow-sm text-decoration-none hover-effect">
                                <div class="card-body text-center py-4">
                                    <div class="bg-info bg-opacity-10 rounded-circle p-3 mb-3 mx-auto" style="width:60px; height:60px;">
                                        <i class="bi bi-music-note-beamed text-info fs-4"></i>
                                    </div>
                                    <h6 class="mb-1">Lirik Lagu</h6>
                                    <p class="text-muted small mb-0">Kumpulan lirik lagu rohani</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-gradient-primary {
        background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
    }
    
    .hover-effect {
        transition: all 0.3s ease;
    }
    
    .hover-effect:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
    
    .border-white {
        border-color: white !important;
    }
    
    .card-title {
        position: relative;
    }
    
    .card-title:after {
        content: '';
        position: absolute;
        left: 0;
        bottom: -8px;
        width: 50px;
        height: 3px;
        background: linear-gradient(90deg, #4e73df 0%, #224abe 100%);
        border-radius: 3px;
    }

    dl.row dt {
        font-weight: 600;
        color: #6c757d;
    }
    dl.row dd {
        margin-bottom: 0.75rem;
    }
</style>

@if(session('success'))
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: @json(session('success')),
        confirmButtonText: 'OK'
    });
</script>
@endif

@endsection
