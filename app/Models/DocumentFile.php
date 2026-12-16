<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentFile extends Model
{
    protected $fillable = ['document_id', 'path', 'original_name', 'mime_type', 'size', 'version', 'uploaded_by'];

    protected $casts = ['size' => 'integer'];

    public function document()
    {
        return $this->belongsTo(Document::class);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
