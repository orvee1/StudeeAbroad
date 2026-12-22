<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\ContentReview;
use App\Models\Country;
use App\Models\State;
use App\Models\University;
use App\Models\UniversityProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class ContentReviewWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_record_https_source_and_review_date_for_a_program_cost(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        [, , $program] = $this->createCatalog();
        $reviewedAt = now('Asia/Dhaka')->subDay()->toDateString();

        $this->actingAs($admin)
            ->get(route('admin.content_reviews.index', ['type' => 'program_cost']))
            ->assertOk()
            ->assertSee('Sources & review dates')
            ->assertSee('Bachelor of Computing tuition');

        $this->actingAs($admin)
            ->put(route('admin.content_reviews.update', ['program_cost', $program->id]), [
                'source_url' => 'https://university.example.edu/fees/computing',
                'reviewed_at' => $reviewedAt,
                'notes' => 'Checked the official program fee page.',
            ])
            ->assertRedirect();

        $review = ContentReview::query()->forContent('program_cost', $program->id)->firstOrFail();
        $this->assertSame('https://university.example.edu/fees/computing', $review->source_url);
        $this->assertSame($reviewedAt, $review->reviewed_at->toDateString());
        $this->assertSame(Carbon::parse($reviewedAt, 'Asia/Dhaka')->addDays(180)->toDateString(), $review->review_due_at->toDateString());
        $this->assertSame($admin->id, $review->reviewed_by);

        $this->get('/programs')
            ->assertOk()
            ->assertSee('https://university.example.edu/fees/computing')
            ->assertSee('Last reviewed ' . Carbon::parse($reviewedAt)->format('F j, Y'));
    }

    public function test_review_workflow_rejects_http_sources_and_future_dates(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        [, , $program] = $this->createCatalog();
        $route = route('admin.content_reviews.update', ['program_cost', $program->id]);

        $this->actingAs($admin)->put($route, [
            'source_url' => 'http://university.example.edu/fees',
            'reviewed_at' => now('Asia/Dhaka')->subDay()->toDateString(),
        ])->assertSessionHasErrors('source_url');

        $this->actingAs($admin)->put($route, [
            'source_url' => 'https://university.example.edu/fees',
            'reviewed_at' => now('Asia/Dhaka')->addDay()->toDateString(),
        ])->assertSessionHasErrors('reviewed_at');

        $this->assertDatabaseMissing('content_reviews', [
            'content_type' => 'program_cost',
            'content_key' => (string) $program->id,
        ]);
    }

    private function createCatalog(): array
    {
        $country = Country::query()->create(['name' => 'Canada', 'slug' => 'canada', 'currency' => 'CAD', 'is_active' => true]);
        $state = State::query()->create(['country_id' => $country->id, 'name' => 'Ontario', 'slug' => 'ontario', 'is_active' => true]);
        $city = City::query()->create(['state_id' => $state->id, 'name' => 'Toronto', 'slug' => 'toronto', 'is_active' => true]);
        $university = University::query()->create([
            'country_id' => $country->id,
            'state_id' => $state->id,
            'city_id' => $city->id,
            'name' => 'Northstar University',
            'slug' => 'northstar-university',
            'is_active' => true,
        ]);
        $program = UniversityProgram::query()->create([
            'university_id' => $university->id,
            'title' => 'Bachelor of Computing',
            'slug' => 'bachelor-computing',
            'level' => 'Bachelor',
            'field' => 'Computing',
            'tuition_per_year_min' => 18000,
            'tuition_per_year_max' => 22000,
            'is_active' => true,
        ]);

        return [$country, $university, $program];
    }
}
