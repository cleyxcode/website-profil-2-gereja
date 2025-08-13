@extends('layouts.app')

@section('title', $gallery->title . ' - Galeri Foto')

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
                    <a href="{{ route('galleries.index') }}" class="text-decoration-none">Galeri Foto</a>
                </li>
                <li class="breadcrumb-item active">{{ Str::limit($gallery->title, 30) }}</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Gallery Content -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <article class="card border-0">
                    <!-- Gallery Header -->
                    <div class="card-body px-0">
                        <!-- Category & Date -->
                        <div class="mb-4">
                            <span class="badge bg-primary fs-6 me-3">
                                {{ $gallery->category_name }}
                            </span>
                            <small class="text-muted">
                                <i class="fas fa-calendar me-1"></i>
                                {{ $gallery->event_date ? $gallery->event_date->translatedFormat('l, d F Y') : $gallery->created_at->translatedFormat('l, d F Y') }}
                                <span class="ms-3">
                                    <i class="fas fa-images me-1"></i>
                                    {{ $gallery->images_count }} foto
                                </span>
                            </small>
                        </div>

                        <!-- Gallery Title -->
                        <h1 class="display-5 fw-bold mb-4 text-dark">{{ $gallery->title }}</h1>

                        <!-- Gallery Description -->
                        @if($gallery->description)
                        <div class="mb-4">
                            <p class="lead text-muted">{{ $gallery->description }}</p>
                        </div>
                        @endif

                        <!-- Photo Gallery -->
                        @if($gallery->images && count($gallery->images) > 0)
                        <div class="gallery-content">
                            <div class="row g-3 mb-4">
                                @foreach($gallery->images as $index => $image)
                                    <div class="col-md-{{ $index == 0 ? '12' : '6' }} col-sm-6">
                                        <div class="gallery-item position-relative">
                                            <img src="{{ asset('storage/' . $image) }}"
                                                 class="img-fluid rounded shadow-sm gallery-image"
                                                 alt="{{ $gallery->title }} - Foto {{ $index + 1 }}"
                                                 style="width: 100%; height: {{ $index == 0 ? '400px' : '250px' }}; object-fit: cover; cursor: pointer;"
                                                 data-bs-toggle="modal"
                                                 data-bs-target="#imageModal"
                                                 data-image="{{ asset('storage/' . $image) }}"
                                                 data-index="{{ $index }}"
                                                 data-title="{{ $gallery->title }} - Foto {{ $index + 1 }}">

                                            <!-- Photo Number Badge -->
                                            <div class="position-absolute top-0 end-0 m-2">
                                                <span class="badge bg-dark bg-opacity-75">
                                                    {{ $index + 1 }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        @else
                        <div class="text-center py-5">
                            <i class="fas fa-images text-muted mb-3" style="font-size: 4rem; opacity: 0.3;"></i>
                            <p class="text-muted">Belum ada foto dalam galeri ini.</p>
                        </div>
                        @endif

                        <!-- Share Buttons -->
                        <div class="border-top pt-4 mt-5">
                            <h6 class="fw-bold mb-3">
                                <i class="fas fa-share-alt me-2"></i>Bagikan Galeri Ini:
                            </h6>
                            <div class="d-flex gap-2 flex-wrap">
                                <a href="https://wa.me/?text={{ urlencode($gallery->title . ' - ' . route('galleries.show', $gallery)) }}"
                                   target="_blank" class="btn btn-success btn-sm">
                                    <i class="fab fa-whatsapp me-1"></i>WhatsApp
                                </a>
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('galleries.show', $gallery)) }}"
                                   target="_blank" class="btn btn-primary btn-sm">
                                    <i class="fab fa-facebook me-1"></i>Facebook
                                </a>
                                <a href="https://twitter.com/intent/tweet?text={{ urlencode($gallery->title) }}&url={{ urlencode(route('galleries.show', $gallery)) }}"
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

                <!-- Related Galleries -->
                @if($relatedGalleries->count() > 0)
                <section class="mt-5">
                    <h4 class="fw-bold mb-4">
                        <i class="fas fa-images me-2"></i>Galeri Terkait
                    </h4>
                    <div class="row">
                        @foreach($relatedGalleries as $related)
                        <div class="col-md-6 mb-4">
                            <div class="card h-100">
                                @if($related->first_image)
                                <img src="{{ asset('storage/' . $related->first_image) }}"
                                     class="card-img-top"
                                     alt="{{ $related->title }}"
                                     style="height: 180px; object-fit: cover;">
                                @else
                                <div class="card-img-top bg-gradient d-flex align-items-center justify-content-center"
                                     style="height: 180px; background: linear-gradient(45deg, #667eea, #764ba2);">
                                    <i class="fas fa-images text-white" style="font-size: 2.5rem; opacity: 0.8;"></i>
                                </div>
                                @endif

                                <div class="card-body">
                                    <small class="text-muted">
                                        <i class="fas fa-calendar me-1"></i>
                                        {{ $related->event_date ? $related->event_date->format('d M Y') : $related->created_at->format('d M Y') }}
                                        <span class="ms-2">
                                            <i class="fas fa-images me-1"></i>{{ $related->images_count }} foto
                                        </span>
                                    </small>
                                    <h6 class="card-title mt-2">
                                        <a href="{{ route('galleries.show', $related) }}"
                                           class="text-decoration-none text-dark">
                                            {{ Str::limit($related->title, 60) }}
                                        </a>
                                    </h6>
                                    @if($related->description)
                                    <p class="card-text small text-muted">
                                        {{ Str::limit($related->description, 100) }}
                                    </p>
                                    @endif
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
                <!-- Back to Galleries -->
                <div class="card mb-4">
                    <div class="card-body text-center">
                        <a href="{{ route('galleries.index') }}" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Galeri
                        </a>
                    </div>
                </div>

                <!-- Recent Galleries -->
                @if($galleries ?? collect())
                @php
                    $recentGalleries = App\Models\Gallery::published()
                        ->where('id', '!=', $gallery->id)
                        ->orderBy('created_at', 'desc')
                        ->limit(5)
                        ->get();
                @endphp
                @if($recentGalleries->count() > 0)
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0">
                            <i class="fas fa-clock me-2"></i>Galeri Terbaru
                        </h6>
                    </div>
                    <div class="card-body p-0">
                        @foreach($recentGalleries as $recent)
                        <div class="d-flex p-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                            @if($recent->first_image)
                            <img src="{{ asset('storage/' . $recent->first_image) }}"
                                 class="rounded me-3"
                                 alt="{{ $recent->title }}"
                                 style="width: 60px; height: 60px; object-fit: cover;">
                            @else
                            <div class="bg-gradient rounded me-3 d-flex align-items-center justify-content-center"
                                 style="width: 60px; height: 60px; background: linear-gradient(45deg, #667eea, #764ba2);">
                                <i class="fas fa-images text-white"></i>
                            </div>
                            @endif

                            <div class="flex-grow-1">
                                <h6 class="mb-1">
                                    <a href="{{ route('galleries.show', $recent) }}"
                                       class="text-decoration-none text-dark">
                                        {{ Str::limit($recent->title, 50) }}
                                    </a>
                                </h6>
                                <small class="text-muted">
                                    <i class="fas fa-calendar me-1"></i>
                                    {{ $recent->event_date ? $recent->event_date->format('d M Y') : $recent->created_at->format('d M Y') }}
                                    <span class="ms-2">
                                        <i class="fas fa-images me-1"></i>{{ $recent->images_count }} foto
                                    </span>
                                </small>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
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
                            <a href="{{ route('galleries.index', ['category' => 'lahai_roi']) }}"
                               class="badge bg-outline-primary text-decoration-none">Gereja Lahai Roi</a>
                            <a href="{{ route('galleries.index', ['category' => 'irene']) }}"
                               class="badge bg-outline-success text-decoration-none">Gereja Irene</a>
                            <a href="{{ route('galleries.index', ['category' => 'gabungan']) }}"
                               class="badge bg-outline-info text-decoration-none">Gabungan</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Image Modal -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalLabel">Foto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" class="img-fluid" alt="Gallery Image">
            </div>
            <div class="modal-footer justify-content-between">
                <div>
                    <button type="button" class="btn btn-outline-secondary" id="prevImageBtn">
                        <i class="fas fa-chevron-left"></i> Sebelumnya
                    </button>
                    <button type="button" class="btn btn-outline-secondary" id="nextImageBtn">
                        Berikutnya <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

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

