<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LeavesResponseNotifications extends Notification
{
    use Queueable;

    protected $LeaveRequest;
    protected $status;

    public function __construct($LeaveRequest, $status)
    {
        $this->LeaveRequest = $LeaveRequest;
        $this->status = $status;
    }

    public function via($notifiable)
    {
        return ['database'];
    }
    public function toDatabase($notifiable)
    {
        return [
            'LeaveRequest_id' => $this->LeaveRequest->id,
            'title' => 'Resposta ao Pedido de Licença',
            'message' => $this->status === 'approved'
                ? 'Seu pedido de licença foi APROVADO'
                : 'Seu pedido de licença foi REJEITADO',
            'status' => $this->status
        ];
    }
}
