<?php

namespace App\Models;

use App\Enums\DocumentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Document extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'category_id', 'classification_id', 'unit_id', 'folder_id', 'uploaded_by',
        'document_number', 'title', 'description', 'document_date', 'file_path',
        'original_name', 'mime_type', 'file_size', 'status', 'version',
    ];

    protected $casts = ['document_date' => 'date', 'status' => DocumentStatus::class];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function classification()
    {
        return $this->belongsTo(Classification::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function folder()
    {
        return $this->belongsTo(Folder::class);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function files(): HasMany
    {
        return $this->hasMany(DocumentFile::class);
    }

    public function dispositions(): HasMany
    {
        return $this->hasMany(Disposition::class);
    }

    public function getSizeLabelAttribute(): string
    {
        return number_format($this->file_size / 1024, 1).' KB';
    }
}
