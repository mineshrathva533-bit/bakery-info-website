@extends('main')
@section('body')

<div class="container py-4 py-lg-5">
    <!-- Breadcrumb -->
    <nav class="mb-3" aria-label="breadcrumb">
        <ol class="breadcrumb fs-sm">
            <li class="breadcrumb-item"><a href="{{url('/')}}" class="text-decoration-none">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
        </ol>
    </nav>

    <!-- Header -->
    <div class="text-center mx-auto mb-5" style="max-width: 620px;">
        <span class="royal-badge mb-2">Connect With Royalty</span>
        <h1 class="font-display fs-2 fs-md-1 mb-2">Get in Touch With Us</h1>
        <p class="text-muted fs-sm mb-0">Whether for wedding sweet gifting, corporate orders, or store inquiries, our dedicated hospitality team is here to assist you.</p>
    </div>

    <!-- Contact Form & Store Card -->
    <div class="row g-4 g-lg-5 mb-5">
        <!-- Form Column -->
        <div class="col-lg-7">
            <div class="glass-panel p-4 p-md-5 h-100">
                @if (session('Added'))
                    <div class="alert alert-success alert-dismissible fade show rounded-4 mb-4" role="alert">
                        <div class="d-flex align-items-center gap-2">
                            <i class="ci-check-circle fs-5"></i>
                            <div>
                                <strong>Inquiry Received!</strong> Thank you for reaching out. A representative from Mohanlalji &amp; Sons will contact you promptly.
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <h3 class="font-display fs-4 mb-2">Send an Inquiry</h3>
                <p class="text-muted fs-sm mb-4">Fill out the details below and we will get back to you within 24 hours.</p>

                <form class="needs-validation" novalidate="" action="{{url('addcontact')}}" method="POST">
                    @csrf
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label fs-xs text-uppercase fw-bold text-muted">Your Name *</label>
                            <input type="text" class="form-control rounded-pill px-3 py-2" id="name" required="" name="name" placeholder="e.g. Rajesh Patel">
                            <div class="invalid-feedback">Please enter your name.</div>
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label fs-xs text-uppercase fw-bold text-muted">Email Address *</label>
                            <input type="email" class="form-control rounded-pill px-3 py-2" id="email" required="" name="email" placeholder="e.g. rajesh@gmail.com">
                            <div class="invalid-feedback">Please enter a valid email.</div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="subject" class="form-label fs-xs text-uppercase fw-bold text-muted">Subject / Order Type *</label>
                        <input type="text" class="form-control rounded-pill px-3 py-2" id="subject" required="" name="subject" placeholder="e.g. Wedding Gift Hampers (200 Boxes)">
                        <div class="invalid-feedback">Please specify the subject.</div>
                    </div>

                    <div class="mb-4">
                        <label for="message" class="form-label fs-xs text-uppercase fw-bold text-muted">Message / Special Requirements *</label>
                        <textarea class="form-control rounded-4 p-3" id="message" rows="5" required="" name="message" placeholder="Tell us about your requirements, preferred sweets, delivery dates, etc."></textarea>
                        <div class="invalid-feedback">Please provide your message.</div>
                    </div>

                    <button type="submit" class="btn btn-lg btn-royal-gold rounded-pill px-5 py-2 shadow-sm">
                        Submit Inquiry &rarr;
                    </button>
                </form>
            </div>
        </div>

