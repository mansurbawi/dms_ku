<?php

namespace Tests\Feature;

use App\Models\Folder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FolderTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_browse_a_folder_and_create_a_subfolder(): void
    {
        $user = User::factory()->create();
        $folder = Folder::create([
            'name' => 'Surat Masuk',
            'slug' => 'surat-masuk',
        ]);

        $this->actingAs($user)
            ->get(route('folders.show', $folder))
            ->assertOk()
            ->assertSee('Surat Masuk');

        $this->actingAs($user)
            ->post(route('folders.children.store', $folder), ['name' => 'Tahun 2026'])
            ->assertRedirect();

        $this->assertDatabaseHas('folders', [
            'parent_id' => $folder->id,
            'name' => 'Tahun 2026',
            'slug' => 'tahun-2026',
        ]);
    }

    public function test_guest_cannot_browse_a_folder(): void
    {
        $folder = Folder::create(['name' => 'Surat Keluar', 'slug' => 'surat-keluar']);

        $this->get(route('folders.show', $folder))
            ->assertRedirectToRoute('login');
    }

    public function test_documents_route_can_create_and_delete_an_empty_folder(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('documents.folders.store'), ['name' => 'Arsip 2026'])
            ->assertRedirectToRoute('documents.index');

        $folder = Folder::where('slug', 'arsip-2026')->firstOrFail();

        $this->actingAs($user)
            ->delete(route('folders.destroy', $folder))
            ->assertRedirectToRoute('documents.index');

        $this->assertDatabaseMissing('folders', ['id' => $folder->id]);
    }

    public function test_folder_with_children_cannot_be_deleted(): void
    {
        $user = User::factory()->create();
        $folder = Folder::create(['name' => 'Surat Masuk', 'slug' => 'surat-masuk']);
        $folder->children()->create(['name' => 'Tahun 2026', 'slug' => 'tahun-2026']);

        $this->actingAs($user)
            ->delete(route('folders.destroy', $folder))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('folders', ['id' => $folder->id]);
    }
}
