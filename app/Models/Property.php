<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use HasFactory;

    protected $table = 'properties';
    protected $primaryKey = 'properties_id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'user_id',
        'status',
        'role',
    ];

    protected $casts = [
        'status' => 'string', // enum: active, inactive
        'role' => 'string',   // enum: user, admin, editor
    ];

    /**
     * Get the user that owns the properties.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Scope for active users.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope for users with specific role.
     */
    public function scopeRole($query, string $role)
    {
        return $query->where('role', $role);
    }
}
