<?php

namespace Tests\Feature;

use App\Models\Document;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class VerifyDocumentFilesCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_reports_missing_document_files(): void
    {
        Storage::fake('local');

        Document::create([
            'title' => 'Dokumen Hilang',
            'file_path' => 'documents/missing.pdf',
            'original_name' => 'missing.pdf',
            'file_size' => 123,
            'status' => 'published',
        ]);

        $this->artisan('documents:verify-files --json')
            ->assertExitCode(1)
            ->expectsOutputToContain('"missing": 1');
    }

    public function test_command_accepts_a_matching_document_file(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('documents/present.pdf', 'file content');

        Document::create([
            'title' => 'Dokumen Ada',
            'file_path' => 'documents/present.pdf',
            'original_name' => 'present.pdf',
            'file_size' => 12,
            'status' => 'published',
        ]);

        $this->artisan('documents:verify-files --json')
            ->assertExitCode(0)
            ->expectsOutputToContain('"issues": 0');
    }
}
