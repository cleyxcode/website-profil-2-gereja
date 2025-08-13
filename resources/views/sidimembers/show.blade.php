@extends('layouts.app')

@section('title', '{{ $sidiMember->name }} - Jemaat GPM Souhuru')

@section('content')
<!-- Detail Anggota Sidi -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card p-4 shadow-sm">
                    <div class="row">
                        <!-- Foto Profil -->
                        <div class="col-lg-4 text-center mb-4">
                            <img src="{{ $sidiMember->photo_url }}" alt="{{ $sidiMember->name }}" class="img-fluid rounded-circle mb-3" style="width: 200px; height: 200px; object-fit: cover;">
                            <h4 class="fw-bold">{{ $sidiMember->name }}</h4>
                            <p class="text-muted mb-0">
                                <i class="fas fa-{{ $sidiMember->gender == 'male' ? 'mars' : 'venus' }} me-1"></i>{{ $sidiMember->gender_label }}
                            </p>
                        </div>
                        <!-- Informasi Detail -->
                        <div class="col-lg-8">
                            <h3 class="fw-bold mb-4">
                                <i class="fas fa-user me-2"></i>Informasi Anggota Sidi
                            </h3>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <h6><i class="fas fa-calendar me-2"></i>Tanggal Lahir</h6>
                                    <p>{{ $sidiMember->birth_date ? $sidiMember->birth_date->format('d M Y') : '-' }}</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <h6><i class="fas fa-map-marker-alt me-2"></i>Tempat Lahir</h6>
                                    <p>{{ $sidiMember->birth_place ?? '-' }}</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <h6><i class="fas fa-user-clock me-2"></i>Usia</h6>
                                    <p>{{ $sidiMember->age ? $sidiMember->age . ' tahun' : '-' }}</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <h6><i class="fas fa-home me-2"></i>Alamat</h6>
                                    <p>{{ $sidiMember->address ?? '-' }}</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <h6><i class="fas fa-calendar-check me-2"></i>Tanggal Sidi</h6>
                                    <p>{{ $sidiMember->sidi_date->format('d M Y') }}</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <h6><i class="fas fa-church me-2"></i>Tempat Sidi</h6>
                                    <p>{{ $sidiMember->sidi_location ?? '-' }}</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <h6><i class="fas fa-user-tie me-2"></i>Pendeta</h6>
                                    <p>{{ $sidiMember->pastor_name ?? '-' }}</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <h6><i class="fas fa-calendar-alt me-2"></i>Tahun Sidi</h6>
                                    <p>{{ $sidiMember->sidi_year }}</p>
                                </div>
                            </div>
                            <!-- Kembali ke Daftar -->
                            <div class="text-center mt-4">
                                <a href="{{ route('sidi-members.index') }}" class="btn btn-primary">
                                    <i class="fas fa-list me-2"></i>Kembali ke Daftar Anggota
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
