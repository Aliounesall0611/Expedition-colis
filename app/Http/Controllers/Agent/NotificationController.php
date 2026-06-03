<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\NotificationAgent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function markAllAsRead()
    {
        $agentPost = Auth::user()->agentPost;

        NotificationAgent::where('agent_post_id', $agentPost->id)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now()
            ]);

        return response()->json(['success' => true]);
    }

    public function markAsRead($id)
    {
        $agentPost = Auth::user()->agentPost;

        $notification = NotificationAgent::where('id', $id)
            ->where('agent_post_id', $agentPost->id)
            ->first();

        if ($notification) {
            $notification->update([
                'is_read' => true,
                'read_at' => now()
            ]);
        }

        return response()->json(['success' => true]);
    }
}