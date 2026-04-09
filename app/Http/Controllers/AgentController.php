<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use App\Mail\AiEmail;

class AgentController extends Controller
{
    /**
     * Send prompt to ai assistant
     */
    public function prompt(Request $request)
    {
        $prompt = $request->prompt;
        $filledPrompt = str_replace('{friend_name}', $request->contact_name, $prompt);

        $contact = Contact::where('name', $request->contact_name)->first();

        if(!$contact) {
            return to_route('home')->with('error', 'Contact not found.');
        }

        $response = Http::withHeaders([
            'Authorization' => 'Bearer '. env('HUGGING_FACE_TOKEN'),
            'Content-Type' => 'application/json'
        ])
        ->withOptions(['verify' => false])
        ->post('https://router.huggingface.co/v1/chat/completions', [
            "model" => "openai/gpt-oss-120b:fastest",
            "messages" => [
                [
                    "role" => "user",
                    "content" => $filledPrompt
                ]
            ],
            'max_tokens' => 200,
            'temperature' => 0.7
        ]);

        $data = $response->json();

        $aiMessage = $data['choices'][0]['message']['content'] ?? null;

        if(!$aiMessage) {
            return to_route('home')->with('error', 'Something went wrong try again later.');
        }

        Mail::to($contact->email)->send(new AiEmail($aiMessage));

        session()->forget(['contact_name', 'prompt']);

        return to_route('home')->with('success', 'Message sent successfully.');
    }
}
