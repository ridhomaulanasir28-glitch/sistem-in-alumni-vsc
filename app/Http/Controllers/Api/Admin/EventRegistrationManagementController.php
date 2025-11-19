<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EventRegistrationManagementController extends Controller
{
    public function index(Event $event)
    {
        $registrations = $event->registrations()->with('user.alumni')->paginate(10);
        return response()->json($registrations);
    }

    public function show(Event $event, Registration $registration)
    {
        return response()->json($registration->load('user.alumni', 'event'));
    }

    public function update(Request $request, Event $event, Registration $registration)
    {
        $request->validate([
            'status' => ['required', 'string', Rule::in(['pending', 'approved', 'rejected', 'attended'])],
        ]);

        $registration->update(['status' => $request->status]);
        return response()->json(['message' => 'Status pendaftaran berhasil diperbarui.', 'registration' => $registration]);
    }

    public function destroy(Event $event, Registration $registration)
    {
        $registration->delete();
        return response()->json(['message' => 'Pendaftaran berhasil dihapus.']);
    }
}