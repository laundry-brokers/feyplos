<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class InventoryOutNotification extends Notification
{
    use Queueable;

    protected $inventoryItem;
    protected $quantity;

    public function __construct($inventoryItem, $quantity)
    {
        $this->inventoryItem = $inventoryItem;
        $this->quantity = $quantity;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'message' => 'Se ha realizado una salida de inventario del producto: ' . $this->inventoryItem->model,
            'id' => $this->inventoryItem->id,
            'quantity' => $this->quantity,
        ];
    }
}

