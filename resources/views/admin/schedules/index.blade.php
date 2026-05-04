@extends('layouts.admin')
@section('page-title', 'Schedules')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <span class="text-muted small">{{ $schedules->count() }} matches</span>
    <a href="{{ route('admin.schedules.create') }}" class="btn btn-sm" style="background:#f47c20;color:#000;font-weight:700">
        <i class="fas fa-plus me-1"></i>Add Schedule
    </a>
</div>
<div class="admin-card">
    <div class="table-responsive">
        <table class="table table-dark table-hover mb-0">
            <thead>
                <tr><th>Title</th><th>Date</th><th>Time</th><th>Venue</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($schedules as $s)
                <tr>
                    <td>{{ $s->match_title }}</td>
                    <td>{{ \Carbon\Carbon::parse($s->date)->format('d/m/Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($s->time)->format('h:i A') }}</td>
                    <td>{{ $s->venue }}</td>
                    <td>
                        <a href="{{ route('admin.schedules.edit', $s) }}" class="btn btn-sm btn-warning me-1">Edit</a>
                        <form action="{{ route('admin.schedules.destroy', $s) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Del</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-3">No schedules yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
