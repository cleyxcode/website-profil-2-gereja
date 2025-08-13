@extends('layouts.app')

@section('title', 'Kontak - GPM SOUHURU')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h1 class="display-4 fw-bold mb-4">
                    <i class="fas fa-envelope me-3"></i>Kontak Kami
                </h1>
                <p class="lead mb-0">Hubungi dan kunjungi gereja kami</p>
            </div>
        </div>
    </div>
</section>

<!-- Contact Content -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="row g-4">
                    <!-- Contact Info -->
                    <div class="col-lg-6">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body p-4 p-lg-5">
                                <h3 class="fw-bold mb-4">
                                    <i class="fas fa-church me-2"></i>{{ $contact->church_name ?? 'GPM SOUHURU' }}
                                </h3>

                                @if($contact->address)
                                <div class="contact-item mb-4">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <div>
                                        <h5 class="fw-bold mb-2">Alamat</h5>
                                        <p class="mb-0">{{ $contact->address }}</p>
                                    </div>
                                </div>
                                @endif

                                @if($contact->phone)
                                <div class="contact-item mb-4">
                                    <i class="fas fa-phone-alt"></i>
                                    <div>
                                        <h5 class="fw-bold mb-2">Telepon</h5>
                                        <a href="{{ $contact->phone_link }}" class="text-decoration-none">
                                            {{ $contact->formatted_phone }}
                                        </a>
                                    </div>
                                </div>
                                @endif

                                @if($contact->whatsapp)
                                <div class="contact-item mb-4">
                                    <i class="fab fa-whatsapp"></i>
                                    <div>
                                        <h5 class="fw-bold mb-2">WhatsApp</h5>
                                        <a href="{{ $contact->whatsapp_link }}" target="_blank" class="text-decoration-none">
                                            {{ $contact->whatsapp }}
                                        </a>
                                    </div>
                                </div>
                                @endif

                                @if($contact->email)
                                <div class="contact-item mb-4">
                                    <i class="fas fa-envelope"></i>
                                    <div>
                                        <h5 class="fw-bold mb-2">Email</h5>
                                        <a href="{{ $contact->email_link }}" class="text-decoration-none">
                                            {{ $contact->email }}
                                        </a>
                                    </div>
                                </div>
                                @endif

                                <hr class="my-4">

                                <h5 class="fw-bold mb-3">
                                    <i class="fas fa-clock me-2"></i>Jam Pelayanan
                                </h5>
                                <ul class="list-unstyled">
                                    <li class="mb-2 d-flex justify-content-between">
                                        <span>Ibadah Minggu</span>
                                        <span class="fw-medium">08:00 - 12:00 WIT</span>
                                    </li>
                                    <li class="mb-2 d-flex justify-content-between">
                                        <span>Ibadah Pemuda</span>
                                        <span class="fw-medium">Jumat 18:00 WIT</span>
                                    </li>
                                    <li class="mb-2 d-flex justify-content-between">
                                        <span>Sekolah Minggu</span>
                                        <span class="fw-medium">Minggu 09:00 WIT</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Google Maps -->
                    <div class="col-lg-6">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body p-0">
                                @if($contact->google_maps_embed)
                                    {!! $contact->clean_google_maps_embed !!}
                                @else
                                    <div class="d-flex align-items-center justify-content-center bg-light" style="height: 100%; min-height: 300px;">
                                        <div class="text-center p-4">
                                            <i class="fas fa-map-marked-alt text-muted mb-3" style="font-size: 3rem;"></i>
                                            <h4 class="text-muted">Peta Lokasi</h4>
                                            <p class="text-muted">Peta lokasi gereja akan ditampilkan di sini</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center mb-5">
                <h2 class="section-title">
                    <i class="fas fa-paper-plane me-2"></i>Kirim Pesan
                </h2>
                <p class="text-muted">Hubungi kami melalui form berikut</p>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 p-lg-5">
                        <form id="contactForm">
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label for="name" class="form-label">Nama Lengkap</label>
                                    <input type="text" class="form-control" id="name" required>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" required>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label for="subject" class="form-label">Subjek</label>
                                <input type="text" class="form-control" id="subject" required>
                            </div>
                            <div class="mb-4">
                                <label for="message" class="form-label">Pesan</label>
                                <textarea class="form-control" id="message" rows="5" required></textarea>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-paper-plane me-2"></i>Kirim Pesan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* Override the hero-section from layout to prevent conflicts */
.hero-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 80px 0 60px 0; /* Reduced bottom padding */
    text-align: center;
    margin-bottom: 0; /* Ensure no extra margin */
}

/* Ensure sections don't have excessive spacing */
section {
    margin-bottom: 0;
}

.contact-item {
    display: flex;
    align-items: flex-start;
    margin-bottom: 1.5rem;
    padding: 1rem;
    border-radius: 0.5rem;
    transition: all 0.3s ease;
}

.contact-item:hover {
    background-color: rgba(102, 126, 234, 0.05);
}

.contact-item i {
    width: 24px;
    font-size: 1.2rem;
    margin-right: 1rem;
    margin-top: 0.3rem;
    color: #667eea;
}

.contact-item a {
    color: #2c3e50;
    transition: color 0.3s ease;
}

.contact-item a:hover {
    color: #667eea;
    text-decoration: none;
}

.section-title {
    color: #2c3e50;
    font-weight: bold;
    margin-bottom: 30px;
}

/* Ensure consistent spacing */
.py-5 {
    padding-top: 3rem !important;
    padding-bottom: 3rem !important;
}

/* Fix any potential margin issues */
.bg-light {
    margin-bottom: 0 !important;
}

/* Responsive adjustments */
@media (max-width: 767.98px) {
    .hero-section {
        padding: 60px 0 40px 0; /* Further reduced on mobile */
    }

    .display-4 {
        font-size: 2.2rem;
    }

    .contact-item {
        padding: 0.75rem;
    }

    .py-5 {
        padding-top: 2rem !important;
        padding-bottom: 2rem !important;
    }
}

/* Ensure footer sticks properly without extra space */
body {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

main {
    flex: 1;
}
</style>

<script>
document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();
    alert('Pesan Anda telah terkirim! Kami akan segera menghubungi Anda.');
    this.reset();
});
</script>
@endsection
