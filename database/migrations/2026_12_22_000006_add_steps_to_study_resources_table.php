<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('study_resources', function (Blueprint $table) {
            $table->json('steps')->nullable()->after('caption');
        });

        $now = now();
        $explainers = [
            [
                'topic' => 'destination',
                'title' => 'Choose a destination with the full picture',
                'caption' => 'Check course fit, total costs, funding and the application route before you make a shortlist.',
                'cta_label' => 'Explore listed programs',
                'cta_url' => '/programs',
                'steps' => [
                    ['title' => 'Study fit', 'caption' => 'Start with a subject and study level that fit your goals.', 'detail' => 'Match your subject, study level and entry profile.'],
                    ['title' => 'Real costs', 'caption' => 'Look beyond tuition to housing, travel and setup costs.', 'detail' => 'Compare tuition with housing, travel and everyday costs.'],
                    ['title' => 'Funding', 'caption' => 'Check scholarship terms with the institution offering them.', 'detail' => 'Review award eligibility, value and deadlines.'],
                    ['title' => 'Next steps', 'caption' => 'Map application timing and verify current official requirements.', 'detail' => 'Plan deadlines and verify current official requirements.'],
                ],
            ],
            [
                'topic' => 'scholarship',
                'title' => 'Check a scholarship before you count on it',
                'caption' => 'A listing is a starting point. Use these four checks to understand whether an award may fit your plan.',
                'cta_label' => 'Plan costs after funding',
                'cta_url' => '/study-guide#budget',
                'steps' => [
                    ['title' => 'Find awards', 'caption' => 'Look at university and program funding pages for current awards.', 'detail' => 'Search the university and program funding pages.'],
                    ['title' => 'Check fit', 'caption' => 'Compare academic, subject and applicant eligibility rules.', 'detail' => 'Check grades, subject and applicant eligibility.'],
                    ['title' => 'Read terms', 'caption' => 'Confirm value, deadline, renewal and any separate application.', 'detail' => 'Confirm value, deadline and renewal conditions.'],
                    ['title' => 'Plan backup', 'caption' => 'Build a budget that still works if an award is not granted.', 'detail' => 'Keep a realistic budget if funding is not granted.'],
                ],
            ],
            [
                'topic' => 'budget',
                'title' => 'See where your first-year budget goes',
                'caption' => 'Bring the main expense groups into one estimate, then subtract only funding you can reasonably plan around.',
                'cta_label' => 'Explore scholarship options',
                'cta_url' => '/scholarships',
                'steps' => [
                    ['title' => 'Tuition', 'caption' => 'Start with the listed tuition estimate for your chosen program.', 'detail' => 'Use the current program listing as a starting estimate.'],
                    ['title' => 'Living', 'caption' => 'Add accommodation, food, transport and health cover.', 'detail' => 'Include housing, food, transport and health cover.'],
                    ['title' => 'Setup', 'caption' => 'Include application, test, visa, flight and arrival costs.', 'detail' => 'Add tests, documents, visa, flights and arrival costs.'],
                    ['title' => 'Funding', 'caption' => 'Subtract only funding you want reflected in your estimate.', 'detail' => 'Enter funding separately; awards are not guaranteed.'],
                ],
            ],
            [
                'topic' => 'application',
                'title' => 'Turn your application into clear next steps',
                'caption' => 'Move from an early course shortlist to an organised application, then check the latest destination instructions.',
                'cta_label' => 'Search listed programs',
                'cta_url' => '/programs',
                'steps' => [
                    ['title' => 'Plan', 'caption' => 'Choose an intake and work backwards from published deadlines.', 'detail' => 'Select an intake and note each real deadline.'],
                    ['title' => 'Shortlist', 'caption' => 'Compare courses, entry requirements, costs and support.', 'detail' => 'Compare course fit, entry rules and total costs.'],
                    ['title' => 'Prepare', 'caption' => 'Gather records and arrange any requested test or reference.', 'detail' => 'Prepare records, language evidence and references.'],
                    ['title' => 'Apply', 'caption' => 'Submit each application and track messages and decisions.', 'detail' => 'Submit, track decisions and check official visa guidance.'],
                ],
            ],
        ];

        foreach ($explainers as $explainer) {
            DB::table('study_resources')->insert([
                'topic' => $explainer['topic'],
                'kind' => 'animation',
                'title' => $explainer['title'],
                'caption' => $explainer['caption'],
                'steps' => json_encode($explainer['steps'], JSON_THROW_ON_ERROR),
                'cta_label' => $explainer['cta_label'],
                'cta_url' => $explainer['cta_url'],
                'sort_order' => 0,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('study_resources', function (Blueprint $table) {
            $table->dropColumn('steps');
        });
    }
};
