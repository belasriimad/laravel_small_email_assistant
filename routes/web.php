<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PromptController;
use App\Http\Controllers\AgentController;

//contacts routes
Route::get('/', [ContactController::class, 'index'])->name('home');
Route::get('contacts/create', [ContactController::class, 'create'])->name('contacts.create');
Route::post('contacts', [ContactController::class, 'store'])->name('contacts.store');
Route::get('choose/{contact}/contacts', [ContactController::class, 'chooseContact'])->name('contacts.choose');
//prompts routes
Route::get('prompts/create', [PromptController::class, 'create'])->name('prompts.create');
Route::post('prompts', [PromptController::class, 'store'])->name('prompts.store');
Route::get('choose/{prompt}/prompts', [PromptController::class, 'choosePrompt'])->name('prompts.choose');
//agent routes
Route::post('agent', [AgentController::class, 'prompt'])->name('prompt.send');
