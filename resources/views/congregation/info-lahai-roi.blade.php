@extends('layouts.app')

@section('title', 'Info Gereja Lahai Roi - GPM SOUHURU')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h1 class="display-4 fw-bold mb-4">
                    <i class="fas fa-church me-3"></i>Info Gereja Lahai Roi
                </h1>
                <p class="lead mb-0">Profil dan informasi lengkap Gereja Lahai Roi</p>
            </div>
        </div>
    </div>
</section>

<!-- Content Section -->
<section class="py-5">
    <div class="container">
        @forelse($infoLahaiRoi as $item)
        <div class="row mb-5">
            <div class="col-lg-12">
                <div class="card border-0 shadow-lg">
                    @if($item->image)
                    <div class="card-img-top position-relative">
                        <img src="{{ asset('storage/' . $item->image) }}"
                             class="img-fluid w-100"
                             alt="{{ $item->title }}"
                             style="height: 400px; object-fit: cover;">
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
                                <i class="fas fa-church text-white" style="font-size: 2.5rem;"></i>
                            </div>
                            <h2 class="fw-bold text-dark">{{ $item->title }}</h2>
                        </div>
                        @endif

                        <div class="content-text">
                            {!! nl2br(e($item->content)) !!}
                        </div>

                        <!-- Metadata Information -->
                        @if($item->metadata)
                        <div class="mt-4 pt-4 border-top">
                            <div class="row">
                                @if(isset($item->metadata['alamat']))
                                <div class="col-md-6 mb-4">
                                    <h5 class="fw-bold">
                                        <i class="fas fa-map-marker-alt me-2"></i>Alamat
                                    </h5>
                                    <p>{{ $item->metadata['alamat'] }}</p>
                                </div>
                                @endif

                                @if(isset($item->metadata['kontak']))
                                <div class="col-md-6 mb-4">
                                    <h5 class="fw-bold">
                                        <i class="fas fa-phone me-2"></i>Kontak
                                    </h5>
                                    <p>{{ $item->metadata['kontak'] }}</p>
                                </div>
                                @endif

                                @if(isset($item->metadata['jadwal_ibadah']))
                                <div class="col-12 mb-4">
                                    <h5 class="fw-bold">
                                        <i class="fas fa-clock me-2"></i>Jadwal Ibadah
                                    </h5>
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <tbody>
                                                @foreach(explode("\n", $item->metadata['jadwal_ibadah']) as $jadwal)
                                                <tr>
                                                    <td>{{ $jadwal }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                @endif

                                @if(isset($item->metadata['peta']))
                                <div class="col-12">
                                    <h5 class="fw-bold mb-3">
                                        <i class="fas fa-map me-2"></i>Lokasi
                                    </h5>
                                    <div class="ratio ratio-16x9">
                                        {!! $item->metadata['peta'] !!}
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                        @endif

                        <!-- Additional Images -->
                        @if($item->additional_images && count($item->additional_images) > 0)
                        <div class="mt-5 pt-4 border-top">
                            <h5 class="fw-bold mb-4">
                                <i class="fas fa-images me-2"></i>Galeri Gereja
                            </h5>
                            <div class="row g-3">
                                @foreach($item->additional_images as $addImage)
                                <div class="col-md-4 col-sm-6">
                                    <img src="{{ asset('storage/' . $addImage) }}"
                                         class="img-fluid rounded shadow-sm"
                                         alt="Galeri Gereja Lahai Roi"
                                         style="height: 200px; width: 100%; object-fit: cover;">
                                </div>
                                @endforeach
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
                    <i class="fas fa-church text-muted mb-4" style="font-size: 5rem; opacity: 0.3;"></i>
                    <h3 class="text-muted mb-3">Belum Ada Konten Info Gereja</h3>
                    <p class="text-muted">Informasi tentang Gereja Lahai Roi akan segera tersedia.</p>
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
                <h2 class="fw-bold mb-4">Kunjungi Gereja Lahai Roi</h2>
                <p class="lead mb-4">Mari berkumpul dan beribadah bersama kami</p>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="{{ url('/kontak') }}" class="btn btn-light btn-lg">
                        <i class="fas fa-map-marker-alt me-2"></i>Lihat Peta
                    </a>
                    <a href="{{ url('/berita') }}" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-calendar me-2"></i>Jadwal Ibadah
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
