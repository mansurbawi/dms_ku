<?php

namespace App\Services;

use App\Models\Disposition;
use App\Models\Document;
use Illuminate\Support\Facades\DB;

class DispositionService
{
    public function create(Document $document, array $data, int $fromUserId): Disposition
    {
        return DB::transaction(fn () => $document->dispositions()->create(array_merge($data, ['from_user_id' => $fromUserId])));
    }

    public function complete(Disposition $disposition): Disposition
    {
        $disposition->update(['status' => 'completed', 'completed_at' => now()]);

        return $disposition->refresh();
    }
}
