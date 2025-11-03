<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class AppointmentRejectedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Appointment $appointment, public ?string $reason = null) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $message = $this->appointment->hasCustomRequest()
            ? "Tu solicitud de cita personalizada ha sido rechazada"
            : "Tu cita para '{$this->appointment->haircut->name}' ha sido rechazada";

        if ($this->reason) {
            $message .= ". Razón: {$this->reason}";
        }

        return [
            'type' => 'appointment_rejected',
            'title' => 'Cita Rechazada',
            'message' => $message,
            'appointment_id' => $this->appointment->id,
            'reason' => $this->reason,
        ];
    }
}