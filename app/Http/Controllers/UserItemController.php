<?php

namespace App\Http\Controllers;

use App\Models\UserItem;
use Illuminate\Http\Request;

class UserItemController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $items = UserItem::where('user_id', $user->id)->with('item')->get();

        // Dashboard stats
        $activeTradesCount = \App\Models\Trade::where('sender_id', $user->id)->orWhere('receiver_id', $user->id)->where('status', 'pending')->count();
        $notificationsCount = \App\Models\Notification::where('user_id', $user->id)->where('is_read', false)->count();
        $recentTrades = \App\Models\Trade::where('sender_id', $user->id)
            ->orWhere('receiver_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
        $recentNotifications = \App\Models\Notification::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('inventory.index', [
            'user' => $user,
            'items' => $items,
            'activeTradesCount' => $activeTradesCount,
            'notificationsCount' => $notificationsCount,
            'recentTrades' => $recentTrades,
            'recentNotifications' => $recentNotifications,
        ]);
    }
}
