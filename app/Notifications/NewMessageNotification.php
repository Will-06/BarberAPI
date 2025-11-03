<?php

namespace App\Notifications;

use App\Models\Appointment;
use App\Models\AppointmentMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str; // <-- Import necesario

class NewMessageNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Appointment $appointment, 
        public AppointmentMessage $message
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $senderName = $this->message->user->name;
        $isFromAdmin = $this->message->user->isAdmin();

        return [
            'type' => 'new_message',
            'title' => $isFromAdmin ? 'Mensaje del Barbero' : 'Mensaje del Cliente',
            'message' => "Nuevo mensaje de {$senderName}: " . Str::limit($this->message->message, 100),
            'appointment_id' => $this->appointment->id,
            'message_id' => $this->message->id,
            'sender_name' => $senderName,
            'is_from_admin' => $isFromAdmin,
        ];
    }
}
