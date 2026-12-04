<?php

namespace App\Http\Controllers\Saas;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DatabaseBackupController extends Controller
{
    public function index(): View
    {
        abort_unless(auth()->user()?->can('backup.view'), 403);

        return view('saas.system.backup', [
            'files' => $this->files(),
            'canManage' => (bool) auth()->user()?->can('backup.manage'),
        ]);
    }

    public function store(): RedirectResponse
    {
        abort_unless(auth()->user()?->can('backup.manage'), 403);

        set_time_limit(0);

        $code = Artisan::call('app:backup');

        if ($code !== 0) {
            return back()->with('error', 'Backup gagal. Pastikan mysqldump tersedia di server.');
        }

        activity_log('created', null, [], 'Membuat backup database', 'backup');

        return back()->with('success', 'Backup database berhasil dibuat.');
    }

    public function download(string $file): BinaryFileResponse
    {
        abort_unless(auth()->user()?->can('backup.view'), 403);

        $path = $this->resolve($file);
        $zipPath = $this->zip($path);

        activity_log('downloaded', null, ['file' => basename($path)], 'Mengunduh backup database', 'backup');

        return response()->download($zipPath, pathinfo($path, PATHINFO_FILENAME).'.zip')->deleteFileAfterSend(true);
    }

    public function destroy(string $file): RedirectResponse
    {
        abort_unless(auth()->user()?->can('backup.manage'), 403);

        $path = $this->resolve($file);
        File::delete($path);

        activity_log('deleted', null, ['file' => basename($path)], 'Menghapus backup database', 'backup');

        return back()->with('success', 'File backup dihapus.');
    }

    /**
     * @return list<array{name: string, size: int, modified_at: int}>
     */
    protected function files(): array
    {
        $dir = storage_path('app/backups');

        if (! File::isDirectory($dir)) {
            return [];
        }

        return collect(File::files($dir))
            ->filter(fn ($file) => preg_match('/^klinikdent_\d{8}_\d{6}\.(sql|sqlite)$/', $file->getFilename()) === 1)
            ->sortByDesc(fn ($file) => $file->getMTime())
            ->map(fn ($file) => [
                'name' => $file->getFilename(),
                'size' => $file->getSize(),
                'modified_at' => $file->getMTime(),
            ])
            ->values()
            ->all();
    }

    protected function resolve(string $file): string
    {
        $name = basename(str_replace('\\', '/', $file));

        if (preg_match('/^klinikdent_\d{8}_\d{6}\.(sql|sqlite)$/', $name) !== 1) {
            abort(404);
        }

        $dir = realpath(storage_path('app/backups'));
        $path = $dir ? realpath($dir.DIRECTORY_SEPARATOR.$name) : false;

        if ($dir === false || $path === false || ! str_starts_with($path, $dir.DIRECTORY_SEPARATOR)) {
            abort(404);
        }

        return $path;
    }

    protected function zip(string $path): string
    {
        if (! class_exists(\ZipArchive::class)) {
            abort(500, 'Ekstensi ZIP PHP tidak tersedia di server.');
        }

        $dir = storage_path('app/backup-tmp');
        File::ensureDirectoryExists($dir);

        $zipPath = $dir.DIRECTORY_SEPARATOR.pathinfo($path, PATHINFO_FILENAME).'_'.bin2hex(random_bytes(4)).'.zip';
        $zip = new \ZipArchive;

        if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            abort(500, 'File ZIP gagal dibuat.');
        }

        $added = $zip->addFile($path, basename($path));
        $closed = $zip->close();

        if (! $added || ! $closed || ! File::exists($zipPath)) {
            File::delete($zipPath);
            abort(500, 'File ZIP gagal dibuat.');
        }

        return $zipPath;
    }
}
