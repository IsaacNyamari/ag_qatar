@extends('layouts.user-interface')

@section('title', 'Sermons & Messages')

@section('content')
    <!-- Hero Section -->
    <section class="sermons-hero py-5 bg-primary text-white">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="display-4 fw-bold mb-4">Sermons & Messages</h1>
                    <p class="lead mb-4">Listen to biblical teaching that transforms lives and strengthens faith</p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="#" class="btn btn-light btn-lg">
                            <i class="fas fa-podcast me-2"></i>Subscribe to Podcast
                        </a>
                        <a href="#" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-download me-2"></i>Download App
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 text-center">
                    <div class="sermon-stats p-4 bg-white rounded text-dark">
                        <h3 class="h2 fw-bold text-primary">250+</h3>
                        <p class="mb-0">Messages Available</p>
                        <hr class="my-3">
                        <h3 class="h2 fw-bold text-primary">10K+</h3>
                        <p class="mb-0">Monthly Listeners</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Sermon -->
    <section class="py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <span class="badge bg-primary rounded-pill px-3 py-2 mb-3">Featured Message</span>
                    <h2 class="display-5 fw-bold mb-3">This Week's Sermon</h2>
                </div>
            </div>

            <div class="row g-5 align-items-center">
                @php
                    $featuredSermon = \App\Models\Sermon::latest()->first();
                @endphp
                <div class="col-lg-6">
                    <div class="featured-sermon-card rounded shadow-lg overflow-hidden">
                        <div class="sermon-image position-relative">
                            <img src="{{ $featuredSermon->thumbnail }}" class="img-fluid" alt="Featured Sermon"
                                style="height: 350px; width: 100%; object-fit: cover;">
                            <div class="position-absolute top-0 start-0 bg-primary text-white p-3">
                                <div class="sermon-date">
                                    <div class="day fw-bold">15</div>
                                    <div class="month">JAN</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="sermon-details">
                        <h3 class="h2 fw-bold mb-3">{{ $featuredSermon->title }}</h3>
                        <div class="sermon-meta mb-4">
                            <span
                                class="badge bg-primary-subtle text-primary me-2">{{ $featuredSermon->book . ' ' . $featuredSermon->verse_start . ':' . $featuredSermon->verse_end }}</span>
                            <span class="text-muted me-3">
                                <i class="fas fa-user me-1"></i> {{ $featuredSermon->speaker_id ?? 'Pastor John' }}
                            </span>
                            <span class="text-muted">
                                <i class="fas fa-clock me-1"></i> {{ $featuredSermon->duration / 60 . 'min' }}
                            </span>
                        </div>
                        <p class="lead mb-4">
                            {!! $featuredSermon->description !!}
                        </p>

                        <div class="audio-player mb-4">
                            <div class="d-flex align-items-center mb-3">
                                <button class="btn btn-primary rounded-circle me-3">
                                    <i class="fas fa-play"></i>
                                </button>
                                <div class="progress flex-grow-1" style="height: 8px;">
                                    <div class="progress-bar" role="progressbar" style="width: 30%"></div>
                                </div>
                                <span class="ms-3 text-muted">22:45 / 45:00</span>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-3">
                            <a href="#" class="btn btn-primary btn-lg">
                                <i class="fas fa-play-circle me-2"></i>Listen Now
                            </a>
                            <a href="#" class="btn btn-outline-primary btn-lg">
                                <i class="fas fa-download me-2"></i>Download
                            </a>
                            <a href="#" class="btn btn-outline-secondary btn-lg">
                                <i class="fas fa-share-alt me-2"></i>Share
                            </a>
                        </div>

                        <div class="mt-4">
                            <h5 class="mb-3">Sermon Notes</h5>
                            <ul class="list-unstyled">
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Understanding God's grace
                                </li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Finding strength in
                                    weakness</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Practical applications for
                                    daily life</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Recent Sermons -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="display-5 fw-bold mb-3">Recent Messages</h2>
                    <p class="text-muted">Browse our latest teachings</p>
                </div>
            </div>

            <div class="row g-4">
                {{-- @php
                $sermons = [
                    [
                        'title' => 'Walking in Faith',
                        'scripture' => 'Hebrews 11:1-6',
                        'speaker' => 'Pastor John Smith',
                        'date' => now()->subDays(2),
                        'duration' => '38 min',
                        'image' => 'https://images.unsplash.com/photo-1511895426328-dc8714191300?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                        'series' => 'Foundations of Faith'
                    ],
                    [
                        'title' => 'The Joy of Giving',
                        'scripture' => '2 Corinthians 9:6-8',
                        'speaker' => 'Guest Speaker',
                        'date' => now()->subDays(9),
                        'duration' => '42 min',
                        'image' => 'https://images.unsplash.com/photo-1541557435984-1c79685a082b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                        'series' => 'Generosity Series'
                    ],
                    [
                        'title' => 'Overcoming Fear',
                        'scripture' => '2 Timothy 1:7',
                        'speaker' => 'Pastor John Smith',
                        'date' => now()->subDays(16),
                        'duration' => '35 min',
                        'image' => 'https://images.unsplash.com/photo-1512034400317-de97a5e9d4a6?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                        'series' => 'Spiritual Warfare'
                    ],
                    [
                        'title' => 'Love Your Neighbor',
                        'scripture' => 'Matthew 22:39',
                        'speaker' => 'Michael Chen',
                        'date' => now()->subDays(23),
                        'duration' => '40 min',
                        'image' => 'https://images.unsplash.com/photo-1501281664005-6e5cc1767f73?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                        'series' => 'Community Focus'
                    ],
                    [
                        'title' => 'The Power of Prayer',
                        'scripture' => 'James 5:16',
                        'speaker' => 'Pastor John Smith',
                        'date' => now()->subDays(30),
                        'duration' => '48 min',
                        'image' => 'https://images.unsplash.com/photo-1531259683007-016a7b628fc3?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                        'series' => 'Prayer Series'
                    ],
                    [
                        'title' => 'Forgiveness & Healing',
                        'scripture' => 'Colossians 3:13',
                        'speaker' => 'Sarah Johnson',
                        'date' => now()->subDays(37),
                        'duration' => '39 min',
                        'image' => 'https://images.unsplash.com/photo-1544725176-7c40e5a71c5e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                        'series' => 'Heart Matters'
                    ]
                ];
            @endphp --}}

                @foreach ($sermons as $sermons)
                    <div class="col-lg-4 col-md-6">
                        <div class="card sermon-card border-0 shadow-sm h-100">
                            <div class="position-relative">
                                <img src="{{ $sermons['thumbnail'] }}" class="card-img-top" alt="{{ $sermons['title'] }}"
                                    style="height: 200px; object-fit: cover;">
                                {{-- <div class="position-absolute top-0 end-0 m-3">
                                    <span class="badge bg-primary">{{ $sermons['duration'] }}</span>
                                </div> --}}
                            </div>
                            <div class="card-body p-4">
                                <h4 class="h5">{{ $sermons['title'] }}</h4>
                                <span class="badge bg-light text-dark ">Series: {{ $sermons['series']['title'] }}</span>
                                <p class="text-muted mb-2">
                                    <i class="fas fa-book-bible me-1"></i> {{ $sermons['scripture'] }}
                                </p>
                                <div class="d-flex justify-content-between align-items-center mt-4">
                                    <div>
                                        <p class="mb-0 small text-muted">
                                            <i class="fas fa-user me-1"></i> {{ $sermons['speaker'] }}
                                        </p>
                                        <p class="mb-0 small text-muted">
                                            <i class="fas fa-calendar me-1"></i>
                                            {{ $sermons['created_at']->format('M d, Y') }}
                                        </p>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('sermons.show', $sermons->slug) }}"
                                            class="btn btn-sm btn-outline-secondary">
                                            View Sermon <i class="fas fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-5">
                <a href="#" class="btn btn-primary btn-lg">
                    View All Sermons <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Sermon Series -->
    <section class="py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="display-5 fw-bold mb-3">Sermon Series</h2>
                    <p class="text-muted">Explore teaching series on specific topics</p>
                </div>
            </div>

            <div class="row g-4">
                @php
                    $sermonSeries = \App\Models\SermonSeries::all();
                @endphp

                @foreach ($sermonSeries as $series)
                    <div class="col-md-3">
                        <div class="series-card text-center p-4 rounded shadow-sm border-0 h-100">
                            <div class="series-icon mb-4">
                                <div class="rounded-circle p-4 bg-{{ $series['color'] }}-subtle d-inline-flex">
                                    <i class="fas fa-book fa-2x text-{{ $series['color'] }}"></i>
                                </div>
                            </div>
                            <h4 class="h5 mb-2">{{ $series['title'] }}</h4>
                            <p class="text-muted mb-3">{{ $series['count'] }}</p>
                            <a href="#" class="btn btn-outline-{{ $series['color'] }}">Explore Series</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection

