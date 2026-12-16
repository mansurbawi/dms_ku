<?php

namespace App\Services;

use App\Models\Document;

class DocumentApprovalService
{
    public function publish(Document $document): Document
    {
        $document->update(['status' => 'published']);

        return $document->refresh();
    }

    public function archive(Document $document): Document
    {
        $document->update(['status' => 'archived']);

        return $document->refresh();
    }
}
