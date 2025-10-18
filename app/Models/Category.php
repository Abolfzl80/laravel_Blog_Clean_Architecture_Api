<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Blog;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;
    protected $table = 'category';
    protected $fillable = [
        'category',
        'user_id',
    ];

    public function blogs()
    {
        return $this->hasMany(Blog::class);
    }

    public function users()
    {
        return $this->belongsTo(User::class);
    }
}
