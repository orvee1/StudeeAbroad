<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\UniversityProgram;

class StudyGuideController extends Controller
{
    public function __invoke()
    {
        $destinations = Country::query()
            ->where('is_active', true)
            ->withCount(['universities' => fn ($query) => $query->where('is_active', true)])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'slug', 'flag_path', 'currency']);

        $listedPrograms = UniversityProgram::query()
            ->where('is_active', true)
            ->whereHas('university', fn ($query) => $query->where('is_active', true)->whereIn('country_id', $destinations->pluck('id')->all()))
            ->with('university:id,country_id')
            ->get([
                'university_id',
                'tuition_per_year_min',
                'tuition_per_year_max',
                'tuition_per_semester_min',
                'tuition_per_semester_max',
                'semesters_per_year',
            ]);

        $tuitionByCountry = $listedPrograms
            ->groupBy(fn (UniversityProgram $program) => $program->university?->country_id)
            ->map(function ($programs) {
                $annualRanges = $programs->map(fn (UniversityProgram $program) => [
                    'min' => $program->tuition_per_year_min
                        ?? ($program->tuition_per_semester_min !== null && $program->semesters_per_year
                            ? $program->tuition_per_semester_min * $program->semesters_per_year
                            : null),
                    'max' => $program->tuition_per_year_max
                        ?? ($program->tuition_per_semester_max !== null && $program->semesters_per_year
                            ? $program->tuition_per_semester_max * $program->semesters_per_year
                            : null),
                ]);

                return [
                    'min' => $annualRanges->pluck('min')->filter(fn ($value) => $value !== null)->min(),
                    'max' => $annualRanges->pluck('max')->filter(fn ($value) => $value !== null)->max(),
                ];
            });

        $destinations->each(function (Country $country) use ($tuitionByCountry) {
            $range = $tuitionByCountry->get($country->id, ['min' => null, 'max' => null]);
            $country->setAttribute('tuition_min', $range['min']);
            $country->setAttribute('tuition_max', $range['max']);
        });

        return view('client.study-guide', compact('destinations'));
    }
}
