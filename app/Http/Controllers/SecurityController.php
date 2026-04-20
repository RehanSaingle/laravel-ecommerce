<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Backup;
use App\Models\SystemHealth;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class SecurityController extends Controller
{
    protected $backupPath = 'backups';

    protected function respond(Request $request, bool $success, string $message, array $data = [], int $status = 200)
    {
        if ($request->expectsJson() || $request->ajax() || $request->wantsJson()) {
            return response()->json(array_merge([
                'success' => $success,
                'message' => $message,
            ], $data), $status);
        }

        return back()->with($success ? 'success' : 'error', $message);
    }

    protected function buildAuditLogQuery(Request $request)
    {
        $query = AuditLog::with('user')->latest();

        if ($request->filled('event')) {
            $query->where('event', $request->string('event'));
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->integer('user_id'));
        }

        if ($request->filled('q')) {
            $term = $request->string('q');
            $query->where(function ($q) use ($term) {
                $q->where('event', 'like', '%'.$term.'%')
                    ->orWhere('model_type', 'like', '%'.$term.'%')
                    ->orWhere('ip_address', 'like', '%'.$term.'%');
            });
        }

        return $query;
    }

    public function auditLogs(Request $request)
    {
        $query = $this->buildAuditLogQuery($request);
        $logs = $query->paginate(50)->withQueryString();

        return view('admin.security.audit-logs', compact('logs'));
    }

    public function exportAuditLogs(Request $request)
    {
        $logs = $this->buildAuditLogQuery($request)->limit(5000)->get();

        $csvData = "ID,User,Event,Model,IP Address,Created At\n";
        foreach ($logs as $log) {
            $user = $log->user?->name ?? 'System';
            $model = $log->model_type ? class_basename($log->model_type) : '-';
            $csvData .= sprintf(
                '"%s","%s","%s","%s","%s","%s"' . "\n",
                $log->id,
                str_replace('"', '""', $user),
                str_replace('"', '""', (string) $log->event),
                str_replace('"', '""', $model),
                str_replace('"', '""', (string) ($log->ip_address ?? '-')),
                $log->created_at?->format('Y-m-d H:i:s')
            );
        }

        AuditLog::log('exported', null, [], ['type' => 'audit_logs']);

        return response()->streamDownload(function () use ($csvData) {
            echo $csvData;
        }, 'audit-logs-'.now()->format('Y-m-d-His').'.csv', ['Content-Type' => 'text/csv']);
    }

    public function pruneAuditLogs(Request $request)
    {
        $request->validate([
            'days' => 'required|integer|min:1|max:3650',
        ]);

        $cutoff = now()->subDays($request->integer('days'));
        $deleted = AuditLog::where('created_at', '<', $cutoff)->delete();

        AuditLog::log('deleted', null, [], ['type' => 'audit_logs_prune', 'days' => $request->integer('days'), 'deleted' => $deleted]);

        return $this->respond($request, true, $deleted.' old audit logs deleted.', ['deleted' => $deleted]);
    }

    public function backups()
    {
        $this->syncBackupRecords();

        $backups = Backup::latest()->get();
        $stats = [
            'total' => $backups->count(),
            'completed' => $backups->where('status', 'completed')->count(),
            'failed' => $backups->where('status', 'failed')->count(),
            'total_size' => $this->formatBytes($backups->sum(function ($backup) {
                return $this->parseSizeToBytes($backup->file_size);
            })),
        ];

        return view('admin.security.backups', compact('backups', 'stats'));
    }

    protected function syncBackupRecords(): void
    {
        $files = $this->getBackupList();

        foreach ($files as $file) {
            Backup::firstOrCreate(
                ['name' => $file['name']],
                [
                    'file_path' => 'backups/'.$file['filename'],
                    'file_size' => $file['size_formatted'],
                    'type' => $file['extension'] === 'json' ? 'database' : 'full',
                    'status' => 'completed',
                    'notes' => 'Auto-synced from storage',
                ]
            );
        }

        Backup::query()->get()->each(function (Backup $backup) {
            $fullPath = storage_path('app/'.$backup->file_path);
            if (! File::exists($fullPath)) {
                $backup->update([
                    'status' => 'missing',
                    'notes' => 'File missing from storage',
                ]);
            }
        });
    }

    protected function parseSizeToBytes(?string $size): int
    {
        if (! $size) {
            return 0;
        }

        if (is_numeric($size)) {
            return (int) $size;
        }

        if (preg_match('/^\s*([\d\.]+)\s*([KMGT]?B)\s*$/i', trim($size), $matches)) {
            $value = (float) $matches[1];
            $unit = strtoupper($matches[2]);
            $powers = ['B' => 0, 'KB' => 1, 'MB' => 2, 'GB' => 3, 'TB' => 4];
            $power = $powers[$unit] ?? 0;

            return (int) round($value * (1024 ** $power));
        }

        return 0;
    }

    protected function getBackupList()
    {
        $backups = [];
        $path = storage_path('app/'.$this->backupPath);

        if (! File::exists($path)) {
            File::makeDirectory($path, 0755, true);
        }

        $files = File::files($path);

        foreach ($files as $file) {
            $filename = $file->getFilename();
            $backups[] = [
                'id' => pathinfo($filename, PATHINFO_FILENAME),
                'name' => $filename,
                'size' => $file->getSize(),
                'size_formatted' => $this->formatBytes($file->getSize()),
                'created' => date('Y-m-d H:i:s', $file->getMTime()),
                'extension' => $file->getExtension(),
                'path' => $path.'/'.$filename,
                'filename' => $filename,
            ];
        }

        usort($backups, function ($a, $b) {
            return strtotime($b['created']) - strtotime($a['created']);
        });

        return $backups;
    }

    protected function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= (1 << (10 * $pow));

        return round($bytes, $precision).' '.$units[$pow];
    }

    public function createBackup(Request $request)
    {
        try {
            $request->validate([
                'type' => 'nullable|in:full,database,files',
                'format' => 'nullable|in:sql,json',
            ]);

            $type = $request->type ?? 'full';
            $format = $request->format ?? 'sql';
            $timestamp = now()->format('Y-m-d_His');
            $filename = 'backup_'.$timestamp.'_'.$type.'.'.$format;
            $path = storage_path('app/'.$this->backupPath.'/'.$filename);

            if (! File::exists(dirname($path))) {
                File::makeDirectory(dirname($path), 0755, true);
            }

            if ($format === 'sql') {
                $this->createSqlBackup($path);
            } elseif ($format === 'json') {
                $this->createJsonBackup($path);
            } else {
                $this->createSqlBackup($path);
            }

            Backup::create([
                'name' => $filename,
                'file_path' => 'backups/'.$filename,
                'file_size' => $this->formatBytes(filesize($path)),
                'type' => $type,
                'status' => 'completed',
                'notes' => 'Created via admin panel',
            ]);

            AuditLog::log('created', null, [], ['type' => 'backup', 'filename' => $filename]);

            return $this->respond($request, true, 'Backup "'.$filename.'" created successfully!', [
                'backup' => Backup::where('name', $filename)->first(),
            ]);
        } catch (\Exception $e) {
            return $this->respond($request, false, 'Backup failed: '.$e->getMessage(), [], 422);
        }
    }

    protected function createSqlBackup($path)
    {
        $tables = DB::select('SHOW TABLES');
        $dbName = config('database.connections.mysql.database');
        $sql = "-- Database Backup\n-- Date: ".now()."\n\n";

        foreach ($tables as $tableObj) {
            $table = array_values((array) $tableObj)[0];
            $tableName = str_replace($dbName.'.', '', $table);

            if (strpos($tableName, 'migrations') !== false) {
                continue;
            }

            $sql .= "\n\n-- Table: $tableName\n\n";
            $rows = DB::table($tableName)->get();

            if ($rows->isEmpty()) {
                continue;
            }

            $sql .= "DROP TABLE IF EXISTS `$tableName`;\n";

            $createTable = DB::select("SHOW CREATE TABLE `$table`")[0];
            $createSQL = str_replace("CREATE TABLE `$table`", "CREATE TABLE `$tableName`", $createTable->{'Create Table'});
            $sql .= $createSQL.";\n\n";

            foreach ($rows as $row) {
                $values = [];
                foreach ((array) $row as $value) {
                    $values[] = is_null($value) ? 'NULL' : "'".addslashes($value)."'";
                }
                $sql .= "INSERT INTO `$tableName` VALUES (".implode(', ', $values).");\n";
            }
        }

        File::put($path, $sql);
    }

    protected function createJsonBackup($path)
    {
        $tables = Schema::getTableListing();
        $data = [];

        foreach ($tables as $table) {
            $data[$table] = DB::table($table)->get();
        }

        File::put($path, json_encode($data, JSON_PRETTY_PRINT));
    }

    public function downloadBackup($id)
    {
        try {
            $backup = Backup::find($id);

            if (! $backup) {
                return back()->with('error', 'Backup not found!');
            }

            $path = storage_path('app/'.$backup->file_path);
            $filename = $backup->name;

            if (! file_exists($path)) {
                return back()->with('error', 'File not found!');
            }

            AuditLog::log('downloaded', null, [], ['type' => 'backup_download', 'filename' => $filename]);

            return response()->download($path, $filename);
        } catch (\Exception $e) {
            return back()->with('error', 'Download failed: '.$e->getMessage());
        }
    }

    public function uploadBackup(Request $request)
    {
        try {
            $request->validate([
                'backup_file' => 'required|file|mimes:sql,json|max:51200',
            ]);

            $file = $request->file('backup_file');
            $filename = 'uploaded_'.now()->format('Y-m-d_His').'_'.$file->getClientOriginalName();

            $path = $file->storeAs($this->backupPath, $filename);

            Backup::create([
                'name' => $filename,
                'file_path' => $path,
                'file_size' => $this->formatBytes($file->getSize()),
                'type' => pathinfo($filename, PATHINFO_EXTENSION) === 'json' ? 'database' : 'full',
                'status' => 'completed',
                'notes' => 'Uploaded via admin panel',
            ]);

            AuditLog::log('uploaded', null, [], ['type' => 'backup_upload', 'filename' => $filename]);

            return $this->respond($request, true, 'Backup "'.$filename.'" uploaded successfully!', [
                'backup' => Backup::where('name', $filename)->first(),
            ]);
        } catch (\Exception $e) {
            return $this->respond($request, false, 'Upload failed: '.$e->getMessage(), [], 422);
        }
    }

    public function restoreBackup(Request $request)
    {
        try {
            $request->validate([
                'backup_id' => 'required',
            ]);

            $backup = Backup::find($request->backup_id);

            if (! $backup) {
                return $this->respond($request, false, 'Backup not found!', [], 404);
            }

            $path = storage_path('app/'.$backup->file_path);
            $extension = pathinfo($backup->name, PATHINFO_EXTENSION);

            if (! File::exists($path)) {
                return $this->respond($request, false, 'Backup file does not exist in storage.', [], 404);
            }

            if ($extension === 'sql') {
                $this->restoreSqlBackup($path);
            } elseif ($extension === 'json') {
                $this->restoreJsonBackup($path);
            } else {
                return $this->respond($request, false, 'Unsupported format!', [], 422);
            }

            AuditLog::log('restored', null, [], ['type' => 'backup_restore', 'filename' => $backup->name]);

            return $this->respond($request, true, 'Backup restored successfully! Database has been updated.');
        } catch (\Exception $e) {
            return $this->respond($request, false, 'Restore failed: '.$e->getMessage(), [], 422);
        }
    }

    protected function restoreSqlBackup($path)
    {
        $sql = File::get($path);

        DB::unprepared('SET FOREIGN_KEY_CHECKS=0');

        $statements = array_filter(array_map('trim', explode(';', $sql)));

        foreach ($statements as $statement) {
            if (! empty($statement) && strpos($statement, 'INSERT INTO') === 0) {
                try {
                    DB::unprepared($statement);
                } catch (\Exception $e) {
                    // Skip problematic statements
                }
            }
        }

        DB::unprepared('SET FOREIGN_KEY_CHECKS=1');
    }

    protected function restoreJsonBackup($path)
    {
        $data = json_decode(File::get($path), true);

        foreach ($data as $table => $rows) {
            if (is_array($rows)) {
                DB::table($table)->truncate();
                foreach ($rows as $row) {
                    DB::table($table)->insert((array) $row);
                }
            }
        }
    }

    public function deleteBackup($id)
    {
        try {
            $backup = Backup::find($id);

            if (! $backup) {
                return request()->expectsJson()
                    ? response()->json(['success' => false, 'message' => 'Backup not found!'], 404)
                    : back()->with('error', 'Backup not found!');
            }

            File::delete(storage_path('app/'.$backup->file_path));
            $backup->delete();

            AuditLog::log('deleted', null, [], ['type' => 'backup_delete', 'filename' => $backup->name]);

            return request()->expectsJson() || request()->ajax() || request()->wantsJson()
                ? response()->json(['success' => true, 'message' => 'Backup deleted successfully!'])
                : back()->with('success', 'Backup deleted successfully!');
        } catch (\Exception $e) {
            return request()->expectsJson() || request()->ajax() || request()->wantsJson()
                ? response()->json(['success' => false, 'message' => 'Delete failed: '.$e->getMessage()], 422)
                : back()->with('error', 'Delete failed: '.$e->getMessage());
        }
    }

    public function verifyBackup($id)
    {
        $backup = Backup::find($id);
        if (! $backup) {
            return request()->expectsJson() || request()->ajax() || request()->wantsJson()
                ? response()->json(['success' => false, 'message' => 'Backup not found!'], 404)
                : back()->with('error', 'Backup not found!');
        }

        $path = storage_path('app/'.$backup->file_path);
        if (! File::exists($path)) {
            $backup->update(['status' => 'missing', 'notes' => 'Verification failed: file missing']);

            return request()->expectsJson() || request()->ajax() || request()->wantsJson()
                ? response()->json(['success' => false, 'message' => 'Backup file is missing.'], 404)
                : back()->with('error', 'Backup file is missing.');
        }

        $extension = strtolower(pathinfo($backup->name, PATHINFO_EXTENSION));
        $isValid = true;
        $notes = 'Verified successfully at '.now()->format('Y-m-d H:i:s');

        if ($extension === 'json') {
            $decoded = json_decode(File::get($path), true);
            $isValid = is_array($decoded);
            if (! $isValid) {
                $notes = 'Verification failed: invalid JSON backup';
            }
        }

        if ($extension === 'sql') {
            $content = File::get($path);
            $isValid = str_contains($content, 'INSERT INTO') || str_contains($content, 'CREATE TABLE');
            if (! $isValid) {
                $notes = 'Verification failed: SQL content not valid';
            }
        }

        $backup->update([
            'status' => $isValid ? 'completed' : 'failed',
            'notes' => $notes,
            'file_size' => $this->formatBytes(filesize($path)),
        ]);

        AuditLog::log('verified', null, [], ['type' => 'backup_verify', 'filename' => $backup->name, 'status' => $backup->status]);

        $message = $isValid ? 'Backup verified successfully.' : 'Backup verification failed.';
        return request()->expectsJson() || request()->ajax() || request()->wantsJson()
            ? response()->json(['success' => $isValid, 'message' => $message, 'status' => $backup->status])
            : back()->with($isValid ? 'success' : 'error', $message);
    }

    public function cleanupBackups(Request $request)
    {
        $request->validate([
            'days' => 'required|integer|min:1|max:3650',
        ]);

        $cutoff = now()->subDays($request->integer('days'));
        $candidates = Backup::where('created_at', '<', $cutoff)->get();
        $deleted = 0;

        foreach ($candidates as $backup) {
            $fullPath = storage_path('app/'.$backup->file_path);
            if (File::exists($fullPath)) {
                File::delete($fullPath);
            }
            $backup->delete();
            $deleted++;
        }

        AuditLog::log('deleted', null, [], ['type' => 'backup_cleanup', 'days' => $request->integer('days'), 'deleted' => $deleted]);

        return $this->respond($request, true, $deleted.' backups cleaned up successfully.', ['deleted' => $deleted]);
    }

    public function securitySettings()
    {
        $settings = [
            'max_login_attempts' => WebsiteSetting::get('max_login_attempts', 5),
            'lockout_duration' => WebsiteSetting::get('lockout_duration', 15),
            'password_expiry_days' => WebsiteSetting::get('password_expiry_days', 90),
            'require_2fa' => WebsiteSetting::get('require_2fa', '0'),
            'session_timeout' => WebsiteSetting::get('session_timeout', 60),
            'backup_retention_days' => WebsiteSetting::get('backup_retention_days', 30),
            'audit_log_retention_days' => WebsiteSetting::get('audit_log_retention_days', 90),
        ];

        return view('admin.security.settings', compact('settings'));
    }

    public function securityUpdate(Request $request)
    {
        $request->validate([
            'max_login_attempts' => 'required|integer|min:1|max:20',
            'lockout_duration' => 'required|integer|min:1|max:1440',
            'password_expiry_days' => 'required|integer|min:1|max:365',
            'session_timeout' => 'required|integer|min:5|max:1440',
            'require_2fa' => 'nullable|boolean',
            'backup_retention_days' => 'required|integer|min:1|max:3650',
            'audit_log_retention_days' => 'required|integer|min:1|max:3650',
            'session_warning_minutes' => 'nullable|integer|min:1|max:240',
            'concurrent_session_limit' => 'nullable|integer|min:1|max:10',
            'alert_on_failed_logins' => 'nullable|boolean',
            'alert_on_password_change' => 'nullable|boolean',
            'ip_block_threshold' => 'nullable|integer|min:3|max:50',
            'ip_block_duration' => 'nullable|integer|min:5|max:4320',
            'enforce_strong_passwords' => 'nullable|boolean',
            'enforce_device_verification' => 'nullable|boolean',
        ]);

        WebsiteSetting::set('max_login_attempts', $request->max_login_attempts);
        WebsiteSetting::set('lockout_duration', $request->lockout_duration);
        WebsiteSetting::set('password_expiry_days', $request->password_expiry_days);
        WebsiteSetting::set('require_2fa', $request->require_2fa ? '1' : '0');
        WebsiteSetting::set('session_timeout', $request->session_timeout);
        WebsiteSetting::set('backup_retention_days', $request->backup_retention_days);
        WebsiteSetting::set('audit_log_retention_days', $request->audit_log_retention_days);
        WebsiteSetting::set('session_warning_minutes', (string) $request->integer('session_warning_minutes', 10));
        WebsiteSetting::set('concurrent_session_limit', (string) $request->integer('concurrent_session_limit', 3));
        WebsiteSetting::set('alert_on_failed_logins', $request->boolean('alert_on_failed_logins') ? '1' : '0');
        WebsiteSetting::set('alert_on_password_change', $request->boolean('alert_on_password_change') ? '1' : '0');
        WebsiteSetting::set('ip_block_threshold', (string) $request->integer('ip_block_threshold', 10));
        WebsiteSetting::set('ip_block_duration', (string) $request->integer('ip_block_duration', 60));
        WebsiteSetting::set('enforce_strong_passwords', $request->boolean('enforce_strong_passwords') ? '1' : '0');
        WebsiteSetting::set('enforce_device_verification', $request->boolean('enforce_device_verification') ? '1' : '0');

        AuditLog::log('updated', null, [], ['type' => 'security_settings']);

        return $this->respond($request, true, 'Security settings updated!', ['settings' => [
            'max_login_attempts' => (int) $request->max_login_attempts,
            'lockout_duration' => (int) $request->lockout_duration,
            'password_expiry_days' => (int) $request->password_expiry_days,
            'session_timeout' => (int) $request->session_timeout,
            'require_2fa' => $request->boolean('require_2fa'),
            'backup_retention_days' => (int) $request->backup_retention_days,
            'audit_log_retention_days' => (int) $request->audit_log_retention_days,
            'session_warning_minutes' => (int) $request->integer('session_warning_minutes', 10),
            'concurrent_session_limit' => (int) $request->integer('concurrent_session_limit', 3),
            'alert_on_failed_logins' => $request->boolean('alert_on_failed_logins'),
            'alert_on_password_change' => $request->boolean('alert_on_password_change'),
            'ip_block_threshold' => (int) $request->integer('ip_block_threshold', 10),
            'ip_block_duration' => (int) $request->integer('ip_block_duration', 60),
            'enforce_strong_passwords' => $request->boolean('enforce_strong_passwords'),
            'enforce_device_verification' => $request->boolean('enforce_device_verification'),
        ]]);
    }

    public function systemHealth()
    {
        $checks = [];

        // Database
        try {
            DB::connection()->getPdo();
            $checks[] = ['check_name' => 'Database Connection', 'status' => 'healthy', 'message' => 'Connected successfully'];
        } catch (\Throwable $e) {
            $checks[] = ['check_name' => 'Database Connection', 'status' => 'critical', 'message' => $e->getMessage()];
        }

        // Storage path
        $backupDir = storage_path('app/'.$this->backupPath);
        if (! File::exists($backupDir)) {
            File::makeDirectory($backupDir, 0755, true);
        }
        $checks[] = [
            'check_name' => 'Backup Storage',
            'status' => is_writable($backupDir) ? 'healthy' : 'warning',
            'message' => is_writable($backupDir) ? 'Directory writable' : 'Directory not writable',
        ];

        // Cache health
        try {
            $key = 'security_health_'.now()->timestamp;
            Cache::put($key, 'ok', 30);
            $ok = Cache::get($key) === 'ok';
            Cache::forget($key);
            $checks[] = [
                'check_name' => 'Cache Layer',
                'status' => $ok ? 'healthy' : 'warning',
                'message' => $ok ? 'Cache read/write successful' : 'Cache write/read failed',
            ];
        } catch (\Throwable $e) {
            $checks[] = ['check_name' => 'Cache Layer', 'status' => 'critical', 'message' => $e->getMessage()];
        }

        // Queue driver
        $queueDriver = config('queue.default', 'sync');
        $checks[] = [
            'check_name' => 'Queue Driver',
            'status' => $queueDriver === 'sync' ? 'warning' : 'healthy',
            'message' => 'Driver: '.$queueDriver,
        ];

        // Disk space
        $freeBytes = @disk_free_space(storage_path());
        $totalBytes = @disk_total_space(storage_path());
        if (is_numeric($freeBytes) && is_numeric($totalBytes) && $totalBytes > 0) {
            $freePercent = ($freeBytes / $totalBytes) * 100;
            $status = $freePercent < 10 ? 'critical' : ($freePercent < 20 ? 'warning' : 'healthy');
            $checks[] = [
                'check_name' => 'Disk Space',
                'status' => $status,
                'message' => 'Free '.$this->formatBytes((int) $freeBytes).' ('.round($freePercent, 1).'%)',
            ];
        }

        // Persist latest checks in DB
        foreach ($checks as $check) {
            SystemHealth::updateOrCreate(
                ['check_name' => $check['check_name']],
                ['status' => $check['status'], 'message' => $check['message']]
            );
        }

        $health = SystemHealth::orderBy('check_name')->get();
        $summary = [
            'healthy' => $health->where('status', 'healthy')->count(),
            'warning' => $health->where('status', 'warning')->count(),
            'critical' => $health->where('status', 'critical')->count(),
            'total' => $health->count(),
        ];

        return view('admin.security.health', compact('health', 'summary'));
    }

    public function refreshHealth(Request $request)
    {
        $this->systemHealth();

        return $this->respond($request, true, 'Health checks refreshed successfully.');
    }
}
