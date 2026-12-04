<?php

namespace App\Http\Controllers\Saas;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Spatie\Backup\BackupDestination\Backup;
use Spatie\Backup\BackupDestination\BackupDestination;
use Spatie\Backup\Config\Config;
use Spatie\Backup\Notifications\EventHandler;
use Spatie\Backup\Tasks\Backup\BackupJobFactory;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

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

        if ($error = $this->prepareDestination()) {
            return back()->with('error', $error);
        }

        try {
            EventHandler::disable();

            $job = BackupJobFactory::createFromConfig(app(Config::class));
            $job->dontBackupFilesystem();
            $job->disableSignals();
            $job->run();
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', $this->safeError($e));
        }

        activity_log('created', null, [], 'Membuat backup database', 'backup');

        return back()->with('success', 'Backup database berhasil dibuat.');
    }

    public function download(string $file): BinaryFileResponse
    {
        abort_unless(auth()->user()?->can('backup.view'), 403);

        $backup = $this->find($file);
        $path = $this->absolutePath($backup);

        activity_log('downloaded', null, ['file' => basename($backup->path())], 'Mengunduh backup database', 'backup');

        return response()->download($path, basename($backup->path()));
    }

    public function destroy(string $file): RedirectResponse
    {
        abort_unless(auth()->user()?->can('backup.manage'), 403);

        $backup = $this->find($file);
        $name = basename($backup->path());
        $backup->delete();

        activity_log('deleted', null, ['file' => $name], 'Menghapus backup database', 'backup');

        return back()->with('success', 'File backup dihapus.');
    }

    /**
     * @return list<array{name: string, size: int, modified_at: int}>
     */
    protected function files(): array
    {
        return $this->destination()->backups()
            ->map(fn (Backup $backup) => [
                'name' => basename($backup->path()),
                'size' => (int) $backup->sizeInBytes(),
                'modified_at' => $backup->date()->getTimestamp(),
            ])
            ->filter(fn (array $file) => preg_match('/^\d{4}-\d{2}-\d{2}-\d{2}-\d{2}-\d{2}\.zip$/', $file['name']) === 1)
            ->values()
            ->all();
    }

    protected function find(string $file): Backup
    {
        $name = basename(str_replace('\\', '/', $file));

        if (preg_match('/^\d{4}-\d{2}-\d{2}-\d{2}-\d{2}-\d{2}\.zip$/', $name) !== 1) {
            abort(404);
        }

        $backup = $this->destination()->backups()->first(
            fn (Backup $backup) => basename($backup->path()) === $name && $backup->exists()
        );

        if (! $backup instanceof Backup) {
            abort(404);
        }

        $this->absolutePath($backup);

        return $backup;
    }

    protected function prepareDestination(): ?string
    {
        $dir = storage_path('app/backups/'.trim((string) config('backup.backup.name'), '/'));

        if (! is_dir($dir)) {
            try {
                File::ensureDirectoryExists($dir, 0775);
            } catch (Throwable) {
                return 'Backup gagal. User web tidak bisa membuat folder storage/app/backups.';
            }
        }

        if (! is_writable($dir)) {
            return 'Backup gagal. User web tidak bisa menulis folder storage/app/backups.';
        }

        return null;
    }

    protected function destination(): BackupDestination
    {
        $disk = config('backup.backup.destination.disks.0', 'backups');

        return BackupDestination::create((string) $disk, (string) config('backup.backup.name'));
    }

    protected function absolutePath(Backup $backup): string
    {
        $root = realpath((string) config('filesystems.disks.backups.root'));
        $path = realpath(Storage::disk('backups')->path($backup->path()));

        if ($root === false || $path === false || ! str_starts_with($path, $root.DIRECTORY_SEPARATOR)) {
            abort(404);
        }

        return $path;
    }

    protected function safeError(Throwable $e): string
    {
        $message = trim($e->getPrevious()?->getMessage() ?: $e->getMessage());
        $message = preg_replace('/--password=\S+/i', '--password=***', $message) ?? $message;
        $message = preg_replace('/password\s*[:=]\s*\S+/i', 'password=***', $message) ?? $message;

        if (preg_match('/mysqldump.*(not found|not recognized|No such file|bukan perintah)/i', $message) === 1) {
            return 'Backup gagal. mysqldump tidak ditemukan. Isi MYSQL_DUMP_BINARY_PATH dengan folder binary MySQL.';
        }

        if (str_contains($message, 'Unable to create a directory')) {
            return 'Backup gagal. User web tidak bisa menulis folder storage/app/backups.';
        }

        $line = trim(strtok($message, "\n") ?: '');

        if ($line === '') {
            return 'Backup gagal.';
        }

        return 'Backup gagal. '.Str::limit($line, 180);
    }
}
