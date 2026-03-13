<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $defaultType = \App\Models\UserType::create([
            'type' => 'Standard',
        ]);

        // Check for existing role before creating
        $role = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'super_admin']);

        $user = \App\Models\User::firstOrCreate([
            'email' => 'admin@dreamscape.test',
        ], [
            'user_type_id' => $defaultType->id,
            'name' => 'Super Admin',
            'password' => bcrypt('password'),
        ]);

        $user->assignRole($role);

        // Seed items
        $item1 = \App\Models\Item::firstOrCreate([
            'name' => 'Sword',
        ], [
            'description' => 'A sharp blade.',
            'item_type' => 'weapon',
            'rarity' => 'common',
            'required_level' => 1,
            'power' => 10,
            'speed' => 5,
            'durability' => 100,
            'magic_property' => 'none',
        ]);
        $item2 = \App\Models\Item::firstOrCreate([
            'name' => 'Shield',
        ], [
            'description' => 'Protects you from attacks.',
            'item_type' => 'armor',
            'rarity' => 'rare',
            'required_level' => 2,
            'power' => 2,
            'speed' => 2,
            'durability' => 200,
            'magic_property' => 'reflect',
        ]);

        // Seed inventory for user
        \App\Models\UserItem::firstOrCreate([
            'user_id' => $user->id,
            'item_id' => $item1->id,
        ], [
            'quantity' => 3,
        ]);
        \App\Models\UserItem::firstOrCreate([
            'user_id' => $user->id,
            'item_id' => $item2->id,
        ], [
            'quantity' => 1,
        ]);

        // Add multiple fake users for trade testing
        foreach (['alice', 'bob', 'charlie', 'diana', 'eve'] as $name) {
            $email = $name.'@dreamscape.test';
            $fakeUser = \App\Models\User::firstOrCreate([
                'email' => $email,
            ], [
                'user_type_id' => $defaultType->id,
                'name' => ucfirst($name),
                'password' => bcrypt('password1234'),
            ]);

            // Give each fake user some items
            \App\Models\UserItem::firstOrCreate([
                'user_id' => $fakeUser->id,
                'item_id' => $item1->id,
            ], [
                'quantity' => rand(1, 5),
            ]);
            \App\Models\UserItem::firstOrCreate([
                'user_id' => $fakeUser->id,
                'item_id' => $item2->id,
            ], [
                'quantity' => rand(1, 5),
            ]);
        }
    }
}
