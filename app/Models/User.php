<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

#[Fillable(['name', 'email', 'password', 'username'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the user's profile page.
     */
    public function page()
    {
        return $this->hasOne(Page::class, 'user_id', 'id');
    }

    /**
     * Get the user's pictures.
     */
    public function pictures()
    {
        return $this->hasMany(Picture::class, 'user_id', 'id');
    }

    /**
     * Get the user's properties (role, status).
     */
    public function properties()
    {
        return $this->hasOne(Property::class, 'user_id', 'id');
    }

    /**
     * Get the pages the user has access to (via users_pages pivot).
     */
    public function accessiblePages()
    {
        return $this->belongsToMany(Page::class, 'users_pages', 'user_id', 'page_id')
            ->using(UsersPage::class)
            ->withPivot('custom_page_id', 'picture_id')
            ->withTimestamps();
    }

    /**
     * Check if user has a specific role.
     */
    public function hasRole(string $role): bool
    {
        return $this->properties?->role === $role;
    }

    /**
     * Check if user is admin.
     */
    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    /**
     * Check if user is editor.
     */
    public function isEditor(): bool
    {
        return $this->hasRole('editor');
    }

    /**
     * Check if user is active.
     */
    public function isActive(): bool
    {
        return $this->properties?->status === 'active';
    }

    /**
     * Get the user's avatar URL.
     */
    public function getAvatarUrl(): ?string
    {
        if ($this->page && !empty($this->page->info['avatar'])) {
            return asset('storage/' . $this->page->info['avatar']);
        }
        return null;
    }

    /**
     * Get the user's avatar initial (first letter of name).
     */
    public function getAvatarInitial(): string
    {
        return Str::ucfirst($this->name[0] ?? '?');
    }

    /**
     * Get the user's profile info.
     */
    public function getProfileInfo(): array
    {
        return $this->page?->info ?? [];
    }
}
