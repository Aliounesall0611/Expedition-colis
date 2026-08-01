<?php
// app/Http/Controllers/Agent/NotificationController.php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Marquer toutes les notifications comme lues
     */
    public function markAllAsRead()
    {
        $agentPost = Auth::user()->agentPost;

        $updated = Notification::where('agent_post_id', $agentPost->id)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now()
            ]);

        return response()->json([
            'success' => true,
            'message' => $updated . ' notification(s) marquée(s) comme lue(s).'
        ]);
    }

    /**
     * Marquer une notification spécifique comme lue
     */
    public function markAsRead($id)
    {
        $agentPost = Auth::user()->agentPost;

        $notification = Notification::where('id', $id)
            ->where('agent_post_id', $agentPost->id)
            ->first();

        if ($notification) {
            $notification->update([
                'is_read' => true,
                'read_at' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Notification marquée comme lue.'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Notification non trouvée.'
        ], 404);
    }

    /**
     * Récupérer le nombre de notifications non lues (pour le badge)
     */
    public function getUnreadCount()
    {
        $agentPost = Auth::user()->agentPost;

        $count = Notification::where('agent_post_id', $agentPost->id)
            ->where('is_read', false)
            ->count();

        return response()->json([
            'success' => true,
            'count' => $count
        ]);
    }

    /**
     * Liste des notifications (avec pagination)
     */
    public function index(Request $request)
    {
        $agentPost = Auth::user()->agentPost;

        $query = Notification::where('agent_post_id', $agentPost->id);

        // Filtres
        if ($request->has('filtre')) {
            if ($request->filtre === 'non_lues') {
                $query->where('is_read', false);
            } elseif ($request->filtre === 'lues') {
                $query->where('is_read', true);
            }
        }

        if ($request->has('type') && $request->type) {
            $query->where('type', $request->type);
        }

        if ($request->has('recherche') && $request->recherche) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->recherche . '%')
                  ->orWhere('message', 'like', '%' . $request->recherche . '%');
            });
        }

        $notifications = $query->orderBy('created_at', 'desc')->paginate(20);
        $nonLues = Notification::where('agent_post_id', $agentPost->id)
            ->where('is_read', false)
            ->count();

        // Si c'est une requête AJAX, retourner le HTML partiel
        if ($request->ajax()) {
            return view('agent.notifications._list', compact('notifications', 'nonLues'))->render();
        }

        return view('agent.notifications.index', compact('notifications', 'nonLues'));
    }

    /**
     * Récupérer les dernières notifications (pour le dropdown)
     */
    public function getLatest($limit = 10)
    {
        $agentPost = Auth::user()->agentPost;

        $notifications = Notification::where('agent_post_id', $agentPost->id)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();

        $nonLues = Notification::where('agent_post_id', $agentPost->id)
            ->where('is_read', false)
            ->count();

        return response()->json([
            'success' => true,
            'notifications' => $notifications,
            'unread_count' => $nonLues,
            'has_more' => $notifications->count() >= $limit
        ]);
    }
}