@php
$contactSetting = \App\Models\Setting::first();
@endphp

        <!-- Store Info Column -->
        <div class="col-lg-5">
            <div class="glass-panel p-4 p-md-5 h-100 d-flex flex-column justify-content-between text-white" 
                 style="background: linear-gradient(135deg, #111827 0%, #1A120B 100%); border: 1.5px solid var(--royal-gold);">
                <div>
                    <span class="royal-badge mb-3">Flagship House</span>
                    <h3 class="font-display fs-3 text-white mb-2">{{ $contactSetting->company_name ?? 'Mohanlalji & Sons' }}</h3>
                    <p class="text-warning fw-semibold fs-xs mb-3">{{ $contactSetting->tagline ?? 'Royal Confectionery • Est. 1974' }}</p>
                    <p class="text-light opacity-80 fs-sm mb-4" style="line-height: 1.7;">
                        {{ $contactSetting->about_text ?? 'Visit our master confectionery flagship store to experience live preparation of hot jalebis, pure ghee ladoos, and roasted savories.' }}
                    </p>

                    <div class="d-flex flex-column gap-3 mb-4">
                        <div class="d-flex align-items-start gap-3">
                            <div class="rounded-circle p-2 text-warning flex-shrink-0" style="background: rgba(212,175,55,0.15);">
                                <i class="ci-clock fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fs-sm text-white mb-0">Store Timings</h6>
                                <p class="text-secondary fs-xs mb-0">{{ $contactSetting->timing ?? 'Monday to Sunday: 09:00 AM – 10:00 PM' }}</p>
                            </div>
                        </div>

                        <div class="d-flex align-items-start gap-3">
                            <div class="rounded-circle p-2 text-warning flex-shrink-0" style="background: rgba(212,175,55,0.15);">
                                <i class="ci-phone fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fs-sm text-white mb-0">Direct Telephone</h6>
                                <a href="tel:{{ $contactSetting->phone ?? '+917947146962' }}" class="text-secondary fs-xs text-decoration-none">{{ $contactSetting->phone ?? '+91 7947146962' }}</a>
                            </div>
                        </div>

                        <div class="d-flex align-items-start gap-3">
                            <div class="rounded-circle p-2 text-warning flex-shrink-0" style="background: rgba(212,175,55,0.15);">
                                <i class="ci-mail fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fs-sm text-white mb-0">Official Email</h6>
                                <a href="mailto:{{ $contactSetting->email ?? 'contact@mohanlaljisons.com' }}" class="text-secondary fs-xs text-decoration-none">{{ $contactSetting->email ?? 'contact@mohanlaljisons.com' }}</a>
                            </div>
                        </div>

                        @if(!empty($contactSetting->address))
                        <div class="d-flex align-items-start gap-3">
                            <div class="rounded-circle p-2 text-warning flex-shrink-0" style="background: rgba(212,175,55,0.15);">
                                <i class="ci-map-pin fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fs-sm text-white mb-0">Location &amp; Kitchen</h6>
                                <p class="text-secondary fs-xs mb-0">{{ $contactSetting->address }}</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Direct WhatsApp Connect Box -->
                <div class="p-3 rounded-4" style="background: rgba(255,255,255,0.06); border: 1px solid rgba(212,175,55,0.2);">
                    <h6 class="fs-sm text-warning mb-1">Instant WhatsApp Support</h6>
                    <p class="fs-xs text-secondary mb-2">Connect instantly with our master sweet consultant on chat.</p>
                    <a href="https://wa.me/{{ $contactSetting->whatsapp ?? '917947146962' }}?text=Hello%20{{ urlencode($contactSetting->company_name ?? 'Mohanlalji & Sons') }}%2C%20I%20have%20an%20inquiry." 
                       target="_blank" class="btn btn-sm btn-success rounded-pill w-100 py-2 fw-semibold d-flex align-items-center justify-content-center gap-2">
                        <i class="ci-message-circle"></i> Chat on WhatsApp Now
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Info Cards Bar -->
    <div class="row row-cols-1 row-cols-md-3 g-4 pt-4 border-top">
        <div class="col text-center">
            <div class="glass-panel p-4 h-100">
                <i class="ci-gift fs-2 text-warning mb-2"></i>
                <h5 class="fs-6 fw-bold mb-1">Custom Gifting</h5>
                <p class="text-muted fs-xs mb-0">Tailored wooden, brass, and velvet gift sets for auspicious occasions.</p>
            </div>
        </div>
        <div class="col text-center">
            <div class="glass-panel p-4 h-100">
                <i class="ci-delivery fs-2 text-warning mb-2"></i>
                <h5 class="fs-6 fw-bold mb-1">Pan-India Express Dispatch</h5>
                <p class="text-muted fs-xs mb-0">Secure vacuum-sealed packaging ensuring transit freshness across India.</p>
            </div>
        </div>
        <div class="col text-center">
            <div class="glass-panel p-4 h-100">
                <i class="ci-shield-check fs-2 text-warning mb-2"></i>
                <h5 class="fs-6 fw-bold mb-1">100% Purity Guarantee</h5>
                <p class="text-muted fs-xs mb-0">Zero compromise on authentic cow ghee and highest quality nuts.</p>
            </div>
        </div>
    </div>
</div>

@endsection