@extends('layouts.app')

@section('title', 'Renungan Harian - Jemaat GPM Souhuru')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h1 class="display-4 fw-bold mb-4">
                    <i class="fas fa-book-open me-2"></i>Renungan Harian (SHK)
                </h1>
                <p class="lead mb-4">Temukan inspirasi dan kekuatan rohani melalui renungan harian berdasarkan Firman Tuhan.</p>
                <a href="#renungan" class="btn btn-light btn-lg shadow-sm">
                    <i class="fas fa-arrow-down me-2"></i>Lihat Renungan Terbaru
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Renungan Hari Ini -->
@if($todayDevotion)
<section class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card devotion-card p-4 shadow-sm">
                    <div class="text-center mb-4">
                        <h2 class="fw-bold mb-2">
                            <i class="fas fa-star me-2"></i>Renungan Hari Ini
                        </h2>
                        <p class="text-white mb-0">{{ $todayDevotion->formatted_devotion_date }}</p>
                    </div>
                    <div class="row align-items-center">
                        <div class="col-lg-6">
                            <h4 class="fw-bold text-white mb-3">{{ $todayDevotion->title }}</h4>
                            <div class="mb-3">
                                <h6 class="text-light"><i class="fas fa-quote-left me-2"></i>Firman Tuhan:</h6>
                                <p class="fst-italic text-white">"{{ $todayDevotion->bible_verse }}"</p>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <h6 class="text-light"><i class="fas fa-heart me-2"></i>Renungan:</h6>
                                <p class="text-white">{!! Str::limit($todayDevotion->content, 200) !!}</p>
                            </div>
                            @if($todayDevotion->prayer)
                            <div class="mb-3">
                                <h6 class="text-light"><i class="fas fa-praying-hands me-2"></i>Doa:</h6>
                                <p class="fst-italic text-white">{!! Str::limit($todayDevotion->prayer, 150) !!}</p>
                            </div>
                            @endif
                            <a href="{{ route('devotions.show', $todayDevotion->id) }}" class="btn btn-outline-light btn-sm mt-2">
                                <i class="fas fa-arrow-right me-2"></i>Baca Selengkapnya
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endif

<!-- Daftar Renungan -->
<section class="py-5" id="renungan">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">
                <i class="fas fa-book me-2"></i>Semua Renungan Harian
            </h2>
            <p class="text-muted">Jelajahi arsip renungan harian untuk memperdalam iman Anda.</p>
        </div>
        <div class="row">
            @forelse($devotions as $devotion)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-img-top position-relative" style="height: 200px; overflow: hidden;">
                        <div class="bg-gradient d-flex align-items-center justify-content-center w-100 h-100" style="background: linear-gradient(45deg, #667eea, #764ba2);">
                            <i class="fas fa-book-open text-white" style="font-size: 3rem;"></i>
                        </div>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <div class="mb-2">
                            <small class="text-muted">
                                <i class="fas fa-calendar me-1"></i>{{ $devotion->formatted_devotion_date }}
                            </small>
                        </div>
                        <h5 class="card-title mb-3">{{ Str::limit($devotion->title, 50) }}</h5>
                        <p class="card-text text-muted flex-grow-1">{!! Str::limit($devotion->content, 100) !!}</p>
                        <a href="{{ route('devotions.show', $devotion->id) }}" class="btn btn-outline-primary btn-sm mt-auto">
                            <i class="fas fa-arrow-right me-2"></i>Baca Selengkapnya
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <p class="text-muted">Belum ada renungan yang dipublikasikan.</p>
            </div>
            @endforelse
        </div>
        <!-- Paginasi -->
        @if($devotions->hasPages())
        <div class="text-center mt-5">
            {{ $devotions->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
</section>
@endsection
