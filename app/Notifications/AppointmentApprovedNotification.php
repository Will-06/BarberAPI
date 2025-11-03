<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class AppointmentApprovedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Appointment $appointment) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $appointmentDate = $this->appointment->appointment_date?->format('d/m/Y H:i');

        return [
            'type' => 'appointment_approved',
            'title' => 'Cita Aprobada 🎉',
            'message' => $this->appointment->hasCustomRequest()
                ? "Tu solicitud de cita personalizada ha sido aprobada para el {$appointmentDate}"
                : "Tu cita para '{$this->appointment->haircut->name}' ha sido aprobada para el {$appointmentDate}",
            'appointment_id' => $this->appointment->id,
            'appointment_date' => $this->appointment->appointment_date?->format('Y-m-d H:i'),
        ];
    }
}