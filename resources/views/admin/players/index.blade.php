@extends('layouts.admin')
@section('page-title', 'Players')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <span class="text-muted small">{{ $players->count() }} players</span>
    <a href="{{ route('admin.players.create') }}" class="btn btn-sm" style="background:#f47c20;color:#000;font-weight:700">
        <i class="fas fa-plus me-1"></i>Add Player
    </a>
</div>
<div class="admin-card">
    <div class="table-responsive">
        <table class="table table-dark table-hover mb-0">
            <thead>
                <tr><th>Image</th><th>Name</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($players as $player)
                <tr>
                    <td><img src="{{ asset('storage/'.$player->image) }}" style="width:52px;height:52px;object-fit:cover;border-radius:50%;border:2px solid #f47c20"></td>
                    <td class="align-middle fw-bold">{{ $player->name }}</td>
                    <td class="align-middle">
                        <a href="{{ route('admin.players.edit', $player) }}" class="btn btn-sm btn-warning me-1">Edit</a>
                        <form action="{{ route('admin.players.destroy', $player) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Del</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="3" class="text-center text-muted py-3">No players yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
