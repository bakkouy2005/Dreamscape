@extends('layouts.app')

@section('head')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
@endsection

@section('content')

<div class="min-h-screen bg-gray-900 text-gray-200 p-8">

    <!-- Player Overview -->
    <div class="mb-10 flex flex-col gap-6 md:flex-row md:justify-between md:items-center">

        <div>
            <h1 class="text-3xl font-bold text-white mb-2">
                Welcome, {{ $user->name }}
            </h1>

            <div class="flex gap-6 text-sm text-gray-400">

                <div>
                    <span class="text-gray-500">Items</span>
                    <span class="text-blue-400 font-semibold ml-1">
                        {{ $items->count() }}
                    </span>
                </div>

                <div>
                    <span class="text-gray-500">Active Trades</span>
                    <span class="text-orange-400 font-semibold ml-1">
                        {{ $activeTradesCount }}
                    </span>
                </div>

                <div>
                    <span class="text-gray-500">Notifications</span>
                    <span class="text-purple-400 font-semibold ml-1">
                        {{ $notificationsCount }}
                    </span>
                </div>

            </div>
        </div>

    </div>


    <!-- Trade Now Button (always visible, above filters) -->
    <div class="mb-6">
        <a href="{{ route('trade.create') }}" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-2 rounded shadow transition flex items-center gap-2 w-fit">
            <i class="fa-solid fa-handshake"></i> Trade Now
        </a>
    </div>


    <!-- Filters -->
    <form method="GET" action="{{ route('inventory.index') }}" class="mb-10 flex flex-wrap gap-3">

        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Search items..."
            class="bg-gray-800 border border-gray-700 rounded px-4 py-2 focus:ring-2 focus:ring-blue-500 outline-none"
        >

        <select name="item_type" class="bg-gray-800 border border-gray-700 rounded px-3 py-2">
            <option value="">Type</option>
            <option value="weapon">Weapon</option>
            <option value="armor">Armor</option>
            <option value="accessory">Accessory</option>
        </select>

        <select name="rarity" class="bg-gray-800 border border-gray-700 rounded px-3 py-2">
            <option value="">Rarity</option>
            <option value="common">Common</option>
            <option value="rare">Rare</option>
            <option value="epic">Epic</option>
            <option value="legendary">Legendary</option>
        </select>

        <button class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded text-white">
            Filter
        </button>

    </form>


    <!-- Inventory -->
    <div class="mb-12">

        <h2 class="text-2xl font-bold text-white mb-6">
            Inventory
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">

            @forelse ($items as $userItem)

                @php
                    $item = $userItem->item;
                    $rarity = strtolower($item->rarity ?? 'common');
                @endphp

                <div class="bg-gray-800 rounded-xl p-4 shadow hover:shadow-xl transition hover:-translate-y-1">

                    <!-- Title -->
                    <div class="flex justify-between items-center mb-3">

                        <h3 class="text-white font-semibold">
                            {{ $item->name }}
                        </h3>

                        <span class="text-xs px-2 py-1 rounded
                            @if($rarity === 'common') bg-gray-600
                            @elseif($rarity === 'rare') bg-blue-600
                            @elseif($rarity === 'epic') bg-purple-600
                            @elseif($rarity === 'legendary') bg-orange-500
                            @endif
                        ">
                            {{ ucfirst($item->rarity) }}
                        </span>

                    </div>

                    <!-- Type + level -->
                    <p class="text-sm text-gray-400 mb-3">
                        {{ ucfirst($item->item_type) }} • Level {{ $item->required_level }}
                    </p>


                    <!-- Stats -->
                    <div class="grid grid-cols-3 text-sm text-gray-300 gap-2 mb-3">

                        <div class="flex items-center">
                            <i class="fa-solid fa-bolt text-yellow-400 mr-1"></i>
                            {{ $item->power }}
                        </div>

                        <div class="flex items-center">
                            <i class="fa-solid fa-gauge text-blue-400 mr-1"></i>
                            {{ $item->speed }}
                        </div>

                        <div class="flex items-center">
                            <i class="fa-solid fa-shield text-green-400 mr-1"></i>
                            {{ $item->durability }}
                        </div>

                    </div>

                    <!-- Magic -->
                    @if($item->magic_property && strtolower($item->magic_property) !== 'none')
                        <div class="text-purple-400 text-sm mb-3">
                            <i class="fa-solid fa-wand-magic-sparkles mr-1"></i>
                            {{ $item->magic_property }}
                        </div>
                    @endif

                    <!-- Quantity -->
                    <div class="border-t border-gray-700 pt-3 text-sm text-gray-400">
                        Quantity:
                        <span class="text-blue-400 font-semibold">
                            {{ $userItem->quantity }}
                        </span>
                    </div>

                </div>

            @empty

                <div class="col-span-full text-center text-gray-500 py-12">
                    No items in inventory.
                </div>

            @endforelse

        </div>

    </div>


    <!-- Recent Trades -->

    <div class="mb-12">

        <h2 class="text-2xl font-bold text-white mb-4">
            Recent Trades
        </h2>

        <div class="bg-gray-800 rounded-xl p-4">

            <table class="w-full text-sm">

                <thead class="text-gray-400 border-b border-gray-700">
                    <tr>
                        <th class="text-left py-2">Sender</th>
                        <th class="text-left py-2">Receiver</th>
                        <th class="text-left py-2">Status</th>
                        <th class="text-left py-2">Time</th>
                        <th class="text-left py-2">Details</th>
                    </tr>
                </thead>

                <tbody>

                @forelse ($recentTrades as $trade)

                    <tr class="border-b border-gray-700 hover:bg-gray-700">

                        <td class="py-2">
                            {{ $trade->sender->name ?? 'Unknown' }}
                        </td>

                        <td>
                            {{ $trade->receiver->name ?? 'Unknown' }}
                        </td>

                        <td>
                            <span class="px-2 py-1 text-xs rounded
                                @if($trade->status === 'pending') bg-yellow-600
                                @elseif($trade->status === 'accepted') bg-green-600
                                @elseif($trade->status === 'declined') bg-red-600
                                @endif
                            ">
                                {{ ucfirst($trade->status) }}
                            </span>
                            @if($trade->status === 'pending' && $trade->receiver->id === auth()->id())
                                <form method="POST" action="{{ route('trade.accept', $trade->id) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="ml-2 bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-xs font-semibold">
                                        <i class="fa-solid fa-circle-check"></i> Accept
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('trade.decline', $trade->id) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="ml-2 bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-xs font-semibold">
                                        <i class="fa-solid fa-circle-xmark"></i> Decline
                                    </button>
                                </form>
                            @endif
                        </td>

                        <td class="text-gray-400">
                            {{ $trade->created_at->diffForHumans() }}
                        </td>

                        <td>
                            <a href="{{ route('trade.show', $trade->id) }}" class="text-blue-400 underline font-semibold hover:text-blue-600">
                                View Details
                            </a>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="text-center py-4 text-gray-500">
                            No trades yet
                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>


    <!-- Notifications -->

    <div>

        <h2 class="text-2xl font-bold text-white mb-4">
            Notifications
        </h2>

        <div class="bg-gray-800 rounded-xl p-4 space-y-3">

            @forelse ($recentNotifications as $notification)

                <div class="flex items-center justify-between border-b border-gray-700 pb-2">

                    <div class="flex items-center gap-2">

                        @if($notification->notification_type === 'trade_accepted')
                            <i class="fa-solid fa-circle-check text-green-400"></i>
                        @elseif($notification->notification_type === 'trade_declined')
                            <i class="fa-solid fa-circle-xmark text-red-400"></i>
                        @else
                            <i class="fa-solid fa-circle-info text-blue-400"></i>
                        @endif

                        <span class="text-gray-200">
                            {{ $notification->message }}
                        </span>

                    </div>

                    <span class="text-xs text-gray-500">
                        {{ $notification->created_at->diffForHumans() }}
                    </span>

                </div>

            @empty

                <div class="text-gray-500 text-center">
                    No notifications
                </div>

            @endforelse

        </div>

    </div>

</div>

@endsection