<?php

use App\Models\Item;
use App\Models\User;
use App\Models\UserType;

beforeEach(function () {
    UserType::factory()->create(['id' => 2, 'type' => 'admin']);
});

test('admin can create item', function () {
    $admin = User::factory()->create(['user_type_id' => 2]);
    $this->actingAs($admin);
    $response = $this->post('/admin/items', [
        'name' => 'Sword',
        'description' => 'Sharp blade',
        'type' => 'weapon',
        'rarity' => 'rare',
        'required_level' => 5,
        'power' => 10,
        'speed' => 5,
        'durability' => 100,
        'magic_properties' => 'fire',
    ]);
    $response->assertStatus(201);
    $this->assertDatabaseHas('items', ['name' => 'Sword']);
});

test('admin can edit item', function () {
    $admin = User::factory()->create(['user_type_id' => 2]);
    $item = Item::factory()->create(['name' => 'Sword']);
    $this->actingAs($admin);
    $response = $this->patch('/admin/items/'.$item->id, ['name' => 'Axe']);
    $response->assertStatus(200);
    $this->assertDatabaseHas('items', ['name' => 'Axe']);
});

test('admin can assign item to player', function () {
    $admin = User::factory()->create(['user_type_id' => 2]);
    $player = User::factory()->create(['user_type_id' => 1]);
    $item = Item::factory()->create();
    $this->actingAs($admin);
    $response = $this->post('/admin/assign-item', [
        'user_id' => $player->id,
        'item_id' => $item->id,
        'quantity' => 1,
    ]);
    $response->assertStatus(200);
    $this->assertDatabaseHas('user_items', ['user_id' => $player->id, 'item_id' => $item->id, 'quantity' => 1]);
});
