<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index() {
        return view('admin.schedules.index', ['schedules' => Schedule::latest()->get()]);
    }

    public function create() {
        return view('admin.schedules.form', ['schedule' => new Schedule]);
    }

    public function store(Request $request) {
        $request->validate([
            'match_title' => 'required|string|max:255',
            'date'        => 'required|date',
            'time'        => 'required',
            'venue'       => 'required|string|max:255',
        ]);
        Schedule::create($request->only('match_title', 'date', 'time', 'venue'));
        return redirect()->route('admin.schedules.index')->with('success', 'Schedule created!');
    }

    public function edit(Schedule $schedule) {
        return view('admin.schedules.form', compact('schedule'));
    }

    public function update(Request $request, Schedule $schedule) {
        $request->validate([
            'match_title' => 'required|string|max:255',
            'date'        => 'required|date',
            'time'        => 'required',
            'venue'       => 'required|string|max:255',
        ]);
        $schedule->update($request->only('match_title', 'date', 'time', 'venue'));
        return redirect()->route('admin.schedules.index')->with('success', 'Schedule updated!');
    }

    public function destroy(Schedule $schedule) {
        $schedule->delete();
        return back()->with('success', 'Schedule deleted!');
    }
}
