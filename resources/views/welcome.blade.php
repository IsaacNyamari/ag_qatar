@extends('layouts.user-interface')

@section('title', 'Home')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section position-relative overflow-hidden mt-0">
        <div class="container position-relative" style="z-index: 2;">
            <div class="row align-items-center min-vh-80 py-lg-5">
                <div class="col-lg-7">
                    <div class="hero-content py-5">
                        <h6 class="text-white fw-semibold mb-3">Welcome to Grace Community Church</h6>
                        <h1 class="display-3 text-danger fw-bold mb-4">Growing Together in <span
                                class="text-white">Faith</span> & <span class="text-success">Love</span></h1>
                        <p class="lead text-white mb-4">
                            A vibrant community of believers dedicated to worship, fellowship,
                            and serving our Lord Jesus Christ. Join us as we grow together in grace.
                        </p>
                        <div class="d-flex flex-wrap gap-3 mt-4">
                            <a href="#" class="btn btn-info btn-lg px-4">
                                <i class="fas fa-church me-2"></i>Learn More
                            </a>
                            <a href="#" class="btn btn-outline-info btn-lg px-4">
                                <i class="fas fa-video me-2"></i>Watch Live
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="hero-overlay"></div>
        <div class="hero-image"
            style="background-image: url('https://images.unsplash.com/photo-1509023464722-18d996393ca8?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80');">
        </div>
    </section>

    <!-- Service Times -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="card service-time-card border-0 shadow-sm h-100">
                        <div class="card-body text-center p-4">
                            <div class="service-icon mb-3">
                                <i class="fas fa-sun text-primary fa-2x"></i>
                            </div>
                            <h3 class="h5 mb-3">Sunday Service</h3>
                            <p class="text-muted mb-2">9:00 AM - 10:30 AM</p>
                            <p class="mb-3">Worship & Communion</p>
                            <a href="#" class="btn btn-outline-primary">Join Us</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card service-time-card border-0 shadow-sm h-100">
                        <div class="card-body text-center p-4">
                            <div class="service-icon mb-3">
                                <i class="fas fa-bible text-primary fa-2x"></i>
                            </div>
                            <h3 class="h5 mb-3">Bible Study</h3>
                            <p class="text-muted mb-2">Wednesday 7:00 PM</p>
                            <p class="mb-3">Mid-week Fellowship</p>
                            <a href="#" class="btn btn-outline-primary">Learn More</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card service-time-card border-0 shadow-sm h-100">
                        <div class="card-body text-center p-4">
                            <div class="service-icon mb-3">
                                <i class="fas fa-users text-primary fa-2x"></i>
                            </div>
                            <h3 class="h5 mb-3">Youth Gathering</h3>
                            <p class="text-muted mb-2">Friday 6:30 PM</p>
                            <p class="mb-3">Ages 13-18</p>
                            <a href="#" class="btn btn-outline-primary">Get Involved</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Upcoming Events -->
    <section class="py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 mb-3">Events</span>
                    <h2 class="display-5 fw-bold mb-3">Upcoming Events</h2>
                    <p class="text-muted">Join us for special gatherings and community activities</p>
                </div>
            </div>

            <div class="row g-4">
                @php
                    $events = [
                        [
                            'title' => 'Community Picnic',
                            'description' => 'Join us for food, games, and fellowship in the church park.',
                            'date' => now()->addDays(5),
                            'time' => '11:00 AM',
                            'category' => 'Fellowship',
                            'image' =>
                                'https://images.unsplash.com/photo-1547891654-e66ed7ebb968?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                        ],
                        [
                            'title' => 'Sunday Worship Service',
                            'description' => 'Special guest speaker: Pastor John Smith from New Hope Ministry.',
                            'date' => now()->addDays(7),
                            'time' => '9:00 AM',
                            'category' => 'Worship',
                            'image' =>
                                'https://images.unsplash.com/photo-1511895426328-dc8714191300?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                        ],
                        [
                            'title' => 'Youth Night',
                            'description' => 'Special youth night with worship, games, and Bible study.',
                            'date' => now()->addDays(10),
                            'time' => '6:30 PM',
                            'category' => 'Youth',
                            'image' =>
                                'https://images.unsplash.com/photo-1523580494863-6f3031224c94?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                        ],
                    ];
                @endphp

                @for ($i = 0; $i < 3; $i++)
                    <div class="col-md-4">
                        <div class="card event-card border-0 shadow-sm h-100">
                            <div class="card-img-top position-relative">
                                <img src="{{ $events[$i]['image'] }}" class="img-fluid rounded-top"
                                    alt="{{ $events[$i]['title'] }}" style="height: 200px; width: 100%; object-fit: cover;">
                                <div class="event-date position-absolute top-0 start-0 bg-primary text-white p-3">
                                    <div class="day">{{ $events[$i]['date']->format('d') }}</div>
                                    <div class="month">{{ $events[$i]['date']->format('M') }}</div>
                                </div>
                            </div>
                            <div class="card-body p-4">
                                <span class="badge bg-light text-dark mb-2">{{ $events[$i]['category'] }}</span>
                                <h3 class="h5 mb-3">{{ $events[$i]['title'] }}</h3>
                                <p class="text-muted mb-3">{{ $events[$i]['description'] }}</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="text-muted small">
                                        <i class="fas fa-clock me-1"></i> {{ $events[$i]['time'] }}
                                    </div>
                                    <a href="#" class="btn btn-sm btn-primary">Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endfor
            </div>

            <div class="text-center mt-5">
                <a href="{{ route('events') }}" class="btn btn-outline-primary btn-lg">
                    View All Events <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Live Stream Section -->
    <section class="py-5 bg-dark text-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="p-lg-4">
                        <span class="badge bg-warning text-dark rounded-pill px-3 py-2 mb-3">Live Now</span>
                        <h2 class="display-5 fw-bold mb-4">Join Our Live Worship</h2>
                        <p class="lead mb-4">Can't join us in person? Participate in our live stream service from anywhere.
                        </p>
                        <div class="d-flex flex-wrap gap-3">
                            <a href="#" class="btn btn-primary btn-lg">
                                <i class="fas fa-play-circle me-2"></i> Watch Live
                            </a>
                            <a href="#" class="btn btn-outline-light btn-lg">
                                <i class="fas fa-headphones me-2"></i> Past Sermons
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="position-relative rounded overflow-hidden shadow-lg">
                        <img src="https://images.unsplash.com/photo-1475721027785-f74eccf877e2?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                            class="img-fluid" alt="Live Stream" style="height: 400px; width: 100%; object-fit: cover;">
                        <div class="position-absolute top-50 start-50 translate-middle">
                            <div class="play-btn rounded-circle bg-primary d-flex align-items-center justify-content-center"
                                style="width: 80px; height: 80px;">
                                <i class="fas fa-play fa-2x text-white"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Ministries Section -->
    <section class="py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 mb-3">Ministries</span>
                    <h2 class="display-5 fw-bold mb-3">Our Ministries</h2>
                    <p class="text-muted">Find your place to serve and grow</p>
                </div>
            </div>

            <div class="row g-4">
                @php
                    $ministries = [
                        [
                            'name' => 'Children\'s Ministry',
                            'icon' => 'child',
                            'description' =>
                                'Nurturing young hearts in faith through engaging activities and Bible stories',
                        ],
                        [
                            'name' => 'Youth Group',
                            'icon' => 'users',
                            'description' => 'Building strong foundations for teenagers through worship and fellowship',
                        ],
                        [
                            'name' => 'Women\'s Fellowship',
                            'icon' => 'female',
                            'description' => 'Empowering women through Bible study, prayer, and community support',
                        ],
                        [
                            'name' => 'Men\'s Ministry',
                            'icon' => 'male',
                            'description' => 'Equipping men to be spiritual leaders in their families and community',
                        ],
                        [
                            'name' => 'Music & Worship',
                            'icon' => 'music',
                            'description' => 'Leading the congregation in praise and worship through music',
                        ],
                        [
                            'name' => 'Outreach Program',
                            'icon' => 'hands-helping',
                            'description' => 'Serving our community through various outreach initiatives',
                        ],
                    ];
                @endphp

                @for ($i = 0; $i < 6; $i++)
                    <div class="col-md-4 col-lg-4">
                        <div class="ministry-card text-center p-4 h-100">
                            <div class="ministry-icon mb-4">
                                <i class="fas fa-{{ $ministries[$i]['icon'] }} fa-3x text-primary"></i>
                            </div>
                            <h3 class="h4 mb-3">{{ $ministries[$i]['name'] }}</h3>
                            <p class="text-muted mb-4">{{ $ministries[$i]['description'] }}</p>
                            <a href="#" class="btn btn-outline-primary">Explore</a>
                        </div>
                    </div>
                @endfor
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 mb-3">Testimonies</span>
                    <h2 class="display-5 fw-bold mb-3">What Our Members Say</h2>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-10 mx-auto">
                    <div class="testimonials-container">
                        @php
                            $testimonials = [
                                [
                                    'name' => 'Sarah Johnson',
                                    'role' => 'Member for 5 years',
                                    'content' =>
                                        'This church has been a true blessing to my family. The community here feels like home, and the teachings have transformed our lives.',
                                    'avatar' =>
                                        'https://images.unsplash.com/photo-1494790108755-2616b612b786?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80',
                                ],
                                [
                                    'name' => 'Michael Chen',
                                    'role' => 'Volunteer Leader',
                                    'content' =>
                                        'I\'ve grown so much spiritually since joining. The youth ministry has given me purpose and amazing friends who share my faith.',
                                    'avatar' =>
                                        'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80',
                                ],
                                [
                                    'name' => 'The Williams Family',
                                    'role' => 'New Members',
                                    'content' =>
                                        'We felt welcomed from day one. Our children love the Sunday school, and we\'ve found true fellowship here.',
                                    'avatar' =>
                                        'https://images.unsplash.com/photo-1511988617509-a57c8a288659?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80',
                                ],
                            ];
                        @endphp

                        <div class="row g-4">
                            @for ($i = 0; $i < 3; $i++)
                                <div class="col-md-4">
                                    <div class="testimonial-card p-4 h-100">
                                        <div class="quote-icon mb-4">
                                            <i class="fas fa-quote-left fa-2x text-primary opacity-25"></i>
                                        </div>
                                        <p class="mb-4">"{{ $testimonials[$i]['content'] }}"</p>
                                        <div class="d-flex align-items-center mt-auto">
                                            <img src="{{ $testimonials[$i]['avatar'] }}" class="rounded-circle me-3"
                                                width="60" height="60" alt="{{ $testimonials[$i]['name'] }}">
                                            <div>
                                                <h5 class="mb-1">{{ $testimonials[$i]['name'] }}</h5>
                                                <p class="text-muted mb-0">{{ $testimonials[$i]['role'] }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endfor
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-5 bg-primary text-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h2 class="display-6 fw-bold mb-3">Ready to Visit?</h2>
                    <p class="lead mb-0">We'd love to welcome you this Sunday!</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="#" class="btn btn-light btn-lg">
                        Plan Your Visit <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('styles')
    <style>
        .hero-section {
            min-height: 90vh;
            position: relative;
            background: linear-gradient(135deg, #1a365d 0%, #2d3748 100%);
        }

        .hero-image {
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            width: 50%;
            background-size: cover;
            background-position: center;
            clip-path: polygon(25% 0%, 100% 0%, 100% 100%, 0% 100%);
        }

        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.6);
        }

        .min-vh-80 {
            min-height: 80vh;
        }

        .service-time-card {
            transition: transform 0.3s ease;
            border-top: 4px solid #4361ee !important;
        }

        .service-time-card:hover {
            transform: translateY(-5px);
        }

        .service-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto;
            background: rgba(67, 97, 238, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .event-card {
            transition: transform 0.3s ease;
        }

        .event-card:hover {
            transform: translateY(-5px);
        }

        .event-date {
            border-radius: 0 0 8px 0;
            text-align: center;
            min-width: 70px;
        }

        .event-date .day {
            font-size: 1.5rem;
            font-weight: bold;
            line-height: 1;
        }

        .event-date .month {
            font-size: 0.875rem;
            text-transform: uppercase;
        }

        .ministry-card {
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .ministry-card:hover {
            border-color: #4361ee;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .testimonial-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .play-btn {
            transition: transform 0.3s ease;
            cursor: pointer;
        }

        .play-btn:hover {
            transform: scale(1.1);
        }

        .text-primary {
            color: #4361ee !important;
        }

        .btn-primary {
            background-color: #4361ee;
            border-color: #4361ee;
        }

        .btn-primary:hover {
            background-color: #3a56d4;
            border-color: #3a56d4;
        }

        .btn-outline-primary {
            color: #4361ee;
            border-color: #4361ee;
        }

        .btn-outline-primary:hover {
            background-color: #4361ee;
            border-color: #4361ee;
        }

        @media (max-width: 768px) {
            .hero-image {
                display: none;
            }

            .hero-section {
                min-height: 70vh;
            }

            .display-3 {
                font-size: 2.5rem;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Simple hover effects
            const cards = document.querySelectorAll('.service-time-card, .event-card, .ministry-card');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transition = 'transform 0.3s ease, box-shadow 0.3s ease';
                });
            });

            // Play button animation
            const playBtn = document.querySelector('.play-btn');
            if (playBtn) {
                playBtn.addEventListener('click', function() {
                    alert(
                        'This would start the live stream. In a real application, this would embed a video player.'
                        );
                });
            }
        });
    </script>
@endpush
