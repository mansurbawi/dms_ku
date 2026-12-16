<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Classification extends Model
{
    protected $fillable = ['name', 'code', 'access_level'];

    public function documents()
    {
        return $this->hasMany(Document::class);
    }
}
