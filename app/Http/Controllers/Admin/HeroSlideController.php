<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class HeroSlideController extends Controller
{
    public function index(): View
    {
        $slides = HeroSlide::query()
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        return view('admin.hero-slides.index', [
            'slides' => $slides,
        ]);
    }

    public function create(): View
    {
        return view('admin.hero-slides.form', [
            'slide' => new HeroSlide([
                'sort_order' => 0,
                'is_active' => true,
                'show_text' => true,
                'cta_text' => 'Belanja Sekarang',
                'cta_url' => '#katalog',
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateSlide($request);
        $data['image_url'] = $this->handleImage($request, $data['image_url'] ?? null);
        $data['video_url'] = $this->handleVideo($request, $data['video_url'] ?? null);

        HeroSlide::query()->create($data);

        return redirect()->route('admin.hero-slides.index')
            ->with('success', 'Slide promosi hero berhasil ditambahkan.');
    }

    public function edit(HeroSlide $heroSlide): View
    {
        return view('admin.hero-slides.form', [
            'slide' => $heroSlide,
        ]);
    }

    public function update(Request $request, HeroSlide $heroSlide): RedirectResponse
    {
        $data = $this->validateSlide($request);
        $data['image_url'] = $this->handleImage($request, $data['image_url'] ?? $heroSlide->image_url);
        $data['video_url'] = $this->handleVideo($request, $data['video_url'] ?? $heroSlide->video_url);

        $heroSlide->update($data);

        return redirect()->route('admin.hero-slides.index')
            ->with('success', 'Slide promosi hero diperbarui.');
    }

    public function destroy(HeroSlide $heroSlide): RedirectResponse
    {
        $heroSlide->delete();

        return redirect()->route('admin.hero-slides.index')
            ->with('success', 'Slide promosi hero berhasil dihapus.');
    }

    private function validateSlide(Request $request): array
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:160'],
            'subtitle' => ['nullable', 'string', 'max:500'],
            'cta_text' => ['nullable', 'string', 'max:80'],
            'cta_url' => ['nullable', 'string', 'max:255'],
            'image_url' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'max:8192'],
            'video_url' => ['nullable', 'string', 'max:500'],
            'video_file' => ['nullable', 'file', 'mimes:mp4,webm,mov,m4v,ogg', 'max:40960'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        unset($validated['image_file'], $validated['video_file']);
        $validated['show_text'] = $request->boolean('show_text');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);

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

                    $filename = 'hero/' . Str::uuid() . '.webp';
                    ob_start();
                    imagewebp($img, null, 85);
                    $webpData = ob_get_clean();
                    imagedestroy($img);

                    if ($webpData !== false) {
                        Storage::disk('public')->put($filename, $webpData);

                        return '/storage/' . $filename;
                    }
                }
            }

            $path = $file->store('hero', 'public');

            return '/storage/' . $path;
        }

        return $fallback;
    }

    private function handleVideo(Request $request, ?string $fallback): ?string
    {
        if ($request->hasFile('video_file')) {
            $path = $request->file('video_file')->store('videos', 'public');

            return '/storage/' . $path;
        }

        return $fallback;
    }
}
