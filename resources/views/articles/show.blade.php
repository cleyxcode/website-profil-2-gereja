@extends('layouts.app')

@section('title', $article->title . ' - Gereja Lahai Roi & Irene')

@section('content')
<!-- Breadcrumb -->
<section class="py-3 bg-light">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ url('/') }}" class="text-decoration-none">
                        <i class="fas fa-home me-1"></i>Beranda
                    </a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ url('/berita') }}" class="text-decoration-none">Berita & Kegiatan</a>
                </li>
                <li class="breadcrumb-item active">{{ Str::limit($article->title, 30) }}</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Article Content -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <article class="card border-0">
                    <!-- Article Header -->
                    <div class="card-body px-0">
                        <!-- Category & Date -->
                        <div class="mb-4">
                            <span class="badge bg-primary fs-6 me-3">
                                {{ ucfirst(str_replace('_', ' ', $article->category)) }}
                            </span>
                            <small class="text-muted">
                                <i class="fas fa-calendar me-1"></i>
                                {{ \Carbon\Carbon::parse($article->published_at)->translatedFormat('l, d F Y') }}
                                <span class="ms-3">
                                    <i class="fas fa-clock me-1"></i>
                                    {{ \Carbon\Carbon::parse($article->published_at)->format('H:i') }} WIB
                                </span>
                            </small>
                        </div>

                        <!-- Article Title -->
                        <h1 class="display-5 fw-bold mb-4 text-dark">{{ $article->title }}</h1>

                        <!-- Article Image -->
                        @if($article->image)
                        <div class="mb-4">
                            <img src="{{ asset('storage/' . $article->image) }}"
                                 class="img-fluid rounded shadow-sm"
                                 alt="{{ $article->title }}"
                                 style="width: 100%; max-height: 400px; object-fit: cover;">
                        </div>
                        @endif

                        <!-- Article Content -->
                        <div class="article-content">
                            {!! $article->content !!}
                        </div>

                        <!-- Share Buttons -->
                        <div class="border-top pt-4 mt-5">
                            <h6 class="fw-bold mb-3">
                                <i class="fas fa-share-alt me-2"></i>Bagikan Artikel Ini:
                            </h6>
                            <div class="d-flex gap-2 flex-wrap">
                                <a href="https://wa.me/?text={{ urlencode($article->title . ' - ' . url('/berita/' . $article->id)) }}"
                                   target="_blank" class="btn btn-success btn-sm">
                                    <i class="fab fa-whatsapp me-1"></i>WhatsApp
                                </a>
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url('/berita/' . $article->id)) }}"
                                   target="_blank" class="btn btn-primary btn-sm">
                                    <i class="fab fa-facebook me-1"></i>Facebook
                                </a>
                                <a href="https://twitter.com/intent/tweet?text={{ urlencode($article->title) }}&url={{ urlencode(url('/berita/' . $article->id)) }}"
                                   target="_blank" class="btn btn-info btn-sm">
                                    <i class="fab fa-twitter me-1"></i>Twitter
                                </a>
                                <button class="btn btn-secondary btn-sm" onclick="copyToClipboard()">
                                    <i class="fas fa-copy me-1"></i>Salin Link
                                </button>
                            </div>
                        </div>
                    </div>
                </article>

                <!-- Related Articles -->
                @if($relatedArticles->count() > 0)
                <section class="mt-5">
                    <h4 class="fw-bold mb-4">
                        <i class="fas fa-newspaper me-2"></i>Berita Terkait
                    </h4>
                    <div class="row">
                        @foreach($relatedArticles as $related)
                        <div class="col-md-6 mb-4">
                            <div class="card h-100">
                                @if($related->image)
                                <img src="{{ asset('storage/' . $related->image) }}"
                                     class="card-img-top"
                                     alt="{{ $related->title }}"
                                     style="height: 180px; object-fit: cover;">
                                @else
                                <div class="card-img-top bg-gradient d-flex align-items-center justify-content-center"
                                     style="height: 180px; background: linear-gradient(45deg, #667eea, #764ba2);">
                                    <i class="fas fa-newspaper text-white" style="font-size: 2.5rem; opacity: 0.8;"></i>
                                </div>
                                @endif

                                <div class="card-body">
                                    <small class="text-muted">
                                        <i class="fas fa-calendar me-1"></i>
                                        {{ \Carbon\Carbon::parse($related->published_at)->format('d M Y') }}
                                    </small>
                                    <h6 class="card-title mt-2">
                                        <a href="{{ url('/berita/' . $related->id) }}"
                                           class="text-decoration-none text-dark">
                                            {{ Str::limit($related->title, 60) }}
                                        </a>
                                    </h6>
                                    <p class="card-text small text-muted">
                                        {{ Str::limit(strip_tags($related->content), 100) }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </section>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Back to Articles -->
                <div class="card mb-4">
                    <div class="card-body text-center">
                        <a href="{{ url('/berita') }}" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Berita
                        </a>
                    </div>
                </div>

                <!-- Recent Articles -->
                @if($recentArticles->count() > 0)
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0">
                            <i class="fas fa-clock me-2"></i>Berita Terbaru
                        </h6>
                    </div>
                    <div class="card-body p-0">
                        @foreach($recentArticles as $recent)
                        <div class="d-flex p-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                            @if($recent->image)
                            <img src="{{ asset('storage/' . $recent->image) }}"
                                 class="rounded me-3"
                                 alt="{{ $recent->title }}"
                                 style="width: 60px; height: 60px; object-fit: cover;">
                            @else
                            <div class="bg-gradient rounded me-3 d-flex align-items-center justify-content-center"
                                 style="width: 60px; height: 60px; background: linear-gradient(45deg, #667eea, #764ba2);">
                                <i class="fas fa-newspaper text-white"></i>
                            </div>
                            @endif

                            <div class="flex-grow-1">
                                <h6 class="mb-1">
                                    <a href="{{ url('/berita/' . $recent->id) }}"
                                       class="text-decoration-none text-dark">
                                        {{ Str::limit($recent->title, 50) }}
                                    </a>
                                </h6>
                                <small class="text-muted">
                                    <i class="fas fa-calendar me-1"></i>
                                    {{ \Carbon\Carbon::parse($recent->published_at)->format('d M Y') }}
                                </small>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Categories -->
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h6 class="mb-0">
                            <i class="fas fa-tags me-2"></i>Kategori
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ url('/berita?category=lahai_roi') }}"
                               class="badge bg-outline-primary text-decoration-none">Lahai Roi</a>
                            <a href="{{ url('/berita?category=irene') }}"
                               class="badge bg-outline-success text-decoration-none">Irene</a>
                            <a href="{{ url('/berita?category=gabungan') }}"
                               class="badge bg-outline-info text-decoration-none">Gabungan</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function copyToClipboard() {
    const url = window.location.href;
    navigator.clipboard.writeText(url).then(function() {
        alert('Link berhasil disalin ke clipboard!');
    }).catch(function(err) {
        console.error('Error copying to clipboard: ', err);
        // Fallback for older browsers
        const textArea = document.createElement('textarea');
        textArea.value = url;
        document.body.appendChild(textArea);
        textArea.select();
        document.execCommand('copy');
        document.body.removeChild(textArea);
        alert('Link berhasil disalin ke clipboard!');
    });
}
</script>

