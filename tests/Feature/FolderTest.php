<?php

namespace Tests\Feature;

use App\Models\Folder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class FolderTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_folder(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post(route('folders.store'), [
            'name' => 'Test Folder',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('folders', [
            'name' => 'Test Folder',
            'user_id' => $user->id,
        ]);
    }

    public function test_user_can_create_subfolder(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $parent = Folder::factory()->create(['user_id' => $user->id]);

        $response = $this->post(route('folders.store'), [
            'name' => 'Subfolder',
            'parent_id' => $parent->id,
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('folders', [
            'name' => 'Subfolder',
            'parent_id' => $parent->id,
            'user_id' => $user->id,
        ]);
    }

    public function test_folder_creation_fails_without_name(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post(route('folders.store'), []);

        $response->assertSessionHasErrors('name');
    }

    public function test_user_can_rename_folder(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $folder = Folder::factory()->create([
            'user_id' => $user->id,
            'name' => 'Original',
        ]);

        $response = $this->patch(route('folders.update', $folder), [
            'name' => 'Renamed',
        ]);

        $response->assertSessionHas('success');
        $this->assertEquals('Renamed', $folder->fresh()->name);
    }

    public function test_user_can_delete_own_folder(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $folder = Folder::factory()->create([
            'user_id' => $user->id,
        ]);

        $response = $this->delete(route('folders.destroy', $folder));

        $response->assertSessionHas('success');
        $this->assertSoftDeleted($folder);
    }

    public function test_user_cannot_delete_others_folder(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $this->actingAs($other);

        $folder = Folder::factory()->create([
            'user_id' => $owner->id,
        ]);

        $response = $this->delete(route('folders.destroy', $folder));

        $response->assertForbidden();
    }
}
