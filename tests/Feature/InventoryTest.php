<?php

use App\Models\Item;
use App\Models\User;
use App\Models\UserItem;
use App\Models\UserType;

beforeEach(function () {
    UserType::factory()->create(['id' => 1, 'type' => 'player']);
});

test('user can view their inventory', function () {
    $user = User::factory()->create(['user_type_id' => 1]);
    $item = Item::factory()->create();
    UserItem::factory()->create(['user_id' => $user->id, 'item_id' => $item->id, 'quantity' => 2]);

    $this->actingAs($user);
    $response = $this->get('/inventory');
    $response->assertStatus(200);
    $response->assertSee($item->name);
});

test('user can filter inventory items', function () {
    $user = User::factory()->create(['user_type_id' => 1]);
    $item1 = Item::factory()->create(['type' => 'weapon']);
    $item2 = Item::factory()->create(['type' => 'armor']);
    UserItem::factory()->create(['user_id' => $user->id, 'item_id' => $item1->id, 'quantity' => 1]);
    UserItem::factory()->create(['user_id' => $user->id, 'item_id' => $item2->id, 'quantity' => 1]);

    $this->actingAs($user);
    $response = $this->get('/inventory?type=weapon');
    $response->assertStatus(200);
    $response->assertSee($item1->name);
    $response->assertDontSee($item2->name);
});
