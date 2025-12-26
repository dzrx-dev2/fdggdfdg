<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Article extends Model
{
    use HasFactory;

    protected $table = "Article";
    protected $primary_key = "id";

    public $autoincrement = true;
    public $timestamps = true;

    protected $fillable = [
        "title", "content", "author_id", "category_id"
    ];

    protected $hidden = [
        "created_at, updated_at"
    ];

    protected function casts() {
        return [
            "author_id" => "integer",
            "category_id" => "integer"
        ];
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
    
    public function comments()
    {
        return $this->hasMany(Comment::class, 'article_id');
    }
}
