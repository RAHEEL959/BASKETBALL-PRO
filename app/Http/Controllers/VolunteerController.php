<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Volunteer;
use Illuminate\Http\Request;

class VolunteerController extends Controller
{
    public function show(Schedule $schedule)
    {
        $volunteers = Volunteer::where('schedule_id', $schedule->id)->latest()->get();
        return view('volunteer', compact('schedule', 'volunteers'));
    }

    public function store(Request $request, Schedule $schedule)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'message' => 'nullable|string|max:1000',
        ]);

        Volunteer::create([
            'schedule_id' => $schedule->id,
            'name'        => $request->name,
            'message'     => $request->message,
        ]);

        return back()->with('success', 'Thank you for volunteering!');
    }
}
