<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $contact = Contact::first();

        return view('contact.index', [
            'contact' => $contact,
            'title' => 'Kontak Kami',
            'breadcrumb' => 'Kontak'
        ]);
    }
}
