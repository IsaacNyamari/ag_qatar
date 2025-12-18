@extends('layouts.user-interface')

@section('title', 'About Us')

@section('content')
<!-- Hero Section -->
<section class="about-hero py-5 bg-primary text-white">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-8 mx-auto text-center">
                <h1 class="display-4 fw-bold mb-4">Our Story & Mission</h1>
                <p class="lead mb-4">A community transformed by grace, committed to loving God and serving others since 1985.</p>
            </div>
        </div>
    </div>
</section>

<!-- Our Story -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="story-content">
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 mb-3">Our Journey</span>
                    <h2 class="display-5 fw-bold mb-4">From Humble Beginnings</h2>
                    <p class="lead mb-4">Founded in 1985 by Pastor Robert Grace and 12 founding families, Grace Community Church began as a small Bible study in a living room.</p>
                    <p class="mb-4">Over the years, we've grown into a vibrant community of believers, but our core mission remains unchanged: to make disciples who love God, love people, and serve the world.</p>
                    
                    <div class="row mt-5">
                        <div class="col-6">
                            <div class="stat text-center">
                                <h3 class="h1 fw-bold text-primary mb-2">35+</h3>
                                <p class="text-muted mb-0">Years of Ministry</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat text-center">
                                <h3 class="h1 fw-bold text-primary mb-2">500+</h3>
                                <p class="text-muted mb-0">Active Members</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="story-image rounded overflow-hidden shadow-lg">
                    <img src="https://images.unsplash.com/photo-1518834103328-3d5f6c8bde1b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                         class="img-fluid" 
                         alt="Church History"
                         style="height: 500px; object-fit: cover;">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Our Beliefs -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto text-center">
                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 mb-3">Our Faith</span>
                <h2 class="display-5 fw-bold mb-3">What We Believe</h2>
                <p class="text-muted">Our foundation is built on biblical truth</p>
            </div>
        </div>

        <div class="row g-4">
            @php
                $beliefs = [
                    [
                        'title' => 'The Bible',
                        'description' => 'We believe the Bible is the inspired, authoritative Word of God and our final authority in all matters of faith and practice.',
                        'verse' => '2 Timothy 3:16-17',
                        'icon' => 'book-bible'
                    ],
                    [
                        'title' => 'The Trinity',
                        'description' => 'We believe in one God eternally existing in three persons: Father, Son, and Holy Spirit.',
                        'verse' => 'Matthew 28:19',
                        'icon' => 'dove'
                    ],
                    [
                        'title' => 'Salvation',
                        'description' => 'We believe salvation comes by grace through faith in Jesus Christ alone, not by works.',
                        'verse' => 'Ephesians 2:8-9',
                        'icon' => 'cross'
                    ],
                    [
                        'title' => 'The Church',
                        'description' => 'We believe the Church is the body of Christ, called to worship, fellowship, and make disciples.',
                        'verse' => 'Acts 2:42-47',
                        'icon' => 'church'
                    ],
                    [
                        'title' => 'The Mission',
                        'description' => 'We believe every believer is called to share the Gospel and make disciples of all nations.',
                        'verse' => 'Matthew 28:19-20',
                        'icon' => 'globe'
                    ],
                    [
                        'title' => 'Eternal Life',
                        'description' => 'We believe in the resurrection of the dead and eternal life through Jesus Christ.',
                        'verse' => 'John 3:16',
                        'icon' => 'heaven'
                    ]
                ];
            @endphp

            @for($i = 0; $i < 6; $i++)
            <div class="col-lg-4 col-md-6">
                <div class="belief-card card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="belief-icon mb-4">
                            <i class="fas fa-{{ $beliefs[$i]['icon'] }} fa-2x text-primary"></i>
                        </div>
                        <h4 class="h5 mb-3">{{ $beliefs[$i]['title'] }}</h4>
                        <p class="text-muted mb-4">{{ $beliefs[$i]['description'] }}</p>
                        <div class="belief-verse mt-auto">
                            <p class="mb-0 small text-primary fw-semibold">
                                <i class="fas fa-verse me-1"></i> {{ $beliefs[$i]['verse'] }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            @endfor
        </div>
    </div>
</section>

<!-- Leadership Team -->
<section class="py-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto text-center">
                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 mb-3">Leadership</span>
                <h2 class="display-5 fw-bold mb-3">Meet Our Leadership</h2>
                <p class="text-muted">Guiding our church with wisdom and compassion</p>
            </div>
        </div>

        <div class="row g-4">
            @php
                $leaders = [
                    [
                        'name' => 'Pastor John Smith',
                        'role' => 'Senior Pastor',
                        'bio' => 'Serving as senior pastor for 12 years. Passionate about biblical teaching and community outreach.',
                        'image' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
                        'email' => 'john.smith@gracecommunity.church'
                    ],
                    [
                        'name' => 'Sarah Johnson',
                        'role' => 'Associate Pastor',
                        'bio' => 'Leading worship and creative arts for 8 years. Heart for mentoring young leaders.',
                        'image' => 'https://images.unsplash.com/photo-1544725176-7c40e5a71c5e?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
                        'email' => 'sarah.johnson@gracecommunity.church'
                    ],
                    [
                        'name' => 'Michael Chen',
                        'role' => 'Youth Pastor',
                        'bio' => 'Transforming youth ministry with innovative discipleship programs.',
                        'image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
                        'email' => 'michael.chen@gracecommunity.church'
                    ],
                    [
                        'name' => 'David Williams',
                        'role' => 'Elder Chairman',
                        'bio' => 'Serving as elder for 15 years. Business leader with heart for church governance.',
                        'image' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
                        'email' => 'david.williams@gracecommunity.church'
                    ],
                    [
                        'name' => 'Lisa Rodriguez',
                        'role' => 'Children\'s Director',
                        'bio' => 'Creating engaging programs for children to learn about Jesus.',
                        'image' => 'https://images.unsplash.com/photo-1494790108755-2616b612b786?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
                        'email' => 'lisa.rodriguez@gracecommunity.church'
                    ],
                    [
                        'name' => 'Robert Grace Jr.',
                        'role' => 'Founder\'s Son',
                        'bio' => 'Continuing the legacy of his father with focus on community development.',
                        'image' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
                        'email' => 'robert.grace@gracecommunity.church'
                    ]
                ];
            @endphp

            @for($i = 0; $i < 6; $i++)
            <div class="col-lg-4 col-md-6">
                <div class="leader-card card border-0 shadow-sm h-100">
                    <div class="card-body p-4 text-center">
                        <div class="leader-image mb-4">
                            <img src="{{ $leaders[$i]['image'] }}" 
                                 class="rounded-circle mx-auto"
                                 alt="{{ $leaders[$i]['name'] }}"
                                 style="width: 150px; height: 150px; object-fit: cover;">
                        </div>
                        <h4 class="h5 mb-2">{{ $leaders[$i]['name'] }}</h4>
                        <p class="text-primary mb-3">{{ $leaders[$i]['role'] }}</p>
                        <p class="text-muted mb-4">{{ $leaders[$i]['bio'] }}</p>
                        <div class="leader-contact mt-auto">
                            <a href="mailto:{{ $leaders[$i]['email'] }}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-envelope me-1"></i> Contact
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endfor
        </div>
    </div>
</section>

<!-- Vision & Values -->
<section class="py-5 bg-primary text-white">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6">
                <div class="vision-content">
                    <h2 class="display-5 fw-bold mb-4">Our Vision</h2>
                    <p class="lead mb-4">To be a transformational community where lives are changed by the Gospel, disciples are made, and God's love is demonstrated to our city and beyond.</p>
                    <div class="vision-statement p-4 bg-white rounded text-dark">
                        <h4 class="h5 fw-bold text-primary mb-3">Vision Statement</h4>
                        <p class="mb-0">"To see every person in our community experience the life-changing power of Jesus Christ and become fully devoted followers who impact their world."</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="values-content">
                    <h2 class="display-5 fw-bold mb-4">Core Values</h2>
                    <div class="values-list">
                        @php
                            $values = [
                                ['icon' => 'heart', 'title' => 'Love', 'desc' => 'Loving God and loving people'],
                                ['icon' => 'book', 'title' => 'Truth', 'desc' => 'Biblical teaching and sound doctrine'],
                                ['icon' => 'hands', 'title' => 'Service', 'desc' => 'Serving our community selflessly'],
                                ['icon' => 'users', 'title' => 'Community', 'desc' => 'Authentic relationships and fellowship'],
                                ['icon' => 'cross', 'title' => 'Worship', 'desc' => 'Honoring God in all we do'],
                                ['icon' => 'globe', 'title' => 'Mission', 'desc' => 'Sharing the Gospel locally and globally']
                            ];
                        @endphp

                        <div class="row g-3">
                            @for($i = 0; $i < 6; $i++)
                            <div class="col-6">
                                <div class="value-item p-3 rounded bg-white bg-opacity-10">
                                    <div class="d-flex align-items-center">
                                        <div class="value-icon me-3">
                                            <i class="fas fa-{{ $values[$i]['icon'] }} fa-lg"></i>
                                        </div>
                                        <div>
                                            <h5 class="h6 mb-1">{{ $values[$i]['title'] }}</h5>
                                            <p class="small mb-0 opacity-75">{{ $values[$i]['desc'] }}</p>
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
    </div>
</section>

<!-- Milestones Timeline -->
<section class="py-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto text-center">
                <h2 class="display-5 fw-bold mb-3">Our Journey Through Time</h2>
                <p class="text-muted">Key moments in our church history</p>
            </div>
        </div>

        <div class="timeline">
            @php
                $milestones = [
                    ['year' => '1985', 'title' => 'Church Founded', 'desc' => 'Started as home Bible study with 12 families'],
                    ['year' => '1990', 'title' => 'First Building', 'desc' => 'Purchased our first church building'],
                    ['year' => '2000', 'title' => 'Expanded Campus', 'desc' => 'Built new sanctuary and classrooms'],
                    ['year' => '2010', 'title' => 'Community Center', 'desc' => 'Opened community outreach center'],
                    ['year' => '2020', 'title' => 'Digital Ministry', 'desc' => 'Launched online services and app'],
                    ['year' => '2023', 'title' => 'Mission Expansion', 'desc' => 'Sent teams to 5 new countries']
                ];
            @endphp

            <div class="timeline-container">
                @for($i = 0; $i < 6; $i++)
                <div class="timeline-item {{ $i % 2 == 0 ? 'left' : 'right' }}">
                    <div class="timeline-content card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="timeline-year text-primary fw-bold mb-2">{{ $milestones[$i]['year'] }}</div>
                            <h4 class="h5 mb-3">{{ $milestones[$i]['title'] }}</h4>
                            <p class="text-muted mb-0">{{ $milestones[$i]['desc'] }}</p>
                        </div>
                    </div>
                </div>
                @endfor
            </div>
        </div>
    </div>
</section>

<!-- Join Us CTA -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h2 class="display-6 fw-bold mb-3">Become Part of Our Story</h2>
                <p class="lead mb-0">We're more than just a church - we're a family. Join us as we grow together in faith.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="#" class="btn btn-primary btn-lg">
                    Plan Your Visit <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
.about-hero {
    background: linear-gradient(135deg, #4361ee 0%, #3a56d4 100%);
}

.bg-primary-subtle {
    background-color: rgba(67, 97, 238, 0.1) !important;
}

.belief-card {
    transition: transform 0.3s ease;
    border-left: 4px solid #4361ee;
}

.belief-card:hover {
    transform: translateY(-5px);
}

.belief-icon {
    width: 60px;
    height: 60px;
    background: rgba(67, 97, 238, 0.1);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.leader-card {
    transition: transform 0.3s ease;
}

.leader-card:hover {
    transform: translateY(-5px);
}

.vision-statement {
    border-left: 4px solid #4361ee;
}

.value-item {
    transition: all 0.3s ease;
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.value-item:hover {
    background: rgba(255, 255, 255, 0.2) !important;
    transform: translateY(-2px);
}

/* Timeline Styles */
.timeline {
    position: relative;
    max-width: 1200px;
    margin: 0 auto;
}

.timeline::after {
    content: '';
    position: absolute;
    width: 6px;
    background-color: #4361ee;
    top: 0;
    bottom: 0;
    left: 50%;
    margin-left: -3px;
    border-radius: 3px;
}

.timeline-container {
    padding: 10px 40px;
    position: relative;
    width: 100%;
}

.timeline-item {
    padding: 10px 40px;
    position: relative;
    width: 50%;
    margin-bottom: 30px;
}

.timeline-item.left {
    left: 0;
}

.timeline-item.right {
    left: 50%;
}

.timeline-content {
    padding: 20px;
    position: relative;
    border-radius: 6px;
}

.timeline-item::after {
    content: '';
    position: absolute;
    width: 25px;
    height: 25px;
    background-color: white;
    border: 4px solid #4361ee;
    top: 15px;
    border-radius: 50%;
    z-index: 1;
}

.timeline-item.left::after {
    right: -17px;
}

.timeline-item.right::after {
    left: -17px;
}

@media screen and (max-width: 768px) {
    .timeline::after {
        left: 31px;
    }
    
    .timeline-container {
        padding-left: 70px;
        padding-right: 25px;
    }
    
    .timeline-item {
        width: 100%;
        padding-left: 0;
        padding-right: 0;
    }
    
    .timeline-item.left, .timeline-item.right {
        left: 0;
    }
    
    .timeline-item::after {
        left: 15px;
    }
}
</style>
@endpush