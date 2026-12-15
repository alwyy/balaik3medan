<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InstagramModel;
use App\Support\JsonContentStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GaleriController extends Controller
{
    public function index(): View
    {
        return view('admin.galeri.index', [
            'title' => 'Kelola Galeri Kegiatan - CMS Balai K3 Medan',
            'posts' => InstagramModel::getAllPosts(),
        ]);
    }

    public function create(): View
    {
        return view('admin.galeri.form', [
            'title' => 'Tambah Dokumentasi Kegiatan - CMS Balai K3 Medan',
            'post' => null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePost($request, true);
        $posts = InstagramModel::getAllPosts();

        $maxId = 0;
        foreach ($posts as $p) {
            $maxId = max($maxId, (int) ($p['id'] ?? 0));
        }

        $imagePath = JsonContentStore::storeUploadedImage(
            $request->file('image_file'),
            'activities',
            'assets/activities/post_1.jpg'
        );

        $newPost = [
            'id' => $maxId + 1,
            'image' => $imagePath,
            'tag' => trim($validated['tag']),
            'title' => trim($validated['title']),
            'caption' => trim($validated['caption']),
            'date' => trim($validated['date']),
            'url' => trim($validated['url']),
        ];

        // Sisipkan di posisi paling atas agar tampil sebagai aktivitas terbaru
        array_unshift($posts, $newPost);
        InstagramModel::savePosts($posts);

        return redirect()
            ->route('admin.galeri.index')
            ->with('status', 'Dokumentasi kegiatan "' . $newPost['title'] . '" berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        $post = $this->findPost($id);
        abort_if($post === null, 404);

        return view('admin.galeri.form', [
            'title' => 'Edit Dokumentasi Kegiatan - CMS Balai K3 Medan',
            'post' => $post,
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $posts = InstagramModel::getAllPosts();
        $foundIdx = null;
        foreach ($posts as $idx => $item) {
            if ((int) ($item['id'] ?? 0) === $id) {
                $foundIdx = $idx;
                break;
            }
        }
        abort_if($foundIdx === null, 404);

        $validated = $this->validatePost($request, false);
        $existingImage = $posts[$foundIdx]['image'] ?? 'assets/activities/post_1.jpg';
        $imagePath = JsonContentStore::storeUploadedImage(
            $request->file('image_file'),
            'activities',
            $existingImage
        );
        if ($imagePath !== $existingImage) {
            JsonContentStore::deleteUploadedFile($existingImage);
        }

        $posts[$foundIdx] = [
            'id' => $id,
            'image' => $imagePath,
            'tag' => trim($validated['tag']),
            'title' => trim($validated['title']),
            'caption' => trim($validated['caption']),
            'date' => trim($validated['date']),
            'url' => trim($validated['url']),
        ];

        InstagramModel::savePosts($posts);

        return redirect()
            ->route('admin.galeri.index')
            ->with('status', 'Dokumentasi kegiatan "' . $posts[$foundIdx]['title'] . '" berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $posts = InstagramModel::getAllPosts();
        $deletedImage = '';
        $filtered = [];
        foreach ($posts as $p) {
            if ((int) ($p['id'] ?? 0) === $id) {
                $deletedImage = (string) ($p['image'] ?? '');
                continue;
            }
            $filtered[] = $p;
        }

        abort_if(count($filtered) === count($posts), 404);
        JsonContentStore::deleteUploadedFile($deletedImage);
        InstagramModel::savePosts($filtered);

        return redirect()
            ->route('admin.galeri.index')
            ->with('status', 'Dokumentasi kegiatan berhasil dihapus.');
    }

    private function findPost(int $id): ?array
    {
        foreach (InstagramModel::getAllPosts() as $item) {
            if ((int) ($item['id'] ?? 0) === $id) {
                return $item;
            }
        }

        return null;
    }

    private function validatePost(Request $request, bool $imageRequired): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'tag' => ['required', 'string', 'max:60'],
            'date' => ['required', 'string', 'max:50'],
            'caption' => ['required', 'string', 'max:500'],
            'url' => ['required', 'url', 'max:400'],
            'image_file' => [$imageRequired ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'image_file.required' => 'Foto kegiatan wajib diunggah.',
        ]);
    }
}
