<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $unitId = DB::table('units')->where('code', 'YYS')->value('id');

        foreach ([
            ['name' => 'Surat Masuk', 'slug' => 'surat-masuk'],
            ['name' => 'Surat Keluar', 'slug' => 'surat-keluar'],
        ] as $folder) {
            DB::table('folders')->updateOrInsert(
                ['parent_id' => null, 'slug' => $folder['slug']],
                ['unit_id' => $unitId, 'name' => $folder['name'], 'created_at' => now(), 'updated_at' => now()],
            );
        }
    }

    public function down(): void
    {
        DB::table('folders')->whereNull('parent_id')->whereIn('slug', ['surat-masuk', 'surat-keluar'])->delete();
    }
};
