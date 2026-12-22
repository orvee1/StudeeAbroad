<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudyResource;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class StudyResourceController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'topic' => ['nullable', 'in:destination,scholarship,budget,application'],
            'kind' => ['nullable', 'in:infographic,video,animation'],
            'status' => ['nullable', 'in:active,inactive,all'],
        ]);

        $resources = StudyResource::query()
            ->when(! empty($filters['topic']), fn ($query) => $query->where('topic', $filters['topic']))
            ->when(! empty($filters['kind']), fn ($query) => $query->where('kind', $filters['kind']))
            ->when(($filters['status'] ?? 'all') !== 'all', fn ($query) => $query->where('is_active', ($filters['status'] ?? 'active') === 'active'))
            ->orderBy('topic')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.study-resources.index', [
            'resources' => $resources,
            'topics' => StudyResource::TOPICS,
            'kinds' => StudyResource::KINDS,
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        return view('admin.study-resources.create', [
            'resource' => null,
            'topics' => StudyResource::TOPICS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['image_path'] = $request->hasFile('image')
            ? $request->file('image')->store('study-resources', 'public')
            : null;
        unset($data['image']);

        StudyResource::query()->create($data);

        return redirect()->route('study_resources.index')->with('success', 'Infographic or video added.');
    }

    public function edit(StudyResource $study_resource): View
    {
        return view('admin.study-resources.edit', [
            'resource' => $study_resource,
            'topics' => StudyResource::TOPICS,
        ]);
    }

    public function update(Request $request, StudyResource $study_resource): RedirectResponse
    {
        $data = $this->validatedData($request, $study_resource);

        if ($request->hasFile('image')) {
            if ($study_resource->image_path) {
                Storage::disk('public')->delete($study_resource->image_path);
            }
            $data['image_path'] = $request->file('image')->store('study-resources', 'public');
        } elseif ($data['kind'] !== 'infographic' && $study_resource->image_path) {
            Storage::disk('public')->delete($study_resource->image_path);
            $data['image_path'] = null;
        }

        unset($data['image']);
        $study_resource->update($data);

        return redirect()->route('study_resources.index')->with('success', 'Infographic or video updated.');
    }

    public function destroy(StudyResource $study_resource): RedirectResponse
    {
        if ($study_resource->kind === 'animation') {
            return redirect()->route('study_resources.edit', $study_resource)
                ->with('error', 'Animated explainers can be hidden with the publish setting so they can be restored later.');
        }

        if ($study_resource->image_path) {
            Storage::disk('public')->delete($study_resource->image_path);
        }
        $study_resource->delete();

        return redirect()->route('study_resources.index')->with('success', 'Infographic or video deleted.');
    }

    private function validatedData(Request $request, ?StudyResource $resource = null): array
    {
        $kind = $request->input('kind');
        $needsImage = $kind === 'infographic' && ! $request->hasFile('image') && ! $resource?->image_path;

        $validator = Validator::make($request->all(), [
            'topic' => ['required', 'in:destination,scholarship,budget,application'],
            'kind' => ['required', 'in:infographic,video,animation'],
            'title' => ['required', 'string', 'max:255'],
            'caption' => ['required', 'string', 'max:2000'],
            'steps' => [$kind === 'animation' ? 'required' : 'prohibited', 'array', 'size:4'],
            'steps.*.title' => [$kind === 'animation' ? 'required' : 'nullable', 'string', 'max:100'],
            'steps.*.caption' => [$kind === 'animation' ? 'required' : 'nullable', 'string', 'max:255'],
            'steps.*.detail' => [$kind === 'animation' ? 'required' : 'nullable', 'string', 'max:500'],
            'image' => [$kind !== 'infographic' ? 'prohibited' : ($needsImage ? 'required' : 'nullable'), 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'video_url' => [$kind === 'video' ? 'required' : 'prohibited', 'url', 'max:2048', function (string $attribute, mixed $value, \Closure $fail) use ($kind) {
                if ($kind !== 'video' || blank($value)) {
                    return;
                }

                if (! str_starts_with(strtolower((string) $value), 'https://')) {
                    $fail('Use an HTTPS YouTube or Vimeo URL.');

                    return;
                }

                $host = strtolower((string) parse_url((string) $value, PHP_URL_HOST));
                if (! in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtube-nocookie.com', 'www.youtube-nocookie.com', 'youtu.be', 'www.youtu.be', 'vimeo.com', 'www.vimeo.com'], true)) {
                    $fail('Use a YouTube or Vimeo video URL.');
                }
            }],
            'cta_label' => ['nullable', 'required_with:cta_url', 'string', 'max:80'],
            'cta_url' => ['nullable', 'required_with:cta_label', 'string', 'max:2048', function (string $attribute, mixed $value, \Closure $fail) {
                if (blank($value)) {
                    return;
                }

                $isInternalPath = str_starts_with((string) $value, '/') && ! str_starts_with((string) $value, '//');
                $isFragment = str_starts_with((string) $value, '#');
                $isSecureUrl = str_starts_with(strtolower((string) $value), 'https://') && filter_var($value, FILTER_VALIDATE_URL);

                if (! $isInternalPath && ! $isFragment && ! $isSecureUrl) {
                    $fail('Use an internal page path, a page fragment, or a secure HTTPS URL.');
                }
            }],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validator->after(function ($validator) use ($request, $resource, $kind) {
            if ($kind !== 'animation') {
                return;
            }

            $duplicateExists = StudyResource::query()
                ->where('topic', $request->input('topic'))
                ->where('kind', 'animation')
                ->when($resource, fn ($query) => $query->whereKeyNot($resource->id))
                ->exists();

            if ($duplicateExists) {
                $validator->errors()->add('kind', 'There is already an animated explainer for this topic. Edit that item instead.');
            }
        });

        $data = $validator->validate();

        $data['sort_order'] = (int) $request->input('sort_order', 0);
        $data['is_active'] = $request->boolean('is_active');
        $data['video_url'] = $kind === 'video' ? $request->input('video_url') : null;
        $data['steps'] = $kind === 'animation' ? array_values($request->input('steps', [])) : null;
        $data['cta_label'] = $request->input('cta_label') ?: null;
        $data['cta_url'] = $request->input('cta_url') ?: null;

        return $data;
    }
}
