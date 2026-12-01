<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class AppReleaseCommand extends Command
{
    /**
     * Contoh penggunaan:
     * php artisan app:release patch --title="Perbaikan Cetak PDF" --fixed="Perbaiki margin cetak"
     * php artisan app:release minor --title="Fitur Baru UGD" --added="Tab Radiologi" --improved="Optimasi load"
     */
    protected $signature = 'app:release
                            {type=patch : Jenis kenaikan versi: patch, minor, atau major}
                            {--title= : Judul ringkas rilis/patch}
                            {--added=* : Daftar fitur baru (bisa diulang lebih dari sekali)}
                            {--improved=* : Daftar peningkatan/optimasi (bisa diulang)}
                            {--fixed=* : Daftar perbaikan bug (bisa diulang)}
                            {--date= : Tanggal rilis format YYYY-MM-DD (default hari ini)}';

    protected $description = 'Naikkan versi aplikasi ERM (SemVer), perbarui config/changelog.php & CHANGELOG.md, lalu bersihkan cache.';

    public function handle()
    {
        $type = strtolower((string) $this->argument('type'));
        if (!in_array($type, ['patch', 'minor', 'major'], true)) {
            $this->error('Tipe rilis harus salah satu dari: patch, minor, major.');
            return 1;
        }

        $configPath = config_path('changelog.php');
        if (!file_exists($configPath)) {
            $this->error('File config/changelog.php tidak ditemukan.');
            return 1;
        }

        $changelog = include $configPath;
        $currentVersion = $changelog['version'] ?? '1.0.0';
        $nextVersion = $this->bumpVersion($currentVersion, $type);

        $title = $this->option('title');
        if (!$title) {
            $title = $this->ask("Judul rilis untuk v{$nextVersion}", "Pembaruan Sistem v{$nextVersion}");
        }

        $added = array_values(array_filter((array) $this->option('added')));
        $improved = array_values(array_filter((array) $this->option('improved')));
        $fixed = array_values(array_filter((array) $this->option('fixed')));

        if (empty($added) && empty($improved) && empty($fixed)) {
            $this->info('Belum ada catatan perubahan dari flag. Silakan isi minimal satu (kosongkan jika tidak ada):');
            $inAdded = $this->ask('Fitur Baru (pisahkan dengan ; jika lebih dari satu)');
            $inImproved = $this->ask('Peningkatan / Optimasi (pisahkan dengan ; jika lebih dari satu)');
            $inFixed = $this->ask('Perbaikan Bug (pisahkan dengan ; jika lebih dari satu)');

            if ($inAdded) {
                $added = array_values(array_filter(array_map('trim', explode(';', $inAdded))));
            }
            if ($inImproved) {
                $improved = array_values(array_filter(array_map('trim', explode(';', $inImproved))));
            }
            if ($inFixed) {
                $fixed = array_values(array_filter(array_map('trim', explode(';', $inFixed))));
            }
        }

        $changes = [];
        if (!empty($added)) {
            $changes['added'] = $added;
        }
        if (!empty($improved)) {
            $changes['improved'] = $improved;
        }
        if (!empty($fixed)) {
            $changes['fixed'] = $fixed;
        }

        if (empty($changes)) {
            $this->error('Minimal satu item perubahan (added/improved/fixed) harus diisi.');
            return 1;
        }

        $date = $this->option('date') ?: date('Y-m-d');

        $newRelease = [
            'version' => $nextVersion,
            'date' => $date,
            'type' => $type,
            'title' => $title,
            'changes' => $changes,
        ];

        $releases = $changelog['releases'] ?? [];
        array_unshift($releases, $newRelease);

        $phpContent = $this->renderPhpConfig($nextVersion, $releases);
        file_put_contents($configPath, $phpContent);

        // Sinkronkan juga ke CHANGELOG.md di root proyek
        $mdContent = $this->renderMarkdown($releases);
        file_put_contents(base_path('CHANGELOG.md'), $mdContent);

        Artisan::call('config:clear');
        Artisan::call('view:clear');

        $this->info("Berhasil merilis ERM v{$currentVersion} -> v{$nextVersion} ({$type})!");
        $this->line('File diperbarui: config/changelog.php & CHANGELOG.md');
        $this->newLine();
        $this->comment('Langkah Git berikutnya untuk rilis ke server:');
        $this->line("  git add config/changelog.php CHANGELOG.md");
        $this->line("  git commit -m \"chore(release): v{$nextVersion} - {$title}\"");
        $this->line("  git tag -a v{$nextVersion} -m \"Release v{$nextVersion}: {$title}\"");
        $this->line("  git push origin master --tags");

        return 0;
    }

    protected function bumpVersion(string $version, string $type): string
    {
        $parts = array_map('intval', explode('.', ltrim($version, 'vV')));
        $major = $parts[0] ?? 1;
        $minor = $parts[1] ?? 0;
        $patch = $parts[2] ?? 0;

        if ($type === 'major') {
            return ($major + 1) . '.0.0';
        }
        if ($type === 'minor') {
            return $major . '.' . ($minor + 1) . '.0';
        }
        return $major . '.' . $minor . '.' . ($patch + 1);
    }

    protected function renderPhpConfig(string $version, array $releases): string
    {
        $exported = var_export($releases, true);
        // Rapikan indentasi array dari var_export
        $exported = preg_replace('/^/m', '    ', $exported);
        $exported = ltrim($exported);

        return <<<PHP
<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Versi Aplikasi ERM (Semantic Versioning: MAJOR.MINOR.PATCH)
    |--------------------------------------------------------------------------
    | MAJOR : Perubahan arsitektur / modul besar yang mengubah alur kerja utama
    | MINOR : Penambahan fitur baru yang kompatibel dengan versi sebelumnya
    | PATCH : Perbaikan bug, penyempurnaan UI ringan, atau optimasi performa
    |
    | Gunakan perintah: php artisan app:release [patch|minor|major]
    */
    'version' => '{$version}',

    'releases' => {$exported},
];

PHP;
    }

    protected function renderMarkdown(array $releases): string
    {
        $lines = [
            '# Changelog ERM',
            '',
            'Seluruh perubahan penting pada sistem ERM didokumentasikan pada file ini mengikuti format [Semantic Versioning](https://semver.org/).',
            '',
        ];

        $labels = [
            'added' => '### Fitur Baru',
            'improved' => '### Peningkatan',
            'fixed' => '### Perbaikan Bug',
        ];

        foreach ($releases as $rel) {
            $ver = $rel['version'] ?? '-';
            $date = $rel['date'] ?? '-';
            $title = $rel['title'] ?? '';
            $type = strtoupper($rel['type'] ?? 'patch');

            $lines[] = "## [v{$ver}] - {$date} ({$type}) — {$title}";
            $lines[] = '';

            foreach ($labels as $key => $heading) {
                $items = $rel['changes'][$key] ?? [];
                if (!empty($items)) {
                    $lines[] = $heading;
                    foreach ($items as $item) {
                        $lines[] = "- {$item}";
                    }
                    $lines[] = '';
                }
            }
        }

        return implode("\n", $lines);
    }
}