// Image Modal functionality
document.addEventListener('DOMContentLoaded', function() {
    const images = @json(array_map(function($image) { return asset('storage/' . $image); }, $gallery->images ?? []));
    let currentImageIndex = 0;

    const imageModal = document.getElementById('imageModal');
    const modalImage = document.getElementById('modalImage');
    const modalTitle = document.getElementById('imageModalLabel');
    const prevBtn = document.getElementById('prevImageBtn');
    const nextBtn = document.getElementById('nextImageBtn');

    // Handle image clicks
    document.querySelectorAll('.gallery-image').forEach((img, index) => {
        img.addEventListener('click', function() {
            currentImageIndex = parseInt(this.dataset.index);
            showImageInModal(currentImageIndex);
        });
    });

    function showImageInModal(index) {
        if (images[index]) {
            modalImage.src = images[index];
            modalTitle.textContent = `{{ $gallery->title }} - Foto ${index + 1} dari ${images.length}`;
        }
    }

    // Previous/Next buttons
    prevBtn.addEventListener('click', function() {
        currentImageIndex = currentImageIndex > 0 ? currentImageIndex - 1 : images.length - 1;
        showImageInModal(currentImageIndex);
    });

    nextBtn.addEventListener('click', function() {
        currentImageIndex = currentImageIndex < images.length - 1 ? currentImageIndex + 1 : 0;
        showImageInModal(currentImageIndex);
    });

    // Hide navigation if only one image
    if (images.length <= 1) {
        prevBtn.style.display = 'none';
        nextBtn.style.display = 'none';
    }
});
</script>

<style>
.gallery-content img {
    transition: transform 0.3s ease;
}

.gallery-content img:hover {
    transform: scale(1.02);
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
