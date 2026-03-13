<?php

use App\Models\Item;
use App\Models\User;
use App\Models\UserType;

beforeEach(function () {
    UserType::factory()->create(['id' => 1, 'type' => 'player']);
});

test('user can browse item catalog', function () {
    $user = User::factory()->create(['user_type_id' => 1]);
    $item = Item::factory()->create(['name' => 'Sword']);
    $this->actingAs($user);
    $response = $this->get('/items');
    $response->assertStatus(200);
    $response->assertSee('Sword');
});

test('user can filter items by type', function () {
    $user = User::factory()->create(['user_type_id' => 1]);
    $item1 = Item::factory()->create(['type' => 'weapon', 'name' => 'Sword']);
    $item2 = Item::factory()->create(['type' => 'armor', 'name' => 'Shield']);
    $this->actingAs($user);
    $response = $this->get('/items?type=weapon');
    $response->assertStatus(200);
    $response->assertSee('Sword');
    $response->assertDontSee('Shield');
});

test('user can filter items by rarity', function () {
    $user = User::factory()->create(['user_type_id' => 1]);
    $item1 = Item::factory()->create(['rarity' => 'rare', 'name' => 'Sword']);
    $item2 = Item::factory()->create(['rarity' => 'common', 'name' => 'Shield']);
    $this->actingAs($user);
    $response = $this->get('/items?rarity=rare');
    $response->assertStatus(200);
    $response->assertSee('Sword');
    $response->assertDontSee('Shield');
});
