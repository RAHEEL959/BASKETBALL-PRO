<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index() {
        return view('admin.gallery.index', ['items' => Gallery::latest()->get()]);
    }

    public function destroy(Gallery $gallery) {
        Storage::disk('public')->delete($gallery->file_path);
        $gallery->delete();
        return back()->with('success', 'Item deleted!');
    }
}
