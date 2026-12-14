<?php

namespace App\Notifications;

use App\Models\VacationRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class VacationResponse extends Notification
{
    use Queueable;

    protected $vacationRequest;
    protected $status;

    public function __construct($vacationRequest, $status)
    {
        $this->vacationRequest = $vacationRequest;
        $this->status = $status;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'vacation_request_id' => $this->vacationRequest->id,
            'title' => 'Resposta ao Pedido de Férias',
            'message' => $this->status === 'approved'
                ? 'Seu pedido de férias foi APROVADO'
                : 'Seu pedido de férias foi REJEITADO',
            'status' => $this->status
        ];
    }
}