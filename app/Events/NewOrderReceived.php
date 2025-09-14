<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Model\Order;
use App\Services\PusherService;

class NewOrderReceived
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $order;

    /**
     * Create a new event instance.
     */
    public function __construct(Order $order)
    {
        $this->order = $order;
        
        // Trigger Pusher notification immediately
        $this->triggerPusherNotification();
    }

    /**
     * Trigger Pusher notification using our custom service.
     */
    private function triggerPusherNotification()
    {
        $pusher = new PusherService();
        
        $data = [
            'id' => $this->order->id,
            'title' => 'New Order Received',
            'message' => 'Order #' . $this->order->id . ' from ' . ($this->order->customer->f_name ?? 'Guest') . ' - ' . \App\CentralLogics\Helpers::set_price($this->order->order_amount),
            'order_id' => $this->order->id,
            'customer_name' => $this->order->customer->f_name ?? 'Guest',
            'order_amount' => \App\CentralLogics\Helpers::set_price($this->order->order_amount),
            'order_status' => $this->order->order_status,
            'created_at' => $this->order->created_at->diffForHumans(),
            'branch_name' => $this->order->branch->name ?? 'Main Branch',
            'type' => 'new_order'
        ];

        $pusher->trigger('new-orders', 'order.received', $data);
    }
}
