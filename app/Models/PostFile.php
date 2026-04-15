<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class PostFile extends Model
{
     protected $fillable = ['post_id','filename','original_name', 'file_path', ];
   
      public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    // helper to get public url
    public function url()
    {
        return asset('storage/posts/' . $this->filename);
    }
}
