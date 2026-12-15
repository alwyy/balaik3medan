<?php

namespace App\Console\Commands;

use App\Services\CapaianSheetImporter;
use Illuminate\Console\Command;

class ImportCapaianSheetCommand extends Command
{
    protected $signature = 'capaian:import
                            {file : Path ke file .xlsx, .csv, atau .tsv}
                            {--tipe=tahunan : Tipe laporan (tahunan atau bulanan)}
                            {--tahun=2026 : Tahun laporan}
                            {--bulan=1 : Bulan laporan (jika tipe=bulanan)}
                            {--periode= : Label periode tampilan}';

    protected $description = 'Impor data capaian kinerja dari file spreadsheet (.xlsx/.csv/.tsv) ke penyimpanan CMS';

    public function handle(CapaianSheetImporter $importer): int
    {
        $file = (string) $this->argument('file');
        $options = [
            'tipe' => (string) $this->option('tipe'),
            'tahun' => (int) $this->option('tahun'),
            'bulan' => (int) $this->option('bulan'),
            'periode_label' => $this->option('periode') ?: ('Tahun ' . $this->option('tahun')),
        ];

        $result = $importer->importFile($file, $options);

        $this->info(sprintf(
            'Berhasil mengimpor %d kegiatan (%d peserta) ke %s [%s].',
            $result['total_kegiatan'],
            $result['total_peserta'],
            $result['tipe'],
            $result['key']
        ));

        return self::SUCCESS;
    }
}
