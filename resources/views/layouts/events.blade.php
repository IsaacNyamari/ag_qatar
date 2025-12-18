@extends('layouts.user-interface')

@section('title', 'Events')

@section('content')
<!-- Hero Section -->
<section class="events-hero py-5 bg-info text-white">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-8 mx-auto text-center">
                <h1 class="display-4 fw-bold mb-4">Upcoming Events</h1>
                <p class="lead mb-4">Join us for worship, fellowship, and community activities throughout the year.</p>
                <a href="#calendar" class="btn btn-light btn-lg">
                    <i class="fas fa-calendar-alt me-2"></i>View Calendar
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Featured Event -->
<section class="py-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto text-center">
                <span class="badge bg-info rounded-pill px-3 py-2 mb-3">Featured Event</span>
                <h2 class="display-5 fw-bold mb-3">Annual Church Picnic</h2>
            </div>
        </div>

        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <div class="featured-event-card rounded shadow-lg overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1547891654-e66ed7ebb968?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                         class="img-fluid" 
                         alt="Church Picnic"
                         style="height: 400px; width: 100%; object-fit: cover;">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="event-details">
                    <div class="event-meta mb-4">
                        <span class="badge bg-info-subtle text-info me-2">Family Event</span>
                        <span class="badge bg-info-subtle text-info me-2">Free Admission</span>
                        <span class="badge bg-info-subtle text-info">All Ages</span>
                    </div>
                    
                    <div class="event-info mb-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="event-icon me-3">
                                <i class="fas fa-calendar-day fa-2x text-info"></i>
                            </div>
                            <div>
                                <h5 class="h6 mb-1">Date & Time</h5>
                                <p class="mb-0">Saturday, June 15, 2024<br>11:00 AM - 4:00 PM</p>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-center mb-3">
                            <div class="event-icon me-3">
                                <i class="fas fa-map-marker-alt fa-2x text-info"></i>
                            </div>
                            <div>
                                <h5 class="h6 mb-1">Location</h5>
                                <p class="mb-0">Grace Community Park<br>123 Faith Avenue, Grace City</p>
                            </div>
                        </div>
                    </div>
                    
                    <p class="lead mb-4">
                        Join us for our annual church picnic! Enjoy delicious food, games for all ages, live music, 
                        and wonderful fellowship. This is a perfect opportunity to connect with our church family 
                        and invite friends to experience our community.
                    </p>
                    
                    <div class="event-features mb-4">
                        <h5 class="mb-3">What to Expect:</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <ul class="list-unstyled">
                                    <li class="mb-2"><i class="fas fa-check text-info me-2"></i> BBQ & Potluck Lunch</li>
                                    <li class="mb-2"><i class="fas fa-check text-info me-2"></i> Games & Activities</li>
                                    <li class="mb-2"><i class="fas fa-check text-info me-2"></i> Live Worship Music</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="list-unstyled">
                                    <li class="mb-2"><i class="fas fa-check text-info me-2"></i> Bounce House</li>
                                    <li class="mb-2"><i class="fas fa-check text-info me-2"></i> Face Painting</li>
                                    <li class="mb-2"><i class="fas fa-check text-info me-2"></i> Community Fellowship</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex flex-wrap gap-3">
                        <a href="#" class="btn btn-info btn-lg">
                            <i class="fas fa-calendar-plus me-2"></i>RSVP Now
                        </a>
                        <a href="#" class="btn btn-outline-info btn-lg">
                            <i class="fas fa-share-alt me-2"></i>Share Event
                        </a>
                        <a href="#" class="btn btn-outline-secondary btn-lg">
                            <i class="fas fa-download me-2"></i>Event Flyer
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Upcoming Events Grid -->
<section class="py-5 bg-light" id="calendar">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto text-center">
                <h2 class="display-5 fw-bold mb-3">All Upcoming Events</h2>
                <p class="text-muted">Browse and register for upcoming activities</p>
            </div>
        </div>

    
        <!-- Events Grid -->
        <div class="row g-4">
            @php
                $events = [
                    [
                        'title' => 'Men\'s Breakfast',
                        'date' => now()->addDays(3),
                        'time' => '8:00 AM',
                        'location' => 'Church Fellowship Hall',
                        'category' => 'Fellowship',
                        'description' => 'Monthly men\'s gathering for breakfast, prayer, and fellowship.',
                        'image' => 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                        'rsvp' => true
                    ],
                    [
                        'title' => 'Sunday Worship Service',
                        'date' => now()->addDays(7),
                        'time' => '9:00 AM & 11:00 AM',
                        'location' => 'Main Sanctuary',
                        'category' => 'Worship',
                        'description' => 'Join us for worship, communion, and biblical teaching.',
                        'image' => 'https://images.unsplash.com/photo-1511895426328-dc8714191300?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                        'rsvp' => false
                    ],
                    [
                        'title' => 'Women\'s Bible Study',
                        'date' => now()->addDays(10),
                        'time' => '7:00 PM',
                        'location' => 'Room 201',
                        'category' => 'Study',
                        'description' => 'Weekly Bible study and fellowship for women of all ages.',
                        'image' => 'https://images.unsplash.com/photo-1544725176-7c40e5a71c5e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                        'rsvp' => false
                    ],
                    [
                        'title' => 'Youth Night: Game Night',
                        'date' => now()->addDays(14),
                        'time' => '6:30 PM',
                        'location' => 'Youth Center',
                        'category' => 'Youth',
                        'description' => 'Fun games, worship, and message for middle & high school students.',
                        'image' => 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                        'rsvp' => true
                    ],
                    [
                        'title' => 'Community Food Drive',
                        'date' => now()->addDays(21),
                        'time' => '9:00 AM - 12:00 PM',
                        'location' => 'Church Parking Lot',
                        'category' => 'Outreach',
                        'description' => 'Collecting non-perishable food items for local families in need.',
                        'image' => 'https://images.unsplash.com/photo-1553901753-215db344677a?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                        'rsvp' => false
                    ],
                    [
                        'title' => 'Marriage Workshop',
                        'date' => now()->addDays(28),
                        'time' => '6:00 PM',
                        'location' => 'Fellowship Hall',
                        'category' => 'Family',
                        'description' => 'Practical tools for building strong, Christ-centered marriages.',
                        'image' => 'https://images.unsplash.com/photo-1515168833906-d2a3b82d5d72?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                        'rsvp' => true
                    ],
                    [
                        'title' => 'Children\'s Ministry Fair',
                        'date' => now()->addDays(35),
                        'time' => '10:00 AM - 2:00 PM',
                        'location' => 'Children\'s Wing',
                        'category' => 'Family',
                        'description' => 'Open house showcasing all our children\'s programs and activities.',
                        'image' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                        'rsvp' => false
                    ],
                    [
                        'title' => 'Worship Night',
                        'date' => now()->addDays(42),
                        'time' => '7:00 PM',
                        'location' => 'Main Sanctuary',
                        'category' => 'Worship',
                        'description' => 'Evening of extended worship, prayer, and communion.',
                        'image' => 'https://images.unsplash.com/photo-1509023464722-18d996393ca8?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                        'rsvp' => false
                    ],
                    [
                        'title' => 'Financial Peace Class',
                        'date' => now()->addDays(49),
                        'time' => '6:30 PM',
                        'location' => 'Room 105',
                        'category' => 'Study',
                        'description' => '9-week course on biblical principles of money management.',
                        'image' => 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                        'rsvp' => true
                    ]
                ];
            @endphp

            @for($i = 0; $i < 9; $i++)
            <div class="col-lg-4 col-md-6">
                <div class="card event-card border-0 shadow-sm h-100">
                    <div class="position-relative">
                        <img src="{{ $events[$i]['image'] }}" 
                             class="card-img-top" 
                             alt="{{ $events[$i]['title'] }}"
                             style="height: 200px; object-fit: cover;">
                        <div class="position-absolute top-0 start-0 m-3">
                            <span class="badge bg-info">{{ $events[$i]['category'] }}</span>
                        </div>
                        @if($events[$i]['rsvp'])
                        <div class="position-absolute top-0 end-0 m-3">
                            <span class="badge bg-warning">RSVP Required</span>
                        </div>
                        @endif
                        <div class="position-absolute bottom-0 start-0 w-100 p-3 text-white" 
                             style="background: linear-gradient(transparent, rgba(0,0,0,0.7));">
                            <div class="event-date">
                                <div class="day fw-bold">{{ $events[$i]['date']->format('d') }}</div>
                                <div class="month">{{ $events[$i]['date']->format('M') }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <h4 class="h5 mb-3">{{ $events[$i]['title'] }}</h4>
                        <p class="text-muted mb-4">{{ $events[$i]['description'] }}</p>
                        
                        <div class="event-details mb-4">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-clock text-info me-2"></i>
                                <span class="small">{{ $events[$i]['time'] }}</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-map-marker-alt text-info me-2"></i>
                                <span class="small">{{ $events[$i]['location'] }}</span>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <a href="#" class="btn btn-outline-info btn-sm">
                                Details
                            </a>
                            @if($events[$i]['rsvp'])
                            <a href="#" class="btn btn-info btn-sm">
                                RSVP Now
                            </a>
                            @else
                            <span class="text-muted small">No RSVP Required</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endfor
        </div>

        <div class="text-center mt-5">
            <nav aria-label="Events pagination">
                <ul class="pagination justify-content-center">
                    <li class="page-item disabled">
                        <a class="page-link" href="#" tabindex="-1">Previous</a>
                    </li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item">
                        <a class="page-link" href="#">Next</a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</section>

<!-- Calendar View -->
<section class="py-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto text-center">
                <h2 class="display-5 fw-bold mb-3">Monthly Calendar</h2>
                <p class="text-muted">View all events in calendar format</p>
            </div>
        </div>

        <div class="card border-0 shadow-lg">
            <div class="card-body p-4">
                <div class="calendar-header d-flex justify-content-between align-items-center mb-4">
                    <h3 class="h4 mb-0">June 2024</h3>
                    <div class="d-flex gap-2">
                        <button class="btn btn-outline-info btn-sm">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <button class="btn btn-outline-secondary btn-sm">Today</button>
                        <button class="btn btn-outline-info btn-sm">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>

                <div class="calendar-grid">
                    <div class="row text-center border-bottom py-2 bg-light">
                        @php $days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat']; @endphp
                        @for($i = 0; $i < 7; $i++)
                        <div class="col p-2 fw-semibold">{{ $days[$i] }}</div>
                        @endfor
                    </div>

                    <div class="row">
                        @php
                            // Generate calendar days
                            $daysInMonth = 30;
                            $startDay = 3; // Assuming June 1, 2024 is Saturday (0=Sun, 6=Sat)
                        @endphp
                        
                        @for($day = 1; $day <= $daysInMonth; $day++)
                            @if($day == 1)
                                <div class="col p-2"></div>
                                <div class="col p-2"></div>
                                <div class="col p-2"></div>
                                <div class="col p-2"></div>
                                <div class="col p-2"></div>
                                <div class="col p-2"></div>
                            @endif
                            
                            <div class="col p-2 border">
                                <div class="calendar-day">
                                    <div class="day-number mb-2">{{ $day }}</div>
                                    @if($day == 15)
                                    <div class="event-indicator">
                                        <span class="badge bg-info small">Picnic</span>
                                    </div>
                                    @elseif($day == 8)
                                    <div class="event-indicator">
                                        <span class="badge bg-info small">Men's Breakfast</span>
                                    </div>
                                    @elseif($day == 22)
                                    <div class="event-indicator">
                                        <span class="badge bg-info small">Youth Night</span>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            
                            @if($day % 7 == (7 - $startDay) % 7 && $day != $daysInMonth)
                                </div><div class="row">
                            @endif
                        @endfor
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Event Categories -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto text-center">
                <h2 class="display-5 fw-bold mb-3">Event Categories</h2>
                <p class="text-muted">Find events that match your interests</p>
            </div>
        </div>

        <div class="row g-4">
            @php
                $categories = [
                    ['name' => 'Worship Services', 'count' => 'Weekly', 'icon' => 'pray', 'color' => 'primary'],
                    ['name' => 'Bible Studies', 'count' => 'Multiple/week', 'icon' => 'book-bible', 'color' => 'success'],
                    ['name' => 'Youth Events', 'count' => 'Weekly', 'icon' => 'users', 'color' => 'warning'],
                    ['name' => 'Family Activities', 'count' => 'Monthly', 'icon' => 'home', 'color' => 'info'],
                    ['name' => 'Outreach', 'count' => 'Monthly', 'icon' => 'hands-helping', 'color' => 'danger'],
                    ['name' => 'Men\'s Ministry', 'count' => 'Monthly', 'icon' => 'male', 'color' => 'dark']
                ];
            @endphp

            @for($i = 0; $i < 6; $i++)
            <div class="col-md-4 col-lg-2">
                <div class="category-card text-center p-3">
                    <div class="category-icon mb-3">
                        <div class="rounded-circle p-3 bg-{{ $categories[$i]['color'] }}-subtle d-inline-flex">
                            <i class="fas fa-{{ $categories[$i]['icon'] }} fa-2x text-{{ $categories[$i]['color'] }}"></i>
                        </div>
                    </div>
                    <h5 class="h6 mb-2">{{ $categories[$i]['name'] }}</h5>
                    <p class="text-muted small mb-0">{{ $categories[$i]['count'] }}</p>
                </div>
            </div>
            @endfor
        </div>
    </div>
</section>

<!-- Subscribe to Events -->
<section class="py-5 bg-info text-white">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h2 class="display-5 fw-bold mb-4">Never Miss an Event</h2>
                <p class="lead mb-4">Subscribe to our event calendar and get updates delivered to your inbox.</p>
                
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <form class="subscribe-form">
                            <div class="input-group input-group-lg">
                                <input type="email" class="form-control" placeholder="Enter your email address" required>
                                <button class="btn btn-light" type="submit">
                                    Subscribe
                                </button>
                            </div>
                            <div class="form-check mt-3">
                                <input class="form-check-input" type="checkbox" id="weeklyDigest">
                                <label class="form-check-label" for="weeklyDigest">
                                    Send me weekly event digest
                                </label>
                            </div>
                        </form>
                    </div>
                </div>
                
                <div class="mt-5">
                    <h4 class="h5 mb-3">Add to Your Calendar</h4>
                    <div class="d-flex flex-wrap gap-3 justify-content-center">
                        <a href="#" class="btn btn-outline-light">
                            <i class="fab fa-google me-2"></i>Google Calendar
                        </a>
                        <a href="#" class="btn btn-outline-light">
                            <i class="fab fa-apple me-2"></i>Apple Calendar
                        </a>
                        <a href="#" class="btn btn-outline-light">
                            <i class="fas fa-file-download me-2"></i>Download ICS
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
.events-hero {
    background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
}

.bg-info-subtle {
    background-color: rgba(6, 182, 212, 0.1) !important;
}

.event-card {
    transition: transform 0.3s ease;
}

.event-card:hover {
    transform: translateY(-5px);
}

.event-date {
    display: flex;
    align-items: center;
    gap: 5px;
}

.event-date .day {
    font-size: 1.5rem;
    line-height: 1;
}

.event-date .month {
    font-size: 0.875rem;
    text-transform: uppercase;
}

.calendar-day {
    min-height: 100px;
}

.event-indicator {
    margin-top: 5px;
}

.category-card {
    transition: transform 0.3s ease;
}

.category-card:hover {
    transform: translateY(-5px);
}

.bg-primary-subtle { background-color: rgba(67, 97, 238, 0.1) !important; }
.bg-success-subtle { background-color: rgba(72, 187, 120, 0.1) !important; }
.bg-warning-subtle { background-color: rgba(251, 191, 36, 0.1) !important; }
.bg-info-subtle { background-color: rgba(6, 182, 212, 0.1) !important; }
.bg-danger-subtle { background-color: rgba(245, 101, 101, 0.1) !important; }
.bg-dark-subtle { background-color: rgba(45, 55, 72, 0.1) !important; }

.text-primary { color: #4361ee !important; }
.text-success { color: #48bb78 !important; }
.text-warning { color: #fbbf24 !important; }
.text-info { color: #06b6d4 !important; }
.text-danger { color: #f56565 !important; }
.text-dark { color: #2d3748 !important; }

.btn-info {
    background-color: #06b6d4;
    border-color: #06b6d4;
}

.btn-info:hover {
    background-color: #0891b2;
    border-color: #0891b2;
}

.btn-outline-info {
    color: #06b6d4;
    border-color: #06b6d4;
}

.btn-outline-info:hover {
    background-color: #06b6d4;
    border-color: #06b6d4;
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Event RSVP functionality
    const rsvpButtons = document.querySelectorAll('.btn-info[href="#"]');
    rsvpButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const eventTitle = this.closest('.card').querySelector('h4').textContent;
            alert(`Thank you for your interest in "${eventTitle}"! In a real application, this would open an RSVP form.`);
        });
    });
    
    // Subscribe form
    const subscribeForm = document.querySelector('.subscribe-form');
    if (subscribeForm) {
        subscribeForm.addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Thank you for subscribing to our events calendar!');
            this.reset();
        });
    }
    
    // Calendar navigation
    const prevBtn = document.querySelector('.btn-outline-info .fa-chevron-left').closest('button');
    const nextBtn = document.querySelector('.btn-outline-info .fa-chevron-right').closest('button');
    
    if (prevBtn) {
        prevBtn.addEventListener('click', function() {
            alert('Previous month loaded');
        });
    }
    
    if (nextBtn) {
        nextBtn.addEventListener('click', function() {
            alert('Next month loaded');
        });
    }
});
</script>
@endpush