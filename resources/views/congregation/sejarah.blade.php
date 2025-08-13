@extends('layouts.app')

@section('title', 'Sejarah Jemaat - GPM SOUHURU')

@section('content')
<!-- Hero Section with Parallax Effect -->
<section class="hero-history">
    <div class="hero-overlay"></div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 text-center">
                <div class="hero-content">
                    <div class="hero-icon">
                        <i class="fas fa-history"></i>
                    </div>
                    <h1 class="hero-title">Sejarah Jemaat</h1>
                    <p class="hero-subtitle">Perjalanan panjang iman dan pelayanan GPM SOUHURU</p>
                    <div class="hero-divider"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="hero-scroll">
        <div class="scroll-indicator">
            <span></span>
        </div>
    </div>
</section>

<!-- Content Section -->
<section class="history-content">
    <div class="container">
        @forelse($sejarah as $index => $item)
        <div class="history-card {{ $index % 2 == 1 ? 'reverse' : '' }}" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
            <div class="row align-items-center">
                <!-- Image Column -->
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="image-container">
                        @if($item->image)
                        <div class="main-image">
                            <img src="{{ asset('storage/' . $item->image) }}"
                                 class="img-fluid"
                                 alt="{{ $item->title }}">
                            <div class="image-overlay">
                                <div class="overlay-content">
                                    <i class="fas fa-search-plus"></i>
                                </div>
                            </div>
                        </div>
                        @else
                        <div class="placeholder-image">
                            <div class="placeholder-content">
                                <i class="fas fa-history"></i>
                                <span>{{ $item->title }}</span>
                            </div>
                        </div>
                        @endif

                        <!-- Additional Images Gallery -->
                        @if($item->additional_images && count($item->additional_images) > 0)
                        <div class="additional-images">
                            @foreach(array_slice($item->additional_images, 0, 3) as $addIndex => $addImage)
                            <div class="thumb-image" style="animation-delay: {{ $addIndex * 0.1 }}s">
                                <img src="{{ asset('storage/' . $addImage) }}" alt="Gambar tambahan">
                            </div>
                            @endforeach
                            @if(count($item->additional_images) > 3)
                            <div class="more-images">
                                <span>+{{ count($item->additional_images) - 3 }}</span>
                            </div>
                            @endif
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Content Column -->
                <div class="col-lg-6">
                    <div class="content-wrapper">
                        <div class="content-header">
                            <div class="type-badge">
                                <i class="fas fa-bookmark"></i>
                                <span>{{ $item->typeLabel }}</span>
                            </div>
                        </div>

                        <h2 class="content-title">{{ $item->title }}</h2>

                        <div class="content-text">
                            {!! $item->content !!}
                        </div>

                        <!-- Metadata Information -->
                        @if($item->metadata)
                        <div class="metadata-info">
                            @if(isset($item->metadata['tahun_berdiri']))
                            <div class="meta-item">
                                <div class="meta-icon">
                                    <i class="fas fa-calendar-alt"></i>
                                </div>
                                <div class="meta-content">
                                    <span class="meta-label">Tahun Berdiri</span>
                                    <span class="meta-value">{{ $item->metadata['tahun_berdiri'] }}</span>
                                </div>
                            </div>
                            @endif

                            @if(isset($item->metadata['pendiri']))
                            <div class="meta-item">
                                <div class="meta-icon">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div class="meta-content">
                                    <span class="meta-label">Pendiri</span>
                                    <span class="meta-value">{{ $item->metadata['pendiri'] }}</span>
                                </div>
                            </div>
                            @endif
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        @if(!$loop->last)
        <div class="section-divider">
            <div class="divider-line"></div>
            <div class="divider-icon">
                <i class="fas fa-circle"></i>
            </div>
        </div>
        @endif

        @empty
        <!-- Empty State -->
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-history"></i>
            </div>
            <h3 class="empty-title">Belum Ada Konten Sejarah</h3>
            <p class="empty-text">Informasi sejarah jemaat akan segera tersedia.</p>
        </div>
        @endforelse
    </div>
