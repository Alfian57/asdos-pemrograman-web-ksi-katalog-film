<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Film;
use App\Models\Studio;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class FilmController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'studio_id' => ['nullable', 'integer', 'exists:studios,id'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
        ]);

        $search = trim($filters['q'] ?? '');
        $studioId = $filters['studio_id'] ?? null;
        $categoryId = $filters['category_id'] ?? null;

        $filmQuery = Film::query()
            ->with(['studio', 'categories'])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('judul', 'like', '%'.$search.'%')
                        ->orWhere('deskripsi', 'like', '%'.$search.'%');
                });
            })
            ->when($studioId !== null, function (Builder $query) use ($studioId): void {
                $query->where('studio_id', $studioId);
            })
            ->when($categoryId !== null, function (Builder $query) use ($categoryId): void {
                $query->whereHas('categories', function (Builder $query) use ($categoryId): void {
                    $query->whereKey($categoryId);
                });
            });

        return view('films.index', [
            'filmList' => $filmQuery->latest()->paginate(9)->withQueryString(),
            'studioList' => Studio::query()->orderBy('name')->get(),
            'categoryList' => Category::query()->orderBy('name')->get(),
            'filters' => [
                'q' => $search,
                'studio_id' => $studioId,
                'category_id' => $categoryId,
            ],
            'hasFilters' => $search !== '' || $studioId !== null || $categoryId !== null,
        ]);
    }

    public function create(): View
    {
        return view('films.create', [
            'studioList' => Studio::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'judul' => ['required', 'max:255'],
            'deskripsi' => ['required', 'max:255'],
            'studio_id' => ['required', 'exists:studios,id'],
            'thumbnail' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $thumbnailPath = $request->file('thumbnail')->store('films/thumbnails', 'public');

        if (! is_string($thumbnailPath)) {
            return back()->withErrors(['thumbnail' => 'Thumbnail gagal disimpan.'])->withInput();
        }

        $data['thumbnail'] = $thumbnailPath;

        try {
            Film::create($data);
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($thumbnailPath);

            throw $exception;
        }

        return redirect()->route('films');
    }

    public function show(Film $film): string
    {
        return 'Detail film '.$film->id;
    }

    public function edit(Film $film): View
    {
        return view('films.edit', [
            'film' => $film,
            'studioList' => Studio::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Film $film): RedirectResponse
    {
        $data = $request->validate([
            'judul' => ['required', 'max:255'],
            'deskripsi' => ['required', 'max:255'],
            'studio_id' => ['required', 'exists:studios,id'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $storage = Storage::disk('public');
        $oldThumbnailPath = $film->thumbnail;
        $newThumbnailPath = null;

        if ($request->hasFile('thumbnail')) {
            $newThumbnailPath = $request->file('thumbnail')->store('films/thumbnails', 'public');

            if (! is_string($newThumbnailPath)) {
                return back()->withErrors(['thumbnail' => 'Thumbnail gagal disimpan.'])->withInput();
            }

            $data['thumbnail'] = $newThumbnailPath;
        } else {
            unset($data['thumbnail']);
        }

        try {
            $film->update($data);
        } catch (Throwable $exception) {
            if ($newThumbnailPath !== null) {
                $storage->delete($newThumbnailPath);
            }

            throw $exception;
        }

        if ($newThumbnailPath !== null && $oldThumbnailPath !== null) {
            $storage->delete($oldThumbnailPath);
        }

        return redirect()->route('films');
    }

    public function destroy(Film $film): RedirectResponse
    {
        $thumbnailPath = $film->thumbnail;
        $film->delete();

        if ($thumbnailPath !== null) {
            Storage::disk('public')->delete($thumbnailPath);
        }

        return redirect()->route('films');
    }

    public function downloadThumbnail(Film $film): StreamedResponse
    {
        $storage = Storage::disk('public');

        abort_unless($film->thumbnail !== null && $storage->exists($film->thumbnail), 404);

        $filename = Str::slug($film->judul) ?: 'film-'.$film->id;
        $extension = pathinfo($film->thumbnail, PATHINFO_EXTENSION);
        $downloadName = $extension === '' ? $filename : $filename.'.'.$extension;

        return $storage->download($film->thumbnail, $downloadName);
    }
}
