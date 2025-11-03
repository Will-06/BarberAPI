<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class NewAppointmentNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Appointment $appointment) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $userName = $this->appointment->user->name;
        $hasCustom = $this->appointment->hasCustomRequest();

        return [
            'type' => 'new_appointment',
            'title' => 'Nueva Cita Solicitada',
            'message' => $hasCustom 
                ? "{$userName} ha solicitado una cita con un diseño personalizado"
                : "{$userName} ha solicitado una cita para el corte: {$this->appointment->haircut->name}",
            'appointment_id' => $this->appointment->id,
            'user_name' => $userName,
            'appointment_date' => $this->appointment->appointment_date?->format('Y-m-d H:i'),
            'is_custom' => $hasCustom,
        ];
    }
}