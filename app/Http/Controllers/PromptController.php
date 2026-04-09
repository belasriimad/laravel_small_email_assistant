<?php

namespace App\Http\Controllers;

use App\Models\Prompt;
use Illuminate\Http\Request;

class PromptController extends Controller
{
    /**
     * Display add prompt form
     */
    public function create()
    {
        return view('prompts.create');
    }

    /**
     * Store a new prompt 
     */
    public function store(Request $request)
    {
        $request->validate([
            'prompt' => 'required|max:1000'
        ]);

        Prompt::create([
            'prompt' => $request->prompt
        ]);

        return to_route('home')->with('success', 'Prompt added successfully.');
    }

    /**
     * Choose a prompt
     */
    public function choosePrompt(Prompt $prompt)
    {
        session()->put('prompt', $prompt->prompt);
        return back();
    }
}
