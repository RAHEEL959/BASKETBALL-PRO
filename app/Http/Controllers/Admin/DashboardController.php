<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use App\Models\Player;
use App\Models\Gallery;
use App\Models\Contact;
use App\Models\Volunteer;

class DashboardController extends Controller
{
    public function index() {
        return view('admin.dashboard', [
            'scheduleCount'  => Schedule::count(),
            'galleryCount'   => Gallery::count(),
            'playerCount'    => Player::count(),
            'contactCount'   => Contact::count(),
            'volunteerCount' => Volunteer::count(),
        ]);
    }
}
