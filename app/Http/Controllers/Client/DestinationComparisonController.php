<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\UniversityProgram;
use Illuminate\Http\Request;

class DestinationComparisonController extends Controller
{
    public function __invoke(Request $request)
    {
        $countries = Country::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'slug', 'flag_path', 'currency', 'description', 'study_guide_content']);

        if ($request->query->has('countries')) {
            $rawSelectedIds = $request->query('countries', []);
            $selectedIds = collect(is_array($rawSelectedIds) ? $rawSelectedIds : [])
                ->filter(fn ($id) => filter_var($id, FILTER_VALIDATE_INT))
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->take(3);

            $selectedCountries = $countries->whereIn('id', $selectedIds->all())->sortBy(
                fn ($country) => $selectedIds->search($country->id)
            )->values();
        } else {
            $preferredSlugs = ['australia', 'canada', 'united-kingdom'];
            $selectedCountries = $countries->whereIn('slug', $preferredSlugs)
                ->sortBy(fn ($country) => array_search($country->slug, $preferredSlugs, true))
                ->values();

            if ($selectedCountries->count() < 3) {
                $selectedCountries = $selectedCountries
                    ->concat($countries->whereNotIn('id', $selectedCountries->pluck('id')->all())->take(3 - $selectedCountries->count()))
                    ->values();
            }
        }

        $comparisons = $selectedCountries->map(function (Country $country) {
            $programs = UniversityProgram::query()
                ->where('is_active', true)
                ->whereHas('university', fn ($query) => $query
                    ->where('is_active', true)
                    ->where('country_id', $country->id))
                ->get([
                    'level',
                    'field',
                    'intake_months',
                    'tuition_per_year_min',
                    'tuition_per_year_max',
                    'tuition_per_semester_min',
                    'tuition_per_semester_max',
                    'semesters_per_year',
                ]);

            $tuitionRanges = $programs->map(function (UniversityProgram $program) {
                return [
                    'min' => $program->tuition_per_year_min
                        ?? ($program->tuition_per_semester_min !== null && $program->semesters_per_year
                            ? $program->tuition_per_semester_min * $program->semesters_per_year
                            : null),
                    'max' => $program->tuition_per_year_max
                        ?? ($program->tuition_per_semester_max !== null && $program->semesters_per_year
                            ? $program->tuition_per_semester_max * $program->semesters_per_year
                            : null),
                ];
            });

            $configuredGuide = array_replace(
                config('study_destinations.defaults.guide_content', []),
                config('study_destinations.'.$country->slug.'.guide_content', [])
            );
            $storedGuide = array_filter(
                $country->study_guide_content ?? [],
                fn ($value) => $value !== null && trim((string) $value) !== ''
            );
            $guide = array_replace($configuredGuide, $storedGuide);

            $sourceRows = collect(preg_split('/\r\n|\r|\n/', trim((string) ($guide['official_sources'] ?? ''))) ?: [])
                ->map(function ($row) {
                    $parts = explode('|', $row, 2);

                    return ['label' => trim($parts[0] ?? ''), 'url' => trim($parts[1] ?? '')];
                })
                ->filter(fn ($source) => $source['label'] !== ''
                    && str_starts_with($source['url'], 'https://')
                    && filter_var($source['url'], FILTER_VALIDATE_URL))
                ->values();

            if ($sourceRows->isEmpty()) {
                $sourceRows = collect(config('study_destinations.'.$country->slug.'.official_sources', []));
            }

            $intakes = $programs->flatMap(fn (UniversityProgram $program) => $program->intake_months ?? [])
                ->filter(fn ($month) => is_string($month) || is_numeric($month))
                ->map(fn ($month) => trim((string) $month))
                ->filter()
                ->unique()
                ->sort()
                ->values();

            return [
                'country' => $country,
                'universities' => $country->universities()->where('is_active', true)->count(),
                'programs' => $programs->count(),
                'levels' => $programs->pluck('level')->filter()->unique()->sort()->values(),
                'fields' => $programs->pluck('field')->filter()->unique()->sort()->values(),
                'intakes' => $intakes,
                'tuition_min' => $tuitionRanges->pluck('min')->filter(fn ($value) => $value !== null)->min(),
                'tuition_max' => $tuitionRanges->pluck('max')->filter(fn ($value) => $value !== null)->max(),
                'guide' => $guide,
                'sources' => $sourceRows,
            ];
        });

        return view('client.destination-comparison', [
            'countries' => $countries,
            'comparisons' => $comparisons,
            'selectedIds' => $selectedCountries->pluck('id')->map(fn ($id) => (int) $id)->all(),
        ]);
    }
}
