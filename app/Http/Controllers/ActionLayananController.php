<?php

namespace App\Http\Controllers;

use App\Models\JenisLayananModel;

class ActionLayananController extends Controller
{
    /**
     * Pintu gerbang permohonan layanan ke web eksternal (atau halaman pengembangan jika belum aktif).
     */
    public function ajukan(string $slug)
    {
        $service = JenisLayananModel::getServiceBySlug($slug);
        if ($service === null) {
            abort(404);
        }

        $enabled = (bool) config('layanan.external.enabled', false);
        $targets = (array) config('layanan.external.targets', []);
        $targetKey = (string) ($service['action']['target_key'] ?? ($service['alur'] ?? 'pengujian'));
        $targetConfig = $targets[$targetKey] ?? [];
        $targetUrl = trim((string) ($targetConfig['url'] ?? ''));
        $fallbackEmail = (string) config('layanan.external.fallback_email', 'tu.balaik3medan@kemnaker.go.id');

        if (!$enabled || $targetUrl === '') {
            $serviceName = (string) ($service['nama'] ?? $slug);
            $mailSubject = 'Permohonan Layanan K3: ' . $serviceName;
            $mailBody = "Yth. Petugas Pelayanan Balai K3 Medan,\n\n"
                . "Kami bermaksud mengajukan permohonan layanan:\n"
                . "- Layanan: " . $serviceName . "\n"
                . "- Kode/Slug: " . $service['slug'] . "\n"
                . "- Kategori: " . ($service['kategori'] ?? '-') . "\n\n"
                . "Mohon informasi prosedur administrasi dan jadwal pelaksanaan lebih lanjut.\n\n"
                . "Hormat kami,\n[Nama Pemohon / Instansi / Nomor Kontak]";

            $mailtoUrl = 'mailto:' . rawurlencode($fallbackEmail)
                . '?subject=' . rawurlencode($mailSubject)
                . '&body=' . rawurlencode($mailBody);

            return view('public.jenis-ajukan', [
                'title' => 'Ajukan ' . $serviceName . ' – Balai K3 Medan',
                'metaDescription' => 'Informasi pengajuan permohonan layanan ' . $serviceName . ' di Balai Keselamatan dan Kesehatan Kerja Medan.',
                'activePage' => 'jenis',
                'isHome' => false,
                'service' => $service,
                'targetKey' => $targetKey,
                'targetLabel' => (string) ($targetConfig['label'] ?? ($service['action']['label'] ?? 'Ajukan Permohonan')),
                'fallbackEmail' => $fallbackEmail,
                'mailtoUrl' => $mailtoUrl,
                'contactInfo' => (array) config('layanan.contact', []),
            ]);
        }

        $parsed = parse_url($targetUrl);
        $scheme = strtolower((string) ($parsed['scheme'] ?? ''));
        $host = strtolower((string) ($parsed['host'] ?? ''));
        $allowedHosts = array_values(array_filter(array_map(
            static fn ($item) => strtolower(trim((string) $item)),
            (array) config('layanan.external.allowed_hosts', [])
        )));

        if ($parsed === false || $scheme !== 'https' || $host === '' || !in_array($host, $allowedHosts, true)) {
            abort(403, 'Tujuan layanan eksternal tidak diizinkan.');
        }

        // Hanya kirim parameter whitelist; dilarang meneruskan input bebas dari request.
        $whitelistedQuery = http_build_query([
            'layanan' => (string) $service['slug'],
            'kategori' => (string) ($service['kategori'] ?? ''),
            'sumber' => 'balaik3medan',
        ], '', '&', PHP_QUERY_RFC3986);

        $separator = str_contains($targetUrl, '?') ? '&' : '?';

        return redirect()->away($targetUrl . $separator . $whitelistedQuery, 302);
    }
}
