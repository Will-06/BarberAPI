<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\User;
use App\Http\Requests\StoreAppointmentRequest;
use App\Notifications\NewAppointmentNotification;
use App\Notifications\AppointmentApprovedNotification;
use App\Notifications\AppointmentRejectedNotification;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class AppointmentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index(Request $request)
    {
        $user = $request->user();
        
        $query = $user->isAdmin() 
            ? Appointment::with(['user', 'haircut.images'])
            : $user->appointments()->with(['haircut.images']);

        if ($user->isAdmin() && $request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('date_from')) {
            $query->whereDate('appointment_date', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->whereDate('appointment_date', '<=', $request->date_to);
        }

        $appointments = $query->orderBy('created_at', 'desc')
                             ->paginate($request->get('per_page', 15));

        return response()->json($appointments);
    }

    public function store(StoreAppointmentRequest $request)
    {
        $user = $request->user();

        $appointment = $user->appointments()->create([
            'haircut_id' => $request->haircut_id,
            'custom_image_url' => $request->custom_image_url,
            'custom_description' => $request->custom_description,
            'appointment_date' => $request->appointment_date,
            'expires_at' => now()->addDays(7),
        ]);

        // Notificar a administradores
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new NewAppointmentNotification($appointment));
        }

        $appointment->load(['haircut.images', 'user']);

        return response()->json($appointment, Response::HTTP_CREATED);
    }

    public function show(Appointment $appointment)
    {
        $appointment->load(['haircut.images', 'user', 'messages.user']);

        return response()->json($appointment);
    }

    public function update(Request $request, Appointment $appointment)
    {
        $request->validate([
            'custom_image_url' => 'sometimes|nullable|url|max:500',
            'custom_description' => 'sometimes|nullable|string|max:1000',
            'appointment_date' => 'sometimes|date|after:today',
            'status' => 'sometimes|in:pending,approved,rejected'
        ]);

        $user = $request->user();

        if ($user->isClient()) {
            if (!$appointment->isPending()) {
                return response()->json([
                    'message' => 'Solo se pueden modificar citas pendientes'
                ], Response::HTTP_FORBIDDEN);
            }

            $appointment->update($request->only([
                'custom_image_url', 
                'custom_description', 
                'appointment_date'
            ]));
        }

        if ($user->isAdmin() && $request->has('status')) {
            $appointment->update(['status' => $request->status]);
        }

        $appointment->load(['haircut.images', 'user']);

        return response()->json($appointment);
    }

    public function destroy(Appointment $appointment, Request $request)
    {
        $user = $request->user();

        if (!$user->isAdmin() && $user->id !== $appointment->user_id) {
            return response()->json([
                'message' => 'No autorizado'
            ], Response::HTTP_FORBIDDEN);
        }

        $appointment->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }

    public function approve(Appointment $appointment, Request $request)
    {
        $user = $request->user();
        if (!$user->isAdmin()) {
            return response()->json([
                'message' => 'No autorizado. Se requiere rol de administrador'
            ], Response::HTTP_FORBIDDEN);
        }

        $appointment->approve();

        // Notificar al cliente
        $appointment->user->notify(new AppointmentApprovedNotification($appointment));

        return response()->json([
            'message' => 'Cita aprobada',
            'appointment' => $appointment->load(['user', 'haircut'])
        ]);
    }

    public function reject(Appointment $appointment, Request $request)
    {
        $user = $request->user();
        if (!$user->isAdmin()) {
            return response()->json([
                'message' => 'No autorizado. Se requiere rol de administrador'
            ], Response::HTTP_FORBIDDEN);
        }

        $reason = $request->get('reason');

        $appointment->reject();

        // Notificar al cliente
        $appointment->user->notify(new AppointmentRejectedNotification($appointment, $reason));

        return response()->json([
            'message' => 'Cita rechazada' . ($reason ? ': ' . $reason : ''),
            'appointment' => $appointment->load(['user', 'haircut'])
        ]);
    }

    public function stats(Request $request)
    {
        $user = $request->user();
        if (!$user->isAdmin()) {
            return response()->json([
                'message' => 'No autorizado. Se requiere rol de administrador'
            ], Response::HTTP_FORBIDDEN);
        }

        $stats = [
            'total' => Appointment::count(),
            'pending' => Appointment::where('status', 'pending')->count(),
            'approved' => Appointment::where('status', 'approved')->count(),
            'rejected' => Appointment::where('status', 'rejected')->count(),
            'expired' => Appointment::where('expires_at', '<', now())->count(),
            'custom_requests' => Appointment::whereNotNull('custom_description')->count(),
        ];

        return response()->json($stats);
    }
}
