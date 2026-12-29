<?php

namespace App\Http\Controllers;

use App\Models\EducationArticle;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class EducationArticleController extends Controller
{
    public function index(Request $request): View
    {
        $query = EducationArticle::published()
            ->with(['author', 'products.category'])
            ->latest('published_at')
            ->latest();

        $search = trim((string) $request->query('q', ''));
        $activeTopic = $request->query('topic', 'all');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%")
                    ->orWhere('fruit_guide', 'like', "%{$search}%")
                    ->orWhere('nutrition_info', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        if ($activeTopic && $activeTopic !== 'all') {
            $query->where('topic', $activeTopic);
        }

        $hasActiveFilter = $search !== '' || ($activeTopic && $activeTopic !== 'all');

        $featuredArticle = null;
        if (! $hasActiveFilter) {
            $featuredArticle = EducationArticle::published()
                ->with(['author', 'products.category'])
                ->latest('published_at')
                ->latest()
                ->first();
        }

        $articles = $query->paginate(9)->withQueryString();
        $topics = EducationArticle::topics();

        return view('articles.index', compact(
            'articles',
            'featuredArticle',
            'topics',
            'activeTopic',
            'hasActiveFilter'
        ));
    }

    public function show(EducationArticle $educationArticle): View
    {
        $isAdmin = Auth::check() && Auth::user()->isAdmin();

        if (! $educationArticle->isPublished() && ! $isAdmin) {
            abort(404);
        }

        $educationArticle->load(['author', 'products.category']);

        $linkedProducts = $educationArticle->products;
        $usingFallbackProducts = false;

        if ($linkedProducts->isEmpty()) {
            $linkedProducts = Product::with('category')
                ->where('stock', '>', 0)
                ->latest()
                ->take(3)
                ->get();
            $usingFallbackProducts = $linkedProducts->isNotEmpty();
        }

        $relatedArticles = EducationArticle::published()
            ->whereKeyNot($educationArticle->id)
            ->with('author')
            ->latest('published_at')
            ->latest()
            ->take(3)
            ->get();

        return view('articles.show', [
            'article' => $educationArticle,
            'recommendedProducts' => $linkedProducts,
            'usingFallbackProducts' => $usingFallbackProducts,
            'relatedArticles' => $relatedArticles,
        ]);
    }
}
