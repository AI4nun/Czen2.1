<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PhotoboothResultPersistenceTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_save_and_download_a_photobooth_result(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $image = 'data:image/png;base64,'.base64_encode("\x89PNG\r\n\x1a\nvalid");

        $response = $this->actingAs($admin)->postJson('/admin/photobooth-results', [
            'title' => 'Event photo',
            'image' => $image,
        ]);

        $response->assertCreated()->assertJsonPath('result.title', 'Event photo');
        $resultId = $response->json('result.id');
        $this->assertDatabaseHas('photobooth_results', [
            'id' => $resultId,
            'title' => 'Event photo',
            'image' => $image,
            'created_by' => $admin->id,
        ]);

        $this->actingAs($admin)->get('/admin/photobooth-results/'.$resultId.'/download')
            ->assertOk()
            ->assertHeader('content-type', 'image/png');
    }

    public function test_non_admin_cannot_save_a_photobooth_result(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)->postJson('/admin/photobooth-results', [
            'title' => 'Event photo',
            'image' => 'data:image/png;base64,'.base64_encode("\x89PNG\r\n\x1a\nvalid"),
        ])->assertForbidden();

        $this->assertDatabaseCount('photobooth_results', 0);
    }
}
