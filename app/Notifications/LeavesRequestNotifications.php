<?php

namespace App\Notifications;

use App\Models\LeaveRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LeavesRequestNotifications extends Notification
{
    use Queueable;

    protected $LeaveRequest;

    public function __construct(LeaveRequest $LeaveRequest)
    {
        $this->LeaveRequest = $LeaveRequest;
    }


    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Pedido de Licença')
            ->greeting('Saudações Prezado!')
            ->line("O funcionário **{$this->LeaveRequest->employee->name}** solicitou licença.")
            ->action('Ver Pedido', url('/admin/LeaveRequest/' . $this->LeaveRequest->id))
            ->line('Verifique e aprove se estiver tudo certo.');
    }

    public function toArray($notifiable)
    {
        return [
            'LeaveRequest_id' => $this->LeaveRequest->id,
            'title'   => 'Solicitação de licença',
            'message' => "O Funcionário '{$this->LeaveRequest->employee->name}' solicitou licença.",
        ];
    }
}
