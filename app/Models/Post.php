<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title', 
        'slug', 
        'summary', 
        'content', 
        'image', 
        'category_id', 
        'published_at'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}