@extends('layouts.admin')
@section('page-title', $schedule->exists ? 'Edit Schedule' : 'Add Schedule')

@section('content')
<div class="admin-card" style="max-width:560px">
    <form action="{{ $schedule->exists ? route('admin.schedules.update', $schedule) : route('admin.schedules.store') }}" method="POST">
        @csrf
        @if($schedule->exists) @method('PUT') @endif
        <div class="mb-3">
            <label class="form-label">Match Title</label>
            <input type="text" name="match_title" class="form-control @error('match_title') is-invalid @enderror"
                value="{{ old('match_title', $schedule->match_title) }}" placeholder="e.g. Pindi vs Lahore">
            @error('match_title')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="row g-3 mb-3">
            <div class="col-6">
                <label class="form-label">Date</label>
                <input type="date" name="date" class="form-control @error('date') is-invalid @enderror"
                    value="{{ old('date', $schedule->date) }}">
                @error('date')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-6">
                <label class="form-label">Time</label>
                <input type="time" name="time" class="form-control @error('time') is-invalid @enderror"
                    value="{{ old('time', $schedule->time) }}">
                @error('time')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="mb-4">
            <label class="form-label">Venue</label>
            <input type="text" name="venue" class="form-control @error('venue') is-invalid @enderror"
                value="{{ old('venue', $schedule->venue) }}" placeholder="e.g. Main Arena">
            @error('venue')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <button type="submit" class="btn" style="background:#f47c20;color:#000;font-weight:700">
                {{ $schedule->exists ? 'Update' : 'Create' }}
            </button>
            <a href="{{ route('admin.schedules.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
