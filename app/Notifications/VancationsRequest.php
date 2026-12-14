<?php

namespace App\Notifications;

use App\Models\VacationRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class VancationsRequest extends Notification
{
    use Queueable;

    protected $VacationRequest;

    public function __construct(VacationRequest $VacationRequest)
    {
        $this->VacationRequest = $VacationRequest;
    }

    // Definir canais: email e database, por exemplo
    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    // Canal email
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Pedido de Férias')
            ->greeting('Saudações Prezado!')
            ->line("O funcionário **{$this->VacationRequest->employee->name}** solicitou férias.")
            ->action('Ver Pedido', url('/admin/VacationRequest/' . $this->VacationRequest->id))
            ->line('Verifique e aprove se estiver tudo certo.');
    }

    // Canal banco de dados
    public function toDatabase($notifiable)
    {
        return [
            'VacationRequest_id' => $this->VacationRequest->id,
            'title'   => 'Solicitação de férias',
            'message' => "O Funcionário '{$this->VacationRequest->employee->name}' solicitou férias.",
        ];
    }
}
