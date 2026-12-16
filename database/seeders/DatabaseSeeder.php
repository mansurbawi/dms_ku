<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Classification;
use App\Models\Folder;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $unit = Unit::create(['name' => 'Yayasan', 'code' => 'YYS', 'head' => 'Administrator']);
        Unit::create(['name' => 'Sekolah Dasar', 'code' => 'SD', 'head' => 'Kepala Sekolah']);
        Unit::create(['name' => 'Sekolah Menengah', 'code' => 'SMP', 'head' => 'Kepala Sekolah']);
        foreach ([['Surat Masuk', 'SM'], ['Surat Keluar', 'SK'], ['Keuangan', 'KEU'], ['Akademik', 'AKD'], ['Kepegawaian', 'PEG']] as [$name,$code]) {
            Category::create(compact('name', 'code'));
        }
        foreach ([['Umum', 'UM', 'public'], ['Internal', 'INT', 'internal'], ['Rahasia', 'RHS', 'confidential'], ['Sangat Rahasia', 'SR', 'secret']] as [$name,$code,$access_level]) {
            Classification::create(compact('name', 'code', 'access_level'));
        }
        Folder::create(['unit_id' => $unit->id, 'name' => 'Arsip Umum', 'slug' => 'arsip-umum']);
        Folder::create(['unit_id' => $unit->id, 'name' => 'Surat Masuk', 'slug' => 'surat-masuk']);
        Folder::create(['unit_id' => $unit->id, 'name' => 'Surat Keluar', 'slug' => 'surat-keluar']);
        User::factory()->create(['name' => 'Administrator', 'email' => 'admin@arsipku.test', 'role' => 'super_admin', 'unit_id' => $unit->id]);
    }
}
