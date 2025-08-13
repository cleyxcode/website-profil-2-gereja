@extends('layouts.app')

@section('title', 'Berita & Kegiatan - Gereja Lahai Roi & Irene')

@section('content')
<!-- Header Section -->
<section class="py-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="container">
        <div class="row justify-content-center text-center text-white">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-3">
                    <i class="fas fa-newspaper me-3"></i>Berita & Kegiatan
                </h1>
                <p class="lead">Ikuti perkembangan dan kegiatan terbaru dari jemaat GPM Souhuru</p>
            </div>
        </div>
    </div>
</section>

<!-- Filter & Search Section -->
<section class="py-4 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <form method="GET" class="d-flex gap-3 flex-wrap">
                    <!-- Search Input -->
                    <div class="flex-grow-1">
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                            <input type="text" class="form-control" name="search"
                                   placeholder="Cari berita atau kegiatan..."
                                   value="{{ request('search') }}">
                        </div>
                    </div>

                    <!-- Category Filter -->
                    <div>
                        <select name="category" class="form-select" style="min-width: 180px;">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $category)
                            <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
                                {{ ucfirst(str_replace('_', ' ', $category)) }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter me-1"></i>Filter
                    </button>

                    @if(request('search') || request('category'))
                    <a href="{{ url('/berita') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times me-1"></i>Reset
                    </a>
                    @endif
                </form>
            </div>
            <div class="col-lg-4 text-end">
                <small class="text-muted">
                    Menampilkan {{ $articles->firstItem() ?? 0 }} - {{ $articles->lastItem() ?? 0 }}
                    dari {{ $articles->total() }} berita
                </small>
            </div>
        </div>
    </div>
</section>

<!-- Articles Section -->
<section class="py-5">
    <div class="container">
        @if($articles->count() > 0)
        <div class="row">
            @foreach($articles as $article)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100">
                    <!-- Article Image -->
                    @if($article->image)
                    <img src="{{ asset('storage/' . $article->image) }}"
                         class="card-img-top"
                         alt="{{ $article->title }}"
                         style="height: 220px; object-fit: cover;">
                    @else
                    <div class="card-img-top bg-gradient d-flex align-items-center justify-content-center"
                         style="height: 220px; background: linear-gradient(45deg, #667eea, #764ba2);">
                        <i class="fas fa-newspaper text-white" style="font-size: 3.5rem; opacity: 0.8;"></i>
                    </div>
                    @endif

                    <div class="card-body d-flex flex-column">
                        <!-- Category & Date -->
                        <div class="mb-3">
                            <span class="badge bg-primary mb-2">
                                {{ ucfirst(str_replace('_', ' ', $article->category)) }}
                            </span>
                            <br>
                            <small class="text-muted">
                                <i class="fas fa-calendar me-1"></i>
                                {{ \Carbon\Carbon::parse($article->published_at)->format('d F Y') }}
                                <span class="ms-2">
                                    <i class="fas fa-clock me-1"></i>
                                    {{ \Carbon\Carbon::parse($article->published_at)->format('H:i') }} WIB
                                </span>
                            </small>
                        </div>

                        <!-- Title -->
                        <h5 class="card-title mb-3">
                            <a href="{{ url('/berita/' . $article->id) }}"
                               class="text-decoration-none text-dark">
                                {{ $article->title }}
                            </a>
                        </h5>

                        <!-- Content Preview -->
                        <p class="card-text flex-grow-1 text-muted">
                            {{ Str::limit(strip_tags($article->content), 140) }}
                        </p>

                        <!-- Read More Button -->
                        <div class="mt-auto">
                            <a href="{{ url('/berita/' . $article->id) }}"
                               class="btn btn-outline-primary">
                                <i class="fas fa-arrow-right me-1"></i>Baca Selengkapnya
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-center">
                    {{ $articles->appends(request()->query())->links() }}
                </div>
            </div>
        </div>

        @else
        <!-- No Articles Found -->
        <div class="row">
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-newspaper text-muted mb-3" style="font-size: 5rem; opacity: 0.3;"></i>
                    <h4 class="text-muted mb-3">Tidak Ada Berita Ditemukan</h4>

                    @if(request('search') || request('category'))
                    <p class="text-muted mb-4">
                        Maaf, tidak ada berita yang cocok dengan kriteria pencarian Anda.
                        <br>Coba ubah kata kunci atau filter kategori.
                    </p>
                    <a href="{{ url('/berita') }}" class="btn btn-primary">
                        <i class="fas fa-list me-2"></i>Lihat Semua Berita
                    </a>
                    @else
                    <p class="text-muted">Belum ada berita yang dipublikasikan saat ini.</p>
                    @endif
                </div>
            </div>
        </div>
        @endif
    </div>
</section>
@endsection
