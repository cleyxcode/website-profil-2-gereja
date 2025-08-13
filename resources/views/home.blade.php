@extends('layouts.app')

@section('title', 'Beranda - Gereja Lahai Roi & Irene')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h1 class="display-4 fw-bold mb-4">Website Jemaat GPM SOUHURU</h1>
                <p class="lead mb-4">Bersama membangun persekutuan yang beriman, berharap, dan berkarya dalam kasih Kristus</p>
                <a href="#berita" class="btn btn-light btn-lg me-3">
                    <i class="fas fa-newspaper me-2"></i>Lihat Berita Terbaru
                </a>
                <a href="{{ url('/kontak') }}" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-map-marker-alt me-2"></i>Kunjungi Kami
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Renungan Hari Ini -->
@if($todayDevotion)
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card devotion-card p-4">
                    <div class="text-center mb-4">
                        <h2 class="fw-bold mb-2">
                            <i class="fas fa-book-open me-2"></i>Renungan Hari Ini
                        </h2>
                        <p class="mb-0">{{ \Carbon\Carbon::parse($todayDevotion->devotion_date)->format('d F Y') }}</p>
                    </div>

                    <div class="row">
                        <div class="col-lg-6">
                            <h4 class="fw-bold mb-3">{{ $todayDevotion->title }}</h4>
                            <div class="mb-3">
                                <h6><i class="fas fa-quote-left me-2"></i>Firman Tuhan:</h6>
                                <p class="fst-italic">"{{ $todayDevotion->bible_verse }}"</p>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <h6><i class="fas fa-heart me-2"></i>Renungan:</h6>
                                <p>{{ Str::limit($todayDevotion->content, 200) }}</p>
                            </div>
                            @if($todayDevotion->prayer)
                            <div class="mb-3">
                                <h6><i class="fas fa-praying-hands me-2"></i>Doa:</h6>
                                <p class="fst-italic">{{ Str::limit($todayDevotion->prayer, 150) }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endif

<!-- Berita & Kegiatan Terbaru -->
<section class="py-5 bg-light" id="berita">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">
                <i class="fas fa-newspaper me-2"></i>Berita & Kegiatan Terbaru
            </h2>
            <p class="text-muted">Ikuti perkembangan dan kegiatan terbaru dari jemaat kami</p>
        </div>

        <div class="row">
            @forelse($latestArticles as $article)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100">
                    @if($article->image)
                    <img src="{{ asset('storage/' . $article->image) }}" class="card-img-top" alt="{{ $article->title }}" style="height: 200px; object-fit: cover;">
                    @else
                    <div class="card-img-top bg-gradient d-flex align-items-center justify-content-center" style="height: 200px; background: linear-gradient(45deg, #667eea, #764ba2);">
                        <i class="fas fa-newspaper text-white" style="font-size: 3rem;"></i>
                    </div>
                    @endif

                    <div class="card-body d-flex flex-column">
                        <div class="mb-2">
                            <span class="badge bg-primary">{{ ucfirst(str_replace('_', ' ', $article->category)) }}</span>
                            <small class="text-muted ms-2">
                                <i class="fas fa-calendar me-1"></i>
                                {{ \Carbon\Carbon::parse($article->published_at)->format('d M Y') }}
                            </small>
                        </div>

                        <h5 class="card-title">{{ $article->title }}</h5>
                        <p class="card-text flex-grow-1">{{ Str::limit(strip_tags($article->content), 120) }}</p>

                        <a href="{{ url('/berita/' . $article->id) }}" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-right me-1"></i>Baca Selengkapnya
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <p class="text-muted">Belum ada berita yang dipublikasikan.</p>
            </div>
            @endforelse
        </div>

        @if($latestArticles->count() > 0)
        <div class="text-center mt-4">
            <a href="{{ url('/berita') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-list me-2"></i>Lihat Semua Berita
            </a>
        </div>
        @endif
    </div>
</section>

<!-- Galeri Kegiatan -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">
                <i class="fas fa-images me-2"></i>Galeri Kegiatan
            </h2>
            <p class="text-muted">Dokumentasi kegiatan dan momen berharga jemaat</p>
        </div>

        <div class="row">
            @forelse($latestGalleries as $gallery)
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card">
                    @if($gallery->first_image)
                    <img src="{{ asset('storage/' . $gallery->first_image) }}" class="card-img-top" alt="{{ $gallery->title }}" style="height: 200px; object-fit: cover;">
                    @else
                    <div class="card-img-top bg-gradient d-flex align-items-center justify-content-center" style="height: 200px; background: linear-gradient(45deg, #f093fb, #f5576c);">
                        <i class="fas fa-images text-white" style="font-size: 3rem;"></i>
                    </div>
                    @endif

                    <div class="card-body">
                        <div class="mb-2">
                            <span class="badge bg-success">{{ ucfirst(str_replace('_', ' ', $gallery->category)) }}</span>
                            @if($gallery->event_date)
                            <small class="text-muted ms-2">
                                <i class="fas fa-calendar me-1"></i>
                                {{ \Carbon\Carbon::parse($gallery->event_date)->format('d M Y') }}
                            </small>
                            @endif
                        </div>

                        <h6 class="card-title">{{ $gallery->title }}</h6>
                        @if($gallery->description)
                        <p class="card-text small text-muted">{{ Str::limit($gallery->description, 80) }}</p>
                        @endif

                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ url('/galeri/' . $gallery->id) }}" class="btn btn-outline-success btn-sm">
                                <i class="fas fa-eye me-1"></i>Lihat Detail
                            </a>
                            @if($gallery->image_count > 1)
                            <small class="text-muted">
                                <i class="fas fa-images me-1"></i>{{ $gallery->image_count }} foto
                            </small>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <p class="text-muted">Belum ada galeri yang dipublikasikan.</p>
            </div>
            @endforelse
        </div>

        @if($latestGalleries->count() > 0)
        <div class="text-center mt-4">
            <a href="{{ url('/galeri') }}" class="btn btn-success btn-lg">
                <i class="fas fa-images me-2"></i>Lihat Semua Galeri
            </a>
        </div>
        @endif
    </div>
