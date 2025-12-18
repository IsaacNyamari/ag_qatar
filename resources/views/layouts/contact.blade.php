@extends('layouts.user-interface')

@section('title', 'Contact Us')

@section('content')
<!-- Hero Section -->
<section class="contact-hero py-5 bg-light">
    <div class="container">
        <div class="row text-center py-5">
            <div class="col-lg-8 mx-auto">
                <h1 class="display-4 fw-bold mb-4">Get in Touch</h1>
                <p class="lead text-muted">We'd love to hear from you. Reach out to us for prayer, questions, or to learn more about our church.</p>
            </div>
        </div>
    </div>
    <div class="hero-overlay"></div>
        <div class="hero-image"
            style="background-image: url('https://images.unsplash.com/photo-1509023464722-18d996393ca8?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80');">
        </div>
</section>

<!-- Contact Information -->
<section class="py-5">
    <div class="container">
        <div class="row g-5">
            <!-- Contact Cards -->
            <div class="col-lg-4">
                @php
                    $contactInfo = [
                        ['icon' => 'map-marker-alt', 'title' => 'Our Location', 'details' => '123 Faith Avenue<br>Grace City, GC 12345', 'action' => 'Get Directions'],
                        ['icon' => 'phone', 'title' => 'Phone Number', 'details' => '(555) 123-4567<br>Office Hours: Mon-Fri 9am-5pm', 'action' => 'Call Now'],
                        ['icon' => 'envelope', 'title' => 'Email', 'details' => 'info@gracecommunity.church<br>prayer@gracecommunity.church', 'action' => 'Send Email'],
                        ['icon' => 'clock', 'title' => 'Service Times', 'details' => 'Sunday: 9:00 AM & 11:00 AM<br>Wednesday: 7:00 PM Bible Study', 'action' => 'View Schedule']
                    ];
                @endphp

                @for($i = 0; $i < 4; $i++)
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <div class="contact-icon bg-primary-subtle rounded-circle p-3">
                                    <i class="fas fa-{{ $contactInfo[$i]['icon'] }} fa-lg text-primary"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-4">
                                <h4 class="h5 mb-3">{{ $contactInfo[$i]['title'] }}</h4>
                                <p class="text-muted mb-3">{!! $contactInfo[$i]['details'] !!}</p>
                                <a href="#" class="btn btn-sm btn-outline-primary">{{ $contactInfo[$i]['action'] }}</a>
                            </div>
                        </div>
                    </div>
                </div>
                @endfor
            </div>

            <!-- Contact Form -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-lg">
                    <div class="card-body p-5">
                        <h3 class="mb-4">Send Us a Message</h3>
                        <form>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Full Name *</label>
                                    <input type="text" class="form-control" id="name" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email Address *</label>
                                    <input type="email" class="form-control" id="email" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control" id="phone">
                                </div>
                                <div class="col-md-6">
                                    <label for="subject" class="form-label">Subject *</label>
                                    <select class="form-select" id="subject" required>
                                        <option value="">Select a topic</option>
                                        <option value="prayer">Prayer Request</option>
                                        <option value="question">General Question</option>
                                        <option value="visit">Planning a Visit</option>
                                        <option value="ministry">Ministry Inquiry</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label for="message" class="form-label">Message *</label>
                                    <textarea class="form-control" id="message" rows="5" required></textarea>
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="newsletter">
                                        <label class="form-check-label" for="newsletter">
                                            Subscribe to our newsletter for updates and events
                                        </label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary btn-lg px-5">Send Message</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h3 class="text-center mb-5">Find Us Here</h3>
                <div class="map-container rounded shadow-lg overflow-hidden">
                    <!-- Google Maps Embed -->
                    <div class="ratio ratio-16x9">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3024.2219901290355!2d-74.00369368400567!3d40.71312937933185!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25a21c2010ab7%3A0x67e8c82d8c87e88!2s123%20Faith%20Ave%2C%20New%20York%2C%20NY%2010013!5e0!3m2!1sen!2sus!4v1644263456789!5m2!1sen!2sus" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Staff Contact -->
<section class="py-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto text-center">
                <h2 class="display-5 fw-bold mb-3">Meet Our Pastoral Staff</h2>
                <p class="text-muted">Our team is here to serve you</p>
            </div>
        </div>

        <div class="row g-4">
            @php
                $staff = [
                    [
                        'name' => 'Pastor John Smith',
                        'role' => 'Senior Pastor',
                        'email' => 'john.smith@gracecommunity.church',
                        'phone' => '(555) 123-4567 ext. 101',
                        'image' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
                        'bio' => 'Leading our congregation for over 15 years'
                    ],
                    [
                        'name' => 'Sarah Johnson',
                        'role' => 'Worship Director',
                        'email' => 'sarah.johnson@gracecommunity.church',
                        'phone' => '(555) 123-4567 ext. 102',
                        'image' => 'https://images.unsplash.com/photo-1544725176-7c40e5a71c5e?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
                        'bio' => 'Leading worship ministry for 8 years'
                    ],
                    [
                        'name' => 'Michael Chen',
                        'role' => 'Youth Pastor',
                        'email' => 'michael.chen@gracecommunity.church',
                        'phone' => '(555) 123-4567 ext. 103',
                        'image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
                        'bio' => 'Passionate about youth discipleship'
                    ]
                ];
            @endphp

            @for($i = 0; $i < 3; $i++)
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <img src="{{ $staff[$i]['image'] }}" class="card-img-top" alt="{{ $staff[$i]['name'] }}" style="height: 250px; object-fit: cover;">
                    <div class="card-body p-4 text-center">
                        <h4 class="h5 mb-2">{{ $staff[$i]['name'] }}</h4>
                        <p class="text-primary mb-3">{{ $staff[$i]['role'] }}</p>
                        <p class="text-muted small mb-4">{{ $staff[$i]['bio'] }}</p>
                        <div class="contact-details">
                            <p class="mb-2">
                                <i class="fas fa-envelope text-muted me-2"></i>
                                <a href="mailto:{{ $staff[$i]['email'] }}" class="text-decoration-none">{{ $staff[$i]['email'] }}</a>
                            </p>
                            <p class="mb-0">
                                <i class="fas fa-phone text-muted me-2"></i>
                                {{ $staff[$i]['phone'] }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            @endfor
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
.contact-hero {
    background: linear-gradient(rgba(67, 97, 238, 0.1), rgba(67, 97, 238, 0.05));
}

.contact-icon {
    width: 70px;
    height: 70px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.map-container {
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
}

.bg-primary-subtle {
    background-color: rgba(67, 97, 238, 0.1) !important;
}
</style>
@endpush