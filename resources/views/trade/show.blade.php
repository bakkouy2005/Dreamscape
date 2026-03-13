@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-900 text-gray-200 p-8">
    <div class="w-full max-w-5xl mx-auto bg-gray-800 rounded-xl shadow-lg p-8">
        <h1 class="text-3xl font-bold text-white mb-6 flex items-center gap-2">
            <i class="fa-solid fa-handshake text-green-400"></i>
            Trade Details
        </h1>

        {{-- Status Bar --}}
        <div class="flex justify-between items-center mb-8 bg-gray-700 rounded-lg p-4">
            <div>
                <span class="font-semibold text-gray-300">Sender:</span>
                <span class="text-blue-400 ml-1">{{ $trade->sender->name }}</span>
                <span class="ml-2 text-xs px-2 py-1 rounded @if($trade->sender_accepted) bg-green-600 @else bg-yellow-600 @endif">
                    {{ $trade->sender_accepted ? 'Accepted' : 'Waiting' }}
                </span>
            </div>
            <div>
                <span class="px-3 py-1 text-sm font-bold rounded
                    @if($trade->status === 'pending') bg-yellow-600
                    @elseif($trade->status === 'accepted') bg-green-600
                    @elseif($trade->status === 'declined') bg-red-600
                    @endif">
                    {{ ucfirst($trade->status) }}
                </span>
            </div>
            <div>
                <span class="font-semibold text-gray-300">Receiver:</span>
                <span class="text-orange-400 ml-1">{{ $trade->receiver->name }}</span>
                <span class="ml-2 text-xs px-2 py-1 rounded @if($trade->receiver_accepted) bg-green-600 @else bg-yellow-600 @endif">
                    {{ $trade->receiver_accepted ? 'Accepted' : 'Waiting' }}
                </span>
            </div>
        </div>

        {{-- Split Screen --}}
        <div class="grid grid-cols-2 gap-6">

            {{-- LEFT: Sender --}}
            <div class="flex flex-col gap-4">
                <h2 class="text-xl font-bold text-blue-400 text-center">{{ $trade->sender->name }}'s Inventory</h2>

                @if($isSender)
                    <form method="POST" action="{{ route('trade.offer', $trade->id) }}" class="flex flex-col gap-3">
                        @csrf
                        @foreach($senderInventory as $userItem)
                            <div class="bg-gray-700 rounded-xl p-4 shadow flex flex-col items-center">
                                <h3 class="text-white font-semibold mb-1">{{ $userItem->item->name }}</h3>
                                <span class="text-xs px-2 py-1 rounded mb-1
                                    @if(strtolower($userItem->item->rarity) === 'common') bg-gray-600
                                    @elseif(strtolower($userItem->item->rarity) === 'rare') bg-blue-600
                                    @elseif(strtolower($userItem->item->rarity) === 'epic') bg-purple-600
                                    @elseif(strtolower($userItem->item->rarity) === 'legendary') bg-orange-500
                                    @endif">{{ ucfirst($userItem->item->rarity) }}</span>
                                <p class="text-xs text-gray-400 mb-2">{{ ucfirst($userItem->item->item_type) }} &bull; Level {{ $userItem->item->required_level }}</p>
                                <div class="grid grid-cols-3 text-xs text-gray-300 gap-2 mb-2 w-full">
                                    <div class="flex items-center"><i class="fa-solid fa-bolt text-yellow-400 mr-1"></i>{{ $userItem->item->power }}</div>
                                    <div class="flex items-center"><i class="fa-solid fa-gauge text-blue-400 mr-1"></i>{{ $userItem->item->speed }}</div>
                                    <div class="flex items-center"><i class="fa-solid fa-shield text-green-400 mr-1"></i>{{ $userItem->item->durability }}</div>
                                </div>
                                @if($userItem->item->magic_property && strtolower($userItem->item->magic_property) !== 'none')
                                    <div class="text-purple-400 text-xs mb-2"><i class="fa-solid fa-wand-magic-sparkles mr-1"></i>{{ $userItem->item->magic_property }}</div>
                                @endif
                                <div class="border-t border-gray-600 pt-2 text-xs text-gray-400 w-full text-center">
                                    In stock: <span class="text-blue-400 font-semibold">{{ $userItem->quantity }}</span>
                                </div>
                                <div class="mt-2 w-full flex justify-center">
                                    <input type="number" name="items[{{ $userItem->item->id }}][quantity]" min="0" max="{{ $userItem->quantity }}" placeholder="Offer qty" class="bg-gray-800 border border-gray-600 rounded px-2 py-1 w-24 text-gray-200 text-center focus:outline-none focus:ring-2 focus:ring-blue-400 transition">
                                    <input type="hidden" name="items[{{ $userItem->item->id }}][item_id]" value="{{ $userItem->item->id }}">
                                </div>
                            </div>
                        @endforeach
                        <div class="flex justify-center mt-2">
                            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-2 rounded shadow transition flex items-center gap-2">
                                <i class="fa-solid fa-circle-plus"></i> Offer Selected Items
                            </button>
                        </div>
                    </form>
                @else
                    @foreach($senderInventory as $userItem)
                        <div class="bg-gray-700 rounded-xl p-4 shadow flex flex-col items-center">
                            <h3 class="text-white font-semibold mb-1">{{ $userItem->item->name }}</h3>
                            <span class="text-xs px-2 py-1 rounded mb-1
                                @if(strtolower($userItem->item->rarity) === 'common') bg-gray-600
                                @elseif(strtolower($userItem->item->rarity) === 'rare') bg-blue-600
                                @elseif(strtolower($userItem->item->rarity) === 'epic') bg-purple-600
                                @elseif(strtolower($userItem->item->rarity) === 'legendary') bg-orange-500
                                @endif">{{ ucfirst($userItem->item->rarity) }}</span>
                            <p class="text-xs text-gray-400 mb-2">{{ ucfirst($userItem->item->item_type) }} &bull; Level {{ $userItem->item->required_level }}</p>
                            <div class="grid grid-cols-3 text-xs text-gray-300 gap-2 mb-2 w-full">
                                <div class="flex items-center"><i class="fa-solid fa-bolt text-yellow-400 mr-1"></i>{{ $userItem->item->power }}</div>
                                <div class="flex items-center"><i class="fa-solid fa-gauge text-blue-400 mr-1"></i>{{ $userItem->item->speed }}</div>
                                <div class="flex items-center"><i class="fa-solid fa-shield text-green-400 mr-1"></i>{{ $userItem->item->durability }}</div>
                            </div>
                            @if($userItem->item->magic_property && strtolower($userItem->item->magic_property) !== 'none')
                                <div class="text-purple-400 text-xs mb-2"><i class="fa-solid fa-wand-magic-sparkles mr-1"></i>{{ $userItem->item->magic_property }}</div>
                            @endif
                            <div class="border-t border-gray-600 pt-2 text-xs text-gray-400 w-full text-center">
                                In stock: <span class="text-blue-400 font-semibold">{{ $userItem->quantity }}</span>
                            </div>
                            <div class="mt-2 w-full flex justify-center">
                                <input type="number" disabled placeholder="Offer qty" class="bg-gray-800 border border-gray-600 rounded px-2 py-1 w-24 text-gray-500 text-center cursor-not-allowed">
                            </div>
                        </div>
                    @endforeach
                @endif

                <div class="mt-4 bg-gray-700 rounded-lg p-4">
                    <h3 class="text-base font-bold text-blue-300 mb-2 text-center">Items Offered</h3>
                    @forelse($trade->tradeItems->where('from_user_id', $trade->sender_id) as $tradeItem)
                        <div class="flex justify-between items-center bg-gray-600 rounded p-2 mb-1">
                            <span class="text-sm">{{ $tradeItem->item->name }}</span>
                            <span class="text-blue-400 font-bold text-sm">x{{ $tradeItem->quantity }}</span>
                        </div>
                    @empty
                        <p class="text-gray-500 text-sm text-center">No items offered yet.</p>
                    @endforelse
                </div>
            </div>

            {{-- RIGHT: Receiver --}}
            <div class="flex flex-col gap-4">
                <h2 class="text-xl font-bold text-orange-400 text-center">{{ $trade->receiver->name }}'s Inventory</h2>

                @if($isReceiver)
                    <form method="POST" action="{{ route('trade.offer', $trade->id) }}" class="flex flex-col gap-3">
                        @csrf
                        @foreach($receiverInventory as $userItem)
                            <div class="bg-gray-700 rounded-xl p-4 shadow flex flex-col items-center">
                                <h3 class="text-white font-semibold mb-1">{{ $userItem->item->name }}</h3>
                                <span class="text-xs px-2 py-1 rounded mb-1
                                    @if(strtolower($userItem->item->rarity) === 'common') bg-gray-600
                                    @elseif(strtolower($userItem->item->rarity) === 'rare') bg-blue-600
                                    @elseif(strtolower($userItem->item->rarity) === 'epic') bg-purple-600
                                    @elseif(strtolower($userItem->item->rarity) === 'legendary') bg-orange-500
                                    @endif">{{ ucfirst($userItem->item->rarity) }}</span>
                                <p class="text-xs text-gray-400 mb-2">{{ ucfirst($userItem->item->item_type) }} &bull; Level {{ $userItem->item->required_level }}</p>
                                <div class="grid grid-cols-3 text-xs text-gray-300 gap-2 mb-2 w-full">
                                    <div class="flex items-center"><i class="fa-solid fa-bolt text-yellow-400 mr-1"></i>{{ $userItem->item->power }}</div>
                                    <div class="flex items-center"><i class="fa-solid fa-gauge text-blue-400 mr-1"></i>{{ $userItem->item->speed }}</div>
                                    <div class="flex items-center"><i class="fa-solid fa-shield text-green-400 mr-1"></i>{{ $userItem->item->durability }}</div>
                                </div>
                                @if($userItem->item->magic_property && strtolower($userItem->item->magic_property) !== 'none')
                                    <div class="text-purple-400 text-xs mb-2"><i class="fa-solid fa-wand-magic-sparkles mr-1"></i>{{ $userItem->item->magic_property }}</div>
                                @endif
                                <div class="border-t border-gray-600 pt-2 text-xs text-gray-400 w-full text-center">
                                    In stock: <span class="text-orange-400 font-semibold">{{ $userItem->quantity }}</span>
                                </div>
                                <div class="mt-2 w-full flex justify-center">
                                    <input type="number" name="items[{{ $userItem->item->id }}][quantity]" min="0" max="{{ $userItem->quantity }}" placeholder="Offer qty" class="bg-gray-800 border border-gray-600 rounded px-2 py-1 w-24 text-gray-200 text-center focus:outline-none focus:ring-2 focus:ring-orange-400 transition">
                                    <input type="hidden" name="items[{{ $userItem->item->id }}][item_id]" value="{{ $userItem->item->id }}">
                                </div>
                            </div>
                        @endforeach
                        <div class="flex justify-center mt-2">
                            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-2 rounded shadow transition flex items-center gap-2">
                                <i class="fa-solid fa-circle-plus"></i> Offer Selected Items
                            </button>
                        </div>
                    </form>
                @else
                    @foreach($receiverInventory as $userItem)
                        <div class="bg-gray-700 rounded-xl p-4 shadow flex flex-col items-center">
                            <h3 class="text-white font-semibold mb-1">{{ $userItem->item->name }}</h3>
                            <span class="text-xs px-2 py-1 rounded mb-1
                                @if(strtolower($userItem->item->rarity) === 'common') bg-gray-600
                                @elseif(strtolower($userItem->item->rarity) === 'rare') bg-blue-600
                                @elseif(strtolower($userItem->item->rarity) === 'epic') bg-purple-600
                                @elseif(strtolower($userItem->item->rarity) === 'legendary') bg-orange-500
                                @endif">{{ ucfirst($userItem->item->rarity) }}</span>
                            <p class="text-xs text-gray-400 mb-2">{{ ucfirst($userItem->item->item_type) }} &bull; Level {{ $userItem->item->required_level }}</p>
                            <div class="grid grid-cols-3 text-xs text-gray-300 gap-2 mb-2 w-full">
                                <div class="flex items-center"><i class="fa-solid fa-bolt text-yellow-400 mr-1"></i>{{ $userItem->item->power }}</div>
                                <div class="flex items-center"><i class="fa-solid fa-gauge text-blue-400 mr-1"></i>{{ $userItem->item->speed }}</div>
                                <div class="flex items-center"><i class="fa-solid fa-shield text-green-400 mr-1"></i>{{ $userItem->item->durability }}</div>
                            </div>
                            @if($userItem->item->magic_property && strtolower($userItem->item->magic_property) !== 'none')
                                <div class="text-purple-400 text-xs mb-2"><i class="fa-solid fa-wand-magic-sparkles mr-1"></i>{{ $userItem->item->magic_property }}</div>
                            @endif
                            <div class="border-t border-gray-600 pt-2 text-xs text-gray-400 w-full text-center">
                                In stock: <span class="text-orange-400 font-semibold">{{ $userItem->quantity }}</span>
                            </div>
                            <div class="mt-2 w-full flex justify-center">
                                <input type="number" disabled placeholder="Offer qty" class="bg-gray-800 border border-gray-600 rounded px-2 py-1 w-24 text-gray-500 text-center cursor-not-allowed">
                            </div>
                        </div>
                    @endforeach
                @endif

                <div class="mt-4 bg-gray-700 rounded-lg p-4">
                    <h3 class="text-base font-bold text-orange-300 mb-2 text-center">Items Offered</h3>
                    @forelse($trade->tradeItems->where('from_user_id', $trade->receiver_id) as $tradeItem)
                        <div class="flex justify-between items-center bg-gray-600 rounded p-2 mb-1">
                            <span class="text-sm">{{ $tradeItem->item->name }}</span>
                            <span class="text-orange-400 font-bold text-sm">x{{ $tradeItem->quantity }}</span>
                        </div>
                    @empty
                        <p class="text-gray-500 text-sm text-center">No items offered yet.</p>
                    @endforelse
                </div>
            </div>

        </div>

        @if($trade->status === 'pending')
            <div class="flex justify-center gap-4 mt-8">
                @if($isSender || $isReceiver)
                    <form method="POST" action="{{ route('trade.accept', $trade->id) }}">
                        @csrf
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded font-semibold flex items-center gap-2">
                            <i class="fa-solid fa-circle-check"></i> Accept
                        </button>
                    </form>
                    <form method="POST" action="{{ route('trade.decline', $trade->id) }}">
                        @csrf
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded font-semibold flex items-center gap-2">
                            <i class="fa-solid fa-circle-xmark"></i> Decline
                        </button>
                    </form>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection
