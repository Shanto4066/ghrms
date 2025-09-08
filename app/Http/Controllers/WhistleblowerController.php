<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\User;
use Illuminate\Http\Request;
use App\Events\WhistleblowerTyping;
use App\Models\WhistleblowerThread;
use Illuminate\Support\Facades\Log;
use App\Jobs\SendWhistleblowerEmail;
use App\Models\WhistleblowerMessage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Models\Thread\ThreadCategory;
use App\Events\NewWhistleblowerMessage;
use App\Mail\WhistleblowerNotification;
use Illuminate\Support\Facades\Storage;
use App\Events\WhistleblowerMessageSeen;

class WhistleblowerController extends Controller
{
    // Show the thread creation form
    public function create()
    {
        $users = User::where('id', '!=', Auth::id())->whereIn('emp_id', [1685, 428, 543,403])->get();
        $categories = ThreadCategory::select('id', 'name')->get();
        return view('whistleblower.create', compact('users', 'categories'));
    }

    public function messenger(Request $request)
    {

        $users = User::where('id', '!=', Auth::id())
            ->whereIn('emp_id', [1685, 428, 543,403])
            ->select('id', 'name', 'staff_id')
            ->get();
        $categories = ThreadCategory::select('id', 'name')->get();

        // Check if user is authenticated recipient (bypass lockscreen)
        $isRecipient = Auth::check() && WhistleblowerThread::where('recipient_id', Auth::id())->exists();

        // Check if token is provided in URL (auto-fill)
        $prefillToken = $request->get('token');

        return view('whistleblower.messenger', compact('categories', 'users', 'isRecipient', 'prefillToken'));
    }

