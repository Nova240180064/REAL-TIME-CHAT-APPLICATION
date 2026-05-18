<?php

namespace App\Events;

use App\Models\Chat;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $chat;

    public function __construct(Chat $chat)
    {
        $this->chat = $chat;
    }

    public function broadcastOn(): array
    {
        $ids = [$this->chat->sender_id, $this->chat->receiver_id];
        sort($ids);
        $channelName = 'private-chat.' . $ids[0] . '.' . $ids[1];

        return [
            new PrivateChannel($channelName),
        ];
    }

    public function broadcastAs(): string
    {
        return 'message.sent';
    }

    public function broadcastWith(): array
    {
        return [
            'chat' => [
                'id'          => $this->chat->id,
                'sender_id'   => $this->chat->sender_id,
                'receiver_id' => $this->chat->receiver_id,
                'message'     => $this->chat->message,
                'sender_name' => $this->chat->sender->name,
            ]
        ];
    }
}