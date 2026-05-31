<?php

namespace App\Http\Controllers;

use App\Models\{Message, Task, User};
use App\Services\NotificationService;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Get all conversations (unique users communicated with)
        $sentTo    = Message::where('sender_id', $user->id)->pluck('receiver_id');
        $receivedFrom = Message::where('receiver_id', $user->id)->pluck('sender_id');
        $contactIds = $sentTo->merge($receivedFrom)->unique()->filter(fn($id) => $id !== $user->id);
        $contacts   = User::whereIn('id', $contactIds)->get();

        // If manager, also show all employees as potential contacts
        if ($user->isManager()) {
            $contacts = User::employees()->get();
        } else {
            $contacts = User::managers()->get();
        }

        return view('shared.messages.index', compact('contacts'));
    }

    public function show(User $contact)
    {
        $user = auth()->user();

        // Mark messages from contact as read
        Message::where('sender_id', $contact->id)
               ->where('receiver_id', $user->id)
               ->where('is_read', false)
               ->update(['is_read' => true, 'read_at' => now()]);

        $messages = Message::where(function($q) use ($user, $contact) {
                        $q->where('sender_id', $user->id)->where('receiver_id', $contact->id);
                    })->orWhere(function($q) use ($user, $contact) {
                        $q->where('sender_id', $contact->id)->where('receiver_id', $user->id);
                    })->with(['sender','task'])
                      ->orderBy('created_at','asc')
                      ->get();

        $contacts = $user->isManager() ? User::employees()->get() : User::managers()->get();

        return view('shared.messages.show', compact('messages', 'contact', 'contacts'));
    }

    public function store(Request $request, User $contact)
    {
        $data = $request->validate([
            'body'    => 'required|string|max:2000',
            'task_id' => 'nullable|exists:tasks,id',
        ]);

        Message::create([
            'sender_id'   => auth()->id(),
            'receiver_id' => $contact->id,
            'body'        => $data['body'],
            'task_id'     => $data['task_id'] ?? null,
        ]);

        NotificationService::messageSent($contact, auth()->user());

        return back();
    }
}
