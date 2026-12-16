<?php

namespace App\Console\Commands;

use App\Models\Document;
use App\Models\DocumentFile;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Throwable;

#[Signature('documents:verify-files {--disk=local} {--json : Output machine-readable JSON}')]
#[Description('Verify that document files recorded in the database exist in storage')]
class VerifyDocumentFiles extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $diskName = (string) $this->option('disk');
        $disk = Storage::disk($diskName);
        $issues = [];
        $checked = 0;

        DocumentFile::query()
            ->with('document:id,title')
            ->orderBy('id')
            ->cursor()
            ->each(function (DocumentFile $file) use ($disk, &$issues, &$checked): void {
                $checked++;
                $issue = $this->inspectFile(
                    $disk,
                    $file->path,
                    $file->size,
                    'document_file',
                    $file->id,
                    $file->document?->title,
                );

                if ($issue !== null) {
                    $issues[] = $issue;
                }
            });

        Document::query()
            ->whereDoesntHave('files')
            ->orderBy('id')
            ->cursor()
            ->each(function (Document $document) use ($disk, &$issues, &$checked): void {
                $checked++;
                $issue = $this->inspectFile(
                    $disk,
                    $document->file_path,
                    $document->file_size,
                    'document',
                    $document->id,
                    $document->title,
                );

                if ($issue !== null) {
                    $issues[] = $issue;
                }
            });

        if ($this->option('json')) {
            $this->line(json_encode([
                'disk' => $diskName,
                'checked' => $checked,
                'issues' => count($issues),
                'missing' => count(array_filter($issues, fn (array $issue): bool => $issue['reason'] === 'missing')),
                'size_mismatch' => count(array_filter($issues, fn (array $issue): bool => $issue['reason'] === 'size_mismatch')),
                'details' => $issues,
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        } else {
            $this->info("Memeriksa {$checked} referensi file pada disk [{$diskName}].");

            if ($issues === []) {
                $this->info('Semua file ditemukan dan ukuran file sesuai metadata.');

                return self::SUCCESS;
            }

            $this->error(sprintf('%d masalah file ditemukan.', count($issues)));
            $this->table(
                ['Sumber', 'ID', 'Dokumen', 'Path', 'Masalah', 'Database', 'Storage'],
                array_map(fn (array $issue): array => [
                    $issue['source'],
                    $issue['id'],
                    $issue['title'] ?? '—',
                    $issue['path'],
                    $issue['reason'],
                    $issue['expected_size'] === null ? '—' : $issue['expected_size'].' bytes',
                    $issue['actual_size'] === null ? '—' : $issue['actual_size'].' bytes',
                ], $issues),
            );
        }

        return $issues === [] ? self::SUCCESS : self::FAILURE;
    }

    /**
     * @return array<string, int|string|null>|null
     */
    private function inspectFile(
        mixed $disk,
        string $path,
        ?int $expectedSize,
        string $source,
        int $id,
        ?string $title,
    ): ?array {
        if (! $disk->exists($path)) {
            return [
                'source' => $source,
                'id' => $id,
                'title' => $title,
                'path' => $path,
                'reason' => 'missing',
                'expected_size' => $expectedSize,
                'actual_size' => null,
            ];
        }

        try {
            $actualSize = $disk->size($path);
        } catch (Throwable) {
            return [
                'source' => $source,
                'id' => $id,
                'title' => $title,
                'path' => $path,
                'reason' => 'unreadable',
                'expected_size' => $expectedSize,
                'actual_size' => null,
            ];
        }

        if ($expectedSize !== null && $actualSize !== $expectedSize) {
            return [
                'source' => $source,
                'id' => $id,
                'title' => $title,
                'path' => $path,
                'reason' => 'size_mismatch',
                'expected_size' => $expectedSize,
                'actual_size' => $actualSize,
            ];
        }

        return null;
    }
}
