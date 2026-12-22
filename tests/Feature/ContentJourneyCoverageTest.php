<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\Country;
use App\Models\Event;
use App\Models\State;
use App\Models\SuccessStory;
use App\Models\University;
use App\Models\UniversityProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContentJourneyCoverageTest extends TestCase
{
    use RefreshDatabase;

    public function test_destination_comparison_shows_selected_country_columns(): void
    {
        $canada = Country::query()->create(['name' => 'Canada', 'slug' => 'canada', 'currency' => 'CAD', 'is_active' => true]);
        $australia = Country::query()->create(['name' => 'Australia', 'slug' => 'australia', 'currency' => 'AUD', 'is_active' => true]);

        $this->get(route('destinations.compare', ['countries' => [$canada->id, $australia->id]]))
            ->assertOk()
            ->assertSee('Destination details side by side')
            ->assertSee('Canada')
            ->assertSee('Australia')
            ->assertSee('Country guide');
    }

    public function test_scholarship_finder_filters_and_shows_scholarship_source_status(): void
    {
        [, $university] = $this->createCatalog();
        $university->update(['scholarship_available' => true]);

        $this->get(route('scholarships.index', ['availability' => 'available']))
            ->assertOk()
            ->assertSee($university->name)
            ->assertSee('Scholarship availability marked')
            ->assertSee('Source not recorded')
            ->assertSee('Review date not recorded');
    }

    public function test_published_student_story_renders_as_a_case_study(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $story = SuccessStory::query()->create([
            'user_id' => $student->id,
            'name' => 'Rafi Ahmed',
            'from' => 'Dhaka',
            'destination' => 'Canada',
            'badge' => 'Study permit approved',
            'year' => '2026',
            'story' => 'I compared programs and prepared my application step by step.',
            'is_active' => true,
        ]);

        $this->get(route('public.success_stories.show', $story))
            ->assertOk()
            ->assertSee('Student success story')
            ->assertSee('Rafi Ahmed')
            ->assertSee('Study destination')
            ->assertSee('Canada')
            ->assertSee('The student');
    }

    public function test_event_listing_and_registration_flow_work(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $event = Event::query()->create([
            'title' => 'Study options webinar',
            'slug' => 'study-options-webinar',
            'event_type' => 'webinar',
            'summary' => 'Compare courses and prepare questions for an advisor.',
            'starts_at' => now()->addDays(10),
            'registration_deadline' => now()->addDays(8),
            'capacity' => 20,
            'is_published' => true,
            'created_by' => $admin->id,
        ]);

        $this->get(route('events.index'))
            ->assertOk()
            ->assertSee($event->title)
            ->assertSee('Upcoming events');

        $this->post(route('events.register', $event->slug), [
            'name' => 'A Student',
            'email' => 'STUDENT@example.com',
            'phone' => '01700000000',
            'message' => 'Please share the session link.',
            'consent' => '1',
        ])->assertRedirect(route('events.show', $event->slug) . '#event-registration');

        $this->assertDatabaseHas('event_registrations', [
            'event_id' => $event->id,
            'email' => 'student@example.com',
            'status' => 'registered',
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
            'scholarship_available' => false,
        ]);
        $program = UniversityProgram::query()->create([
            'university_id' => $university->id,
            'title' => 'Bachelor of Computing',
            'slug' => 'bachelor-computing',
            'level' => 'Bachelor',
            'field' => 'Computing',
            'tuition_per_year_min' => 18000,
            'tuition_per_year_max' => 22000,
            'intake_months' => ['September'],
            'is_active' => true,
        ]);

        return [$country, $university, $program];
    }
}
