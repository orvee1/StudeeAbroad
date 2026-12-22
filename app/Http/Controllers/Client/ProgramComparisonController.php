<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\UniversityProgram;
use Illuminate\Http\Request;

class ProgramComparisonController extends Controller
{
    public function __invoke(Request $request)
    {
        $filters = $request->validate([
            'programs' => ['nullable', 'array', 'max:3'],
            'programs.*' => ['integer'],
        ]);

        $selectedIds = collect($filters['programs'] ?? [])
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->take(3)
            ->values();

        $availablePrograms = UniversityProgram::query()
            ->where('is_active', true)
            ->whereIn('id', $selectedIds->all())
            ->whereHas('university', fn ($query) => $query->where('is_active', true))
            ->with(['university.country:id,name,slug,currency', 'university.state:id,name', 'university.city:id,name', 'university.scholarshipReview', 'infoReview', 'costReview'])
            ->get()
            ->keyBy('id');

        $programs = $selectedIds
            ->map(fn ($id) => $availablePrograms->get($id))
            ->filter()
            ->values();

        return view('client.programs.compare', compact('programs'));
    }
}
