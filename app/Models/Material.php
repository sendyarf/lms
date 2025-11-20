<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'description',
        'content',
    ];
    public function getYoutubeIdAttribute()
    {
        // Contoh URL: https://www.youtube.com/watch?v=VIDEO_ID
        parse_str(parse_url($this->youtube_url, PHP_URL_QUERY), $params);
        return $params['v'] ?? null;
    }
}