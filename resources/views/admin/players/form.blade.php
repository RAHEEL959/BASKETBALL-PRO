@extends('layouts.admin')
@section('page-title', $player->exists ? 'Edit Player' : 'Add Player')

@section('content')
<div class="admin-card" style="max-width:480px">
    <form action="{{ $player->exists ? route('admin.players.update', $player) : route('admin.players.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if($player->exists) @method('PUT') @endif
        <div class="mb-3">
            <label class="form-label">Player Name</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name', $player->name) }}" placeholder="Player name">
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-4">
            <label class="form-label">Player Image {{ $player->exists ? '(leave blank to keep current)' : '' }}</label>
            @if($player->exists && $player->image)
                <div class="mb-2"><img src="{{ asset('storage/'.$player->image) }}" style="height:70px;border-radius:50%;border:2px solid #f47c20"></div>
            @endif
            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
            @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <button type="submit" class="btn" style="background:#f47c20;color:#000;font-weight:700">
                {{ $player->exists ? 'Update' : 'Create' }}
            </button>
            <a href="{{ route('admin.players.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
