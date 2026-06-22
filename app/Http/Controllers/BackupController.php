<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class BackupController extends Controller
{
    private string $backupPath;

    public function __construct()
    {
        $this->backupPath = storage_path('app/backups');

        if (!File::exists($this->backupPath)) {
            File::makeDirectory($this->backupPath, 0755, true);
        }
    }

    public function index()
    {
        $files = collect(File::files($this->backupPath))
            ->filter(fn ($f) => str_ends_with($f->getFilename(), '.sql'))
            ->map(fn ($f) => [
                'name' => $f->getFilename(),
                'size' => $this->formatBytes($f->getSize()),
                'date' => date('d M Y H:i', $f->getMTime()),
            ])
            ->sortByDesc('date')
            ->values();

        return view('backup.index', compact('files'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'nullable|string|max:100|regex:/^[a-zA-Z0-9_-]+$/',
        ]);

        $db = config('database.connections.mysql');
        $filename = ($validated['nama'] ?? 'backup') . '_' . date('Y-m-d_His') . '.sql';
        $filepath = $this->backupPath . '/' . $filename;

        $command = sprintf(
            'mysqldump -h%s -u%s %s > %s 2>&1',
            $db['host'],
            $db['username'],
            $db['database'],
            escapeshellarg($filepath)
        );

        if (!empty($db['password'])) {
            $command = sprintf(
                'mysqldump -h%s -u%s -p%s %s > %s 2>&1',
                $db['host'],
                $db['username'],
                escapeshellarg($db['password']),
                $db['database'],
                escapeshellarg($filepath)
            );
        }

        exec($command, $output, $returnCode);

        if ($returnCode !== 0) {
            if (File::exists($filepath)) {
                File::delete($filepath);
            }

            return back()->with('error', 'Gagal membuat backup. Pastikan mysqldump tersedia.');
        }

        return back()->with('success', "Backup '{$filename}' berhasil dibuat.");
    }

    private function formatBytes(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        }
        return $bytes . ' B';
    }
}
