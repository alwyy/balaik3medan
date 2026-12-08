<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TugasFungsiContentModel;
use App\Support\JsonContentStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TugasFungsiController extends Controller
{
    public function edit(): View
    {
        return view('admin.tugas-fungsi.edit', [
            'title' => 'Edit Tugas & Fungsi - CMS Balai K3 Medan',
            'tf' => TugasFungsiContentModel::getData(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'header.title' => ['required', 'string', 'max:180'],
            'header.subtitle' => ['required', 'string', 'max:260'],
            'gallery_files' => ['nullable', 'array'],
            'gallery_files.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],

            'tugas.title' => ['required', 'string', 'max:120'],
            'tugas.description' => ['required', 'string', 'max:350'],
            'tugas.items_text' => ['required', 'string', 'max:2500'],

            'fungsi.title' => ['required', 'string', 'max:120'],
            'fungsi.description' => ['required', 'string', 'max:350'],
            'fungsi.items_text' => ['required', 'string', 'max:2500'],

            'bottom_section.title' => ['required', 'string', 'max:160'],
            'bottom_section.subtitle' => ['required', 'string', 'max:320'],
            'bottom_section.cards' => ['required', 'array', 'size:3'],
            'bottom_section.cards.*.title' => ['required', 'string', 'max:140'],
            'bottom_section.cards.*.description' => ['required', 'string', 'max:320'],
            'bottom_card_files' => ['nullable', 'array'],
            'bottom_card_files.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],

            'footer_note' => ['required', 'string', 'max:200'],
        ], [
            'required' => 'Kolom :attribute wajib diisi.',
            'image' => 'File yang diunggah harus berupa gambar.',
            'mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'max' => 'Ukuran atau panjang isian melebihi batas.',
        ]);

        $current = TugasFungsiContentModel::getData();

        $parseLines = static function (string $text, array $fallback): array {
            $lines = array_values(array_filter(
                array_map('trim', preg_split('/\r\n|\r|\n/', $text) ?: []),
                fn ($line) => $line !== ''
            ));

            return !empty($lines) ? $lines : $fallback;
        };

        // 2 foto dokumentasi kiri
        $galleryImages = [];
        foreach ($current['gallery_images'] as $idx => $existingPath) {
            $uploaded = $request->file("gallery_files.$idx");
            $newPath = JsonContentStore::storeUploadedImage($uploaded, 'tugas-fungsi', $existingPath);
            if ($newPath !== $existingPath) {
                JsonContentStore::deleteUploadedFile($existingPath);
            }
            $galleryImages[] = $newPath;
        }

        // 3 kartu dokumentasi bawah
        $bottomCards = [];
        foreach ($validated['bottom_section']['cards'] as $idx => $cardInput) {
            $existingImg = $current['bottom_section']['cards'][$idx]['image'] ?? 'assets/bimbingan teknis.jpg';
            $uploaded = $request->file("bottom_card_files.$idx");
            $newImg = JsonContentStore::storeUploadedImage($uploaded, 'tugas-fungsi', $existingImg);
            if ($newImg !== $existingImg) {
                JsonContentStore::deleteUploadedFile($existingImg);
            }
            $bottomCards[] = [
                'image' => $newImg,
                'title' => trim($cardInput['title']),
                'description' => trim($cardInput['description']),
            ];
        }

        $payload = [
            'header' => [
                'title' => trim($validated['header']['title']),
                'subtitle' => trim($validated['header']['subtitle']),
            ],
            'gallery_images' => $galleryImages,
            'tugas' => [
                'title' => trim($validated['tugas']['title']),
                'description' => trim($validated['tugas']['description']),
                'items' => $parseLines($validated['tugas']['items_text'], $current['tugas']['items']),
            ],
            'fungsi' => [
                'title' => trim($validated['fungsi']['title']),
                'description' => trim($validated['fungsi']['description']),
                'items' => $parseLines($validated['fungsi']['items_text'], $current['fungsi']['items']),
            ],
            'bottom_section' => [
                'title' => trim($validated['bottom_section']['title']),
                'subtitle' => trim($validated['bottom_section']['subtitle']),
                'cards' => $bottomCards,
            ],
            'footer_note' => trim($validated['footer_note']),
        ];

        TugasFungsiContentModel::saveData($payload);

        return redirect()
            ->route('admin.tugas-fungsi.edit')
            ->with('status', 'Perubahan halaman Tugas & Fungsi berhasil disimpan.');
    }

    public function reset(): RedirectResponse
    {
        $current = TugasFungsiContentModel::getData();
        foreach ($current['gallery_images'] ?? [] as $img) {
            JsonContentStore::deleteUploadedFile($img);
        }
        foreach ($current['bottom_section']['cards'] ?? [] as $card) {
            JsonContentStore::deleteUploadedFile($card['image'] ?? '');
        }

        TugasFungsiContentModel::resetToDefaults();

        return redirect()
            ->route('admin.tugas-fungsi.edit')
            ->with('status', 'Halaman Tugas & Fungsi dikembalikan ke pengaturan bawaan.');
    }
}
