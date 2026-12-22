<?php

namespace Tests\Feature;

use App\Models\Country;
use App\Models\Lead;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudyGuideTest extends TestCase
{
    use RefreshDatabase;

    public function test_study_guide_renders_with_active_destinations_and_interactive_sections(): void
    {
        Country::query()->create([
            'name' => 'Canada',
            'slug' => 'canada',
            'currency' => 'CAD',
            'is_active' => true,
        ]);

        $this->get('/study-guide')
            ->assertOk()
            ->assertSee('The study abroad journey')
            ->assertSee('Canada')
            ->assertSee('Research scholarships carefully')
            ->assertSee('Your estimated first-year costs')
            ->assertSee('Study abroad questions');
    }

    public function test_guidance_request_from_the_study_guide_is_saved(): void
    {
        $this->post('/enquiries', [
            'name' => 'A Student',
            'email' => 'student@example.com',
            'source' => 'study-guide',
            'message' => 'I would like help comparing destinations.',
        ])->assertRedirect();

        $this->assertDatabaseHas('leads', [
            'email' => 'student@example.com',
            'source' => 'study-guide',
            'message' => 'I would like help comparing destinations.',
        ]);

        $this->assertSame(1, Lead::query()->count());
    }
}
