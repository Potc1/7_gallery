<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

class UsersPage extends Pivot
{
    use HasFactory;

    protected $table = 'users_pages';
    protected $primaryKey = 'custom_page_id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'page_id',
        'user_id',
        'picture_id',
    ];

    /**
     * Get the page associated with this pivot.
     */
    public function page()
    {
        return $this->belongsTo(Page::class, 'page_id', 'page_id');
    }

    /**
     * Get the user associated with this pivot.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Get the picture associated with this pivot.
     */
    public function picture()
    {
        return $this->belongsTo(Picture::class, 'picture_id', 'picture_preset_id');
    }
}
