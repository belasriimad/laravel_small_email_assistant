@extends('layouts.app')

@section('content')
    <div class="row my-5">
        <div class="col-md-4">
            <form action="{{ route('prompt.send') }}" method="post">
                @csrf
                <div class="mb-3">
                    <input 
                        type="text" 
                        name="contact_name"
                        placeholder="Choose a contact from the list"
                        class="form-control"
                        value="{{ session('contact_name') }}"    
                        readonly
                    >
                </div>
                <div class="mb-3">
                    <textarea 
                        rows="5" 
                        name="prompt" 
                        placeholder="Choose a prompt from the list"
                        class="form-control"
                        value="{{ session('prompt') }}"    
                        readonly    
                    >{{ session('prompt') }}</textarea>
                </div>
                @if (session('contact_name') &&  session('prompt'))
                    <button class="btn btn-primary">
                        Submit
                    </button>
                @endif
            </form>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mt-2">
                        List of contacts
                    </h5>
                </div>
                <div class="card-body">
                    <ul class="list-group">
                        @foreach ($contacts as $contact)
                            <li class="list-group-item @if(session('contact_name') === $contact->name)) active @endif">
                                 <a href="{{ route('contacts.choose', $contact->id) }}" 
                                    class="text-decoration-none @if(session('contact_name') === $contact->name)) text-white @else text-dark @endif">
                                    {{ $contact->name }}
                                 </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mt-2">
                        List of prompts
                    </h5>
                </div>
                <div class="card-body">
                    <ul class="list-group">
                        @foreach ($prompts as $prompt)
                            <li class="list-group-item @if(session('prompt') === $prompt->prompt)) active @endif">
                                 <a href="{{ route('prompts.choose', $prompt->id) }}" class="text-decoration-none @if(session('prompt') === $prompt->prompt)) text-white @else text-dark @endif">
                                    {{ $prompt->prompt }}
                                 </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection