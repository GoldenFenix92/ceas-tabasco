<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\Folder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class DocumentTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_upload_document(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $file = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');

        $response = $this->post(route('documents.store'), [
            'title' => 'Test Document',
            'file' => $file,
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('documents', [
            'title' => 'Test Document',
            'user_id' => $user->id,
        ]);
    }

    public function test_document_upload_fails_without_file(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post(route('documents.store'), [
            'title' => 'Test Document',
        ]);

        $response->assertSessionHasErrors('file');
    }

    public function test_user_can_move_document_to_folder(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $folder = Folder::factory()->create(['user_id' => $user->id]);
        $document = Document::factory()->create([
            'user_id' => $user->id,
            'folder_id' => null,
        ]);

        $response = $this->put(route('documents.move', $document), [
            'folder_id' => $folder->id,
        ]);

        $response->assertSessionHas('success');
        $this->assertEquals($folder->id, $document->fresh()->folder_id);
    }

    public function test_user_can_delete_own_document(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $file = UploadedFile::fake()->create('delete-me.pdf', 100, 'application/pdf');
        $path = $file->store('documents');

        $document = Document::factory()->create([
            'user_id' => $user->id,
            'file_path' => $path,
        ]);

        $response = $this->delete(route('documents.destroy', $document));

        $response->assertSessionHas('success');
        $this->assertSoftDeleted($document);
    }

    public function test_user_cannot_delete_others_document(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $this->actingAs($other);

        $document = Document::factory()->create([
            'user_id' => $owner->id,
        ]);

        $response = $this->delete(route('documents.destroy', $document));

        $response->assertForbidden();
    }
}
