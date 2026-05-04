@extends('layouts.app')

@push('styles')
<style>
    .gallery-topbar { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.2rem; flex-wrap: wrap; gap: .75rem; }
    .gallery-hint { color: #aaa; font-size: .85rem; margin: 0; }
    .upload-plus-btn {
        width: 46px; height: 46px; border-radius: 50%; border: 0;
        background: linear-gradient(135deg, #ffd348, #f47c20);
        color: #121212; font-size: 1.4rem; font-weight: 900;
        box-shadow: 0 8px 20px rgba(244,124,32,.3);
        transition: transform .2s, box-shadow .2s;
        flex-shrink: 0;
    }
    .upload-plus-btn:hover { transform: scale(1.06); box-shadow: 0 12px 26px rgba(244,124,32,.42); }
    .gallery-card { position: relative; border-radius: 12px; overflow: hidden; background: #111; border: 1px solid #2a2a2a; }
    .gallery-card img, .gallery-card video { width: 100%; height: 190px; object-fit: cover; display: block; }
    .gallery-card video { background: #000; }
    .gallery-meta { position: absolute; top: 8px; right: 8px; background: rgba(0,0,0,.7); color: #fff; font-size: .65rem; font-weight: 700; padding: .22rem .5rem; border-radius: 999px; text-transform: uppercase; }
    .gallery-actions { position: absolute; left: 0; right: 0; bottom: 0; display: flex; gap: .4rem; justify-content: center; padding: .55rem; background: linear-gradient(to top, rgba(0,0,0,.75), transparent); }
    .gallery-action-btn { border: 1px solid rgba(255,255,255,.25); background: rgba(18,18,18,.7); color: #fff; border-radius: 999px; padding: .28rem .7rem; font-size: .74rem; text-decoration: none; transition: background .2s, color .2s; }
    .gallery-action-btn:hover { background: var(--orange); border-color: var(--orange); color: #111; }
    #galleryUploadForm, #galleryFileInput { display: none; }
    .modal-content.gallery-preview-modal { background: rgba(5,5,5,.97); border: 1px solid #222; }
    .preview-area { display: flex; align-items: center; justify-content: center; min-height: 70vh; position: relative; padding: 0 3.5rem; }
    .preview-area img, .preview-area video { max-width: 100%; max-height: 76vh; border-radius: 8px; background: #000; }
    .preview-nav-btn { position: absolute; top: 50%; transform: translateY(-50%); width: 42px; height: 42px; border-radius: 50%; border: 1px solid rgba(255,255,255,.3); background: rgba(0,0,0,.5); color: #fff; display: inline-flex; align-items: center; justify-content: center; font-size: .95rem; transition: background .2s; }
    .preview-nav-btn:hover { background: var(--orange); border-color: var(--orange); color: #111; }
    .preview-nav-btn:disabled { opacity: .3; cursor: not-allowed; }
    #previewPrevBtn { left: .5rem; }
    #previewNextBtn { right: .5rem; }
    @media (max-width: 575.98px) {
        .gallery-card img, .gallery-card video { height: 155px; }
        .preview-area { min-height: 55vh; padding: 0 2.8rem; }
        .preview-nav-btn { width: 36px; height: 36px; font-size: .8rem; }
        #previewPrevBtn { left: .25rem; }
        #previewNextBtn { right: .25rem; }
    }
</style>
@endpush

@section('content')
<div class="page-hero">
    <div class="container px-3">
        <h1 class="section-title">Gallery</h1>
    </div>
</div>
<div class="container px-3 py-4">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <div class="gallery-topbar">
        <p class="gallery-hint"><i class="fas fa-info-circle me-1" style="color:var(--orange)"></i>Tap preview to view full screen. Max 50MB.</p>
        <button type="button" id="openUpload" class="upload-plus-btn" title="Upload media">+</button>
    </div>

    <form id="galleryUploadForm" action="{{ route('gallery.upload') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="file" id="galleryFileInput" name="file" accept="image/*,video/*">
    </form>

    @if($items->isEmpty())
        <p class="text-muted text-center py-4">No media uploaded yet.</p>
    @else
    <div class="row g-3">
        @foreach($items as $item)
        @php $mediaUrl = asset('storage/'.$item->file_path); @endphp
        <div class="col-6 col-md-4 col-lg-3">
            <div class="gallery-card">
                @if($item->type === 'image')
                    <img src="{{ $mediaUrl }}" alt="Gallery Image" loading="lazy">
                @else
                    <video muted playsinline preload="metadata"><source src="{{ $mediaUrl }}"></video>
                @endif
                <span class="gallery-meta">{{ $item->type }}</span>
                <div class="gallery-actions">
                    <button type="button" class="gallery-action-btn preview-trigger"
                        data-index="{{ $loop->index }}" data-type="{{ $item->type }}" data-src="{{ $mediaUrl }}">
                        <i class="fas fa-expand me-1"></i>Preview
                    </button>
                    <a class="gallery-action-btn" href="{{ $mediaUrl }}" download>
                        <i class="fas fa-download me-1"></i>Save
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>

<div class="modal fade" id="mediaPreviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content gallery-preview-modal text-white">
            <div class="modal-header border-secondary py-2">
                <h5 class="modal-title fs-6">Media Preview</h5>
                <div class="d-flex align-items-center gap-2">
                    <a id="modalDownloadBtn" href="#" class="btn btn-orange btn-sm" download>
                        <i class="fas fa-download me-1"></i>Download
                    </a>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
            </div>
            <div class="modal-body preview-area" id="mediaPreviewContainer">
                <button type="button" class="preview-nav-btn" id="previewPrevBtn"><i class="fas fa-chevron-left"></i></button>
                <button type="button" class="preview-nav-btn" id="previewNextBtn"><i class="fas fa-chevron-right"></i></button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('openUpload').addEventListener('click', () => document.getElementById('galleryFileInput').click());
    document.getElementById('galleryFileInput').addEventListener('change', function() {
        if (this.files.length) document.getElementById('galleryUploadForm').submit();
    });

    const modalEl = document.getElementById('mediaPreviewModal');
    const modal = new bootstrap.Modal(modalEl);
    const container = document.getElementById('mediaPreviewContainer');
    const dlBtn = document.getElementById('modalDownloadBtn');
    const prevBtn = document.getElementById('previewPrevBtn');
    const nextBtn = document.getElementById('previewNextBtn');
    const triggers = document.querySelectorAll('.preview-trigger');
    const items = Array.from(triggers).map(b => ({ type: b.dataset.type, src: b.dataset.src }));
    let cur = -1;

    function updateNav() { prevBtn.disabled = cur <= 0; nextBtn.disabled = cur >= items.length - 1; }

    function show(i) {
        const m = items[i]; if (!m) return;
        cur = i; dlBtn.href = m.src;
        const old = container.querySelector('.preview-media');
        if (old) { if (old.tagName === 'VIDEO') old.pause(); old.remove(); }
        const el = m.type === 'video' ? Object.assign(document.createElement('video'), { src: m.src, controls: true, autoplay: true }) : Object.assign(document.createElement('img'), { src: m.src, alt: 'Preview' });
        el.className = 'preview-media';
        if (m.type === 'video') el.setAttribute('playsinline', '');
        container.appendChild(el);
        updateNav();
    }

    triggers.forEach(b => b.addEventListener('click', function() { show(+this.dataset.index); modal.show(); }));
    prevBtn.addEventListener('click', () => cur > 0 && show(cur - 1));
    nextBtn.addEventListener('click', () => cur < items.length - 1 && show(cur + 1));
    modalEl.addEventListener('keydown', e => {
        if (e.key === 'ArrowLeft' && cur > 0) show(cur - 1);
        if (e.key === 'ArrowRight' && cur < items.length - 1) show(cur + 1);
    });
    modalEl.addEventListener('hidden.bs.modal', () => {
        const v = container.querySelector('.preview-media');
        if (v) { if (v.tagName === 'VIDEO') { v.pause(); v.currentTime = 0; } v.remove(); }
        cur = -1; updateNav();
    });
    updateNav();
</script>
@endpush
