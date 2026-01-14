<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('portfolio');
});

Route::post('/contact', function () {
    // Contact form handler
    $validated = request()->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email',
        'message' => 'required|string',
    ]);

    // Here you can send email or save to database
    // For now, just return success

    return back()->with('success', 'Thank you for your message! I will get back to you soon.');
})->name('contact.send');
