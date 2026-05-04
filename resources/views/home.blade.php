@extends('layouts.app')

@push('styles')
<style>
    body { overflow: hidden; }
    .hero {
        height: 100vh;
        height: 100dvh;
        background: url('{{ asset("bg.jpg") }}') center center / cover no-repeat,
                    linear-gradient(135deg, #0d0d0d 40%, #2a1000);
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        position: relative;
    }
    .hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background: rgba(0,0,0,0.45);
    }
    .hero-content { position: relative; z-index: 1; padding: 0 1.2rem; width: 100%; }
    .hero h1 {
        font-size: clamp(1.8rem, 7vw, 5rem);
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: clamp(1px, .4vw, 4px);
        text-shadow: 0 0 40px rgba(244,124,32,.7), 0 2px 8px rgba(0,0,0,.8);
        line-height: 1.1;
        margin-bottom: .8rem;
    }
    .hero p {
        font-size: clamp(.9rem, 2.2vw, 1.25rem);
        color: #ddd;
        margin-bottom: 2rem;
        text-shadow: 0 1px 4px rgba(0,0,0,.8);
    }
    .hero-btns { display: flex; gap: .75rem; justify-content: center; flex-wrap: wrap; }
    .hero-btns .btn { min-width: 140px; font-size: clamp(.8rem, 1.8vw, 1rem); }
    nav.navbar { position: fixed; top: 0; left: 0; right: 0; }

    @media (max-width: 575.98px) {
        .hero-btns .btn { min-width: 120px; padding: .55rem 1.1rem; }
    }
</style>
@endpush

@section('content')
<section class="hero">
    <div class="hero-content">
        <h1>Welcome to the League</h1>
        <p>Get ready for action-packed games, team highlights, and player stats!</p>
        <div class="hero-btns">
            <a href="{{ route('schedule') }}" class="btn btn-orange">View Schedule</a>
            <a href="{{ route('gallery') }}" class="btn btn-outline-orange">View Gallery</a>
            <a href="{{ route('players') }}" class="btn btn-orange">Top Players</a>
        </div>
    </div>
</section>
@endsection
