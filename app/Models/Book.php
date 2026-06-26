<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title','author','published_year',
        'genre_id','synopsis','cover_image',
    ];

    public function genre()
    {
        return $this->belongsTo(Genre::class);
    }
}
