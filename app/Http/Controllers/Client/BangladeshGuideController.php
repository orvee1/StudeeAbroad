<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\ContentReview;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class BangladeshGuideController extends Controller
{
    public function index(Request $request)
    {
        $allArticles = collect(config('bangladesh_guides.articles', []));
        $reviews = ContentReview::query()
            ->where('content_type', 'article')
            ->whereIn('content_key', $allArticles->pluck('slug'))
            ->get()
            ->keyBy('content_key');
        $allArticles = $allArticles->map(function (array $article) use ($reviews) {
            $article['content_review'] = $reviews->get($article['slug']);

            return $article;
        });
        $categories = config('bangladesh_guides.categories', []);
        $search = Str::limit(trim((string) $request->query('q', '')), 80, '');
        $category = (string) $request->query('category', '');

        $articles = $allArticles
            ->when(isset($categories[$category]), fn (Collection $items) => $items->where('category', $category))
            ->when($search !== '', function (Collection $items) use ($search) {
                $needle = Str::lower($search);

                return $items->filter(fn (array $article) => Str::contains(
                    Str::lower(implode(' ', [$article['title'], $article['excerpt'], $article['question'], implode(' ', $article['takeaways'])])),
                    $needle
                ));
            })
            ->values();

        return view('client.bangladesh-guides.index', compact('articles', 'allArticles', 'categories', 'search', 'category'));
    }

    public function show(string $slug)
    {
        $allArticles = collect(config('bangladesh_guides.articles', []));
        $article = $allArticles->firstWhere('slug', $slug);

        abort_unless($article, 404);

        $article['content_review'] = ContentReview::query()->forContent('article', $slug)->first();

        $categories = config('bangladesh_guides.categories', []);
        $article['category_name'] = $categories[$article['category']] ?? 'Guide';
        $relatedArticles = collect($article['related'] ?? [])
            ->map(fn (string $relatedSlug) => $allArticles->firstWhere('slug', $relatedSlug))
            ->filter()
            ->values();
        $destinations = Country::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'slug']);

        return view('client.bangladesh-guides.show', compact('article', 'relatedArticles', 'destinations'));
    }
}
