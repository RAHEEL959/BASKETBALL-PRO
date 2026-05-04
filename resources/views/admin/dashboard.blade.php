@extends('layouts.admin')
@section('page-title', 'Dashboard')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="num">{{ $scheduleCount }}</div>
            <div class="label"><i class="fas fa-calendar-alt me-1"></i>Schedules</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="num">{{ $galleryCount }}</div>
            <div class="label"><i class="fas fa-images me-1"></i>Gallery</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="num">{{ $playerCount }}</div>
            <div class="label"><i class="fas fa-running me-1"></i>Players</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="num">{{ $contactCount }}</div>
            <div class="label"><i class="fas fa-envelope me-1"></i>Messages</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="num">{{ $volunteerCount }}</div>
            <div class="label"><i class="fas fa-hand-paper me-1"></i>Volunteers</div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-6 col-lg-3">
        <a href="{{ route('admin.schedules.create') }}" class="btn w-100 py-3" style="background:#f47c20;color:#000;font-weight:700;border-radius:10px;font-size:.88rem">
            <i class="fas fa-plus d-block mb-1" style="font-size:1.2rem"></i>Add Schedule
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a href="{{ route('admin.players.create') }}" class="btn w-100 py-3" style="background:#f47c20;color:#000;font-weight:700;border-radius:10px;font-size:.88rem">
            <i class="fas fa-plus d-block mb-1" style="font-size:1.2rem"></i>Add Player
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a href="{{ route('admin.volunteers.index') }}" class="btn w-100 py-3" style="background:#f47c20;color:#000;font-weight:700;border-radius:10px;font-size:.88rem">
            <i class="fas fa-hand-paper d-block mb-1" style="font-size:1.2rem"></i>Volunteers
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a href="{{ route('admin.contacts.index') }}" class="btn w-100 py-3" style="background:#222;color:#fff;font-weight:700;border-radius:10px;border:1px solid #f47c20;font-size:.88rem">
            <i class="fas fa-envelope d-block mb-1" style="font-size:1.2rem;color:#f47c20"></i>Messages
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a href="{{ route('admin.gallery.index') }}" class="btn w-100 py-3" style="background:#222;color:#fff;font-weight:700;border-radius:10px;border:1px solid #f47c20;font-size:.88rem">
            <i class="fas fa-images d-block mb-1" style="font-size:1.2rem;color:#f47c20"></i>Gallery
        </a>
    </div>
</div>
@endsection
