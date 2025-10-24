<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'slug',
        'image',
        'thumbnail',   // <-- add this so mass assignment works
        'category_id',
        'user_id',
    ];

    protected static function booted()
    {
        static::creating(function (Post $post) {
            if (empty($post->slug) && !empty($post->title)) {
                $post->slug = Str::slug($post->title) . '-' . Str::random(6);
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // many-to-many with tags via post_tag pivot
    public function tags()
    {
        return $this->belongsToMany(Tag::class)->withTimestamps();
    }

    // ----- COMMENTS RELATION (added) -----
    /**
     * One-to-many: a post has many comments.
     *
     * The view/controller expects $post->comments to be available.
     */
    public function comments()
    {
        return $this->hasMany(Comment::class)->latest();
    }
}