@extends('layouts.app')

@section('content')
<div class="container my-4">

    @php
    $typeLabels = [
        'fellowship' => 'Kultu',
        'worship' => 'Misa',
    ];
    @endphp

    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Beranda</a></li>
            <li class="breadcrumb-item">
                <a href="{{ route('schedules.index', ['type' => $type]) }}">
                    Horariu {{ $typeLabels[$type] ?? ucfirst($type) }}
                </a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Detailu</li>
        </ol>
    </nav>

    @php
        $categoryName = $event->type->name ?? ucfirst($type);
        $headerIcon = $type === 'worship' ? 'fas fa-church' : 'fas fa-hands-praying';
    @endphp

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg rounded-lg border-0">
                {{-- Header Card --}}
                <div class="card-header bg-gradient-primary text-primary py-3 text-center">
                    <small class="d-block" style="font-size: 1.1rem; font-weight: 600; color: black;">
                        Horariu {{ $categoryName }} <i class="{{ $headerIcon }} me-2"></i>
                    </small>
                </div>

                <div class="card-body p-4">
                    {{-- Tanggal & Tema --}}
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="info-box bg-light p-3 rounded mb-3">
                                <h5 class="text-primary">
                                    <i class="fas fa-calendar-alt me-2"></i>Data
                                </h5>
                                <p class="mb-0">{{ \Carbon\Carbon::parse($event->date)->translatedFormat('d F Y') }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-box bg-light p-3 rounded mb-3">
                                <h5 class="text-primary">
                                    <i class="fas fa-clock me-2"></i>Oras
                                </h5>
                                <p class="mb-0">
                                    {{ $event->start_time ? \Carbon\Carbon::parse($event->start_time)->format('H:i') : '-' }}
                                    -
                                    {{ $event->end_time ? \Carbon\Carbon::parse($event->end_time)->format('H:i') : '-' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Tema --}}
                    <div class="info-box bg-light p-3 rounded mb-3">
                        <h5 class="text-primary">
                            <i class="fas fa-cross me-2"></i>Tema
                        </h5>
                        <p class="mb-0">{{ $event->theme }}</p>
                    </div>

                    {{-- Ayat --}}
                    <div class="info-box bg-light p-3 rounded mb-4">
                        <h5 class="text-primary">
                            <i class="fas fa-bible me-2"></i>Versu Biblia
                        </h5>
                        <p class="mb-0">{{ $event->bible_verse }}</p>
                    </div>

                    @if($type === 'worship')
                        {{-- Detail untuk Ibadah Minggu --}}
                        <div class="row">
                            <div class="col-md-6">
                                <div class="info-box bg-light p-3 rounded mb-3">
                                    <h5 class="text-primary"><i class="fas fa-user-tie me-2"></i>Pregador</h5>
                                    <p class="mb-0">{{ $event->preacher?->username ?? '-' }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-box bg-light p-3 rounded mb-3">
                                    <h5 class="text-primary"><i class="fas fa-praying-hands me-2"></i>Liturgia</h5>
                                    <p class="mb-0">{{ $event->liturgist?->username ?? '-' }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="info-box bg-light p-3 rounded mb-3">
                                    <h5 class="text-primary"><i class="fas fa-microphone-alt me-2"></i>Kantador</h5>
                                    <p class="mb-0">{{ $event->singer?->username ?? '-' }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-box bg-light p-3 rounded mb-3">
                                    <h5 class="text-primary"><i class="fas fa-music me-2"></i>Tokador</h5>
                                    <p class="mb-0">{{ $event->musician?->username ?? '-' }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="info-box bg-light p-3 rounded mb-3">
                                    <h5 class="text-primary"><i class="fas fa-hands-helping me-2"></i>Simu Tamu</h5>
                                    <p class="mb-0">{{ $event->greeter?->username ?? '-' }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-box bg-light p-3 rounded mb-3">
                                    <h5 class="text-primary"><i class="fas fa-pray me-2"></i>Orasaun Ofertor</h5>
                                    <p class="mb-0">{{ $event->offering_prayer?->username ?? '-' }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="info-box bg-light p-3 rounded mb-3">
                            <h5 class="text-primary"><i class="fas fa-gift me-2"></i>Ofertor</h5>
                            <p class="mb-0">{{ $event->collector?->username ?? '-' }}</p>
                        </div>

                        <div class="info-box bg-light p-3 rounded">
                            <h5 class="text-primary"><i class="fas fa-desktop me-2"></i>Operador LCD</h5>
                            <p class="mb-0">{{ $event->lcd_operator?->username ?? '-' }}</p>
                        </div>

                    @elseif($type === 'fellowship')
                        {{-- Detail untuk Persekutuan --}}
                        <div class="row">
                            <div class="col-md-6">
                                <div class="info-box bg-light p-3 rounded mb-3">
                                    <h5 class="text-primary"><i class="fas fa-user-tie me-2"></i>Pregador</h5>
                                    <p class="mb-0">{{ $event->preacher?->username ?? '-' }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-box bg-light p-3 rounded mb-3">
                                    <h5 class="text-primary"><i class="fas fa-microphone me-2"></i>MC</h5>
                                    <p class="mb-0">{{ $event->mc?->username ?? '-' }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="info-box bg-light p-3 rounded">
                            <h5 class="text-primary"><i class="fas fa-music me-2"></i>Tokador</h5>
                            <p class="mb-0">{{ $event->musician?->username ?? '-' }}</p>
                        </div>
                    @endif

                    <div class="mt-4 text-center">
                        <a href="{{ url()->previous() }}" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left me-2"></i> Fila
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
