<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class StatusPesananNotification extends Notification
{
    use Queueable;

    protected $judul;
    protected $pesan;
    protected $orderId;
    protected $url;

    public function __construct($judul, $pesan, $orderId, $url)
    {
        $this->judul = $judul;
        $this->pesan = $pesan;
        $this->orderId = $orderId;
        $this->url = $url;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'judul' => $this->judul,
            'pesan' => $this->pesan,
            'order_id' => $this->orderId,
            'url' => $this->url,
        ];
    }
}