@push('styles')
    <style>
        .sermons-hero {
            background: linear-gradient(135deg, #4361ee 0%, #3a56d4 100%);
        }

        .sermon-stats {
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .sermon-card {
            transition: transform 0.3s ease;
        }

        .sermon-card:hover {
            transform: translateY(-5px);
        }

        .sermon-date {
            text-align: center;
            line-height: 1;
        }

        .sermon-date .day {
            font-size: 1.5rem;
        }

        .sermon-date .month {
            font-size: 0.875rem;
            text-transform: uppercase;
        }

        .bg-primary-subtle {
            background-color: rgba(67, 97, 238, 0.1) !important;
        }

        .bg-success-subtle {
            background-color: rgba(72, 187, 120, 0.1) !important;
        }

        .bg-info-subtle {
            background-color: rgba(6, 182, 212, 0.1) !important;
        }

        .bg-warning-subtle {
            background-color: rgba(251, 191, 36, 0.1) !important;
        }

        .btn-outline-success {
            color: #48bb78;
            border-color: #48bb78;
        }

        .btn-outline-info {
            color: #06b6d4;
            border-color: #06b6d4;
        }

        .btn-outline-warning {
            color: #fbbf24;
            border-color: #fbbf24;
        }

        .series-card {
            transition: all 0.3s ease;
        }

        .series-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1) !important;
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Audio player functionality
            const playBtn = document.querySelector('.audio-player .btn');
            const progressBar = document.querySelector('.audio-player .progress-bar');

            if (playBtn) {
                let isPlaying = false;

                playBtn.addEventListener('click', function() {
                    isPlaying = !isPlaying;
                    this.innerHTML = isPlaying ?
                        '<i class="fas fa-pause"></i>' :
                        '<i class="fas fa-play"></i>';

                    if (isPlaying) {
                        // Simulate audio playback
                        let progress = 30;
                        const interval = setInterval(() => {
                            if (progress >= 100) {
                                clearInterval(interval);
                                isPlaying = false;
                                playBtn.innerHTML = '<i class="fas fa-play"></i>';
                                progressBar.style.width = '30%';
                            } else {
                                progress += 0.5;
                                progressBar.style.width = progress + '%';
                            }
                        }, 100);
                    }
                });
            }
        });
    </script>
@endpush
