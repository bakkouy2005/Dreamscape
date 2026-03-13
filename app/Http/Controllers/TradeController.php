<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
class TradeController extends Controller
{
    /**
     * Handle item offer submission for a trade.
     */
    public function offer(Request $request, $tradeId)
    {
        $trade = \App\Models\Trade::findOrFail($tradeId);
        $userId = auth()->id();
        $isSender = $trade->sender_id === $userId;
        $isReceiver = $trade->receiver_id === $userId;
        $items = $request->input('items', []);
        foreach ($items as $itemData) {
            $itemId = $itemData['item_id'];
            $quantity = (int) $itemData['quantity'];
            if ($quantity > 0) {
                \App\Models\TradeItem::create([
                    'trade_id' => $trade->id,
                    'item_id' => $itemId,
                    'quantity' => $quantity,
                    'from_user_id' => $userId,
                ]);
            }
        }
        return redirect()->route('trade.show', $trade->id)->with('success', 'Items offered for trade.');
    }
    /**
     * Show trade details for sender and receiver.
     */
    public function show($tradeId)
    {
        $trade = \App\Models\Trade::with(['sender', 'receiver', 'tradeItems.item'])->findOrFail($tradeId);
        $user = auth()->user();
        $isSender = $trade->sender_id === $user->id;
        $isReceiver = $trade->receiver_id === $user->id;
        $senderInventory = \App\Models\UserItem::with('item')->where('user_id', $trade->sender_id)->get();
        $receiverInventory = \App\Models\UserItem::with('item')->where('user_id', $trade->receiver_id)->get();
        return view('trade.show', [
            'trade' => $trade,
            'isSender' => $isSender,
            'isReceiver' => $isReceiver,
            'senderInventory' => $senderInventory,
            'receiverInventory' => $receiverInventory,
        ]);
    }
    /**
     * Accept a trade and exchange items.
     */
    public function accept($tradeId)
    {
        $trade = \App\Models\Trade::where('id', $tradeId)->where('status', 'pending')->firstOrFail();
        $userId = auth()->id();
        $isSender = $trade->sender_id === $userId;
        $isReceiver = $trade->receiver_id === $userId;

        if ($isSender) {
            $trade->sender_accepted = true;
        }
        if ($isReceiver) {
            $trade->receiver_accepted = true;
        }
        $trade->save();

        // Only swap items if both accepted
        if ($trade->sender_accepted && $trade->receiver_accepted) {
            foreach ($trade->tradeItems as $tradeItem) {
                $fromUserId = $tradeItem->from_user_id;
                $toUserId = ($fromUserId === $trade->sender_id) ? $trade->receiver_id : $trade->sender_id;
                $itemId = $tradeItem->item_id;
                $quantity = $tradeItem->quantity;

                // Remove items from sender/receiver
                $fromUserItem = \App\Models\UserItem::where('user_id', $fromUserId)->where('item_id', $itemId)->first();
                if ($fromUserItem && $fromUserItem->quantity >= $quantity) {
                    $fromUserItem->quantity -= $quantity;
                    $fromUserItem->save();
                }

                // Add items to other party
                $toUserItem = \App\Models\UserItem::firstOrNew([
                    'user_id' => $toUserId,
                    'item_id' => $itemId,
                ]);
                $toUserItem->quantity += $quantity;
                $toUserItem->save();
            }
            $trade->status = 'accepted';
            $trade->save();

            // Send notification to both parties
            \App\Models\Notification::create([
                'user_id' => $trade->sender_id,
                'trade_id' => $trade->id,
                'notification_type' => 'trade_accepted',
                'message' => 'Your trade was accepted and items swapped.',
                'is_read' => false,
            ]);
            \App\Models\Notification::create([
                'user_id' => $trade->receiver_id,
                'trade_id' => $trade->id,
                'notification_type' => 'trade_accepted',
                'message' => 'Your trade was accepted and items swapped.',
                'is_read' => false,
            ]);
        }

        return redirect()->route('trade.show', $trade->id);
    }

    /**
     * Decline a trade.
     */
    public function decline($tradeId)
    {
        $trade = \App\Models\Trade::where('id', $tradeId)->where('receiver_id', auth()->id())->where('status', 'pending')->firstOrFail();
        $trade->status = 'declined';
        $trade->save();

        // Send notification to sender
        \App\Models\Notification::create([
            'user_id' => $trade->sender_id,
            'trade_id' => $trade->id,
            'notification_type' => 'trade_declined',
            'message' => 'Your trade was declined.',
            'is_read' => false,
        ]);

        return response()->json(['message' => 'Trade declined.']);
    }

    /**
     * Show the trade creation form with inventory and users.
     */
    public function create(Request $request)
    {
        $user = auth()->user();
        $inventory = \App\Models\UserItem::with('item')->where('user_id', $user->id)->get();
        $users = \App\Models\User::where('id', '!=', $user->id)->get();
        return view('trade.create', [
            'inventory' => $inventory,
            'users' => $users,
        ]);
    }

    /**
     * Initiate a trade between users.
     */
    public function store(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
        ]);

        $trade = \App\Models\Trade::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $request->receiver_id,
            'status' => 'pending',
        ]);

        // Send notification to receiver
        \App\Models\Notification::create([
            'user_id' => $request->receiver_id,
            'trade_id' => $trade->id,
            'notification_type' => 'trade_request',
            'message' => 'You have received a trade request.',
            'is_read' => false,
        ]);

        return redirect()->route('trade.show', $trade->id);
    }
}
