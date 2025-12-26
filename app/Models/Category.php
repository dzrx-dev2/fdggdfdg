<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $table = "Category";
    protected $primary_key = "id";

    public $autoincrement = true;
    public $timestamps = true;

    protected $fillable = [
        "name"
    ];

    protected $hidden = [
        "created_at, updated_at"
    ];

    protected function casts() {
        return [
            "name" => "string",
        ];
    }

    public function articles() {
        return $this->hasMany(Article::class,"category_id");
    }
}
