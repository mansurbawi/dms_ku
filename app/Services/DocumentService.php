<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Document;
use App\Models\DocumentFile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class DocumentService
{
    public function __construct(private readonly FileStorageService $storage) {}

    public function create(array $data, UploadedFile $file, ?int $userId = null, ?string $ip = null): Document
    {
        return DB::transaction(function () use ($data, $file, $userId, $ip) {
            $stored = $this->storage->store($file);
            $document = Document::create(array_merge($data, [
                'file_path' => $stored['path'],
                'original_name' => $stored['original_name'],
                'mime_type' => $stored['mime_type'],
                'file_size' => $stored['size'],
                'uploaded_by' => $userId,
            ]));
            DocumentFile::create([
                'document_id' => $document->id, 'path' => $stored['path'],
                'original_name' => $stored['original_name'], 'mime_type' => $stored['mime_type'],
                'size' => $stored['size'], 'version' => 1, 'uploaded_by' => $userId,
            ]);
            AuditLog::create(['user_id' => $userId, 'action' => 'uploaded', 'auditable_type' => Document::class, 'auditable_id' => $document->id, 'ip_address' => $ip]);

            return $document;
        });
    }

    public function update(Document $document, array $data): Document
    {
        $document->update($data);

        return $document->refresh();
    }
}
