<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cursor extends Model
{
    protected $fillable = ['name', 'image', 'file_download', 'category_id'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
