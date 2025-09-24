<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    public function index()
    {
        $appointments = Auth::user()->appointments()->with('service')->latest()->get();
        return view('appointments.index', compact('appointments'));
    }

    public function create(Service $service)
    {
        return view('appointments.create', compact('service'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'appointment_date' => 'required|date|after:now',
            'notes' => 'nullable|string|max:500'
        ]);

        Appointment::create([
            'user_id' => Auth::id(),
            'service_id' => $request->service_id,
            'appointment_date' => $request->appointment_date,
            'notes' => $request->notes,
            'status' => 'pendiente'
        ]);

        return redirect()->route('appointments.index')
            ->with('success', '¡Turno reservado correctamente! Te contactaremos para confirmarlo.');
    }

    public function destroy(Appointment $appointment)
    {
        $this->authorize('delete', $appointment);
        
        $appointment->update(['status' => 'cancelado']);
        
        return redirect()->back()->with('success', 'Turno cancelado correctamente.');
    }
}