<?php

namespace Tests\Feature;

use App\Models\StudyResource;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminStudyResourceTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_edit_a_seeded_animated_explainer_and_public_page_uses_it(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $resource = StudyResource::query()->where('topic', 'application')->where('kind', 'animation')->firstOrFail();
        $steps = [
            ['title' => 'Choose', 'caption' => 'Choose a subject that fits.', 'detail' => 'Review subject and course fit.'],
            ['title' => 'Prepare', 'caption' => 'Gather clear records.', 'detail' => 'Collect academic records.'],
            ['title' => 'Apply', 'caption' => 'Submit before the deadline.', 'detail' => 'Follow the application instructions.'],
            ['title' => 'Check', 'caption' => 'Review official requirements.', 'detail' => 'Confirm current official guidance.'],
        ];

        $this->actingAs($admin)
            ->put(route('study_resources.update', $resource), [
                'topic' => 'application',
                'kind' => 'animation',
                'title' => 'Application steps managed by the admin',
                'caption' => 'A custom application explainer description.',
                'steps' => $steps,
                'cta_label' => 'Browse programs',
                'cta_url' => '/programs',
                'sort_order' => 0,
                'is_active' => '1',
            ])
            ->assertRedirect(route('study_resources.index'));

        $this->assertSame($steps, $resource->fresh()->steps);
        $this->get('/study-guide')
            ->assertOk()
            ->assertSee('Application steps managed by the admin')
            ->assertSee('Choose a subject that fits.')
            ->assertSee('Browse programs');
    }

    public function test_admin_can_upload_an_infographic_and_publish_it_on_the_matching_guide(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('study_resources.store'), [
                'topic' => 'budget',
                'kind' => 'infographic',
                'title' => 'First-year budget map',
                'caption' => 'A visual guide to tuition and setup costs.',
                'image' => UploadedFile::fake()->image('budget-map.jpg'),
                'cta_label' => 'Find scholarships',
                'cta_url' => '/scholarships',
                'sort_order' => 1,
                'is_active' => '1',
            ])
            ->assertRedirect(route('study_resources.index'));

        $resource = StudyResource::query()->where('title', 'First-year budget map')->firstOrFail();
        Storage::disk('public')->assertExists($resource->image_path);

        $this->get('/study-guide')
            ->assertOk()
            ->assertSee('First-year budget map')
            ->assertSee('A visual guide to tuition and setup costs.')
            ->assertSee('Find scholarships');
    }

    public function test_video_resources_accept_youtube_urls_and_reject_unapproved_hosts(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $payload = [
            'topic' => 'scholarship',
            'kind' => 'video',
            'title' => 'Scholarship video',
            'caption' => 'Check the award terms before applying.',
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'sort_order' => 0,
            'is_active' => '1',
        ];

        $this->actingAs($admin)
            ->post(route('study_resources.store'), array_merge($payload, ['video_url' => 'https://video.example.test/watch/123']))
            ->assertSessionHasErrors('video_url');

        $this->actingAs($admin)
            ->post(route('study_resources.store'), $payload)
            ->assertRedirect(route('study_resources.index'));

        $this->assertDatabaseHas('study_resources', [
            'topic' => 'scholarship',
            'kind' => 'video',
            'video_url' => $payload['video_url'],
        ]);

        $this->get('/scholarships')
            ->assertOk()
            ->assertSee('youtube-nocookie.com/embed/dQw4w9WgXcQ?cc_load_policy=1', false)
            ->assertSee('Scholarship video');
    }
}
