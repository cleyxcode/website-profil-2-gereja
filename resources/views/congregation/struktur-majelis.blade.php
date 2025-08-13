@extends('layouts.app')

@section('title', 'Struktur Majelis & Diaken - GPM SOUHURU')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h1 class="display-4 fw-bold mb-4">
                    <i class="fas fa-sitemap me-3"></i>Struktur Majelis & Diaken
                </h1>
                <p class="lead mb-0">Susunan kepengurusan dan pelayan jemaat GPM SOUHURU</p>
            </div>
        </div>
    </div>
</section>

<!-- Content Section -->
<section class="py-5">
    <div class="container">
        @forelse($strukturMajelis as $item)
        <div class="row justify-content-center mb-5">
            <div class="col-lg-10">
                <!-- Periode Kepengurusan -->
                <div class="text-center mb-5">
                    <h2 class="fw-bold">{{ $item->title }}</h2>
                    @if(isset($item->metadata['periode']))
                    <p class="text-muted">Periode {{ $item->metadata['periode'] }}</p>
                    @endif
                </div>

                <!-- Struktur Image -->
                @if($item->image)
                <div class="card shadow-lg mb-5">
                    <div class="card-body p-4 text-center">
                        <img src="{{ asset('storage/' . $item->image) }}"
                             class="img-fluid"
                             alt="Struktur Majelis {{ $item->title }}"
                             style="max-height: 600px;">
                    </div>
                </div>
                @endif

                <!-- Daftar Majelis & Diaken -->
                <div class="row">
                    <!-- Majelis -->
                    <div class="col-lg-6 mb-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header bg-primary text-white">
                                <h4 class="fw-bold mb-0">
                                    <i class="fas fa-user-tie me-2"></i>Daftar Majelis
                                </h4>
                            </div>
                            <div class="card-body">
                                @if(isset($item->metadata['majelis']))
                                <ul class="list-group list-group-flush">
                                    @foreach(explode("\n", $item->metadata['majelis']) as $majelis)
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        {{ $majelis }}
                                        <span class="badge bg-primary rounded-pill">Majelis</span>
                                    </li>
                                    @endforeach
                                </ul>
                                @else
                                <div class="text-center py-4">
                                    <i class="fas fa-info-circle text-muted mb-3" style="font-size: 3rem; opacity: 0.3;"></i>
                                    <p class="text-muted">Data majelis belum tersedia</p>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Diaken -->
                    <div class="col-lg-6 mb-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header bg-success text-white">
                                <h4 class="fw-bold mb-0">
                                    <i class="fas fa-hands-helping me-2"></i>Daftar Diaken
                                </h4>
                            </div>
                            <div class="card-body">
                                @if(isset($item->metadata['diaken']))
                                <ul class="list-group list-group-flush">
                                    @foreach(explode("\n", $item->metadata['diaken']) as $diaken)
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        {{ $diaken }}
                                        <span class="badge bg-success rounded-pill">Diaken</span>
                                    </li>
                                    @endforeach
                                </ul>
                                @else
                                <div class="text-center py-4">
                                    <i class="fas fa-info-circle text-muted mb-3" style="font-size: 3rem; opacity: 0.3;"></i>
                                    <p class="text-muted">Data diaken belum tersedia</p>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Additional Information -->
                @if($item->content)
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-body">
                        <h4 class="fw-bold mb-3">
                            <i class="fas fa-info-circle me-2"></i>Informasi Tambahan
                        </h4>
                        <div class="content-text">
                            {!! nl2br(e($item->content)) !!}
                        </div>
                    </div>
                </div>
                @endif

                <!-- Gallery -->
                @if($item->additional_images && count($item->additional_images) > 0)
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-body">
                        <h4 class="fw-bold mb-3">
                            <i class="fas fa-images me-2"></i>Dokumentasi
                        </h4>
                        <div class="row g-3">
                            @foreach($item->additional_images as $addImage)
                            <div class="col-md-4 col-sm-6">
                                <img src="{{ asset('storage/' . $addImage) }}"
                                     class="img-fluid rounded shadow-sm"
                                     alt="Dokumentasi Majelis"
                                     style="height: 200px; width: 100%; object-fit: cover;">
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>

        @if(!$loop->last)
        <hr class="my-5" style="border-top: 2px solid #e9ecef;">
        @endif

        @empty
        <!-- Empty State -->
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <div class="py-5">
                    <i class="fas fa-sitemap text-muted mb-4" style="font-size: 5rem; opacity: 0.3;"></i>
                    <h3 class="text-muted mb-3">Belum Ada Data Struktur</h3>
                    <p class="text-muted">Informasi struktur majelis dan diaken akan segera tersedia.</p>
                </div>
            </div>
        </div>
        @endforelse
    </div>
</section>

<!-- Call to Action -->
<section class="py-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="container">
        <div class="row justify-content-center text-center text-white">
            <div class="col-lg-8">
                <h2 class="fw-bold mb-4">Pelayanan Jemaat</h2>
                <p class="lead mb-4">Mari terlibat dalam pelayanan dan pengembangan jemaat</p>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="{{ url('/kontak') }}" class="btn btn-light btn-lg">
                        <i class="fas fa-envelope me-2"></i>Hubungi Majelis
                    </a>
                    <a href="{{ url('/berita') }}" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-calendar me-2"></i>Kegiatan Pelayanan
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .list-group-item {
        transition: all 0.3s ease;
    }
    .list-group-item:hover {
        background-color: #f8f9fa;
        transform: translateX(5px);
    }
</style>
@endsection
