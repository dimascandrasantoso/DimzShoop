<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewOrderNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $type,
        public string $invoice,
        public string $userName,
        public float $total,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => $this->type,
            'invoice' => $this->invoice,
            'user_name' => $this->userName,
            'total' => $this->total,
            'message' => 'Pesanan baru ' . ($this->type === 'joki' ? 'Jasa Joki' : 'Top Up') . ' dari ' . $this->userName . ' (#' . $this->invoice . ')',
            'url' => route('admin.transactions.index'),
        ];
    }
}