    // Store a new thread and first message
    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'category' => 'required|exists:thread_categories,id',
            'subject' => 'required|string',
            'recipient_id' => 'required|exists:users,id',
            'message' => 'required|string',
            'attachment' => 'nullable|file|max:5000',
            'sender_token' => 'required|string',
        ]);

        // Get recipient user details
        $recipient = User::findOrFail($request->recipient_id);
        $category = ThreadCategory::findOrFail($request->category);

        // Create thread (no sender_id)
        $thread = WhistleblowerThread::create([
            'recipient_id' => $request->recipient_id,
            'category_id' => $request->category,
            'subject' => $request->subject,
            'status' => 'open',
            'sender_token' => $request->sender_token,
        ]);

        // Handle file upload
        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $attachmentPath = $file->store('whistleblower', 'public'); // Save to public/whistleblower
        }

        // Create first message (no sender_id)
        WhistleblowerMessage::create([
            'thread_id' => $thread->id,
            //'sender_id' => null, // removed for anonymity
            'message' => $request->message,
            'attachment_path' => $attachmentPath,
            'seen_status' => false,
            'sent_at' => now(),
        ]);

        // Prepare data for email
        $threadData = [
            'subject' => $request->subject,
            'message' => $request->message,
            'category_name' => $category->name,
            'sender_token' => $request->sender_token,
            'created_at' => now(),
            'attachment_path' => $attachmentPath,
        ];

        // Send email notification in background
        if ($recipient->email) {
            try {
                SendWhistleblowerEmail::dispatch($recipient->email, $recipient->name, $threadData, $attachmentPath);
            } catch (Exception $e) {
                // Log error but don't fail the request
                Log::error('Failed to dispatch whistleblower email job: ' . $e->getMessage());
            }
        }

        // Return sender_token to the user (AJAX or redirect with token)
        return response()->json([
            'success' => true,
            'sender_token' => $request->sender_token,
            'messege' => 'Thread created successfully! Please save your token to access your conversation.',
        ]);
    }

    // List threads for the logged-in user (recipient only)
    public function threads()
    {
        $userId = Auth::id();
        $threads = WhistleblowerThread::with([
            'recipient:id,name,email,staff_id',
            'category:id,name'
        ])
            ->where('recipient_id', $userId)
            ->latest('updated_at')
            ->get(['id', 'recipient_id', 'category_id', 'subject', 'status', 'updated_at']);

        return view('whistleblower.threads', compact('threads'));
    }

    // AJAX: Return all threads as JSON (recipient only)
    public function threadsJson()
    {
        $userId = Auth::id();
        $threads = WhistleblowerThread::with([
            'recipient:id,name,email,staff_id',
            'category:id,name',
            'messages' => function ($q) {
                $q->select('id', 'thread_id', 'message', 'sent_at', 'seen_status')
                    ->latest('sent_at')
                    ->limit(1); // Only latest message
            }
        ])
            ->where('recipient_id', $userId)
            ->latest('updated_at')
            ->get(['id', 'recipient_id', 'category_id', 'subject', 'status', 'updated_at']);

        return response()->json($threads);
    }

    // AJAX: Return all messages for a thread as JSON (recipient only)
    public function messagesJson($threadId)
    {
        $messages = WhistleblowerMessage::where('thread_id', $threadId)
            ->orderBy('sent_at', 'asc')
            ->get(['id', 'thread_id', 'message', 'sent_at', 'seen_status', 'attachment_path'])
            ->map(function ($message, $index) {
                $message->message_order = $index;
                return $message;
            });

        return response()->json($messages);
    }

    // Load chat modal content (AJAX)
    public function chat($threadId)
    {
        $thread = WhistleblowerThread::with([
            'recipient:id,name,email,staff_id',
            'category:id,name',
            'messages' => function ($q) {
                $q->select('id', 'thread_id', 'message', 'sent_at', 'seen_status', 'attachment_path')
                    ->orderBy('sent_at', 'asc');
            }
        ])
            ->where('id', $threadId)
            ->firstOrFail(['id', 'recipient_id', 'category_id', 'subject', 'status']);

        return view('whistleblower.chat_modal', compact('thread'));
    }

    // Send a new message (AJAX)
    public function sendMessage(Request $request, $threadId)
    {
        $request->validate([
            'message' => 'required_without:attachment|string|nullable',
            'attachment' => 'nullable|file|max:5000',
        ]);
        $thread = WhistleblowerThread::findOrFail($threadId);
        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $attachmentPath = $file->store('whistleblower', 'public');
        }
        $message = WhistleblowerMessage::create([
            'thread_id' => $thread->id,
            //'sender_id' => Auth::id(), // removed for anonymity
            'message' => $request->message,
            'attachment_path' => $attachmentPath,
            'seen_status' => false,
            'sent_at' => now(),
        ]);
        // Optionally broadcast event here for real-time
        event(new NewWhistleblowerMessage($message));
        return response()->json(['success' => true, 'message' => 'Message sent!', 'data' => $message]);
    }

    // Mark all unseen messages as seen for the recipient
    public function markAsSeen($threadId)
    {
        $thread = WhistleblowerThread::findOrFail($threadId);
        $userId = Auth::id();
        // Mark messages as seen if user is recipient (not sender)
        $messages = $thread->messages()->where('seen_status', false)->get();
        foreach ($messages as $msg) {
            $msg->seen_status = true;
            $msg->save();
            event(new WhistleblowerMessageSeen($msg->id, $thread->id, $userId));
        }
        return response()->json(['success' => true]);
    }

    // Broadcast typing event
    public function typing($threadId)
    {
        $userId = Auth::id();
        $userType = 'recipient'; // Default to recipient if authenticated
        event(new WhistleblowerTyping($threadId, $userId, $userType));
        return response()->json(['success' => true]);
    }

    // Broadcast typing event for token-based senders
    public function typingSender($threadId)
    {
        $userType = 'sender';
        event(new WhistleblowerTyping($threadId, null, $userType));
        return response()->json(['success' => true]);
    }

    // Securely serve encrypted attachment
    public function downloadAttachment($messageId)
    {
        $message = WhistleblowerMessage::findOrFail($messageId);
        $thread = $message->thread;
        $userId = Auth::id();
        // if ($userId != $thread->sender_id && $userId != $thread->recipient_id) {
        //     abort(403);
        // }
        $path = $message->attachment_path;
        if (!$path || !Storage::disk('public')->exists($path)) {
            abort(404);
        }
        $fullPath = public_path('resources/' . $path);
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    // dd($fullPath);
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    // return response()->download($fullPath);
        return response()->file($fullPath);
    }

    // AJAX: Validate sender_token and return threads/messages if found
    public function validateToken(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'sender_token' => 'required|string',
        ]);
        $thread = WhistleblowerThread::with(['category', 'messages', 'recipient'])
            ->where('sender_token', $request->sender_token)
            ->first();
        if (!$thread) {
            return response()->json(['success' => false, 'error' => 'No conversation found for this token.'], 404);
        }

        // Add message order information for frontend to determine ownership
        $thread->messages = $thread->messages->map(function ($message, $index) {
            $message->message_order = $index;
            return $message;
        });

        return response()->json([
            'success' => true,
            'thread' => $thread
        ]);
    }
}
