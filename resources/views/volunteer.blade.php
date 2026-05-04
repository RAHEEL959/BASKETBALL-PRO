@extends('layouts.app')

@push('styles')
<style>
    .match-banner { background: linear-gradient(90deg, #c85500, #f47c20); border-radius: 14px; padding: 1.2rem 1.4rem; margin-bottom: 1.5rem; }
    .match-banner h4 { font-weight: 900; text-transform: uppercase; margin: 0 0 .5rem; font-size: clamp(1rem, 3vw, 1.4rem); }
    .match-banner span { background: rgba(0,0,0,.25); border-radius: 20px; padding: .25rem .8rem; font-size: .8rem; margin-right: .35rem; margin-bottom: .3rem; display: inline-block; color: #fff; }
    .vol-form { background: #1a1a1a; border: 1px solid #333; border-radius: 14px; padding: clamp(1.2rem, 4vw, 2.5rem); }
    .form-control, .form-control:focus { background: #111; border: 1px solid #444; color: #fff; border-radius: 8px; }
    .form-control:focus { border-color: var(--orange); box-shadow: 0 0 0 .2rem rgba(244,124,32,.2); }
    .form-label { color: #ccc; font-weight: 600; }
    .vol-list-panel { background: #161616; border: 1px solid #333; border-radius: 14px; padding: 1.2rem; }
    .vol-list-title { color: var(--orange); font-weight: 800; margin: 0 0 .9rem; font-size: 1rem; }
    .volunteer-card { background: #141414; border: 1px solid #333; border-left: 3px solid var(--orange); border-radius: 10px; padding: .85rem .9rem; margin-bottom: .65rem; }
    .volunteer-card h6 { margin: 0 0 .25rem; color: #fff; font-weight: 700; font-size: .9rem; }
    .volunteer-card .msg { color: #ccc; font-size: .84rem; margin-top: .25rem; font-style: italic; }
    .volunteer-card p { margin: 0; color: #9ca3af; font-size: .78rem; }
    .vol-count-badge { background: var(--orange); color: #000; border-radius: 20px; padding: .1rem .65rem; font-size: .75rem; margin-left: .4rem; font-weight: 700; }
</style>
@endpush

@section('content')
<div class="page-hero">
    <div class="container px-3">
        <h1 class="section-title">Volunteer Sign-Up</h1>
    </div>
</div>
<div class="container px-3 py-4">

    <div class="match-banner">
        <h4><i class="fas fa-basketball-ball me-2"></i>{{ $schedule->match_title }}</h4>
        <span><i class="fas fa-calendar me-1"></i>{{ \Carbon\Carbon::parse($schedule->date)->format('d/m/Y') }}</span>
        <span><i class="fas fa-clock me-1"></i>{{ \Carbon\Carbon::parse($schedule->time)->format('h:i A') }}</span>
        <span><i class="fas fa-map-marker-alt me-1"></i>{{ $schedule->venue }}</span>
    </div>

    @if(session('success'))
        <div class="alert alert-success mb-3"><i class="fas fa-check-circle me-2"></i>{{ session('success') }}</div>
    @endif

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="vol-form">
                <h5 style="color:var(--orange)" class="mb-4"><i class="fas fa-hand-paper me-2"></i>Register as Volunteer</h5>
                <form action="{{ route('volunteer.store', $schedule) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Your Name</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Enter your full name">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Message <span style="color:#666;font-weight:400">(optional)</span></label>
                        <textarea name="message" rows="4" class="form-control @error('message') is-invalid @enderror" placeholder="Any note for the organizers...">{{ old('message') }}</textarea>
                        @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="d-flex gap-3 flex-wrap">
                        <button type="submit" class="btn btn-orange px-4"><i class="fas fa-check me-2"></i>Submit</button>
                        <a href="{{ route('schedule') }}" class="btn btn-outline-orange px-4"><i class="fas fa-arrow-left me-2"></i>Back</a>
                    </div>
                </form>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="vol-list-panel">
                <h5 class="vol-list-title">
                    <i class="fas fa-users me-2"></i>Registered Volunteers
                    <span class="vol-count-badge">{{ $volunteers->count() }}</span>
                </h5>
                @if($volunteers->isEmpty())
                    <p class="text-muted mb-0">No volunteers yet. Be the first!</p>
                @else
                    @foreach($volunteers as $v)
                    <div class="volunteer-card">
                        <h6><i class="fas fa-user me-1" style="color:var(--orange)"></i>{{ $v->name }}</h6>
                        @if($v->message)<div class="msg">"{{ $v->message }}"</div>@endif
                        <p class="mt-1"><i class="fas fa-clock me-1"></i>{{ $v->created_at->format('d M Y, h:i A') }}</p>
                    </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