</section>

<!-- Timeline Section -->
@if($sejarah->count() > 1)
<section class="timeline-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">
                <i class="fas fa-clock"></i>
                Timeline Sejarah
            </h2>
            <p class="section-subtitle">Perjalanan bersejarah GPM SOUHURU dari masa ke masa</p>
        </div>

        <div class="timeline-wrapper">
            <div class="timeline-line"></div>
            @foreach($sejarah as $index => $item)
            <div class="timeline-item {{ $index % 2 == 0 ? 'left' : 'right' }}" data-aos="fade-{{ $index % 2 == 0 ? 'right' : 'left' }}">
                <div class="timeline-marker">
                    <div class="marker-inner">
                        <i class="fas fa-circle"></i>
                    </div>
                </div>
                <div class="timeline-card">
                    <div class="card-header">
                        <h5 class="card-title">{{ $item->title }}</h5>
                        @if(isset($item->metadata['tahun_berdiri']))
                        <span class="card-year">{{ $item->metadata['tahun_berdiri'] }}</span>
                        @endif
                    </div>
                    <div class="card-content">
                        <p>{!! Str::limit(strip_tags($item->content), 150) !!}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Call to Action -->
<section class="cta-section">
    <div class="cta-background"></div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <div class="cta-content">
                    <h2 class="cta-title">Bergabunglah dengan Sejarah Kami</h2>
                    <p class="cta-text">Mari menjadi bagian dari perjalanan iman yang terus berlanjut</p>
                    <a href="{{ url('/kontak') }}" class="cta-button">
                        <span class="btn-text">
                            <i class="fas fa-handshake"></i>
                            Hubungi Kami
                        </span>
                        <span class="btn-overlay"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* Hero Section */
.hero-history {
    position: relative;
    min-height: 60vh;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
    display: flex;
    align-items: center;
    overflow: hidden;
}

.hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.3);
    z-index: 1;
}

.hero-history::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.1'%3E%3Ccircle cx='30' cy='30' r='2'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    animation: float 20s ease-in-out infinite;
}

.hero-content {
    position: relative;
    z-index: 2;
    color: white;
}

.hero-icon {
    font-size: 4rem;
    margin-bottom: 1rem;
    opacity: 0.9;
    animation: pulse 2s ease-in-out infinite;
}

.hero-title {
    font-size: 3.5rem;
    font-weight: 700;
    margin-bottom: 1rem;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
    animation: slideInUp 1s ease-out;
}

.hero-subtitle {
    font-size: 1.25rem;
    opacity: 0.9;
    margin-bottom: 2rem;
    animation: slideInUp 1s ease-out 0.3s both;
}

.hero-divider {
    width: 80px;
    height: 4px;
    background: rgba(255, 255, 255, 0.8);
    margin: 0 auto;
    border-radius: 2px;
    animation: slideInUp 1s ease-out 0.6s both;
}

.hero-scroll {
    position: absolute;
    bottom: 30px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 2;
}

.scroll-indicator {
    width: 30px;
    height: 50px;
    border: 2px solid rgba(255, 255, 255, 0.7);
    border-radius: 15px;
    position: relative;
    cursor: pointer;
}

.scroll-indicator span {
    display: block;
    width: 4px;
    height: 4px;
    background: rgba(255, 255, 255, 0.7);
    border-radius: 50%;
    position: absolute;
    top: 8px;
    left: 50%;
    transform: translateX(-50%);
    animation: scroll 2s infinite;
}

/* Content Section */
.history-content {
    padding: 100px 0;
    background: #f8f9fa;
}

.history-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
    margin-bottom: 80px;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.history-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
}

.history-card.reverse .row {
    flex-direction: row-reverse;
}

