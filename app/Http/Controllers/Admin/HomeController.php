<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeContentModel;
use App\Support\JsonContentStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    private const VALID_TABS = ['hero', 'layanan', 'profil', 'visimisi', 'wilayah', 'kontak'];

    /**
     * Tampilkan halaman editor konten Beranda Utama.
     */
    public function edit(Request $request): View
    {
        $tab = $request->old('active_tab', session('active_tab', $request->query('tab', 'hero')));
        if (!in_array($tab, self::VALID_TABS, true)) {
            $tab = 'hero';
        }

        return view('admin.home.edit', [
            'title' => 'Edit Beranda - CMS Balai K3 Medan',
            'home' => HomeContentModel::getData(),
            'activeTab' => $tab,
        ]);
    }

    /**
     * Simpan seluruh pembaruan konten Beranda Utama.
     */
    public function update(Request $request): RedirectResponse
    {
        $safeUrlRule = function (string $attribute, mixed $value, \Closure $fail): void {
            if (!is_string($value)) {
                return;
            }
            $trimmed = trim($value);
            if ($trimmed === '') {
                return;
            }
            if (preg_match('/^(javascript|data|vbscript):/i', $trimmed)) {
                $fail('Tautan tidak boleh menggunakan skema URL yang tidak aman.');
            }
        };

        $validated = $request->validate([
            'active_tab' => ['nullable', 'string'],

            // Hero & Slider
            'hero.badge' => ['required', 'string', 'max:120'],
            'hero.title' => ['required', 'string', 'max:160'],
            'hero.subtitle' => ['required', 'string', 'max:180'],
            'hero.motto' => ['required', 'string', 'max:260'],
            'hero.primary_cta_text' => ['required', 'string', 'max:80'],
            'hero.primary_cta_url' => ['required', 'string', 'max:255', $safeUrlRule],
            'hero.secondary_cta_text' => ['required', 'string', 'max:80'],
            'hero.secondary_cta_url' => ['required', 'string', 'max:255', $safeUrlRule],
            'existing_slides' => ['nullable', 'array'],
            'existing_slides.*' => ['string', 'max:255'],
            'new_slides' => ['nullable', 'array', 'max:6'],
            'new_slides.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],

            // Kartu Layanan & Seksi Aktivitas
            'service_cards' => ['required', 'array', 'size:2'],
            'service_cards.*.title' => ['required', 'string', 'max:120'],
            'service_cards.*.description' => ['required', 'string', 'max:300'],
            'service_cards.*.link_text' => ['required', 'string', 'max:60'],
            'service_cards.*.link_url' => ['required', 'string', 'max:255', $safeUrlRule],
            'activity_section.title' => ['required', 'string', 'max:160'],
            'activity_section.subtitle' => ['required', 'string', 'max:350'],
            'activity_section.cta_text' => ['required', 'string', 'max:120'],
            'activity_section.cta_url' => ['required', 'string', 'max:500', $safeUrlRule],

            // Profil Lembaga
            'about.badge' => ['required', 'string', 'max:80'],
            'about.title' => ['required', 'string', 'max:180'],
            'about.paragraphs' => ['required', 'array', 'min:1'],
            'about.paragraphs.*' => ['nullable', 'string', 'max:1200'],
            'about_image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],

            // Visi & Misi
            'visi_misi.title' => ['required', 'string', 'max:100'],
            'visi_misi.subtitle' => ['required', 'string', 'max:350'],
            'visi_misi.visi' => ['required', 'string', 'max:500'],
            'visi_misi.misi' => ['required', 'array', 'size:3'],
            'visi_misi.misi.*.tag' => ['required', 'string', 'max:80'],
            'visi_misi.misi.*.title' => ['required', 'string', 'max:140'],
            'visi_misi.misi.*.description' => ['required', 'string', 'max:500'],
            'visi_misi.misi.*.chips_text' => ['nullable', 'string', 'max:180'],

            // Wilayah Kerja
            'wilayah.section_title' => ['required', 'string', 'max:150'],
            'wilayah.lead_title' => ['required', 'string', 'max:150'],
            'wilayah.lead_description' => ['required', 'string', 'max:400'],
            'wilayah.provinces' => ['required', 'array', 'size:9'],
            'wilayah.provinces.*.code' => ['required', 'string', 'max:30'],
            'wilayah.provinces.*.name' => ['required', 'string', 'max:100'],
            'wilayah.provinces.*.badge' => ['nullable', 'string', 'max:60'],

            // Kontak & Pengaduan
            'contact.pengaduan_title' => ['required', 'string', 'max:140'],
            'contact.pengaduan_desc' => ['required', 'string', 'max:400'],
            'contact.pengaduan_btn_text' => ['required', 'string', 'max:80'],
            'contact.pengaduan_url' => ['required', 'url', 'max:500'],
            'contact.heading' => ['required', 'string', 'max:100'],
            'contact.phone' => ['required', 'string', 'max:60'],
            'contact.email' => ['required', 'email', 'max:120'],
            'contact.address' => ['required', 'string', 'max:300'],
            'contact.map_embed_url' => ['required', 'url', 'max:600'],
        ], [
            'required' => 'Kolom :attribute wajib diisi.',
            'email' => 'Format email tidak valid.',
            'url' => 'Format URL harus lengkap dan valid (diawali https://).',
            'image' => 'File yang diunggah harus berupa gambar.',
            'mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'max' => 'Ukuran atau panjang isian melebihi batas yang diizinkan.',
        ]);

        $current = HomeContentModel::getData();

        // Kelola gambar slider
        $slides = array_values(array_filter(
            $validated['existing_slides'] ?? [],
            fn ($item) => is_string($item) && trim($item) !== '' && !str_contains($item, '..')
        ));

        if ($request->hasFile('new_slides')) {
            foreach ($request->file('new_slides') as $slideFile) {
                if ($slideFile && $slideFile->isValid()) {
                    $storedPath = $slideFile->store('home', 'public_uploads');
                    if ($storedPath) {
                        $slides[] = 'uploads/' . ltrim($storedPath, '/');
                    }
                }
            }
        }

        if (empty($slides)) {
            $slides = $current['hero']['slides'];
        } else {
            foreach ($current['hero']['slides'] as $oldSlide) {
                if (!in_array($oldSlide, $slides, true)) {
                    JsonContentStore::deleteUploadedFile($oldSlide);
                }
            }
        }

        // Kelola gambar profil
        $aboutImage = $current['about']['image'];
        if ($request->hasFile('about_image_file')) {
            $file = $request->file('about_image_file');
            if ($file && $file->isValid()) {
                $storedPath = $file->store('home', 'public_uploads');
                if ($storedPath) {
                    $newAboutImage = 'uploads/' . ltrim($storedPath, '/');
                    if ($aboutImage !== $newAboutImage) {
                        JsonContentStore::deleteUploadedFile($aboutImage);
                    }
                    $aboutImage = $newAboutImage;
                }
            }
        }

        // Normalisasi paragraf profil
        $paragraphs = array_values(array_filter(
            array_map(fn ($p) => trim((string) $p), $validated['about']['paragraphs']),
            fn ($p) => $p !== ''
        ));
        if (empty($paragraphs)) {
            $paragraphs = $current['about']['paragraphs'];
        }

        // Normalisasi misi & chip
        $misiItems = [];
        foreach ($validated['visi_misi']['misi'] as $misi) {
            $chips = array_values(array_filter(
                array_map('trim', explode(',', (string) ($misi['chips_text'] ?? ''))),
                fn ($c) => $c !== ''
            ));
            $misiItems[] = [
                'tag' => trim($misi['tag']),
                'title' => trim($misi['title']),
                'description' => trim($misi['description']),
                'chips' => $chips,
            ];
        }

        // Normalisasi daftar provinsi (pertahankan kode peta & is_pusat)
        $defaultProvinces = collect(HomeContentModel::defaults()['wilayah']['provinces'])->keyBy('code');
        $provinces = [];
        foreach ($validated['wilayah']['provinces'] as $prov) {
            $code = $prov['code'];
            $base = $defaultProvinces->get($code, ['is_pusat' => false]);
            $provinces[] = [
                'code' => $code,
                'name' => trim($prov['name']),
                'is_pusat' => (bool) ($base['is_pusat'] ?? false),
                'badge' => trim((string) ($prov['badge'] ?? '')),
            ];
        }

        $payload = [
            'hero' => [
                'badge' => trim($validated['hero']['badge']),
                'title' => trim($validated['hero']['title']),
                'subtitle' => trim($validated['hero']['subtitle']),
                'motto' => trim($validated['hero']['motto']),
                'primary_cta_text' => trim($validated['hero']['primary_cta_text']),
                'primary_cta_url' => trim($validated['hero']['primary_cta_url']),
                'secondary_cta_text' => trim($validated['hero']['secondary_cta_text']),
                'secondary_cta_url' => trim($validated['hero']['secondary_cta_url']),
                'slides' => $slides,
            ],
            'service_cards' => array_map(fn ($card) => [
                'title' => trim($card['title']),
                'description' => trim($card['description']),
                'link_text' => trim($card['link_text']),
                'link_url' => trim($card['link_url']),
            ], $validated['service_cards']),
            'activity_section' => [
                'title' => trim($validated['activity_section']['title']),
                'subtitle' => trim($validated['activity_section']['subtitle']),
                'cta_text' => trim($validated['activity_section']['cta_text']),
                'cta_url' => trim($validated['activity_section']['cta_url']),
            ],
            'about' => [
                'badge' => trim($validated['about']['badge']),
                'title' => trim($validated['about']['title']),
                'image' => $aboutImage,
                'paragraphs' => $paragraphs,
            ],
            'visi_misi' => [
                'title' => trim($validated['visi_misi']['title']),
                'subtitle' => trim($validated['visi_misi']['subtitle']),
                'visi' => trim($validated['visi_misi']['visi']),
                'misi' => $misiItems,
            ],
            'wilayah' => [
                'section_title' => trim($validated['wilayah']['section_title']),
                'lead_title' => trim($validated['wilayah']['lead_title']),
                'lead_description' => trim($validated['wilayah']['lead_description']),
                'provinces' => $provinces,
            ],
            'contact' => [
                'pengaduan_title' => trim($validated['contact']['pengaduan_title']),
                'pengaduan_desc' => trim($validated['contact']['pengaduan_desc']),
                'pengaduan_btn_text' => trim($validated['contact']['pengaduan_btn_text']),
                'pengaduan_url' => trim($validated['contact']['pengaduan_url']),
                'heading' => trim($validated['contact']['heading']),
                'phone' => trim($validated['contact']['phone']),
                'email' => trim($validated['contact']['email']),
                'address' => trim($validated['contact']['address']),
                'map_embed_url' => trim($validated['contact']['map_embed_url']),
            ],
        ];

        HomeContentModel::saveData($payload);

        $activeTab = in_array($validated['active_tab'] ?? '', self::VALID_TABS, true)
            ? $validated['active_tab']
            : 'hero';

        return redirect()
            ->route('admin.home.edit')
            ->with('status', 'Perubahan konten Beranda Utama berhasil disimpan.')
            ->with('active_tab', $activeTab);
    }

    /**
     * Kembalikan konten Beranda Utama ke pengaturan awal.
     */
    public function reset(): RedirectResponse
    {
        $current = HomeContentModel::getData();
        foreach ($current['hero']['slides'] ?? [] as $slide) {
            JsonContentStore::deleteUploadedFile($slide);
        }
        JsonContentStore::deleteUploadedFile($current['about']['image'] ?? '');

        HomeContentModel::resetToDefaults();

        return redirect()
            ->route('admin.home.edit')
            ->with('status', 'Konten Beranda Utama dikembalikan ke tampilan bawaan.')
            ->with('active_tab', 'hero');
    }
}
