@extends('layouts.app')

@section('title', '{{ $devotion->title }} - Jemaat GPM Souhuru')

@section('content')
<!-- Detail Renungan -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card p-4">
                    <div class="text-center mb-4">
                        <h2 class="fw-bold mb-2">
                            <i class="fas fa-book-open me-2"></i>{{ $devotion->title }}
                        </h2>
                        <p class="text-muted mb-0">
                            <i class="fas fa-calendar me-1"></i>{{ $devotion->formatted_devotion_date }}
                        </p>
                    </div>
                    <div class="mb-4">
                        <h5><i class="fas fa-quote-left me-2"></i>Firman Tuhan:</h5>
                        <p class="fst-italic lead">"{{ $devotion->bible_verse }}"</p>
                    </div>
                    <div class="mb-4">
                        <h5><i class="fas fa-heart me-2"></i>Renungan:</h5>
                        <div>{!! $devotion->content !!}</div>
                    </div>
                    @if($devotion->prayer)
                    <div class="mb-4">
                        <h5><i class="fas fa-praying-hands me-2"></i>Doa:</h5>
                        <p class="fst-italic">{!! $devotion->prayer !!}</p>
                    </div>
                    @endif
                    <!-- Navigasi Renungan -->
                    <div class="d-flex justify-content-between mt-5">
                        @if($previousDevotion)
                        <a href="{{ route('devotions.show', $previousDevotion->id) }}" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left me-2"></i>Renungan Sebelumnya
                        </a>
                        @else
                        <div></div>
                        @endif
                        @if($nextDevotion)
                        <a href="{{ route('devotions.show', $nextDevotion->id) }}" class="btn btn-outline-primary">
                            Renungan Berikutnya<i class="fas fa-arrow-right ms-2"></i>
                        </a>
                        @else
                        <div></div>
                        @endif
                    </div>
                    <!-- Kembali ke Daftar -->
                    <div class="text-center mt-4">
                        <a href="{{ route('devotions.index') }}" class="btn btn-primary">
                            <i class="fas fa-list me-2"></i>Kembali ke Daftar Renungan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
