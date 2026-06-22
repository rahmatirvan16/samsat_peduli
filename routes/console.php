<?php

use App\Helpers\NotifikasiHelper;
use App\Models\PajakKendaraan;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\DonasiTersediaMail;

Artisan::command('inspire', function () {
    $this->comment('Samsat Peduli - Melayani dengan Hati');
})->purpose('Display app tagline');

Artisan::command('db:backup', function () {
    $this->info('Memulai backup database...');

    $backupDir = storage_path('app/backups');
    if (!is_dir($backupDir)) {
        mkdir($backupDir, 0755, true);
    }

    $filename = 'samsat_peduli_' . now()->format('Y_m_d_His') . '.sql';
    $path = $backupDir . '/' . $filename;

    $dbConfig = config('database.connections.mysql');

    $mysqlConfigPath = $backupDir . '/.my.cnf';
    file_put_contents($mysqlConfigPath, implode("\n", [
        '[mysqldump]',
        'host=' . $dbConfig['host'],
        'port=' . $dbConfig['port'],
        'user=' . $dbConfig['username'],
        'password=' . $dbConfig['password'],
    ]));

    $command = sprintf(
        'mysqldump --defaults-extra-file=%s %s > %s 2>/dev/null',
        escapeshellarg($mysqlConfigPath),
        escapeshellarg($dbConfig['database']),
        escapeshellarg($path)
    );

    exec($command, $output, $result);
    @unlink($mysqlConfigPath);

    if ($result === 0) {
        $this->info("Backup berhasil: {$filename}");
        Log::info("Database backup berhasil: {$filename}");
    } else {
        $this->error('Backup gagal. Pastikan mysqldump tersedia.');
        Log::error('Database backup gagal.');
    }

    // Cleanup: hapus backup > 30 hari
    $files = glob($backupDir . '/samsat_peduli_*.sql');
    foreach ($files as $file) {
        if (filemtime($file) < now()->subDays(30)->timestamp) {
            @unlink($file);
            $this->line("Dihapus: " . basename($file));
        }
    }
})->purpose('Backup database MySQL');

Artisan::command('notifikasi:reminder', function () {
    $this->info('Mengirim reminder pajak jatuh tempo...');

    $pajaks = PajakKendaraan::with(['wajibPajak.user'])
        ->where('status', 'belum_bayar')
        ->whereBetween('jatuh_tempo', [now(), now()->addDays(7)])
        ->get();

    $count = 0;
    foreach ($pajaks as $pajak) {
        if ($pajak->wajibPajak && $pajak->wajibPajak->user) {
            NotifikasiHelper::kirim(
                $pajak->wajibPajak->user->id,
                'reminder_pajak',
                'Pajak Jatuh Tempo',
                "Pajak kendaraan {$pajak->kendaraan->nomor_polisi} jatuh tempo pada {$pajak->jatuh_tempo->format('d/m/Y')}. Segera lakukan pembayaran."
            );
            $count++;
        }
    }

    $this->info("Reminder terkirim: {$count} notifikasi");
})->purpose('Kirim reminder pajak jatuh tempo 7 hari ke depan');

// Scheduler
use Illuminate\Support\Facades\Schedule;

Schedule::command('db:backup')->dailyAt('02:00');
Schedule::command('notifikasi:reminder')->dailyAt('08:00');
