<?php

use App\Models\Item;
use App\Models\Notification;
use App\Models\Trade;
use App\Models\TradeItem;
use App\Models\User;
use App\Models\UserItem;
use App\Models\UserType;

beforeEach(function () {
    UserType::factory()->create(['id' => 1, 'type' => 'player']);
});

test('user can send trade request', function () {
    $sender = User::factory()->create(['user_type_id' => 1]);
    $receiver = User::factory()->create(['user_type_id' => 1]);
    $item = Item::factory()->create();
    UserItem::factory()->create(['user_id' => $sender->id, 'item_id' => $item->id, 'quantity' => 2]);

    $this->actingAs($sender);
    $response = $this->post('/trade', [
        'receiver_id' => $receiver->id,
        'items' => [
            ['item_id' => $item->id, 'quantity' => 1],
        ],
    ]);
    $response->assertStatus(201);
    $this->assertDatabaseHas('trades', ['sender_id' => $sender->id, 'receiver_id' => $receiver->id]);
});

test('receiver gets notification for trade request', function () {
    $sender = User::factory()->create(['user_type_id' => 1]);
    $receiver = User::factory()->create(['user_type_id' => 1]);
    $trade = Trade::factory()->create(['sender_id' => $sender->id, 'receiver_id' => $receiver->id, 'status' => 'pending']);
    TradeItem::factory()->create(['trade_id' => $trade->id, 'item_id' => 1, 'quantity' => 1]);

    Notification::factory()->create(['user_id' => $receiver->id, 'trade_id' => $trade->id, 'notification_type' => 'trade_request']);
    $this->actingAs($receiver);
    $response = $this->get('/notifications');
    $response->assertStatus(200);
    $response->assertSee('trade_request');
});

test('receiver can accept trade and items transfer', function () {
    $sender = User::factory()->create(['user_type_id' => 1]);
    $receiver = User::factory()->create(['user_type_id' => 1]);
    $item = Item::factory()->create();
    UserItem::factory()->create(['user_id' => $sender->id, 'item_id' => $item->id, 'quantity' => 2]);
    $trade = Trade::factory()->create(['sender_id' => $sender->id, 'receiver_id' => $receiver->id, 'status' => 'pending']);
    TradeItem::factory()->create(['trade_id' => $trade->id, 'item_id' => $item->id, 'quantity' => 1]);

    $this->actingAs($receiver);
    $response = $this->post('/trade/'.$trade->id.'/accept');
    $response->assertStatus(200);
    $this->assertDatabaseHas('user_items', ['user_id' => $receiver->id, 'item_id' => $item->id, 'quantity' => 1]);
});
