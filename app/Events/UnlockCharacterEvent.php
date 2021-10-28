<?php

namespace App\Events;

use App\Other\UserNameCrypto;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class UnlockCharacterEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels, UserNameCrypto;

    public $character;
    public $channel;

    /**
     * Create a new event instance.
     *
     * @param $character
     * @param $channel
     */
    public function __construct($character, $channel)
    {
        $this->character = $character;
        $this->channel = $channel;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return Channel|array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('unlock-character-channel-' . $this->channel);
    }

    public function broadcastWith()
    {
        return ['character' => $this->character];
    }

    public function broadcastAs()
    {
        return 'unlock-character-event';
    }
}
