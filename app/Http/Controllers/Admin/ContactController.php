<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;

class ContactController extends Controller
{
    public function index() {
        return view('admin.contacts.index', ['contacts' => Contact::latest()->get()]);
    }

    public function destroy(Contact $contact) {
        $contact->delete();
        return back()->with('success', 'Message deleted!');
    }
}
