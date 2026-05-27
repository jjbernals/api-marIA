<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    // Consultar disponibilidad o citas de un paciente
    public function index(Request $request)
    {
        // MarIA puede buscar por teléfono para ver las citas de un paciente
        if ($request->has('phone')) {
            $appointments = Appointment::where('patient_phone', $request->phone)
                                       ->where('status', 'scheduled')
                                       ->get();
            return response()->json($appointments);
        }

        return response()->json(['message' => 'Parámetro de búsqueda requerido'], 400);
    }

    // Agendar una cita nueva
    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_name' => 'required|string',
            'patient_phone' => 'required|string',
            'specialty_or_doctor' => 'nullable|string',
            'appointment_date' => 'required|date' // Retell debe enviar formato YYYY-MM-DD HH:MM
        ]);

        $appointment = Appointment::create($validated);

        return response()->json([
            'message' => 'Cita agendada exitosamente',
            'appointment' => $appointment
        ], 201);
    }

    // Mostrar una cita específica
    public function show(string $id)
    {
        $appointment = Appointment::findOrFail($id);
        return response()->json($appointment);
    }

    // Actualizar/Mover una cita
    public function update(Request $request, string $id)
    {
        $appointment = Appointment::findOrFail($id);
        
        $appointment->update($request->only(['appointment_date', 'status', 'specialty_or_doctor']));

        return response()->json([
            'message' => 'Cita actualizada exitosamente',
            'appointment' => $appointment
        ]);
    }

    // Eliminar/Cancelar una cita
    public function destroy(string $id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->update(['status' => 'cancelled']); // Es mejor hacer un soft delete o cambiar el estado a cancelado

        return response()->json(['message' => 'Cita cancelada exitosamente']);
    }
}