<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\AppointmentMessage;
use App\Models\User;
use App\Notifications\NewMessageNotification;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class AppointmentMessageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index(Appointment $appointment)
    {
        $this->authorize('view', $appointment);

        $messages = $appointment->messages()
            ->with('user')
            ->orderBy('created_at', 'asc')
            ->paginate(50);

        return response()->json($messages);
    }

    public function store(Request $request, Appointment $appointment)
    {
        $this->authorize('view', $appointment);

        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $message = $appointment->messages()->create([
            'user_id' => $request->user()->id,
            'message' => $request->message,
        ]);

        $message->load('user');

        // Determinar destinatario y notificar
        $recipient = $request->user()->id === $appointment->user_id 
            ? User::where('role', 'admin')->first()
            : $appointment->user;

        if ($recipient) {
            $recipient->notify(new NewMessageNotification($appointment, $message));
        }

        return response()->json($message, Response::HTTP_CREATED);
    }

    public function show(Appointment $appointment, AppointmentMessage $message)
    {
        $this->authorize('view', $appointment);

        $message->load('user');

        return response()->json($message);
    }

    public function update(Request $request, Appointment $appointment, AppointmentMessage $message)
    {
        $this->authorize('view', $appointment);

        if ($message->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Solo puedes editar tus propios mensajes'
            ], Response::HTTP_FORBIDDEN);
        }

        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $message->update(['message' => $request->message]);

        return response()->json($message);
    }

    public function destroy(Appointment $appointment, AppointmentMessage $message)
    {
        $this->authorize('view', $appointment);

        if ($message->user_id !== request()->user()->id) {
            return response()->json([
                'message' => 'Solo puedes eliminar tus propios mensajes'
            ], Response::HTTP_FORBIDDEN);
        }

        $message->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
