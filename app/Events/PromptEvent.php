<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PromptEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $channel;
    public $type;
    public $message;

    /**
     * Create a new event instance.
     *
     * @param $channel
     * @param $type
     * @param $message
     */
    public function __construct($channel, $type, $message)
    {
        $this->channel = $channel;
        $this->type = $type;
        $this->message = $message;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return Channel|array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('danger-channel-' . $this->channel);
    }

    public function broadcastWith()
    {
        return [
            'type' => $this->type,
            'message' => $this->message
        ];
    }

    public function broadcastAs()
    {
        return 'danger-event';
    }
}
