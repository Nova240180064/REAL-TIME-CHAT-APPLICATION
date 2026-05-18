<?php

namespace App\Http\Controllers;

use App\Events\GroupMessageSent;
use App\Events\MessageSent;
use App\Models\Chat;
use App\Models\GroupMessage;
use App\Models\User;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index()
    {
        $users = User::where('id', '!=', auth()->id())->get();
        return view('dashboard', compact('users'));
    }

    public function send(Request $request)
    {
        $chat = Chat::create([
            'sender_id'   => auth()->id(),
            'receiver_id' => $request->receiver_id,
            'message'     => $request->message,
        ]);

        $chat->load('sender');
        broadcast(new MessageSent($chat))->toOthers();

        return response()->json(['success' => true]);
    }

    public function groupIndex()
    {
        $messages = GroupMessage::with('user')
            ->latest()
            ->take(50)
            ->get()
            ->reverse()
            ->values();

        return view('chat.group', compact('messages'));
    }

    public function groupSend(Request $request)
    {
        $groupMessage = GroupMessage::create([
            'user_id' => auth()->id(),
            'message' => $request->message,
        ]);

        $groupMessage->load('user');
        broadcast(new GroupMessageSent($groupMessage))->toOthers();

        return response()->json(['success' => true]);
    }

    public function privateIndex()
{
    $users = User::where('id', '!=', auth()->id())->get();
    return view('chat.private', compact('users'));
}

}