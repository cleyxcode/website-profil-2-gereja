@extends('layouts.app')

@section('title', 'Visi & Misi - GPM SOUHURU')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h1 class="display-4 fw-bold mb-4">
                    <i class="fas fa-bullseye me-3"></i>Visi & Misi
                </h1>
                <p class="lead mb-0">Arah dan tujuan pelayanan GPM SOUHURU</p>
            </div>
        </div>
    </div>
</section>

<!-- Content Section -->
<section class="py-5">
    <div class="container">
        @forelse($visiMisi as $item)
        <div class="row justify-content-center mb-5">
            <div class="col-lg-10">
                <div class="card border-0 shadow-lg">
                    @if($item->image)
                    <div class="card-img-top position-relative">
                        <img src="{{ asset('storage/' . $item->image) }}"
                             class="img-fluid w-100"
                             alt="{{ $item->title }}"
                             style="height: 300px; object-fit: cover;">
                        <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-25"></div>
                        <div class="position-absolute bottom-0 start-0 p-4 text-white">
                            <h2 class="fw-bold mb-0">{{ $item->title }}</h2>
                        </div>
                    </div>
                    @endif

                    <div class="card-body p-5">
                        @if(!$item->image)
                        <div class="text-center mb-4">
                            <div class="bg-gradient rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                 style="width: 100px; height: 100px; background: linear-gradient(45deg, #667eea, #764ba2);">
                                <i class="fas fa-bullseye text-white" style="font-size: 2.5rem;"></i>
                            </div>
                            <h2 class="fw-bold text-dark">{{ $item->title }}</h2>
                        </div>
                        @endif

                        <div class="content-text">
                            {!! nl2br(e($item->content)) !!}
                        </div>

                        <!-- Additional Images Gallery -->
                        @if($item->additional_images && count($item->additional_images) > 0)
                        <div class="mt-4">
                            <h5 class="mb-3">
                                <i class="fas fa-images me-2"></i>Galeri Pendukung
                            </h5>
                            <div class="row">
                                @foreach($item->additional_images as $addImage)
                                <div class="col-md-4 col-sm-6 mb-3">
                                    <img src="{{ asset('storage/' . $addImage) }}"
                                         class="img-fluid rounded shadow"
                                         alt="Gambar pendukung"
                                         style="height: 200px; width: 100%; object-fit: cover;">
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- Metadata -->
                        @if($item->metadata)
                        <div class="mt-4 pt-4 border-top">
                            <div class="row">
                                @if(isset($item->metadata['tahun_ditetapkan']))
                                <div class="col-md-6 mb-2">
                                    <small class="text-muted">
                                        <i class="fas fa-calendar-check me-2"></i>
                                        <strong>Tahun Ditetapkan:</strong> {{ $item->metadata['tahun_ditetapkan'] }}
                                    </small>
                                </div>
                                @endif

                                @if(isset($item->metadata['ditetapkan_oleh']))
                                <div class="col-md-6 mb-2">
                                    <small class="text-muted">
                                        <i class="fas fa-user-tie me-2"></i>
                                        <strong>Ditetapkan Oleh:</strong> {{ $item->metadata['ditetapkan_oleh'] }}
                                    </small>
                                </div>
                                @endif
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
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
                    <i class="fas fa-bullseye text-muted mb-4" style="font-size: 5rem; opacity: 0.3;"></i>
                    <h3 class="text-muted mb-3">Belum Ada Konten Visi & Misi</h3>
                    <p class="text-muted">Informasi visi dan misi jemaat akan segera tersedia.</p>
                </div>
            </div>
        </div>
        @endforelse
    </div>
</section>

<!-- Values Section -->
@if($visiMisi->count() > 0)
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">
                <i class="fas fa-heart me-2"></i>Nilai-Nilai Jemaat
            </h2>
            <p class="text-muted">Fondasi yang menjadi landasan pelayanan kami</p>
        </div>

        <div class="row">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card text-center h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                             style="width: 70px; height: 70px;">
                            <i class="fas fa-heart text-white" style="font-size: 1.8rem;"></i>
                        </div>
                        <h5 class="fw-bold">Kasih</h5>
                        <p class="text-muted small">Melayani dengan kasih yang tulus dan tanpa pamrih</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card text-center h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="bg-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                             style="width: 70px; height: 70px;">
                            <i class="fas fa-hands-praying text-white" style="font-size: 1.8rem;"></i>
                        </div>
                        <h5 class="fw-bold">Iman</h5>
                        <p class="text-muted small">Beriman kepada Tuhan Yesus Kristus sebagai Tuhan dan Juru Selamat</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card text-center h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="bg-warning rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                             style="width: 70px; height: 70px;">
                            <i class="fas fa-lightbulb text-white" style="font-size: 1.8rem;"></i>
                        </div>
                        <h5 class="fw-bold">Pengharapan</h5>
                        <p class="text-muted small">Memiliki pengharapan akan masa depan yang cerah bersama Tuhan</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card text-center h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="bg-info rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                             style="width: 70px; height: 70px;">
                            <i class="fas fa-users text-white" style="font-size: 1.8rem;"></i>
                        </div>
                        <h5 class="fw-bold">Persekutuan</h5>
                        <p class="text-muted small">Membangun persekutuan yang erat dalam tubuh Kristus</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endif

<!-- Call to Action -->
<section class="py-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="container">
        <div class="row justify-content-center text-center text-white">
            <div class="col-lg-8">
                <h2 class="fw-bold mb-4">Mari Bersama Mewujudkan Visi & Misi</h2>
                <p class="lead mb-4">Bergabunglah dengan kami dalam menjalankan panggilan Tuhan</p>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="{{ url('/berita') }}" class="btn btn-light btn-lg">
                        <i class="fas fa-newspaper me-2"></i>Lihat Kegiatan
                    </a>
                    <a href="{{ url('/kontak') }}" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-envelope me-2"></i>Hubungi Kami
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
