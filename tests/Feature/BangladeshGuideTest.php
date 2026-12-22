<?php

namespace Tests\Feature;

use App\Models\Country;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BangladeshGuideTest extends TestCase
{
    use RefreshDatabase;

    public function test_bangladesh_guide_hub_lists_questions_and_searches_by_topic(): void
    {
        $this->get('/bangladesh-student-guides')
            ->assertOk()
            ->assertSee('HSC-এর পর বিদেশে পড়তে চাইলে কোন পথগুলো দেখবেন?')
            ->assertSee('Study gap থাকলে বিদেশে পড়ার সুযোগ কীভাবে খুঁজবেন?')
            ->assertSee('বাংলাদেশ থেকে IELTS প্রস্তুতি কীভাবে পরিকল্পনা করবেন?')
            ->assertSee('/bangladesh-student-guides/hsc-er-por-bideshe-porashona');

        $this->get('/bangladesh-student-guides?category=admissions&q=gap')
            ->assertOk()
            ->assertSee('Study gap থাকলে বিদেশে পড়ার সুযোগ কীভাবে খুঁজবেন?')
            ->assertDontSee('পরিবারের সঙ্গে study abroad budget কীভাবে পরিকল্পনা করবেন?');
    }

    public function test_bangladesh_article_links_to_destination_program_budget_and_service_pages(): void
    {
        Country::query()->create([
            'name' => 'Canada',
            'slug' => 'canada',
            'currency' => 'CAD',
            'is_active' => true,
        ]);

        $this->get('/bangladesh-student-guides/family-budget-study-abroad')
            ->assertOk()
            ->assertSee('পরিবারের সঙ্গে study abroad budget কীভাবে পরিকল্পনা করবেন?')
            ->assertSee('Destination guide দেখুন')
            ->assertSee('/destinations/canada')
            ->assertSee('/programs')
            ->assertSee('/scholarships')
            ->assertSee('/contact');

        $this->get('/bangladesh-student-guides/not-an-article')->assertNotFound();
    }

    public function test_every_published_guide_page_renders(): void
    {
        foreach (config('bangladesh_guides.articles', []) as $article) {
            $this->get(route('bd-guides.show', $article['slug']))
                ->assertOk()
                ->assertSee($article['title']);
        }
    }

    public function test_homepage_promotes_bangladesh_student_guides(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Bangladesh student guides')
            ->assertSee('বিদেশে পড়া নিয়ে আপনার প্রশ্নের guide')
            ->assertSee('/bangladesh-student-guides');
    }
}
