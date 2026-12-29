<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EducationArticle;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EducationArticleController extends Controller
{
    public function index(Request $request): View
    {
        $query = EducationArticle::with(['author', 'products.category'])
            ->latest('published_at')
            ->latest();

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('topic', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        if ($topic = $request->query('topic')) {
            if ($topic !== 'all') {
                $query->where('topic', $topic);
            }
        }

        if ($status = $request->query('status')) {
            if (array_key_exists($status, EducationArticle::statuses())) {
                $query->where('status', $status);
            }
        }

        $articles = $query->paginate(10)->withQueryString();

        $summary = [
            'all' => EducationArticle::count(),
            'published' => EducationArticle::where('status', EducationArticle::STATUS_PUBLISHED)->count(),
            'draft' => EducationArticle::where('status', EducationArticle::STATUS_DRAFT)->count(),
            'linked' => EducationArticle::has('products')->count(),
        ];

        $topics = EducationArticle::topics();
        $statuses = EducationArticle::statuses();

        return view('admin.articles.index', compact(
            'articles',
            'summary',
            'topics',
            'statuses'
        ));
    }

    public function create(): View
    {
        $topics = EducationArticle::topics();
        $statuses = EducationArticle::statuses();
        $products = Product::with('category')->orderBy('name')->get();

        return view('admin.articles.create', compact('topics', 'statuses', 'products'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateArticle($request);

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('articles', 'public');
        }

        $article = EducationArticle::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'slug' => EducationArticle::generateUniqueSlug($validated['title']),
            'topic' => $validated['topic'],
            'excerpt' => $validated['excerpt'] ?? null,
            'fruit_guide' => $validated['fruit_guide'] ?? null,
            'nutrition_info' => $validated['nutrition_info'] ?? null,
            'selection_tips' => $validated['selection_tips'] ?? null,
            'content' => $validated['content'],
            'thumbnail' => $thumbnailPath,
            'status' => $validated['status'],
            'published_at' => $validated['status'] === EducationArticle::STATUS_PUBLISHED ? now() : null,
        ]);

        $article->products()->sync($validated['product_ids'] ?? []);

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel edukasi "' . $article->title . '" berhasil ditambahkan.');
    }

    public function edit(EducationArticle $article): View
    {
        $article->load('products');
        $topics = EducationArticle::topics();
        $statuses = EducationArticle::statuses();
        $products = Product::with('category')->orderBy('name')->get();
        $selectedProductIds = $article->products->pluck('id')->all();

        return view('admin.articles.edit', compact(
            'article',
            'topics',
            'statuses',
            'products',
            'selectedProductIds'
        ));
    }

    public function update(Request $request, EducationArticle $article): RedirectResponse
    {
        $validated = $this->validateArticle($request);

        $data = [
            'title' => $validated['title'],
            'topic' => $validated['topic'],
            'excerpt' => $validated['excerpt'] ?? null,
            'fruit_guide' => $validated['fruit_guide'] ?? null,
            'nutrition_info' => $validated['nutrition_info'] ?? null,
            'selection_tips' => $validated['selection_tips'] ?? null,
            'content' => $validated['content'],
            'status' => $validated['status'],
        ];

        if ($article->title !== $validated['title']) {
            $data['slug'] = EducationArticle::generateUniqueSlug($validated['title'], $article->id);
        }

        if ($validated['status'] === EducationArticle::STATUS_PUBLISHED && $article->published_at === null) {
            $data['published_at'] = now();
        } elseif ($validated['status'] === EducationArticle::STATUS_DRAFT) {
            $data['published_at'] = null;
        }

        if ($request->boolean('remove_thumbnail') && $article->thumbnail) {
            Storage::disk('public')->delete($article->thumbnail);
            $data['thumbnail'] = null;
        }

        if ($request->hasFile('thumbnail')) {
            if ($article->thumbnail) {
                Storage::disk('public')->delete($article->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('articles', 'public');
        }

        $article->update($data);
        $article->products()->sync($validated['product_ids'] ?? []);

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel edukasi "' . $article->title . '" berhasil diperbarui.');
    }

    public function destroy(EducationArticle $article): RedirectResponse
    {
        $title = $article->title;

        if ($article->thumbnail) {
            Storage::disk('public')->delete($article->thumbnail);
        }

        $article->delete();

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel edukasi "' . $title . '" berhasil dihapus.');
    }

    private function validateArticle(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'topic' => ['required', 'string', 'max:100'],
            'status' => ['required', Rule::in(array_keys(EducationArticle::statuses()))],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'fruit_guide' => ['nullable', 'string'],
            'nutrition_info' => ['nullable', 'string'],
            'selection_tips' => ['nullable', 'string'],
            'content' => ['required', 'string'],
            'thumbnail' => ['nullable', 'image', 'max:2048'],
            'remove_thumbnail' => ['nullable', 'boolean'],
            'product_ids' => ['nullable', 'array'],
            'product_ids.*' => ['integer', 'exists:products,id'],
        ], [
            'title.required' => 'Judul artikel wajib diisi.',
            'title.max' => 'Judul artikel maksimal 255 karakter.',
            'topic.required' => 'Topik edukasi wajib dipilih.',
            'status.required' => 'Status publikasi wajib dipilih.',
            'content.required' => 'Isi artikel lengkap wajib diisi.',
            'thumbnail.image' => 'File sampul harus berupa gambar.',
            'thumbnail.max' => 'Ukuran gambar sampul maksimal 2 MB.',
            'product_ids.*.exists' => 'Produk buah yang dipilih tidak valid.',
        ]);
    }
}
