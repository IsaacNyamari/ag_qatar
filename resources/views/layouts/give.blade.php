@extends('layouts.user-interface')

@section('title', 'Give & Support')

@section('content')
<!-- Hero Section -->
<section class="give-hero py-5 bg-success text-white">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-4">Give Generously, Bless Abundantly</h1>
                <p class="lead mb-4">Your generosity enables ministry, transforms lives, and spreads the Gospel in our community and beyond.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="#give-now" class="btn btn-light btn-lg">
                        <i class="fas fa-donate me-2"></i>Give Now
                    </a>
                    <a href="#" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-question-circle me-2"></i>Why Give?
                    </a>
                </div>
            </div>
            <div class="col-lg-4 text-center">
                <div class="impact-stats p-4 bg-white rounded text-dark">
                    <h3 class="h2 fw-bold text-success">85%</h3>
                    <p class="mb-0">Direct Ministry Support</p>
                    <hr class="my-3">
                    <h3 class="h2 fw-bold text-success">15%</h3>
                    <p class="mb-0">Operations & Facilities</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Giving Options -->
<section class="py-5" id="give-now">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto text-center">
                <h2 class="display-5 fw-bold mb-3">Ways to Give</h2>
                <p class="text-muted">Choose the method that works best for you</p>
            </div>
        </div>

        <div class="row g-4">
            @php
                $givingOptions = [
                    [
                        'title' => 'Online Giving',
                        'icon' => 'credit-card',
                        'description' => 'Secure, one-time or recurring donations',
                        'features' => ['Secure SSL encryption', 'Recurring giving options', 'Instant email receipt'],
                        'action' => 'Give Online'
                    ],
                    [
                        'title' => 'Mobile App',
                        'icon' => 'mobile-alt',
                        'description' => 'Give anytime from our church app',
                        'features' => ['Easy mobile interface', 'Apple Pay & Google Pay', 'Giving history access'],
                        'action' => 'Download App'
                    ],
                    [
                        'title' => 'Text to Give',
                        'icon' => 'comment-alt',
                        'description' => 'Simple giving via text message',
                        'features' => ['Text GIVE to 555-123', 'One-time setup', 'Quick and convenient'],
                        'action' => 'Text to Give'
                    ],
                    [
                        'title' => 'In Person',
                        'icon' => 'hand-holding-heart',
                        'description' => 'Give during Sunday services',
                        'features' => ['Offering baskets available', 'Envelopes provided', 'Cash or check accepted'],
                        'action' => 'Service Times'
                    ],
                    [
                        'title' => 'Bank Transfer',
                        'icon' => 'university',
                        'description' => 'Direct bank transfers',
                        'features'=> ['Recurring automatic transfers', 'Bank-to-bank transfers', 'ACH payments'],
                        'action' => 'Setup Instructions'
                    ],
                    [
                        'title' => 'Stock & Assets',
                        'icon' => 'chart-line',
                        'description' => 'Donate stocks or other assets',
                        'features'=> ['Tax-advantaged giving', 'Professional assistance', 'Stock transfer options'],
                        'action' => 'Learn More'
                    ]
                ];
            @endphp

            @for($i = 0; $i < 6; $i++)
            <div class="col-lg-4 col-md-6">
                <div class="card giving-option-card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <div class="giving-icon rounded-circle bg-success-subtle d-inline-flex p-3">
                                <i class="fas fa-{{ $givingOptions[$i]['icon'] }} fa-2x text-success"></i>
                            </div>
                        </div>
                        <h4 class="h5 text-center mb-3">{{ $givingOptions[$i]['title'] }}</h4>
                        <p class="text-muted text-center mb-4">{{ $givingOptions[$i]['description'] }}</p>
                        
                        <ul class="list-unstyled mb-4">
                            @foreach($givingOptions[$i]['features'] as $feature)
                            <li class="mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                <span class="small">{{ $feature }}</span>
                            </li>
                            @endforeach
                        </ul>
                        
                        <div class="text-center mt-auto">
                            <a href="#" class="btn btn-success">{{ $givingOptions[$i]['action'] }}</a>
                        </div>
                    </div>
                </div>
            </div>
            @endfor
        </div>
    </div>
</section>

