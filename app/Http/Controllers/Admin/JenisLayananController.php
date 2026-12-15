<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisLayananModel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class JenisLayananController extends Controller
{
    public function index(): View
    {
        return view('admin.jenis-layanan.index', [
            'title' => 'Kelola Jenis Layanan K3 - CMS Balai K3 Medan',
            'meta' => JenisLayananModel::getMeta(),
            'services' => JenisLayananModel::getServices(),
            'categories' => array_values(array_filter(
                JenisLayananModel::getCategories(),
                fn ($c) => ($c['id'] ?? '') !== 'all'
            )),
        ]);
    }

    public function updateMeta(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'deskripsi' => ['required', 'string', 'max:500'],
            'regulasi_induk' => ['required', 'string', 'max:200'],
            'whatsapp_nomor' => ['required', 'string', 'regex:/^[0-9]{8,16}$/'],
            'status' => ['required', 'string', 'max:60'],
        ], [
            'whatsapp_nomor.regex' => 'Nomor WhatsApp harus berupa angka saja (contoh: 6285262229195).',
        ]);

        $data = JenisLayananModel::getData();
        $data['meta'] = [
            'title' => trim($validated['title']),
            'deskripsi' => trim($validated['deskripsi']),
            'regulasi_induk' => trim($validated['regulasi_induk']),
            'whatsapp_nomor' => trim($validated['whatsapp_nomor']),
            'status' => trim($validated['status']),
        ];

        JenisLayananModel::saveData($data);

        return redirect()
            ->route('admin.jenis-layanan.index')
            ->with('status', 'Informasi umum dan nomor WhatsApp layanan berhasil diperbarui.');
    }

    public function create(): View
    {
        return view('admin.jenis-layanan.form', [
            'title' => 'Tambah Layanan K3 - CMS Balai K3 Medan',
            'service' => null,
            'categories' => $this->editableCategories(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $payload = $this->validateService($request);
        $baseId = Str::slug($payload['judul']) ?: 'layanan';
        $id = $baseId;
        $counter = 2;
        while (JenisLayananModel::getServiceById($id) !== null) {
            $id = $baseId . '-' . $counter++;
        }

        $payload['id'] = $id;
        JenisLayananModel::pushService($payload);

        return redirect()
            ->route('admin.jenis-layanan.index')
            ->with('status', 'Layanan "' . $payload['judul'] . '" berhasil ditambahkan.');
    }

    public function edit(string $id): View
    {
        $service = JenisLayananModel::getServiceById($id);
        abort_if($service === null, 404);

        return view('admin.jenis-layanan.form', [
            'title' => 'Edit Layanan K3 - CMS Balai K3 Medan',
            'service' => $service,
            'categories' => $this->editableCategories(),
        ]);
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        abort_if(JenisLayananModel::getServiceById($id) === null, 404);

        $payload = $this->validateService($request);
        $payload['id'] = $id;
        JenisLayananModel::pushService($payload);

        return redirect()
            ->route('admin.jenis-layanan.index')
            ->with('status', 'Layanan "' . $payload['judul'] . '" berhasil diperbarui.');
    }

    public function destroy(string $id): RedirectResponse
    {
        $deleted = JenisLayananModel::deleteService($id);
        abort_if(!$deleted, 404);

        return redirect()
            ->route('admin.jenis-layanan.index')
            ->with('status', 'Layanan berhasil dihapus.');
    }

    private function editableCategories(): array
    {
        return array_values(array_filter(
            JenisLayananModel::getCategories(),
            fn ($cat) => ($cat['id'] ?? '') !== 'all'
        ));
    }

    private function validateService(Request $request): array
    {
        $validated = $request->validate([
            'nomor' => ['required', 'string', 'max:20'],
            'kategori_id' => ['required', 'string', 'max:80'],
            'judul' => ['required', 'string', 'max:180'],
            'ringkasan' => ['required', 'string', 'max:500'],
            'dasar_hukum' => ['required', 'string', 'max:160'],
            'lingkup_parameter_text' => ['required', 'string', 'max:3000'],
            'objek_layanan' => ['required', 'string', 'max:260'],
            'status' => ['required', 'string', 'max:60'],
        ]);

        $categories = collect($this->editableCategories())->keyBy('id');
        $catId = trim($validated['kategori_id']);
        $catName = $categories->get($catId)['nama'] ?? ucfirst(str_replace('-', ' ', $catId));

        $parameters = array_values(array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', $validated['lingkup_parameter_text']) ?: []),
            fn ($line) => $line !== ''
        ));

        return [
            'nomor' => trim($validated['nomor']),
            'kategori_id' => $catId,
            'kategori_nama' => $catName,
            'judul' => trim($validated['judul']),
            'ringkasan' => trim($validated['ringkasan']),
            'dasar_hukum' => trim($validated['dasar_hukum']),
            'lingkup_parameter' => $parameters,
            'objek_layanan' => trim($validated['objek_layanan']),
            'status' => trim($validated['status']),
        ];
    }
}
