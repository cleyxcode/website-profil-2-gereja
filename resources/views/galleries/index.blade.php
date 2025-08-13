@extends('layouts.app')

@section('title', 'Galeri Foto')

@section('content')
<!-- Header Section -->
<section class="py-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="container">
        <div class="row justify-content-center text-center text-white">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-3">
                    <i class="fas fa-images me-3"></i>Galeri Foto
                </h1>
                <p class="lead">Dokumentasi kegiatan dan momen berharga jemaat GPM Souhuru</p>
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
                                   placeholder="Cari galeri foto..."
                                   value="{{ request('search') }}">
                        </div>
                    </div>

                    <!-- Category Filter -->
                    <div>
                        <select name="category" class="form-select" style="min-width: 180px;">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $key => $value)
                                <option value="{{ $key }}" {{ request('category') == $key ? 'selected' : '' }}>
                                    {{ $value }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter me-1"></i>Filter
                    </button>

                    @if(request('search') || request('category'))
                    <a href="{{ route('galleries.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times me-1"></i>Reset
                    </a>
                    @endif
                </form>
            </div>
            <div class="col-lg-4 text-end">
                <small class="text-muted">
                    Menampilkan {{ $galleries->firstItem() ?? 0 }} - {{ $galleries->lastItem() ?? 0 }}
                    dari {{ $galleries->total() }} galeri
                </small>
            </div>
        </div>
    </div>
</section>

<!-- Galleries Section -->
<section class="py-5">
    <div class="container">
        @if($galleries->count() > 0)
        <div class="row">
            @foreach($galleries as $gallery)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="position-relative">
                            @if($gallery->first_image)
                                <img src="{{ asset('storage/' . $gallery->first_image) }}"
                                     class="card-img-top"
                                     alt="{{ $gallery->title }}"
                                     style="height: 220px; object-fit: cover;">
                            @else
                                <div class="card-img-top bg-gradient d-flex align-items-center justify-content-center"
                                     style="height: 220px; background: linear-gradient(45deg, #667eea, #764ba2);">
                                    <i class="fas fa-images text-white" style="font-size: 3.5rem; opacity: 0.8;"></i>
                                </div>
                            @endif

                            <!-- Badge jumlah foto -->
                            <div class="position-absolute top-0 end-0 m-2">
                                <span class="badge bg-dark bg-opacity-75">
                                    <i class="fas fa-images me-1"></i>
                                    {{ $gallery->images_count }} foto
                                </span>
                            </div>

                            <!-- Badge kategori -->
                            <div class="position-absolute top-0 start-0 m-2">
                                <span class="badge bg-primary">
                                    {{ $gallery->category_name }}
                                </span>
                            </div>
                        </div>

                        <div class="card-body d-flex flex-column">
                            <!-- Date -->
                            <div class="mb-3">
                                <small class="text-muted">
                                    <i class="fas fa-calendar me-1"></i>
                                    {{ $gallery->event_date ? $gallery->event_date->format('d F Y') : $gallery->created_at->format('d F Y') }}
                                </small>
                            </div>

                            <!-- Title -->
                            <h5 class="card-title mb-3">
                                <a href="{{ route('galleries.show', $gallery) }}" class="text-decoration-none text-dark">
                                    {{ $gallery->title }}
                                </a>
                            </h5>

                            <!-- Description -->
                            @if($gallery->description)
                                <p class="card-text flex-grow-1 text-muted">
                                    {{ Str::limit($gallery->description, 100) }}
                                </p>
                            @endif

                            <!-- Button -->
                            <div class="mt-auto">
                                <a href="{{ route('galleries.show', $gallery) }}" class="btn btn-outline-primary">
                                    <i class="fas fa-eye me-1"></i>
                                    Lihat Galeri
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
                    {{ $galleries->appends(request()->query())->links() }}
                </div>
            </div>
        </div>

        @else
        <!-- No Galleries Found -->
        <div class="row">
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-images text-muted mb-3" style="font-size: 5rem; opacity: 0.3;"></i>
                    <h4 class="text-muted mb-3">Tidak Ada Galeri Ditemukan</h4>

                    @if(request('search') || request('category'))
                    <p class="text-muted mb-4">
                        Maaf, tidak ada galeri yang cocok dengan kriteria pencarian Anda.
                        <br>Coba ubah kata kunci atau filter kategori.
                    </p>
                    <a href="{{ route('galleries.index') }}" class="btn btn-primary">
                        <i class="fas fa-list me-2"></i>Lihat Semua Galeri
                    </a>
                    @else
                    <p class="text-muted">Belum ada galeri yang dipublikasikan saat ini.</p>
                    @endif
                </div>
            </div>
        </div>
        @endif
    </div>
</section>
@endsection
