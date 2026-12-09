<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StrukturContentModel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StrukturController extends Controller
{
    private const VALID_TABS = ['pilihan', 'pimpinan', 'fungsional', 'umum', 'rekap'];

    public function edit(Request $request): View
    {
        $tab = $request->old('active_tab', session('active_tab', $request->query('tab', 'pilihan')));
        if (!in_array($tab, self::VALID_TABS, true)) {
            $tab = 'pilihan';
        }

        return view('admin.struktur.edit', [
            'title' => 'Edit Struktur Organisasi - CMS Balai K3 Medan',
            'struktur' => StrukturContentModel::getData(),
            'activeTab' => $tab,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'active_tab' => ['nullable', 'string'],

            'master_options' => ['nullable', 'array'],
            'master_options.jabatan_pimpinan' => ['nullable', 'array'],
            'master_options.jabatan_pimpinan.*' => ['nullable', 'string', 'max:160'],
            'master_options.jabatan_fungsional' => ['nullable', 'array'],
            'master_options.jabatan_fungsional.*' => ['nullable', 'string', 'max:160'],
            'master_options.jabatan_umum' => ['nullable', 'array'],
            'master_options.jabatan_umum.*' => ['nullable', 'string', 'max:160'],
            'master_options.jabatan' => ['nullable', 'array'],
            'master_options.jabatan.*' => ['nullable', 'string', 'max:160'],
            'master_options.klasifikasi' => ['nullable', 'array'],
            'master_options.klasifikasi.*' => ['nullable', 'string', 'max:160'],

            'header.title' => ['required', 'string', 'max:180'],
            'header.subtitle' => ['required', 'string', 'max:320'],

            'pimpinan.badge' => ['nullable', 'string', 'max:100'],
            'pimpinan.title' => ['required', 'string', 'max:180'],
            'pimpinan.name' => ['required', 'string', 'max:120'],
            'pimpinan.nip' => ['required', 'string', 'max:100'],
            'pimpinan.klasifikasi' => ['nullable', 'string', 'max:160'],

            'fungsional.leader.badge' => ['nullable', 'string', 'max:100'],
            'fungsional.leader.title' => ['required', 'string', 'max:160'],
            'fungsional.leader.name' => ['required', 'string', 'max:120'],
            'fungsional.leader.nip' => ['required', 'string', 'max:140'],
            'fungsional.leader.klasifikasi' => ['nullable', 'string', 'max:160'],

            'fungsional.list_units' => ['required', 'array', 'min:1'],
            'fungsional.list_units.*.title' => ['required', 'string', 'max:140'],
            'fungsional.list_units.*.names_text' => ['nullable', 'string', 'max:4000'],
            'fungsional.list_units.*.members' => ['nullable', 'array'],
            'fungsional.list_units.*.members.*.name' => ['nullable', 'string', 'max:140'],
            'fungsional.list_units.*.members.*.klasifikasi' => ['nullable', 'string', 'max:160'],

            'fungsional.terampil_unit.title' => ['required', 'string', 'max:140'],
            'fungsional.terampil_unit.groups' => ['required', 'array', 'min:1'],
            'fungsional.terampil_unit.groups.*.role' => ['required', 'string', 'max:140'],
            'fungsional.terampil_unit.groups.*.names_text' => ['nullable', 'string', 'max:2000'],
            'fungsional.terampil_unit.groups.*.members' => ['nullable', 'array'],
            'fungsional.terampil_unit.groups.*.members.*.name' => ['nullable', 'string', 'max:140'],
            'fungsional.terampil_unit.groups.*.members.*.klasifikasi' => ['nullable', 'string', 'max:160'],

            'umum.leader.badge' => ['nullable', 'string', 'max:100'],
            'umum.leader.title' => ['required', 'string', 'max:160'],
            'umum.leader.name' => ['required', 'string', 'max:120'],
            'umum.leader.nip' => ['required', 'string', 'max:100'],
            'umum.leader.klasifikasi' => ['nullable', 'string', 'max:160'],

            'umum.units' => ['required', 'array', 'min:1'],
            'umum.units.*.title' => ['required', 'string', 'max:140'],
            'umum.units.*.groups' => ['required', 'array', 'min:1'],
            'umum.units.*.groups.*.role' => ['required', 'string', 'max:140'],
            'umum.units.*.groups.*.names_text' => ['nullable', 'string', 'max:2500'],
            'umum.units.*.groups.*.members' => ['nullable', 'array'],
            'umum.units.*.groups.*.members.*.name' => ['nullable', 'string', 'max:140'],
            'umum.units.*.groups.*.members.*.klasifikasi' => ['nullable', 'string', 'max:160'],

            'dasar_hukum.heading' => ['required', 'string', 'max:160'],
            'dasar_hukum.body' => ['required', 'string', 'max:1500'],

            'rekap_tables' => ['required', 'array', 'size:1'],
            'rekap_tables.*.title' => ['required', 'string', 'max:120'],
            'rekap_tables.*.col_label' => ['required', 'string', 'max:100'],
            'rekap_tables.*.col_value' => ['required', 'string', 'max:60'],
            'rekap_tables.*.total_label' => ['required', 'string', 'max:100'],
        ], [
            'required' => 'Kolom :attribute wajib diisi.',
            'max' => 'Panjang isian melebihi batas.',
            'min' => 'Minimal harus terdapat satu item pada :attribute.',
        ]);

        $current = StrukturContentModel::getData();
        $defaults = StrukturContentModel::defaults();

        $cleanOptionList = static function (?array $items, array $fallback): array {
            $cleaned = array_values(array_unique(array_filter(
                array_map(static fn ($val) => trim((string) $val), $items ?? []),
                static fn ($val) => $val !== ''
            )));

            return !empty($cleaned) ? $cleaned : $fallback;
        };

        $submittedMaster = $validated['master_options'] ?? [];
        $jabatanPimpinan = $cleanOptionList($submittedMaster['jabatan_pimpinan'] ?? null, $current['master_options']['jabatan_pimpinan'] ?? $defaults['master_options']['jabatan_pimpinan']);
        $jabatanFungsional = $cleanOptionList($submittedMaster['jabatan_fungsional'] ?? null, $current['master_options']['jabatan_fungsional'] ?? $defaults['master_options']['jabatan_fungsional']);
        $jabatanUmum = $cleanOptionList($submittedMaster['jabatan_umum'] ?? null, $current['master_options']['jabatan_umum'] ?? $defaults['master_options']['jabatan_umum']);

        $masterOptions = [
            'jabatan_pimpinan' => $jabatanPimpinan,
            'jabatan_fungsional' => $jabatanFungsional,
            'jabatan_umum' => $jabatanUmum,
            'jabatan' => array_values(array_unique(array_merge($jabatanPimpinan, $jabatanFungsional, $jabatanUmum))),
            'klasifikasi' => $cleanOptionList($submittedMaster['klasifikasi'] ?? null, $current['master_options']['klasifikasi'] ?? $defaults['master_options']['klasifikasi']),
        ];

        $parseLines = static function (?string $text): array {
            return array_values(array_filter(
                array_map('trim', preg_split('/\r\n|\r|\n/', (string) $text) ?: []),
                static fn ($line) => $line !== ''
            ));
        };

        $normalizeMembers = static function (array $item) use ($parseLines): array {
            if (array_key_exists('members', $item) && is_array($item['members'])) {
                $members = [];
                foreach ($item['members'] as $m) {
                    $name = trim((string) ($m['name'] ?? ''));
                    if ($name === '') {
                        continue;
                    }
                    $members[] = [
                        'name' => $name,
                        'klasifikasi' => trim((string) ($m['klasifikasi'] ?? '')),
                    ];
                }

                return $members;
            }

            return array_map(static fn (string $name): array => [
                'name' => $name,
                'klasifikasi' => '',
            ], $parseLines($item['names_text'] ?? ''));
        };

        $normalizeGroups = static function (array $groups) use ($normalizeMembers): array {
            $result = [];
            foreach ($groups as $grp) {
                $members = $normalizeMembers($grp);
                $result[] = [
                    'role' => trim((string) $grp['role']),
                    'names' => array_values(array_map(static fn ($m) => $m['name'], $members)),
                    'members' => $members,
                ];
            }

            return $result;
        };

        $listUnits = [];
        foreach ($validated['fungsional']['list_units'] as $unit) {
            $members = $normalizeMembers($unit);
            $listUnits[] = [
                'title' => trim((string) $unit['title']),
                'names' => array_values(array_map(static fn ($m) => $m['name'], $members)),
                'members' => $members,
            ];
        }

        $umumUnits = [];
        foreach ($validated['umum']['units'] as $unit) {
            $umumUnits[] = [
                'title' => trim((string) $unit['title']),
                'groups' => $normalizeGroups($unit['groups']),
            ];
        }

        $rekapMeta = [];
        foreach (array_values($validated['rekap_tables']) as $table) {
            $rekapMeta[] = [
                'title' => trim((string) $table['title']),
                'col_label' => trim((string) $table['col_label']),
                'col_value' => trim((string) $table['col_value']),
                'rows' => [],
                'total_label' => trim((string) $table['total_label']),
                'total_value' => '0 orang',
            ];
        }

        $normalizeLeader = static function (array $leader, string $roleType): array {
            $klasifikasi = trim((string) ($leader['klasifikasi'] ?? ''));

            return [
                'badge' => StrukturContentModel::buildLeaderBadge($roleType, $klasifikasi),
                'title' => trim((string) $leader['title']),
                'name' => trim((string) $leader['name']),
                'nip' => trim((string) $leader['nip']),
                'klasifikasi' => $klasifikasi,
            ];
        };

        $payload = [
            'master_options' => $masterOptions,
            'header' => [
                'title' => trim((string) $validated['header']['title']),
                'subtitle' => trim((string) $validated['header']['subtitle']),
            ],
            'pimpinan' => $normalizeLeader($validated['pimpinan'], 'pimpinan'),
            'fungsional' => [
                'leader' => $normalizeLeader($validated['fungsional']['leader'], 'fungsional'),
                'list_units' => $listUnits,
                'terampil_unit' => [
                    'title' => trim((string) $validated['fungsional']['terampil_unit']['title']),
                    'groups' => $normalizeGroups($validated['fungsional']['terampil_unit']['groups']),
                ],
            ],
            'umum' => [
                'leader' => $normalizeLeader($validated['umum']['leader'], 'umum'),
                'units' => $umumUnits,
            ],
            'dasar_hukum' => [
                'heading' => trim((string) $validated['dasar_hukum']['heading']),
                'body' => trim((string) $validated['dasar_hukum']['body']),
            ],
            'rekap_tables' => $rekapMeta,
        ];

        StrukturContentModel::saveData($payload);

        $activeTab = in_array($validated['active_tab'] ?? '', self::VALID_TABS, true)
            ? $validated['active_tab']
            : 'pilihan';

        return redirect()
            ->route('admin.struktur.edit')
            ->with('status', 'Perubahan halaman Struktur Organisasi & Rekapitulasi otomatis berhasil disimpan.')
            ->with('active_tab', $activeTab);
    }

    public function reset(): RedirectResponse
    {
        StrukturContentModel::resetToDefaults();

        return redirect()
            ->route('admin.struktur.edit')
            ->with('status', 'Halaman Struktur Organisasi dikembalikan ke pengaturan bawaan.')
            ->with('active_tab', 'pilihan');
    }
}
