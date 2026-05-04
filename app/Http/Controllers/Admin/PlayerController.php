<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Player;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PlayerController extends Controller
{
    public function index() {
        return view('admin.players.index', ['players' => Player::latest()->get()]);
    }

    public function create() {
        return view('admin.players.form', ['player' => new Player]);
    }

    public function store(Request $request) {
        $request->validate([
            'name'  => 'required|string|max:255',
            'image' => 'required|image|max:4096',
        ]);
        $path = $request->file('image')->store('players', 'public');
        Player::create(['name' => $request->name, 'image' => $path]);
        return redirect()->route('admin.players.index')->with('success', 'Player created!');
    }

    public function edit(Player $player) {
        return view('admin.players.form', compact('player'));
    }

    public function update(Request $request, Player $player) {
        $request->validate([
            'name'  => 'required|string|max:255',
            'image' => 'nullable|image|max:4096',
        ]);
        $data = ['name' => $request->name];
        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($player->image);
            $data['image'] = $request->file('image')->store('players', 'public');
        }
        $player->update($data);
        return redirect()->route('admin.players.index')->with('success', 'Player updated!');
    }

    public function destroy(Player $player) {
        Storage::disk('public')->delete($player->image);
        $player->delete();
        return back()->with('success', 'Player deleted!');
    }
}
