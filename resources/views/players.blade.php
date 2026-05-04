@extends('layouts.app')

@push('styles')
<style>
    .player-card img { width: 100%; height: 240px; object-fit: cover; filter: grayscale(15%); transition: filter .3s, transform .3s; }
    .player-card:hover img { filter: grayscale(0%); transform: scale(1.03); }
    .player-card .card-body { background: var(--dark2); padding: .9rem; text-align: center; }
    .player-card h5 { font-weight: 700; text-transform: uppercase; color: #fff; margin: 0; font-size: clamp(.82rem, 2vw, 1rem); }
    @media (max-width: 575.98px) {
        .player-card img { height: 190px; }
    }
</style>
@endpush

@section('content')
<div class="page-hero">
    <div class="container px-3">
        <h1 class="section-title">Players</h1>
    </div>
</div>
<div class="container px-3 py-4">
    @if($players->isEmpty())
        <p class="text-muted">No players added yet.</p>
    @else
    <div class="row g-3">
        @foreach($players as $player)
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card-dark player-card">
                <img src="{{ asset('storage/'.$player->image) }}" alt="{{ $player->name }}">
                <div class="card-body"><h5>{{ $player->name }}</h5></div>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection
