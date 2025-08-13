<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Informasi Gereja')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .navbar-brand {
            font-weight: bold;
            color: #2c3e50 !important;
            white-space: nowrap;
        }

        /* Responsive navbar fixes */
        @media (max-width: 991.98px) {
            .navbar-brand span {
                font-size: 0.9rem;
            }
            .navbar-nav {
                margin-top: 10px;
            }
            .nav-link {
                padding: 8px 15px !important;
            }
        }

        @media (min-width: 992px) {
            .navbar-nav .nav-link {
                white-space: nowrap;
            }
        }

        /* Prevent text wrapping in nav items */
        .nav-text {
            display: inline-block;
        }
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 100px 0;
            text-align: center;
        }
        .card {
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .section-title {
            color: #2c3e50;
            font-weight: bold;
            margin-bottom: 30px;
        }
        .devotion-card {
            background: linear-gradient(45deg, #f093fb 0%, #f5576c 100%);
            color: white;
            border-radius: 15px;
        }
        .footer {
            background-color: #2c3e50;
            color: white;
            padding: 40px 0;
        }
        .navbar-nav .nav-link {
            font-weight: 500;
            margin: 0 10px;
            color: #2c3e50 !important;
        }
        .navbar-nav .nav-link:hover {
            color: #667eea !important;
        }
        .navbar-nav .nav-link.active {
            color: #667eea !important;
            font-weight: 600;
        }
        .dropdown-menu {
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .dropdown-item:hover {
            background-color: #f8f9fa;
            color: #667eea;
        }
        .footer-link {
            color: #bdc3c7 !important;
            text-decoration: none !important;
            transition: color 0.3s ease;
        }
        .footer-link:hover {
            color: #ecf0f1 !important;
        }
        .contact-item {
            margin-bottom: 10px;
            display: flex;
            align-items: flex-start;
        }
        .contact-item i {
            width: 20px;
            margin-right: 10px;
            margin-top: 2px;
            flex-shrink: 0;
        }
        .contact-item span,
        .contact-item a {
            flex: 1;
            word-break: break-word;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
                <i class="fas fa-church me-2"></i>
                <span class="d-none d-sm-inline">
                    @if(isset($churchContact) && $churchContact)
                        {{ $churchContact->church_name }}
                    @else
                         GPM SOUHURU
                    @endif
                </span>
                <span class="d-sm-none">
                    Gereja LR & I
                </span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">
                            <i class="fas fa-home me-1"></i>
                            <span class="nav-text">Beranda</span>
                        </a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->is('sejarah') || request()->is('visi-misi') || request()->is('info-*') || request()->is('struktur-majelis') ? 'active' : '' }}"
                           href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-users me-1"></i>
                            <span class="nav-text">Tentang </span>
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                            <li>
                                <a class="dropdown-item" href="{{ url('/sejarah') }}">
                                    <i class="fas fa-history me-2"></i>Sejarah
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ url('/visi-misi') }}">
                                    <i class="fas fa-bullseye me-2"></i>Visi & Misi
                                </a>
                            </li>
                             <li>
                                <a class="dropdown-item" href="{{ url('/tentang-jemaat') }}">
                                    <i class="fas fa-history me-2"></i>tentang jemaat
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ url('/info-lahai-roi') }}">
                                    <i class="fas fa-info-circle me-2"></i>Info Lahai Roi
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ url('/info-irene') }}">
                                    <i class="fas fa-info-circle me-2"></i>Info Irene
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ url('/struktur-majelis') }}">
                                    <i class="fas fa-sitemap me-2"></i>Majelis Dan Diaken
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('berita*') ? 'active' : '' }}" href="{{ url('/berita') }}">
                            <i class="fas fa-newspaper me-1"></i>
                            <span class="nav-text">Berita & Kegiatan</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('shk*') ? 'active' : '' }}" href="{{ url('/renungan') }}">
                            <i class="fas fa-book me-1"></i>
                            <span class="nav-text">Renungan Harian</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('galeri*') ? 'active' : '' }}" href="{{ url('/galeri') }}">
                            <i class="fas fa-images me-1"></i>
                            <span class="nav-text">Galeri</span>
                        </a>
                    </li>

                    {{-- <li class="nav-item">
                        <a class="nav-link {{ request()->is('unduhan*') ? 'active' : '' }}" href="{{ url('/unduhan') }}">
                            <i class="fas fa-download me-1"></i>
                            <span class="nav-text">Unduhan</span>
                        </a>
                    </li> --}}

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('sidi-baru*') ? 'active' : '' }}" href="{{ url('/sidi-members') }}">
                            <i class="fas fa-certificate me-1"></i>
                            <span class="nav-text">Sidi Baru</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('kontak*') ? 'active' : '' }}" href="{{ url('/kontak') }}">
                            <i class="fas fa-envelope me-1"></i>
                            <span class="nav-text">Kontak</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    @if(isset($churchContact) && $churchContact)
                        <h5>
                            <i class="fas fa-church me-2"></i>
                            {{ $churchContact->church_name }}
                        </h5>
                        <p>Melayani dengan kasih, membangun jemaat yang beriman dan berkarakter.</p>

                        @if($churchContact->address)
                            <div class="contact-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>{{ $churchContact->address }}</span>
                            </div>
                        @endif
                    @else
                        <h5><i class="fas fa-church me-2"></i>Gereja Lahai Roi & Irene</h5>
                        <p>Melayani dengan kasih, membangun jemaat yang beriman dan berkarakter.</p>
                    @endif
                </div>

                <div class="col-md-4 mb-4">
                    <h5><i class="fas fa-link me-2"></i>Tautan Cepat</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <a href="{{ url('/') }}" class="footer-link">
                                <i class="fas fa-home me-2"></i>Beranda
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ url('/berita') }}" class="footer-link">
                                <i class="fas fa-newspaper me-2"></i>Berita & Kegiatan
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ url('/renungan') }}" class="footer-link">
                                <i class="fas fa-book me-2"></i>SHK
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ url('/galeri') }}" class="footer-link">
                                <i class="fas fa-images me-2"></i>Galeri
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ url('/kontak') }}" class="footer-link">
                                <i class="fas fa-envelope me-2"></i>Kontak
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="col-md-4 mb-4">
                    <h5><i class="fas fa-phone me-2"></i>Kontak Kami</h5>

                    @if(isset($churchContact) && $churchContact)
                        @if($churchContact->email)
                            <div class="contact-item">
                                <i class="fas fa-envelope"></i>
                                <a href="{{ $churchContact->email_link }}" class="footer-link">
                                    {{ $churchContact->email }}
                                </a>
                            </div>
                        @endif

                        @if($churchContact->phone)
                            <div class="contact-item">
                                <i class="fas fa-phone"></i>
                                <a href="{{ $churchContact->phone_link }}" class="footer-link">
                                    {{ $churchContact->formatted_phone }}
                                </a>
                            </div>
                        @endif

                        @if($churchContact->whatsapp)
                            <div class="contact-item">
                                <i class="fab fa-whatsapp"></i>
                                <a href="{{ $churchContact->whatsapp_link }}" target="_blank" class="footer-link">
                                    {{ $churchContact->whatsapp }}
                                </a>
                            </div>
                        @endif
                    @else
                        <!-- Fallback contact info -->
                        <div class="contact-item">
                            <i class="fas fa-envelope"></i>
                            <a href="mailto:info@gereja.com" class="footer-link">info@gereja.com</a>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-phone"></i>
                            <a href="tel:+62123456789" class="footer-link">+62 123 456 789</a>
                        </div>
                        <div class="contact-item">
                            <i class="fab fa-whatsapp"></i>
                            <a href="https://wa.me/62123456789" target="_blank" class="footer-link">+62 123 456 789</a>
                        </div>
                    @endif
                </div>
            </div>

            <hr class="my-4">

            <div class="text-center">
                <p class="mb-0">&copy; {{ date('Y') }}
                    @if(isset($churchContact) && $churchContact)
                        {{ $churchContact->church_name }}
                    @else
                        Gereja Lahai Roi & Irene
                    @endif
                    . Semua hak dilindungi undang-undang.
                </p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
