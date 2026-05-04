@extends('layouts.admin')
@section('page-title', 'Gallery')

@section('content')
<p class="text-muted small mb-3">
    Gallery uploads are managed from the <a href="{{ route('gallery') }}" target="_blank" style="color:#f47c20">public gallery page</a>. Delete items below.
</p>
<div class="row g-3">
    @forelse($items as $item)
    <div class="col-6 col-md-4 col-lg-3">
        <div style="background:#111;border-radius:10px;overflow:hidden;border:1px solid #2a2a2a">
            @if($item->type === 'image')
                <img src="{{ asset('storage/'.$item->file_path) }}" style="width:100%;height:140px;object-fit:cover" loading="lazy">
            @else
                <video style="width:100%;height:140px;object-fit:cover">
                    <source src="{{ asset('storage/'.$item->file_path) }}">
                </video>
            @endif
            <div style="padding:.5rem;display:flex;justify-content:space-between;align-items:center">
                <span style="background:#f47c20;color:#000;font-size:.65rem;font-weight:700;padding:.18rem .5rem;border-radius:20px;text-transform:uppercase">{{ $item->type }}</span>
                <form action="{{ route('admin.gallery.destroy', $item) }}" method="POST" onsubmit="return confirm('Delete?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger py-0 px-2" style="font-size:.75rem">✕</button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12"><p class="text-muted">No gallery items yet.</p></div>
    @endforelse
</div>
@endsection
