@extends('layouts.app')

@section('title', 'Tentang Jemaat - GPM SOUHURU')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h1 class="display-4 fw-bold mb-4">
                    <i class="fas fa-users me-3"></i>Tentang Jemaat
                </h1>
                <p class="lead mb-0">Profil dan informasi lengkap jemaat GPM SOUHURU</p>
            </div>
        </div>
    </div>
</section>

<!-- Content Section -->
<section class="py-5">
    <div class="container">
        @forelse($tentangJemaat as $index => $item)
        <div class="row mb-5 {{ $index % 2 == 1 ? 'flex-row-reverse' : '' }}">
            <!-- Image Column -->
            <div class="col-lg-6 mb-4">
                @if($item->image)
                <div class="position-relative">
                    <img src="{{ asset('storage/' . $item->image) }}"
                         class="img-fluid rounded shadow"
                         alt="{{ $item->title }}"
                         style="width: 100%; height: 400px; object-fit: cover;">
                    <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-25 rounded"></div>
                </div>
                @else
                <div class="bg-gradient d-flex align-items-center justify-content-center rounded shadow"
                     style="height: 400px; background: linear-gradient(45deg, #667eea, #764ba2);">
                    <i class="fas fa-users text-white" style="font-size: 5rem; opacity: 0.7;"></i>
                </div>
                @endif

                <!-- Additional Images -->
                @if($item->additional_images && count($item->additional_images) > 0)
                <div class="row mt-3">
                    @foreach(array_slice($item->additional_images, 0, 3) as $addImage)
                    <div class="col-4">
                        <img src="{{ asset('storage/' . $addImage) }}"
                             class="img-fluid rounded shadow-sm"
                             alt="Gambar tambahan"
                             style="height: 100px; width: 100%; object-fit: cover;">
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

            <!-- Content Column -->
            <div class="col-lg-6">
                <div class="h-100 d-flex flex-column justify-content-center">
                    <div class="mb-3">
                        <span class="badge bg-primary fs-6 px-3 py-2">
                            <i class="fas fa-info-circle me-2"></i>Profil Jemaat
                        </span>
                    </div>

                    <h2 class="fw-bold mb-4 text-dark">{{ $item->title }}</h2>

                    <div class="content-text">
                        {!! nl2br(e($item->content)) !!}
                    </div>

                    <!-- Metadata Information -->
                    @if($item->metadata)
                    <div class="mt-4">
                        <div class="row">
                            @if(isset($item->metadata['jumlah_anggota']))
                            <div class="col-md-6 mb-3">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3"
                                         style="width: 50px; height: 50px;">
                                        <i class="fas fa-user-friends text-white"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-0 fw-bold">{{ number_format($item->metadata['jumlah_anggota'], 0, ',', '.') }}</h5>
                                        <small class="text-muted">Anggota Jemaat</small>
                                    </div>
                                </div>
                            </div>
                            @endif

                            @if(isset($item->metadata['tahun_berdiri']))
                            <div class="col-md-6 mb-3">
                                <div class="d-flex align-items-center">
                                    <div class="bg-success rounded-circle d-flex align-items-center justify-content-center me-3"
                                         style="width: 50px; height: 50px;">
                                        <i class="fas fa-calendar-alt text-white"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-0 fw-bold">{{ $item->metadata['tahun_berdiri'] }}</h5>
                                        <small class="text-muted">Tahun Berdiri</small>
                                    </div>
                                </div>
                            </div>
                            @endif

                            @if(isset($item->metadata['wilayah_pelayanan']))
                            <div class="col-12 mt-3">
                                <h5 class="fw-bold">
                                    <i class="fas fa-map-marked-alt me-2"></i>Wilayah Pelayanan
                                </h5>
                                <p>{{ $item->metadata['wilayah_pelayanan'] }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif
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
                    <i class="fas fa-users text-muted mb-4" style="font-size: 5rem; opacity: 0.3;"></i>
                    <h3 class="text-muted mb-3">Belum Ada Konten Tentang Jemaat</h3>
                    <p class="text-muted">Informasi tentang jemaat akan segera tersedia.</p>
                </div>
            </div>
        </div>
        @endforelse
    </div>
</section>

<!-- Stats Section -->
@if($tentangJemaat->count() > 0 && isset($tentangJemaat[0]->metadata))
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">
                <i class="fas fa-chart-line me-2"></i>Statistik Jemaat
            </h2>
            <p class="text-muted">Data dan fakta tentang jemaat GPM SOUHURU</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="row">
                    @if(isset($tentangJemaat[0]->metadata['jumlah_keluarga']))
                    <div class="col-md-4 mb-4">
                        <div class="card text-center border-0 shadow-sm h-100">
                            <div class="card-body py-4">
                                <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                     style="width: 70px; height: 70px;">
                                    <i class="fas fa-home text-white" style="font-size: 1.8rem;"></i>
                                </div>
                                <h3 class="fw-bold">{{ number_format($tentangJemaat[0]->metadata['jumlah_keluarga'], 0, ',', '.') }}</h3>
                                <p class="mb-0">Keluarga</p>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if(isset($tentangJemaat[0]->metadata['jumlah_sidi']))
                    <div class="col-md-4 mb-4">
                        <div class="card text-center border-0 shadow-sm h-100">
                            <div class="card-body py-4">
                                <div class="bg-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                     style="width: 70px; height: 70px;">
                                    <i class="fas fa-certificate text-white" style="font-size: 1.8rem;"></i>
                                </div>
                                <h3 class="fw-bold">{{ number_format($tentangJemaat[0]->metadata['jumlah_sidi'], 0, ',', '.') }}</h3>
                                <p class="mb-0">Anggota Sidi</p>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if(isset($tentangJemaat[0]->metadata['jumlah_pemuda']))
                    <div class="col-md-4 mb-4">
                        <div class="card text-center border-0 shadow-sm h-100">
                            <div class="card-body py-4">
                                <div class="bg-warning rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                     style="width: 70px; height: 70px;">
                                    <i class="fas fa-user-graduate text-white" style="font-size: 1.8rem;"></i>
                                </div>
                                <h3 class="fw-bold">{{ number_format($tentangJemaat[0]->metadata['jumlah_pemuda'], 0, ',', '.') }}</h3>
                                <p class="mb-0">Pemuda/i</p>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endif

<!-- Pelayanan Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">
                <i class="fas fa-hands-helping me-2"></i>Bidang Pelayanan
            </h2>
            <p class="text-muted">Berbagai bidang pelayanan di jemaat GPM SOUHURU</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-4">
                                <div class="d-flex">
                                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3"
                                         style="width: 50px; height: 50px;">
                                        <i class="fas fa-music text-white"></i>
                                    </div>
                                    <div>
                                        <h5 class="fw-bold mb-1">Pelayanan Musik</h5>
                                        <p class="text-muted small mb-0">Paduan Suara, Band, dan Grup Musik</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-4">
                                <div class="d-flex">
                                    <div class="bg-success rounded-circle d-flex align-items-center justify-content-center me-3"
                                         style="width: 50px; height: 50px;">
                                        <i class="fas fa-child text-white"></i>
                                    </div>
                                    <div>
                                        <h5 class="fw-bold mb-1">Sekolah Minggu</h5>
                                        <p class="text-muted small mb-0">Pendidikan iman untuk anak-anak</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-4">
                                <div class="d-flex">
                                    <div class="bg-warning rounded-circle d-flex align-items-center justify-content-center me-3"
                                         style="width: 50px; height: 50px;">
                                        <i class="fas fa-users text-white"></i>
                                    </div>
                                    <div>
                                        <h5 class="fw-bold mb-1">Pemuda/i</h5>
                                        <p class="text-muted small mb-0">Aktivitas dan pembinaan pemuda</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-4">
                                <div class="d-flex">
                                    <div class="bg-info rounded-circle d-flex align-items-center justify-content-center me-3"
                                         style="width: 50px; height: 50px;">
                                        <i class="fas fa-hands-praying text-white"></i>
                                    </div>
                                    <div>
                                        <h5 class="fw-bold mb-1">Diakonia</h5>
                                        <p class="text-muted small mb-0">Pelayanan sosial dan kemanusiaan</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="container">
        <div class="row justify-content-center text-center text-white">
            <div class="col-lg-8">
                <h2 class="fw-bold mb-4">Mari Bergabung dengan Jemaat Kami</h2>
                <p class="lead mb-4">Temukan komunitas iman yang hangat dan bersahabat</p>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="{{ url('/kontak') }}" class="btn btn-light btn-lg">
                        <i class="fas fa-envelope me-2"></i>Hubungi Kami
                    </a>
                    <a href="{{ url('/berita') }}" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-calendar me-2"></i>Kegiatan Terbaru
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
