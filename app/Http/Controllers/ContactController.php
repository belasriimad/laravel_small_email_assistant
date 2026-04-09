<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Prompt;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * List of contacts and prompts
     */
    public function index()
    {
        $contacts = Contact::all();
        $prompts = Prompt::all();

        return view('home', compact('contacts', 'prompts'));
    }

    /**
     * Display add contact form
     */
    public function create()
    {
        return view('contacts.create');
    }

    /**
     * Store a new contact 
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|max:100|unique:contacts'
        ]);

        Contact::create([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return to_route('home')->with('success', 'Contact added successfully.');
    }

    /**
     * Choose a contact
     */
    public function chooseContact(Contact $contact)
    {
        session()->put('contact_name', $contact->name);
        return back();
    }

}
