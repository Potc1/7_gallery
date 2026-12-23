<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Picture extends Model
{
    use HasFactory;

    protected $table = 'pictures';
    protected $primaryKey = 'picture_preset_id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'user_id',
        'picture_path',
        'title',
        'description',
        'visibility',
    ];

    protected $casts = [
        'visibility' => 'string', // enum: public, private
    ];

    /**
     * Get the user that owns the picture.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Get the pages this picture is associated with via users_pages.
     */
    public function pages()
    {
        return $this->belongsToMany(Page::class, 'users_pages', 'picture_id', 'page_id')
            ->using(UsersPage::class)
            ->withPivot('custom_page_id', 'user_id')
            ->withTimestamps();
    }

    /**
     * Scope for public pictures.
     */
    public function scopePublic($query)
    {
        return $query->where('visibility', 'public');
    }

    /**
     * Scope for private pictures.
     */
    public function scopePrivate($query)
    {
        return $query->where('visibility', 'private');
    }
}
