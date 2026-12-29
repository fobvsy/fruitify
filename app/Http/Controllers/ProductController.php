<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\EducationArticle;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $data = $this->getCatalogData($request);
        $data['featuredArticle'] = EducationArticle::published()
            ->with(['author', 'products'])
            ->latest('published_at')
            ->latest()
            ->first();

        return view('products.index', $data);
    }

    public function catalog(Request $request)
    {
        return view('products.catalog', $this->getCatalogData($request));
    }

    public function adminIndex(Request $request)
    {
        return view('admin.products.index', $this->getCatalogData($request));
    }

    private function getCatalogData(Request $request): array
    {
        $query = Product::with('category');

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($categoryId = $request->query('category')) {
            if ($categoryId !== 'all') {
                $query->where('category_id', $categoryId);
            }
        }

        switch ($request->query('stock')) {
            case 'available':
                $query->where('stock', '>', 10);
                break;
            case 'low':
                $query->whereBetween('stock', [1, 10]);
                break;
            case 'empty':
                $query->where('stock', 0);
                break;
        }

        switch ($request->query('sort')) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            default:
                $query->latest();
                break;
        }

        $products = $query->get();
        $categories = Category::orderBy('name')->get();
        $featuredProduct = Product::with('category')
            ->orderByRaw('CASE WHEN image IS NOT NULL AND image != "" THEN 0 ELSE 1 END')
            ->latest()
            ->first();

        $stats = [
            'total' => Product::count(),
            'categories' => $categories->count(),
            'low_stock' => Product::whereBetween('stock', [1, 10])->count(),
            'out_of_stock' => Product::where('stock', 0)->count(),
        ];

        $hasActiveFilter = $request->filled('q')
            || ($request->filled('category') && $request->query('category') !== 'all')
            || $request->filled('stock')
            || ($request->filled('sort') && $request->query('sort') !== 'latest');

        return compact(
            'products',
            'categories',
            'featuredProduct',
            'stats',
            'hasActiveFilter'
        );
    }

    public function create()
    {
        $categories = Category::all();

        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();

        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