<!-- Online Giving Form -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-lg">
                    <div class="card-header bg-white py-4">
                        <h3 class="h4 mb-0 text-center">Online Giving</h3>
                    </div>
                    <div class="card-body p-4 p-md-5">
                        <form id="giving-form">
                            <!-- Amount Selection -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Select Amount *</label>
                                <div class="row g-2 mb-3">
                                    @php $amounts = [50, 100, 250, 500, 1000]; @endphp
                                    @for($i = 0; $i < 5; $i++)
                                    <div class="col">
                                        <input type="radio" class="btn-check" name="amount" id="amount{{ $amounts[$i] }}" value="{{ $amounts[$i] }}">
                                        <label class="btn btn-outline-success w-100" for="amount{{ $amounts[$i] }}">
                                            ${{ $amounts[$i] }}
                                        </label>
                                    </div>
                                    @endfor
                                </div>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" class="form-control" placeholder="Other amount" min="1" step="0.01">
                                </div>
                            </div>

                            <!-- Frequency -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Frequency *</label>
                                <div class="row g-2">
                                    @php $frequencies = ['One Time', 'Weekly', 'Bi-Weekly', 'Monthly']; @endphp
                                    @for($i = 0; $i < 4; $i++)
                                    <div class="col-6 col-md-3">
                                        <input type="radio" class="btn-check" name="frequency" id="freq{{ $i }}" value="{{ $frequencies[$i] }}" {{ $i == 0 ? 'checked' : '' }}>
                                        <label class="btn btn-outline-success w-100" for="freq{{ $i }}">
                                            {{ $frequencies[$i] }}
                                        </label>
                                    </div>
                                    @endfor
                                </div>
                            </div>

                            <!-- Fund Selection -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Designate Your Gift</label>
                                <select class="form-select">
                                    <option value="general">General Fund (Operations & Ministry)</option>
                                    <option value="missions">Missions & Outreach</option>
                                    <option value="benevolence">Benevolence Fund</option>
                                    <option value="building">Building Fund</option>
                                    <option value="youth">Youth Ministry</option>
                                    <option value="other">Other Designation</option>
                                </select>
                            </div>

                            <!-- Donor Information -->
                            <div class="mb-4">
                                <h5 class="mb-3">Your Information</h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <input type="text" class="form-control" placeholder="First Name" required>
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" class="form-control" placeholder="Last Name" required>
                                    </div>
                                    <div class="col-md-6">
                                        <input type="email" class="form-control" placeholder="Email Address" required>
                                    </div>
                                    <div class="col-md-6">
                                        <input type="tel" class="form-control" placeholder="Phone Number">
                                    </div>
                                </div>
                            </div>

                            <!-- Payment Method -->
                            <div class="mb-4">
                                <h5 class="mb-3">Payment Method</h5>
                                <div class="d-flex gap-3 mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="payment" id="creditCard" checked>
                                        <label class="form-check-label" for="creditCard">
                                            <i class="fab fa-cc-visa fa-lg me-1"></i>
                                            <i class="fab fa-cc-mastercard fa-lg me-1"></i>
                                            <i class="fab fa-cc-amex fa-lg me-1"></i>
                                            Credit/Debit Card
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="payment" id="bankAccount">
                                        <label class="form-check-label" for="bankAccount">
                                            <i class="fas fa-university fa-lg me-1"></i>
                                            Bank Account
                                        </label>
                                    </div>
                                </div>

                                <!-- Credit Card Fields -->
                                <div class="payment-fields">
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <input type="text" class="form-control" placeholder="Card Number" maxlength="16">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control" placeholder="MM/YY" maxlength="5">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control" placeholder="CVV" maxlength="4">
                                        </div>
                                        <div class="col-12">
                                            <input type="text" class="form-control" placeholder="Name on Card">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Security & Submit -->
                            <div class="mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="saveInfo">
                                    <label class="form-check-label" for="saveInfo">
                                        Save my information for faster checkout next time
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="anonymous" checked>
                                    <label class="form-check-label" for="anonymous">
                                        Make my gift anonymous
                                    </label>
                                </div>
                            </div>

                            <div class="text-center">
                                <button type="submit" class="btn btn-success btn-lg px-5">
                                    <i class="fas fa-lock me-2"></i>Give Securely
                                </button>
                                <p class="text-muted small mt-3">
                                    <i class="fas fa-shield-alt me-1"></i>
                                    Your information is secure and encrypted
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Impact Stories -->
<section class="py-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto text-center">
                <h2 class="display-5 fw-bold mb-3">Your Giving in Action</h2>
                <p class="text-muted">See how your generosity is making a difference</p>
            </div>
        </div>

        <div class="row g-4">
            @php
                $impacts = [
                    [
                        'title' => 'Community Food Bank',
                        'description' => 'Provided meals for 500+ families this month',
                        'image' => 'https://images.unsplash.com/photo-1553901753-215db344677a?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                        'stat' => '500+ families fed'
                    ],
                    [
                        'title' => 'Youth Mission Trip',
                        'description' => 'Sent 25 youth to serve in local communities',
                        'image' => 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                        'stat' => '25 youth served'
                    ],
                    [
                        'title' => 'Church Facility Upgrades',
                        'description' => 'Renovated children\'s ministry classrooms',
                        'image' => 'https://images.unsplash.com/photo-1515168833906-d2a3b82d5d72?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                        'stat' => 'New classrooms'
                    ]
                ];
            @endphp

            @for($i = 0; $i < 3; $i++)
            <div class="col-md-4">
                <div class="card impact-card border-0 shadow-sm overflow-hidden h-100">
                    <img src="{{ $impacts[$i]['image'] }}" 
                         class="card-img-top" 
                         alt="{{ $impacts[$i]['title'] }}"
                         style="height: 200px; object-fit: cover;">
                    <div class="card-body p-4">
                        <span class="badge bg-success mb-2">IMPACT</span>
                        <h4 class="h5 mb-3">{{ $impacts[$i]['title'] }}</h4>
                        <p class="text-muted mb-4">{{ $impacts[$i]['description'] }}</p>
                        <div class="impact-stat bg-success-subtle rounded p-3 text-center">
                            <h5 class="h3 fw-bold text-success mb-0">{{ $impacts[$i]['stat'] }}</h5>
                        </div>
                    </div>
                </div>
            </div>
            @endfor
        </div>
    </div>
