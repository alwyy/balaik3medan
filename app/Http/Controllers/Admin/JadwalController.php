<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalContentModel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JadwalController extends Controller
{
    public function edit(): View
    {
        return view('admin.jadwal.edit', [
            'title' => 'Edit Jam Pelayanan - CMS Balai K3 Medan',
            'jadwal' => JadwalContentModel::getData(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'header_title' => ['required', 'string', 'max:150'],
            'sub_title' => ['required', 'string', 'max:180'],
            'main_title' => ['required', 'string', 'max:120'],
            'days' => ['required', 'array', 'size:7'],
            'days.*.hari' => ['required', 'string', 'max:40'],
            'days.*.jam' => ['required', 'string', 'max:80'],
            'days.*.is_libur' => ['nullable', 'boolean'],
            'footer_location' => ['required', 'string', 'max:100'],
            'footer_signatory' => ['required', 'string', 'max:120'],
        ]);

        $days = [];
        foreach ($validated['days'] as $day) {
            $days[] = [
                'hari' => trim($day['hari']),
                'jam' => trim($day['jam']),
                'is_libur' => !empty($day['is_libur']),
            ];
        }

        JadwalContentModel::saveData([
            'header_title' => trim($validated['header_title']),
            'sub_title' => trim($validated['sub_title']),
            'main_title' => trim($validated['main_title']),
            'days' => $days,
            'footer_location' => trim($validated['footer_location']),
            'footer_signatory' => trim($validated['footer_signatory']),
        ]);

        return redirect()
            ->route('admin.jadwal.edit')
            ->with('status', 'Jam Pelayanan berhasil diperbarui.');
    }

    public function reset(): RedirectResponse
    {
        JadwalContentModel::resetToDefaults();

        return redirect()
            ->route('admin.jadwal.edit')
            ->with('status', 'Jam Pelayanan dikembalikan ke pengaturan awal.');
    }
}
