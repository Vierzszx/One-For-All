<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;

/**
 * SKF-NF-07: pencadangan basis data otomatis (dijadwalkan harian di routes/console.php).
 * Pemulihan memakai berkas cadangan yang sama:
 *  - SQLite: salin berkas cadangan kembali ke database/database.sqlite
 *  - MySQL : mysql -u USER -p NAMA_DB < storage/app/cadangan/berkas.sql
 */
class CadangkanDatabase extends Command
{
    protected $signature = 'db:cadangkan {--simpan=14 : Jumlah berkas cadangan terbaru yang dipertahankan}';

    protected $description = 'Membuat cadangan basis data ke storage/app/cadangan';

    public function handle(): int
    {
        $folder = storage_path('app/cadangan');
        File::ensureDirectoryExists($folder);

        $koneksi = config('database.default');
        $konfig = config("database.connections.$koneksi");
        $stempel = now()->format('Ymd_His');

        if (($konfig['driver'] ?? null) === 'sqlite') {
            $sumber = $konfig['database'];

            if ($sumber === ':memory:' || ! File::exists($sumber)) {
                $this->error('Berkas database SQLite tidak ditemukan.');

                return self::FAILURE;
            }

            $tujuan = "$folder/cadangan_$stempel.sqlite";
            File::copy($sumber, $tujuan);
        } elseif (in_array($konfig['driver'] ?? null, ['mysql', 'mariadb'], true)) {
            $tujuan = "$folder/cadangan_$stempel.sql";

            $hasil = Process::env(['MYSQL_PWD' => (string) $konfig['password']])->run([
                'mysqldump',
                '--host=' . $konfig['host'],
                '--port=' . $konfig['port'],
                '--user=' . $konfig['username'],
                '--single-transaction',
                '--result-file=' . $tujuan,
                $konfig['database'],
            ]);

            if ($hasil->failed()) {
                $this->error('mysqldump gagal: ' . $hasil->errorOutput());

                return self::FAILURE;
            }
        } else {
            $this->error('Driver database belum didukung untuk pencadangan.');

            return self::FAILURE;
        }

        // Hapus cadangan lama, sisakan yang terbaru saja.
        $berkas = collect(File::files($folder))
            ->sortByDesc(fn ($f) => $f->getMTime())
            ->values();

        $berkas->slice((int) $this->option('simpan'))
            ->each(fn ($f) => File::delete($f->getPathname()));

        $this->info("Cadangan dibuat: $tujuan");

        return self::SUCCESS;
    }
}
