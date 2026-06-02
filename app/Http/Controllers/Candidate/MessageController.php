<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    /**
     * Display the messaging screen.
     */
    public function index()
    {
        $user = Auth::user();
        
        // Find the admin user to chat with
        $admin = User::where('role', 'admin')->first();
        
        if (!$admin) {
            return view('candidate.messages', [
                'messages' => collect(),
                'error' => 'No administrator is currently available to message.'
            ]);
        }

        // Fetch conversation thread between candidate and admin
        $messages = Message::where(function($query) use ($user, $admin) {
                $query->where('sender_id', $user->id)
                      ->where('receiver_id', $admin->id);
            })
            ->orWhere(function($query) use ($user, $admin) {
                $query->where('sender_id', $admin->id)
                      ->where('receiver_id', $user->id);
            })
            ->orderBy('created_at', 'asc')
            ->get();

        // Mark admin messages as read
        Message::where('sender_id', $admin->id)
            ->where('receiver_id', $user->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('candidate.messages', compact('messages', 'admin'));
    }

    /**
     * Store a new message.
     */
    public function store(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:5000',
        ]);

        $admin = User::where('role', 'admin')->first();

        if (!$admin) {
            return back()->with('error', 'Unable to send message because no administrator exists.');
        }

        Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $admin->id,
            'message' => $request->message,
        ]);

        return redirect()->route('candidate.messages.index')->with('success', 'Message sent successfully!');
    }
}
