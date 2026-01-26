<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    /**
     * Gauti visas žinutes tarp current user ir recipient
     */
    public function getMessages(string $recipientId)
    {
        $recipientId = (int) $recipientId;
        $userId = auth()->id();

        $messages = Message::where(function ($query) use ($userId, $recipientId) {
            $query->where('sender_id', $userId)
                ->where('recipient_id', $recipientId);
        })->orWhere(function ($query) use ($userId, $recipientId) {
            $query->where('sender_id', $recipientId)
                ->where('recipient_id', $userId);
        })
        ->with('sender:id,name,email', 'recipient:id,name,email')
        ->orderBy('created_at')
        ->get();

        // Pažymėti kaip perskaityta
        Message::where('recipient_id', $userId)
            ->where('sender_id', $recipientId)
            ->where('read', false)
            ->update(['read' => true]);

        return response()->json($messages);
    }

    /**
     * Gauti neperskaitytų žinučių skaičių
     */
    public function getUnreadCount()
    {
        $count = Message::where('recipient_id', auth()->id())
            ->where('read', false)
            ->count();

        return response()->json(['unread_count' => $count]);
    }

    /**
     * Gauti galimų adresatų sąrašą (visi vartotojai išskyrus save)
     */
    public function getRecipients()
    {
        $userId = auth()->id();
        $users = User::select('id', 'name', 'email', 'role')
            ->where('id', '!=', $userId)
            ->orderBy('name')
            ->get();

        return response()->json($users);
    }

    /**
     * Gauti visas konversacijas
     */
    public function getConversations()
    {
        $userId = auth()->id();

        // Gauti visus vartotojus, su kuriais yra žinučių
        $conversations = Message::where('sender_id', $userId)
            ->orWhere('recipient_id', $userId)
            ->with('sender:id,name,email', 'recipient:id,name,email')
            ->latest('created_at')
            ->get()
            ->groupBy(function ($message) use ($userId) {
                return $message->sender_id === $userId ? $message->recipient_id : $message->sender_id;
            })
            ->map(function ($messages) use ($userId) {
                $lastMessage = $messages->first();
                $otherUser = $lastMessage->sender_id === $userId ? $lastMessage->recipient : $lastMessage->sender;
                $unreadCount = Message::where('sender_id', $otherUser->id)
                    ->where('recipient_id', $userId)
                    ->where('read', false)
                    ->count();

                return [
                    'user_id' => $otherUser->id,
                    'user_name' => $otherUser->name,
                    'user_email' => $otherUser->email,
                    'unread_count' => $unreadCount,
                    'last_message' => $lastMessage->content,
                    'last_message_time' => $lastMessage->created_at,
                ];
            })
            ->values();

        return response()->json($conversations);
    }

    /**
     * Siųsti žinutę
     */
    public function sendMessage(Request $request)
    {
        $validated = $request->validate([
            'recipient_id' => 'required|integer|exists:users,id',
            'content' => 'required|string|min:1',
        ]);

        $message = Message::create([
            'sender_id' => auth()->id(),
            'recipient_id' => $validated['recipient_id'],
            'content' => $validated['content'],
        ]);

        return response()->json(
            $message->load('sender:id,name,email', 'recipient:id,name,email'),
            201
        );
    }
}
