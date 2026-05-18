<?php

namespace App\Events;

use App\Models\GroupMessage;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class GroupMessageSent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $groupMessage;

    public function __construct(GroupMessage $groupMessage)
    {
        $this->groupMessage = $groupMessage;
    }

    public function broadcastOn(): array
    {
        return [
            new Channel('group-chat'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'group.message.sent';
    }

    public function broadcastWith(): array
    {
        return [
            'message' => [
                'id'        => $this->groupMessage->id,
                'user_id'   => $this->groupMessage->user_id,
                'user_name' => $this->groupMessage->user->name,
                'message'   => $this->groupMessage->message,
                'created_at'=> $this->groupMessage->created_at,
            ]
        ];
    }
}