<style>
.article-content {
    font-size: 1.1rem;
    line-height: 1.8;
    color: #333;
}

.article-content p {
    margin-bottom: 1.5rem;
}

.article-content h1,
.article-content h2,
.article-content h3,
.article-content h4,
.article-content h5,
.article-content h6 {
    margin-top: 2rem;
    margin-bottom: 1rem;
    font-weight: 600;
    color: #212529;
}

.article-content ul,
.article-content ol {
    margin-bottom: 1.5rem;
    padding-left: 2rem;
}

.article-content li {
    margin-bottom: 0.5rem;
}

.article-content blockquote {
    border-left: 4px solid #007bff;
    padding-left: 1rem;
    margin: 1.5rem 0;
    font-style: italic;
    color: #6c757d;
}

.article-content a {
    color: #007bff;
    text-decoration: none;
}

.article-content a:hover {
    text-decoration: underline;
}

.badge.bg-outline-primary {
    background-color: transparent !important;
    border: 1px solid #0d6efd;
    color: #0d6efd;
}

.badge.bg-outline-success {
    background-color: transparent !important;
    border: 1px solid #198754;
    color: #198754;
}

.badge.bg-outline-info {
    background-color: transparent !important;
    border: 1px solid #0dcaf0;
    color: #0dcaf0;
}
</style>
@endsection
