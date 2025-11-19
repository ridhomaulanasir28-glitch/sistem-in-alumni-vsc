<?php

namespace App\Http\Controllers\Api\Alumni;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventRegistrationController extends Controller
{
    public function index()
    {
        $registrations = Auth::user()->registrations()->with('event')->latest()->paginate(10);
        return response()->json($registrations);
    }

    public function store(Request $request, Event $event)
    {
        // Check if alumni is already registered
        if (Auth::user()->registrations()->where('event_id', $event->id)->exists()) {
            return response()->json(['message' => 'Anda sudah mendaftar untuk acara ini.'], 409); // Conflict
        }

        $registration = Registration::create([
            'event_id' => $event->id,
            'user_id' => Auth::id(),
            'status' => 'pending', // Default status
        ]);

        return response()->json(['message' => 'Pendaftaran acara berhasil.', 'registration' => $registration], 201);
    }

    // Optionally, alumni can cancel their registration
    public function destroy(Event $event)
    {
        $registration = Auth::user()->registrations()->where('event_id', $event->id)->firstOrFail();
        $registration->delete();
        return response()->json(['message' => 'Pendaftaran acara dibatalkan.'], 200);
    }
}