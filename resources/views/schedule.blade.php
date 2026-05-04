@extends('layouts.app')

@push('styles')
<style>
    .schedule-row {
        background: linear-gradient(112deg, #f28a1d 0%, #d35f0a 54%, #9f4106 100%);
        border-radius: 14px;
        padding: 1.1rem 1.2rem;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: .7rem;
        text-decoration: none;
        transition: transform .25s, box-shadow .25s;
        border: 1px solid rgba(255,255,255,.12);
        box-shadow: 0 8px 24px rgba(0,0,0,.28);
        position: relative;
        overflow: hidden;
    }
    .schedule-row::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(110deg, rgba(255,255,255,.14) 0%, rgba(255,255,255,0) 38%);
        pointer-events: none;
    }
    .schedule-row:hover { transform: translateY(-3px); box-shadow: 0 14px 32px rgba(244,124,32,.3); }
    .schedule-title { margin: 0; font-weight: 900; text-transform: uppercase; font-size: clamp(.85rem, 2.2vw, 1.05rem); color: #fff; }
    .schedule-title-wrap { flex: 1 1 160px; }
    .schedule-meta { flex: 1 1 260px; }
    .schedule-meta span {
        background: rgba(0,0,0,.28);
        border-radius: 20px;
        padding: .28rem .75rem;
        font-size: clamp(.7rem, 1.6vw, .8rem);
        margin-right: .3rem;
        margin-bottom: .25rem;
        display: inline-flex;
        align-items: center;
        gap: .25rem;
        color: #fff;
        border: 1px solid rgba(255,255,255,.16);
    }
    .volunteer-badge {
        background: rgba(0,0,0,.32);
        color: #fff;
        border: 1px solid rgba(255,255,255,.4);
        border-radius: 20px;
        padding: .3rem .85rem;
        font-size: .78rem;
        font-weight: 800;
        white-space: nowrap;
        text-transform: uppercase;
    }
    @media (max-width: 575.98px) {
        .schedule-row { padding: .9rem 1rem; gap: .5rem; }
        .volunteer-badge { font-size: .72rem; padding: .25rem .7rem; }
    }
</style>
@endpush

@section('content')
<div class="page-hero">
    <div class="container px-3">
        <h1 class="section-title">Match Schedule</h1>
        <p style="color:#aaa;margin-top:-.5rem;font-size:.9rem">Tap any match to volunteer!</p>
    </div>
</div>
<div class="container px-3 py-4">
    @if($schedules->isEmpty())
        <p class="text-muted">No matches scheduled yet.</p>
    @else
        @foreach($schedules as $s)
        <a href="{{ route('volunteer.show', $s) }}" class="schedule-row d-flex">
            <div class="schedule-title-wrap">
                <h5 class="schedule-title">{{ $s->match_title }}</h5>
            </div>
            <div class="schedule-meta">
                <span><i class="fas fa-calendar"></i>{{ \Carbon\Carbon::parse($s->date)->format('d/m/Y') }}</span>
                <span><i class="fas fa-clock"></i>{{ \Carbon\Carbon::parse($s->time)->format('h:i A') }}</span>
                <span><i class="fas fa-map-marker-alt"></i>{{ $s->venue }}</span>
            </div>
            <span class="volunteer-badge"><i class="fas fa-hand-paper me-1"></i>Volunteer</span>
        </a>
        @endforeach
    @endif
</div>
@endsection