.image-container {
    position: relative;
    height: 100%;
    min-height: 400px;
}

.main-image {
    position: relative;
    height: 400px;
    border-radius: 15px;
    overflow: hidden;
    margin: 20px;
}

.main-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.image-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(102, 126, 234, 0.8);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.main-image:hover .image-overlay {
    opacity: 1;
}

.main-image:hover img {
    transform: scale(1.1);
}

.overlay-content i {
    color: white;
    font-size: 2rem;
}

.placeholder-image {
    height: 400px;
    margin: 20px;
    border-radius: 15px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    color: white;
}

.placeholder-content i {
    font-size: 4rem;
    margin-bottom: 1rem;
    opacity: 0.7;
}

.placeholder-content span {
    font-size: 1.2rem;
    font-weight: 600;
    text-align: center;
}

.additional-images {
    display: flex;
    gap: 10px;
    margin: 0 20px 20px;
}

.thumb-image {
    flex: 1;
    height: 80px;
    border-radius: 10px;
    overflow: hidden;
    animation: fadeInUp 0.6s ease-out;
}

.thumb-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.thumb-image:hover img {
    transform: scale(1.1);
}

.more-images {
    flex: 1;
    height: 80px;
    border-radius: 10px;
    background: rgba(102, 126, 234, 0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    color: #667eea;
    border: 2px dashed #667eea;
}

.content-wrapper {
    padding: 40px;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.content-header {
    margin-bottom: 1rem;
}

.type-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 0.9rem;
    font-weight: 600;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

.content-title {
    font-size: 2.2rem;
    font-weight: 700;
    color: #2d3748;
    margin-bottom: 1.5rem;
    line-height: 1.3;
}

.content-text {
    font-size: 1.1rem;
    line-height: 1.8;
    color: #4a5568;
    margin-bottom: 2rem;
}

.content-text p {
    margin-bottom: 1rem;
}

.metadata-info {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 15px;
    background: #f7fafc;
    border-radius: 12px;
    border-left: 4px solid #667eea;
    flex: 1;
    min-width: 200px;
}

.meta-icon {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 0.9rem;
}

.meta-content {
    display: flex;
    flex-direction: column;
}

.meta-label {
    font-size: 0.85rem;
    color: #718096;
    margin-bottom: 2px;
}

.meta-value {
    font-weight: 600;
    color: #2d3748;
}

.section-divider {
    position: relative;
    margin: 60px 0;
    text-align: center;
}

.divider-line {
    height: 2px;
    background: linear-gradient(90deg, transparent, #e2e8f0, transparent);
}

.divider-icon {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: white;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #cbd5e0;
}

/* Timeline Section */
.timeline-section {
    padding: 100px 0;
    background: white;
}

.section-header {
    text-align: center;
    margin-bottom: 80px;
}

.section-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: #2d3748;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 15px;
}

.section-title i {
    color: #667eea;
}

.section-subtitle {
    font-size: 1.2rem;
    color: #718096;
}

.timeline-wrapper {
    position: relative;
    max-width: 1000px;
    margin: 0 auto;
}

.timeline-line {
    position: absolute;
    left: 50%;
    top: 0;
    bottom: 0;
    width: 4px;
    background: linear-gradient(180deg, #667eea, #764ba2);
    transform: translateX(-50%);
    border-radius: 2px;
}

.timeline-item {
    position: relative;
    margin-bottom: 60px;
}

.timeline-marker {
    position: absolute;
    left: 50%;
    top: 30px;
    transform: translateX(-50%);
    z-index: 2;
}

.marker-inner {
    width: 20px;
    height: 20px;
    background: white;
    border: 4px solid #667eea;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.2);
}

.marker-inner i {
    color: #667eea;
    font-size: 6px;
}

.timeline-card {
    width: 45%;
    background: white;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.timeline-item.left .timeline-card {
    margin-right: 55%;
}

.timeline-item.right .timeline-card {
    margin-left: 55%;
}

.timeline-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
}

.card-header {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    padding: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.card-title {
    margin: 0;
    font-size: 1.2rem;
    font-weight: 600;
}

.card-year {
    background: rgba(255, 255, 255, 0.2);
    padding: 4px 12px;
    border-radius: 15px;
    font-size: 0.9rem;
    font-weight: 600;
}

.card-content {
    padding: 20px;
}

.card-content p {
    margin: 0;
    color: #4a5568;
    line-height: 1.6;
}

/* CTA Section */
.cta-section {
    position: relative;
    padding: 100px 0;
    overflow: hidden;
}

.cta-background {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
    opacity: 0.9;
}

.cta-background::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.1'%3E%3Ccircle cx='30' cy='30' r='2'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
}

.cta-content {
    position: relative;
    z-index: 2;
    color: white;
}

.cta-title {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 1rem;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}

.cta-text {
    font-size: 1.2rem;
    opacity: 0.9;
    margin-bottom: 2rem;
}

.cta-button {
    position: relative;
    display: inline-block;
    padding: 15px 40px;
    background: white;
    color: #667eea;
    text-decoration: none;
    border-radius: 50px;
    font-weight: 600;
    font-size: 1.1rem;
    transition: all 0.3s ease;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
}

.cta-button:hover {
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
}

.btn-text {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    gap: 10px;
}

.btn-overlay {
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #667eea, #764ba2);
    transition: left 0.3s ease;
    z-index: 1;
}

.cta-button:hover .btn-overlay {
    left: 0;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 100px 20px;
}

.empty-icon {
    font-size: 5rem;
    color: #e2e8f0;
    margin-bottom: 2rem;
}

.empty-title {
    font-size: 1.8rem;
    color: #4a5568;
    margin-bottom: 1rem;
}

.empty-text {
    color: #718096;
    font-size: 1.1rem;
}

/* Animations */
@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes scroll {
    0% { opacity: 1; top: 8px; }
    50% { opacity: 0.5; top: 24px; }
    100% { opacity: 1; top: 8px; }
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .hero-title {
        font-size: 2.5rem;
    }

    .hero-subtitle {
        font-size: 1.1rem;
    }

    .history-card.reverse .row {
        flex-direction: column;
    }

    .content-wrapper {
        padding: 30px 20px;
    }

    .content-title {
        font-size: 1.8rem;
    }

    .main-image {
        height: 300px;
        margin: 15px;
    }

    .meta-item {
        min-width: 100%;
    }

    .timeline-line {
        left: 30px;
    }

    .timeline-marker {
        left: 30px;
    }

    .timeline-card {
        width: calc(100% - 80px);
        margin-left: 80px !important;
        margin-right: 0 !important;
    }

    .section-title {
        font-size: 2rem;
        flex-direction: column;
        gap: 10px;
    }

    .cta-title {
        font-size: 2rem;
    }

    .cta-button {
        padding: 12px 30px;
        font-size: 1rem;
    }
}

@media (max-width: 576px) {
    .hero-title {
        font-size: 2rem;
    }

    .content-title {
        font-size: 1.5rem;
    }

    .additional-images {
        flex-direction: column;
        gap: 8px;
    }

    .thumb-image {
        height: 60px;
    }

    .more-images {
        height: 60px;
    }

    .timeline-card {
        width: calc(100% - 60px);
        margin-left: 60px !important;
    }

    .card-header {
        flex-direction: column;
        gap: 10px;
        align-items: flex-start;
    }
}
</style>

<!-- AOS Animation Library -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 800,
        easing: 'ease-in-out',
        offset: 100,
        once: true
    });

    // Smooth scroll for hero scroll indicator
    document.querySelector('.scroll-indicator')?.addEventListener('click', function() {
        document.querySelector('.history-content').scrollIntoView({
            behavior: 'smooth'
        });
    });
</script>

@endsection
