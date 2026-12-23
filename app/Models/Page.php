<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;

    protected $table = 'pages';
    protected $primaryKey = 'page_id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'user_id',
        'info',
        'page_visibility',
    ];

    protected $casts = [
        'info' => 'array',
        'page_visibility' => 'boolean',
    ];

    /**
     * Получить пользователя
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Get the users that have access to this page (via users_pages pivot).
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'users_pages', 'page_id', 'user_id')
            ->using(UsersPage::class)
            ->withPivot('custom_page_id', 'picture_id')
            ->withTimestamps();
    }

    /**
     * Get the pictures associated with this page via users_pages.
     */
    public function pictures()
    {
        return $this->belongsToMany(Picture::class, 'users_pages', 'page_id', 'picture_id')
            ->using(UsersPage::class)
            ->withPivot('custom_page_id', 'user_id')
            ->withTimestamps();
    }

    /**
     * Scope for visible pages.
     */
    public function scopeVisible($query)
    {
        return $query->where('page_visibility', true);
    }
}
