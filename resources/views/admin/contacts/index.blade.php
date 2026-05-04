@extends('layouts.admin')
@section('page-title', 'Messages')

@section('content')
<div class="admin-card">
    <div class="table-responsive">
        <table class="table table-dark table-hover mb-0">
            <thead>
                <tr><th>Name</th><th>Email</th><th>Message</th><th>Date</th><th>Action</th></tr>
            </thead>
            <tbody>
                @forelse($contacts as $c)
                <tr>
                    <td class="fw-bold">{{ $c->name }}</td>
                    <td><a href="mailto:{{ $c->email }}" style="color:#f47c20">{{ $c->email }}</a></td>
                    <td style="max-width:220px">{{ Str::limit($c->message, 60) }}</td>
                    <td class="text-muted small">{{ $c->created_at->format('d/m/Y') }}</td>
                    <td>
                        <form action="{{ route('admin.contacts.destroy', $c) }}" method="POST" onsubmit="return confirm('Delete?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Del</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-3">No messages yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
