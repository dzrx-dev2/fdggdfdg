<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    protected $table = "Comment";
    protected $primary_key = "id";

    public $autoincrement = true;
    public $timestamps = true;

    protected $fillable = [
        "article_id", "user_id", "content",
    ];

    protected $hidden = [
        "created_at, updated_at"
    ];

    protected function casts() {
        return [
            "article_id" => "integer",
            "user_id" => "integer",
        ];
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function article()
    {
        return $this->belongsTo(Article::class, 'article_id');
    }

    public function getCreatedAtAttribute($value)
    {
        return \Carbon\Carbon::parse($value)->format('d.m.Y H:i');
    }
}
