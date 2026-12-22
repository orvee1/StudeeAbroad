<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Country;
use App\Models\SuccessStory;
use App\Models\University;
use App\Models\UniversityProgram;

class PublicCatalogController extends Controller
{
    public function country(Country $country)
    {
        abort_unless($country->is_active, 404);

        $country->load('guideReview');

        $country->loadCount(['universities' => fn ($query) => $query->where('is_active', true)]);

        $countryPrograms = UniversityProgram::query()
            ->where('is_active', true)
            ->whereHas('university', fn ($query) => $query->where('is_active', true)->where('country_id', $country->id));

        $universities = University::query()
            ->where('is_active', true)
            ->where('country_id', $country->id)
            ->with(['country:id,name,slug', 'state:id,name', 'city:id,name'])
            ->withCount(['programs' => fn ($query) => $query->where('is_active', true)])
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(12);

        $topPrograms = (clone $countryPrograms)
            ->with(['university:id,name,slug,country_id', 'university.country:id,name,currency', 'costReview'])
            ->orderBy('sort_order')
            ->orderBy('title')
            ->limit(6)
            ->get();

        $popularFields = (clone $countryPrograms)
            ->whereNotNull('field')
            ->select('field')
            ->distinct()
            ->orderBy('field')
            ->limit(8)
            ->pluck('field');

        $tuitionRows = (clone $countryPrograms)
            ->where(function ($query) {
                $query->whereNotNull('tuition_per_year_min')
                    ->orWhereNotNull('tuition_per_year_max')
                    ->orWhereNotNull('tuition_per_semester_min')
                    ->orWhereNotNull('tuition_per_semester_max');
            })
            ->get([
                'tuition_per_year_min',
                'tuition_per_year_max',
                'tuition_per_semester_min',
                'tuition_per_semester_max',
                'semesters_per_year',
            ])
            ->map(function ($program) {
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

        $stats = [
            'universities' => $country->universities_count,
            'cities' => City::query()->where('is_active', true)->whereHas('state', fn ($query) => $query->where('country_id', $country->id))->count(),
            'programs' => UniversityProgram::query()->where('is_active', true)->whereHas('university', fn ($query) => $query->where('is_active', true)->where('country_id', $country->id))->count(),
            'tuition_min' => $tuitionRows->pluck('min')->filter(fn ($value) => $value !== null)->min(),
            'tuition_max' => $tuitionRows->pluck('max')->filter(fn ($value) => $value !== null)->max(),
        ];

        $relatedDestinations = Country::query()
            ->where('is_active', true)
            ->whereKeyNot($country->id)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->limit(8)
            ->get(['id', 'name', 'slug', 'currency', 'flag_path']);

        $destinationNames = match ($country->slug) {
            'united-kingdom' => [$country->name, 'UK', 'Britain'],
            'united-states' => [$country->name, 'USA', 'US'],
            'new-zealand' => [$country->name, 'NZ'],
            'united-arab-emirates' => [$country->name, 'UAE', 'Dubai'],
            default => [$country->name],
        };

        $destinationStories = SuccessStory::query()
            ->where('is_active', true)
            ->whereIn('destination', $destinationNames)
            ->with(['user:id,profile_photo_path,role'])
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        return view('client.destinations.show', compact('country', 'universities', 'stats', 'topPrograms', 'popularFields', 'relatedDestinations', 'destinationStories'));
    }

    public function university(University $university)
    {
        abort_unless($university->is_active, 404);

        $university->load([
            'country:id,name,slug,currency,description',
            'state:id,name',
            'city:id,name',
            'infoReview',
            'costReview',
            'scholarshipReview',
            'media' => fn ($query) => $query->where('is_active', true)->where('type', 'image')->orderBy('sort_order'),
        ]);

        $programs = $university->programs()
            ->where('is_active', true)
            ->with(['costReview'])
            ->orderBy('sort_order')
            ->orderBy('level')
            ->orderBy('title')
            ->paginate(9);

        $relatedUniversities = University::query()
            ->where('is_active', true)
            ->where('country_id', $university->country_id)
            ->whereKeyNot($university->id)
            ->with(['country:id,name,slug', 'city:id,name'])
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->take(3)
            ->get();

        return view('client.universities.show', compact('university', 'programs', 'relatedUniversities'));
    }

    public function program(University $university, UniversityProgram $program)
    {
        abort_unless($university->is_active && $program->is_active, 404);

        $university->load(['country:id,name,slug,currency', 'state:id,name', 'city:id,name']);
        $program->load(['infoReview', 'costReview']);
        $relatedPrograms = $university->programs()
            ->where('is_active', true)
            ->whereKeyNot($program->id)
            ->with(['costReview'])
            ->when($program->field, fn ($query) => $query->where('field', $program->field))
            ->orderBy('sort_order')
            ->take(3)
            ->get();

        return view('client.programs.show', compact('university', 'program', 'relatedPrograms'));
    }
}