</section>

<!-- Tax Information -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <h3 class="h2 fw-bold mb-4">Tax-Deductible Giving</h3>
                        <p class="mb-4">Grace Community Church is a registered 501(c)(3) nonprofit organization. All donations are tax-deductible to the fullest extent allowed by law.</p>
                        <ul class="list-unstyled">
                            <li class="mb-3">
                                <i class="fas fa-receipt text-success me-2"></i>
                                <strong>Annual Statements:</strong> Provided each January
                            </li>
                            <li class="mb-3">
                                <i class="fas fa-file-invoice-dollar text-success me-2"></i>
                                <strong>Tax ID:</strong> 12-3456789
                            </li>
                            <li class="mb-3">
                                <i class="fas fa-question-circle text-success me-2"></i>
                                <strong>Questions?</strong> Email: giving@gracecommunity.church
                            </li>
                        </ul>
                    </div>
                    <div class="col-lg-6">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body p-4">
                                <h4 class="h5 mb-3">Need Assistance?</h4>
                                <p class="text-muted mb-4">Our giving team is here to help with any questions about donations, recurring gifts, or tax documentation.</p>
                                <div class="text-center">
                                    <a href="mailto:giving@gracecommunity.church" class="btn btn-outline-success">
                                        <i class="fas fa-envelope me-2"></i>Email Our Team
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
.give-hero {
    background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
}

.impact-stats {
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
}

.giving-option-card {
    transition: transform 0.3s ease;
}

.giving-option-card:hover {
    transform: translateY(-5px);
}

.giving-icon {
    width: 80px;
    height: 80px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.bg-success-subtle {
    background-color: rgba(72, 187, 120, 0.1) !important;
}

.impact-card {
    transition: transform 0.3s ease;
}

.impact-card:hover {
    transform: translateY(-5px);
}

.btn-outline-success:hover {
    background-color: #48bb78;
    border-color: #48bb78;
}

.payment-fields {
    padding: 20px;
    background: #f8f9fa;
    border-radius: 8px;
    border: 1px solid #dee2e6;
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Amount selection
    const amountRadios = document.querySelectorAll('input[name="amount"]');
    const customAmount = document.querySelector('input[type="number"]');
    
    amountRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.checked) {
                customAmount.value = '';
            }
        });
    });
    
    customAmount.addEventListener('input', function() {
        amountRadios.forEach(radio => {
            radio.checked = false;
        });
    });
    
    // Form submission
    const form = document.getElementById('giving-form');
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        alert('Thank you for your generosity! In a real application, this would process your donation securely.');
        form.reset();
    });
});
</script>
@endpush