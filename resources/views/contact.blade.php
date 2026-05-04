@extends('layouts.app')

@push('styles')
<style>
    .contact-form { background: var(--dark2); border-radius: 14px; padding: clamp(1.2rem, 4vw, 2.5rem); border: 1px solid #333; }
    .form-control, .form-control:focus { background: #111; border: 1px solid #444; color: #fff; border-radius: 8px; }
    .form-control:focus { border-color: var(--orange); box-shadow: 0 0 0 .2rem rgba(244,124,32,.2); }
    .form-label { color: #ccc; font-weight: 600; }
    .contact-info-card { background: var(--dark2); border-radius: 14px; padding: clamp(1.2rem, 4vw, 2rem); border: 1px solid #333; }
    .info-icon { width: 44px; height: 44px; background: var(--orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #000; font-size: 1rem; flex-shrink: 0; }
</style>
@endpush

@section('content')
<div class="page-hero">
    <div class="container px-3">
        <h1 class="section-title">Contact Us</h1>
    </div>
</div>
<div class="container px-3 py-4">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="contact-form">
                <h4 style="color:var(--orange)" class="mb-4">Send a Message</h4>
                <form action="{{ route('contact.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Your name">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="your@email.com">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Message</label>
                        <textarea name="message" rows="5" class="form-control @error('message') is-invalid @enderror" placeholder="Your message...">{{ old('message') }}</textarea>
                        @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn btn-orange w-100">Send Message</button>
                </form>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="contact-info-card h-100">
                <h4 style="color:var(--orange)" class="mb-4">Get In Touch</h4>
                <div class="d-flex align-items-start gap-3 mb-3">
                    <div class="info-icon"><i class="fas fa-envelope"></i></div>
                    <div><strong>Email</strong><br><span class="text-muted">nba@gmail.com</span></div>
                </div>
                <div class="d-flex align-items-start gap-3 mb-3">
                    <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div><strong>Location</strong><br><span class="text-muted">Basketball Arena, Main Court</span></div>
                </div>
                <div class="d-flex align-items-start gap-3">
                    <div class="info-icon"><i class="fas fa-basketball-ball"></i></div>
                    <div><strong>League</strong><br><span class="text-muted">NBA Official League</span></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
