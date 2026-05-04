<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Player;
use App\Models\Gallery;
use App\Models\Contact;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index() {
        return view('home');
    }

    public function schedule() {
        $schedules = Schedule::orderBy('date')->get();
        return view('schedule', compact('schedules'));
    }

    public function players() {
        $players = Player::all();
        return view('players', compact('players'));
    }

    public function gallery() {
        $items = Gallery::latest()->get();
        return view('gallery', compact('items'));
    }

    public function galleryUpload(Request $request) {
        $request->validate([
            'file' => 'required|file|mimes:jpg,jpeg,png,gif,mp4,mov,avi|max:102400',
        ]);
        $file = $request->file('file');
        $ext = strtolower($file->getClientOriginalExtension());
        $type = in_array($ext, ['mp4', 'mov', 'avi']) ? 'video' : 'image';
        $path = $file->store('gallery', 'public');
        Gallery::create(['file_path' => $path, 'type' => $type]);
        return back()->with('success', 'Uploaded successfully!');
    }

    public function contact() {
        return view('contact');
    }

    public function contactStore(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required|string',
        ]);
        Contact::create($request->only('name', 'email', 'message'));
        return back()->with('success', 'Message sent successfully!');
    }
}
