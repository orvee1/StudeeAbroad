<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\University;
use App\Models\UniversityProgram;
use Illuminate\Http\Request;

class ScholarshipFinderController extends Controller
{
    public function __invoke(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'country_id' => ['nullable', 'integer', 'exists:countries,id'],
            'level' => ['nullable', 'string', 'max:40'],
            'field' => ['nullable', 'string', 'max:100'],
            'availability' => ['nullable', 'in:all,available,not_recorded'],
        ]);

        $programScope = function ($query) use ($filters) {
            $query->where('is_active', true);

            foreach (['level', 'field'] as $column) {
                if (! empty($filters[$column])) {
                    $query->where($column, $filters[$column]);
                }
            }
        };

        $universities = University::query()
            ->where('is_active', true)
            ->when(($filters['availability'] ?? 'all') === 'available', fn ($query) => $query->where('scholarship_available', true))
            ->when(($filters['availability'] ?? 'all') === 'not_recorded', fn ($query) => $query->where(fn ($status) => $status->whereNull('scholarship_available')->orWhere('scholarship_available', false)))
            ->when(! empty($filters['country_id']), fn ($query) => $query->where('country_id', $filters['country_id']))
            ->when(! empty($filters['q']), fn ($query) => $query->where('name', 'like', '%'.trim($filters['q']).'%'))
            ->whereHas('programs', $programScope)
            ->with(['country:id,name,slug,currency', 'state:id,name', 'city:id,name', 'scholarshipReview'])
            ->withCount(['programs as matching_programs_count' => $programScope])
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(9)
            ->appends($request->query());

        $countries = Country::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name']);

        $catalogPrograms = UniversityProgram::query()
            ->where('is_active', true)
            ->whereHas('university', function ($query) use ($filters) {
                $query->where('is_active', true)
                    ->when(! empty($filters['country_id']), fn ($university) => $university->where('country_id', $filters['country_id']));
            });

        $levels = (clone $catalogPrograms)
            ->whereNotNull('level')
            ->where('level', '<>', '')
            ->distinct()
            ->orderBy('level')
            ->pluck('level');

        $fields = (clone $catalogPrograms)
            ->whereNotNull('field')
            ->where('field', '<>', '')
            ->distinct()
            ->orderBy('field')
            ->pluck('field');

        return view('client.scholarships.index', compact('universities', 'countries', 'levels', 'fields', 'filters'));
    }
}
