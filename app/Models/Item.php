<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'description',
        'item_type',
        'rarity',
        'required_level',
        'power',
        'speed',
        'durability',
        'magic_property',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'created_at' => 'timestamp',
        ];
    }

    /**
     * Get all users who own this item.
     */
    public function users()
    {
        return $this->belongsToMany(\App\Models\User::class, 'user_items')
            ->withPivot('quantity')
            ->withTimestamps();
    }
}