</section>

<!-- Warta & Unduhan Terbaru -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">
                <i class="fas fa-download me-2"></i>Warta Jemaat & Tata Ibadah
            </h2>
            <p class="text-muted">Download warta jemaat dan tata ibadah terbaru</p>
        </div>

        <div class="row justify-content-center">
            @forelse($latestBulletins as $bulletin)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="mb-3">
                            @if($bulletin->type == 'warta')
                            <i class="fas fa-newspaper text-primary" style="font-size: 3rem;"></i>
                            @else
                            <i class="fas fa-book text-success" style="font-size: 3rem;"></i>
                            @endif
                        </div>

                        <h5 class="card-title">{{ $bulletin->title }}</h5>

                        <div class="mb-3">
                            <span class="badge bg-{{ $bulletin->type == 'warta' ? 'primary' : 'success' }}">
                                {{ ucfirst(str_replace('_', ' ', $bulletin->type)) }}
                            </span>
                            <span class="badge bg-secondary ms-2">
                                {{ ucfirst(str_replace('_', ' ', $bulletin->church)) }}
                            </span>
                        </div>

                        <p class="text-muted small">
                            <i class="fas fa-calendar me-1"></i>
                            {{ \Carbon\Carbon::parse($bulletin->bulletin_date)->format('d F Y') }}
                        </p>

                        @if($bulletin->description)
                        <p class="card-text small">{{ Str::limit($bulletin->description, 100) }}</p>
                        @endif

                        <p class="text-muted small mb-3">
                            <i class="fas fa-file-pdf me-1"></i>
                            {{ round($bulletin->file_size / 1024, 2) }} KB
                        </p>

                        <a href="{{ asset('storage/' . $bulletin->file_path) }}" target="_blank" class="btn btn-primary">
                            <i class="fas fa-download me-1"></i>Download
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <p class="text-muted">Belum ada warta yang dipublikasikan.</p>
            </div>
            @endforelse
        </div>

        @if($latestBulletins->count() > 0)
        <div class="text-center mt-4">
            <a href="{{ url('/unduhan') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-folder-open me-2"></i>Lihat Semua Unduhan
            </a>
        </div>
        @endif
    </div>
</section>

<!-- Call to Action -->
<section class="py-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="container">
        <div class="row justify-content-center text-center text-white">
            <div class="col-lg-8">
                <h2 class="fw-bold mb-4">Mari Bergabung dengan Persekutuan Kami</h2>
                <p class="lead mb-4">Temukan sukacita dalam persekutuan, pertumbuhan dalam firman, dan pelayanan dalam kasih</p>
                <div class="row justify-content-center">
                    <div class="col-md-4 mb-3">
                        <div class="text-center">
                            <i class="fas fa-clock mb-2" style="font-size: 2rem;"></i>
                            <h5>Ibadah Minggu</h5>
                            <p>09:00 & 11:00 WIB</p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="text-center">
                            <i class="fas fa-users mb-2" style="font-size: 2rem;"></i>
                            <h5>Persekutuan</h5>
                            <p>Setiap Rabu 19:00 WIB</p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="text-center">
                            <i class="fas fa-child mb-2" style="font-size: 2rem;"></i>
                            <h5>Sekolah Minggu</h5>
                            <p>Minggu 08:00 WIB</p>
                        </div>
                    </div>
                </div>
                <a href="{{ url('/kontak') }}" class="btn btn-light btn-lg mt-3">
                    <i class="fas fa-map-marker-alt me-2"></i>Lihat Lokasi & Kontak
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
