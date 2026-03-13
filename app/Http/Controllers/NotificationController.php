<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $notifications = Notification::where('user_id', $user->id)->orderBy('created_at', 'desc')->get();

        return view('notifications.index', ['notifications' => $notifications]);
    }
}
