<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim($request->string('cari')->toString());

        $products = Product::query()
            ->with('category')
            ->when($search !== '', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.products.index', [
            'products' => $products,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'product' => new Product(['is_active' => true, 'stock' => 10]),
            'categories' => Category::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateProduct($request);
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['specs'] = $this->parseSpecs($request);
        $data['image_url'] = $this->handleImage($request, $data['image_url'] ?? null);
        $data['video_url'] = $this->handleVideo($request, $data['video_url'] ?? null);

        Product::query()->create($data);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', [
            'product' => $product,
            'categories' => Category::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validateProduct($request, $product->id);
        if ($product->name !== $data['name']) {
            $data['slug'] = $this->uniqueSlug($data['name'], $product->id);
        }
        $data['specs'] = $this->parseSpecs($request);
        $data['image_url'] = $this->handleImage($request, $data['image_url'] ?? $product->image_url);
        $data['video_url'] = $this->handleVideo($request, $data['video_url'] ?? $product->video_url);

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus.');
    }

    private function validateProduct(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'category_id' => ['nullable', 'exists:categories,id'],
            'sku' => ['required', 'string', 'max:40', Rule::unique('products', 'sku')->ignore($ignoreId)],
            'name' => ['required', 'string', 'max:160'],
            'tagline' => ['nullable', 'string', 'max:200'],
            'description' => ['required', 'string'],
            'price' => ['required', 'integer', 'min:0'],
            'compare_at_price' => ['nullable', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'badge' => ['nullable', 'string', 'max:40'],
            'image_url' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'video_url' => ['nullable', 'string', 'max:500'],
            'video_file' => ['nullable', 'file', 'mimes:mp4,webm,mov,m4v,ogg', 'max:40960'],
            'preorder_deadline' => ['nullable', 'date'],
            'estimated_delivery' => ['nullable', 'string', 'max:120'],
            'preorder_note' => ['nullable', 'string', 'max:255'],
        ]);

        unset($validated['image_file'], $validated['video_file']);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['is_preorder'] = $request->boolean('is_preorder');

        return $validated;
    }

    private function handleImage(Request $request, ?string $fallback): ?string
    {
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $raw = file_get_contents($file->getRealPath());

            if ($raw !== false && function_exists('imagecreatefromstring') && function_exists('imagewebp')) {
                $img = @imagecreatefromstring($raw);
                if ($img !== false) {
                    imagepalettetotruecolor($img);
                    imagealphablending($img, true);
                    imagesavealpha($img, true);

                    $filename = 'products/' . Str::uuid() . '.webp';
                    ob_start();
                    imagewebp($img, null, 82);
                    $webpData = ob_get_clean();
                    imagedestroy($img);

                    if ($webpData !== false) {
                        Storage::disk('public')->put($filename, $webpData);

                        return '/storage/' . $filename;
                    }
                }
            }

            $path = $file->store('products', 'public');

            return '/storage/' . $path;
        }

        return $fallback ?: '/images/products/baki-kuningan.svg';
    }

    private function handleVideo(Request $request, ?string $fallback): ?string
    {
        if ($request->hasFile('video_file')) {
            $path = $request->file('video_file')->store('videos', 'public');

            return '/storage/' . $path;
        }

        return $fallback ?: null;
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:products,id'],
        ]);

        $count = Product::query()->whereIn('id', $validated['ids'])->delete();

        return redirect()->route('admin.products.index')
            ->with('success', "{$count} produk berhasil dihapus.");
    }

    private function parseSpecs(Request $request): ?array
    {
        $keys = $request->input('spec_keys', []);
        $values = $request->input('spec_values', []);
        $specs = [];

        foreach ($keys as $index => $key) {
            $k = trim((string) $key);
            $v = trim((string) ($values[$index] ?? ''));
            if ($k !== '' && $v !== '') {
                $specs[$k] = $v;
            }
        }

        return empty($specs) ? null : $specs;
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'produk';
        $slug = $base;
        $counter = 2;

        while (
            Product::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
