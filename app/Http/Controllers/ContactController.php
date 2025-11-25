<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        // toont gewoon de blade
        return view('pages.contact');
    }

    public function send(Request $request)
    {
        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:100'],
            'email'   => ['required', 'email', 'max:255'],
            'subject' => ['nullable', 'string', 'max:150'],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        // stuur mail naar interne inbox
        Mail::to('info@bmlik.be')
            ->send(new ContactMail($validated));

        return back()->with('success', 'Bedankt voor je bericht! We nemen spoedig contact op.');
    }
}
