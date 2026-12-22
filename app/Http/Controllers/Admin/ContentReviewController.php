<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContentReview;
use App\Models\Country;
use App\Models\University;
use App\Models\UniversityProgram;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class ContentReviewController extends Controller
{
    private const REVIEW_INTERVAL_DAYS = 180;

    private const CONTENT_TYPES = [
        'destination' => 'Destination guide',
        'university' => 'University information',
        'university_cost' => 'University cost',
        'scholarship' => 'Scholarship availability',
        'program' => 'Program information',
        'program_cost' => 'Program tuition',
        'article' => 'Bangladesh guide article',
    ];

    public function index(Request $request): View
    {
        $filter = $request->query('status', 'due');
        $typeFilter = $request->query('type', '');
        $today = Carbon::today('Asia/Dhaka');
        $reviews = ContentReview::query()->get()->keyBy(fn (ContentReview $review) => $this->reviewKey($review->content_type, $review->content_key));
        $items = collect();

        $addItem = function (string $type, string|int $key, string $title, string $context, ?string $legacySource = null, mixed $legacyDate = null, ?string $editUrl = null) use ($items, $reviews, $today) {
            $key = (string) $key;
            $review = $reviews->get($this->reviewKey($type, $key));
            $sourceUrl = $review?->source_url ?: $legacySource;
            $reviewedAt = $review?->reviewed_at ?: $this->asDate($legacyDate);
            $dueAt = $review?->review_due_at
                ?: ($reviewedAt ? Carbon::parse($reviewedAt, 'Asia/Dhaka')->addDays(self::REVIEW_INTERVAL_DAYS) : null);
            $hasSecureSource = is_string($sourceUrl)
                && str_starts_with(strtolower($sourceUrl), 'https://')
                && filter_var($sourceUrl, FILTER_VALIDATE_URL);
            $isDue = ! $hasSecureSource || ! $reviewedAt || ! $dueAt || Carbon::parse($dueAt, 'Asia/Dhaka')->toDateString() <= $today->toDateString();

            $items->push([
                'content_type' => $type,
                'content_key' => $key,
                'type_label' => self::CONTENT_TYPES[$type],
                'title' => $title,
                'context' => $context,
                'source_url' => $hasSecureSource ? $sourceUrl : null,
                'reviewed_at' => $reviewedAt ? Carbon::parse($reviewedAt, 'Asia/Dhaka')->toDateString() : null,
                'review_due_at' => $dueAt ? Carbon::parse($dueAt, 'Asia/Dhaka')->toDateString() : null,
                'notes' => $review?->notes,
                'is_due' => $isDue,
                'edit_url' => $editUrl,
            ]);
        };

        Country::query()->where('is_active', true)->orderBy('name')->get()->each(function (Country $country) use ($addItem) {
            $content = $country->study_guide_content ?? [];
            $config = config('study_destinations.' . $country->slug, []);
            $source = $this->firstDestinationSource($content['official_sources'] ?? null)
                ?: data_get($config, 'official_sources.0.url');
            $reviewedAt = $content['last_reviewed'] ?? ($config['last_reviewed'] ?? null);

            $addItem('destination', $country->id, 'Study in ' . $country->name, 'Destination overview, application and official guidance', $source, $reviewedAt, route('countries.edit', $country));
        });

        University::query()->where('is_active', true)->orderBy('name')->get()->each(function (University $university) use ($addItem) {
            $addItem('university', $university->id, $university->name, 'Profile, admissions and institution details', $university->data_source_url, $university->data_verified_at, route('universities.edit', $university));

            if ($this->hasUniversityCosts($university)) {
                $addItem('university_cost', $university->id, $university->name . ' costs', 'Tuition, living cost or application fee', $university->cost_source_url, $university->data_verified_at, route('universities.edit', $university));
            }

            $addItem('scholarship', $university->id, $university->name . ' scholarships', 'Directory scholarship availability', null, null, route('universities.edit', $university));
        });

        UniversityProgram::query()
            ->where('is_active', true)
            ->with('university:id,name,slug')
            ->orderBy('title')
            ->get()
            ->each(function (UniversityProgram $program) use ($addItem) {
                if (! $program->university) {
                    return;
                }

                $editUrl = route('universities.programs.edit', [$program->university, $program]);
                $context = collect([$program->university->name, $program->level, $program->field])->filter()->implode(' · ');
                $addItem('program', $program->id, $program->title, $context, null, null, $editUrl);

                if ($this->hasProgramTuition($program)) {
                    $addItem('program_cost', $program->id, $program->title . ' tuition', $context, null, null, $editUrl);
                }
            });

        foreach (config('bangladesh_guides.articles', []) as $article) {
            $legacySources = $article['sources'] ?? [];
            $legacySource = $article['source_url'] ?? (data_get($legacySources, '0.url'));
            $addItem('article', $article['slug'], $article['title'], 'Bangladesh student guide', $legacySource, $article['last_reviewed'] ?? null, route('bd-guides.show', $article['slug']));
        }

        $allItems = $items->sort(function (array $left, array $right) {
            if ($left['is_due'] !== $right['is_due']) {
                return $left['is_due'] ? -1 : 1;
            }

            return strcmp($left['review_due_at'] ?? '0000-00-00', $right['review_due_at'] ?? '0000-00-00');
        })->values();

        $dueCount = $allItems->where('is_due', true)->count();
        $currentCount = $allItems->where('is_due', false)->count();
        $visibleItems = $allItems
            ->when(in_array($filter, ['due', 'current'], true), fn (Collection $collection) => $collection->where('is_due', $filter === 'due'))
            ->when(isset(self::CONTENT_TYPES[$typeFilter]), fn (Collection $collection) => $collection->where('content_type', $typeFilter))
            ->values();

        $perPage = 25;
        $page = LengthAwarePaginator::resolveCurrentPage();
        $itemsPage = new LengthAwarePaginator(
            $visibleItems->forPage($page, $perPage)->values(),
            $visibleItems->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('admin.content-reviews.index', [
            'items' => $itemsPage,
            'filter' => $filter,
            'typeFilter' => $typeFilter,
            'types' => self::CONTENT_TYPES,
            'dueCount' => $dueCount,
            'currentCount' => $currentCount,
        ]);
    }

    public function update(Request $request, string $type, string $key)
    {
        abort_unless(isset(self::CONTENT_TYPES[$type]) && $this->contentExists($type, $key), 404);

        $validator = Validator::make($request->all(), [
            'source_url' => [
                'required',
                'url',
                'max:2048',
                function (string $attribute, mixed $value, \Closure $fail) {
                    if (! str_starts_with(strtolower((string) $value), 'https://')) {
                        $fail('Use a secure HTTPS source URL.');
                    }
                },
            ],
            'reviewed_at' => ['required', 'date', 'before_or_equal:' . Carbon::today('Asia/Dhaka')->toDateString()],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('review_edit_key', $this->reviewKey($type, $key));
        }

        $data = $validator->validated();

        $reviewedAt = Carbon::parse($data['reviewed_at'], 'Asia/Dhaka')->toDateString();

        ContentReview::query()->updateOrCreate(
            ['content_type' => $type, 'content_key' => $key],
            [
                'source_url' => trim($data['source_url']),
                'reviewed_at' => $reviewedAt,
                'review_due_at' => Carbon::parse($reviewedAt, 'Asia/Dhaka')->addDays(self::REVIEW_INTERVAL_DAYS)->toDateString(),
                'notes' => isset($data['notes']) ? trim($data['notes']) : null,
                'reviewed_by' => $request->user()->id,
            ]
        );

        return back()->with('success', 'Source and review date saved. This item will be due again in 180 days.');
    }

    private function reviewKey(string $type, string|int $key): string
    {
        return $type . ':' . (string) $key;
    }

    private function asDate(mixed $value): ?Carbon
    {
        return filled($value) ? Carbon::parse($value, 'Asia/Dhaka') : null;
    }

    private function firstDestinationSource(mixed $value): ?string
    {
        if (! $value) {
            return null;
        }

        $sources = is_array($value) ? $value : (preg_split('/\r\n|\r|\n/', trim((string) $value)) ?: []);
        foreach ($sources as $line) {
            if (is_array($line)) {
                $url = trim((string) ($line['url'] ?? ''));
            } else {
                $parts = explode('|', trim((string) $line), 2);
                $url = trim($parts[1] ?? $parts[0] ?? '');
            }

            if (str_starts_with($url, 'https://') && filter_var($url, FILTER_VALIDATE_URL)) {
                return $url;
            }
        }

        return null;
    }

    private function hasUniversityCosts(University $university): bool
    {
        return collect([
            $university->tuition_min,
            $university->tuition_max,
            $university->living_cost_min,
            $university->living_cost_max,
            $university->application_fee,
        ])->contains(fn ($amount) => $amount !== null);
    }

    private function hasProgramTuition(UniversityProgram $program): bool
    {
        return collect([
            $program->tuition_per_year_min,
            $program->tuition_per_year_max,
            $program->tuition_per_semester_min,
            $program->tuition_per_semester_max,
        ])->contains(fn ($amount) => $amount !== null);
    }

    private function contentExists(string $type, string $key): bool
    {
        return match ($type) {
            'destination' => Country::query()->whereKey($key)->exists(),
            'university', 'university_cost', 'scholarship' => University::query()->whereKey($key)->exists(),
            'program', 'program_cost' => UniversityProgram::query()->whereKey($key)->exists(),
            'article' => collect(config('bangladesh_guides.articles', []))->contains('slug', $key),
            default => false,
        };
    }
}
