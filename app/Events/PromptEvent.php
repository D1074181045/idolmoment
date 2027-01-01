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
    public $action;

    /**
     * Create a new event instance.
     *
     * @param $channel
     * @param $type
     * @param $message
     * @param string|null $action 觸發此通知的操作，前端用來選擇動畫
     */
    public function __construct($channel, $type, $message, $action = null)
    {
        $this->channel = $channel;
        $this->type = $type;
        $this->message = $message;
        $this->action = $action;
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
            'message' => $this->message,
            'action' => $this->action
        ];
    }

    public function broadcastAs()
    {
        return 'danger-event';
    }
}
