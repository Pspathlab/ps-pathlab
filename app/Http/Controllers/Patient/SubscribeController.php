<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subscription;

class SubscribeController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        // CHECK IF EMAIL ALREADY EXISTS
        $exists = Subscription::where('email', $request->email)->exists();

        if ($exists) {
            return back()->with('error', 'You are already subscribed!');
        }

        // SAVE NEW SUBSCRIBER

        Subscription::create([
            'email' => $request->email,
        ]);

        return back()->with('success', 'Thank you for subscribing!');
    }
}
