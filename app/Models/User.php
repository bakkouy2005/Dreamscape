<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_type_id',
        'name',
        'email',
        'password',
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
            'user_type_id' => 'integer',
        ];
    }

    public function userType(): BelongsTo
    {
        return $this->belongsTo(UserType::class);
    }

    /**
     * Get all items owned by the user.
     */
    public function items()
    {
        return $this->belongsToMany(\App\Models\Item::class, 'user_items')
            ->withPivot('quantity')
            ->withTimestamps();
    }

    /**
     * Get the display name for Filament admin panel.
     */
    public function getUserName(): string
    {
        return $this->user_name ?? $this->email;
    }

    /**
     * Get the username for Filament compatibility.
     */
    public function username(): string
    {
        return $this->user_name ?? $this->email;
    }
}
