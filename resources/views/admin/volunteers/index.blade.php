@extends('layouts.admin')
@section('page-title', 'Volunteers')

@section('content')
<div class="admin-card">
    <div class="table-responsive">
        <table class="table table-dark table-hover mb-0">
            <thead>
                <tr><th>Name</th><th>Match</th><th>Date</th><th>Message</th><th>Registered</th><th>Action</th></tr>
            </thead>
            <tbody>
                @forelse($volunteers as $v)
                <tr>
                    <td class="fw-bold">{{ $v->name }}</td>
                    <td style="color:#f47c20">{{ $v->schedule->match_title ?? '—' }}</td>
                    <td class="text-muted small">
                        @if($v->schedule) {{ \Carbon\Carbon::parse($v->schedule->date)->format('d/m/Y') }} @endif
                    </td>
                    <td style="max-width:200px;color:#ccc;font-style:italic;font-size:.82rem">
                        {{ $v->message ? '"'.Str::limit($v->message, 60).'"' : '—' }}
                    </td>
                    <td class="text-muted small">{{ $v->created_at->format('d/m/Y') }}</td>
                    <td>
                        <form action="{{ route('admin.volunteers.destroy', $v) }}" method="POST" onsubmit="return confirm('Remove?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Del</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-3">No volunteers yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
