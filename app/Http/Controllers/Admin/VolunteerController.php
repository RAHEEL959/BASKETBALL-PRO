<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Volunteer;
use App\Models\Schedule;

class VolunteerController extends Controller
{
    public function index()
    {
        $volunteers = Volunteer::with('schedule')->latest()->get();
        return view('admin.volunteers.index', compact('volunteers'));
    }

    public function destroy(Volunteer $volunteer)
    {
        $volunteer->delete();
        return back()->with('success', 'Volunteer removed!');
    }
}
