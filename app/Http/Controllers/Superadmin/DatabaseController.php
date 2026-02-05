<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;

class DatabaseController extends Controller
{
    public function index()
    {
        return view('superadmin.database.index');
    }

    public function export()
    {
        try {
            $filename = 'sewa_mainan_backup_' . now()->format('Y-m-d_H-i-s') . '.sql';

            // Build mysqldump command
            $command = sprintf(
                'mysqldump --user=%s --password=%s --host=%s %s',
                escapeshellarg(env('DB_USERNAME')),
                escapeshellarg(env('DB_PASSWORD')),
                escapeshellarg(env('DB_HOST')),
                escapeshellarg(env('DB_DATABASE'))
            );

            // Execute dump to file
            $dumpPath = storage_path('backups/' . $filename);
            
            if (!is_dir(storage_path('backups'))) {
                mkdir(storage_path('backups'), 0755, true);
            }

            exec($command . ' > ' . escapeshellarg($dumpPath) . ' 2>&1', $output, $return_var);

            if ($return_var === 0 && file_exists($dumpPath)) {
                return response()->download($dumpPath)->deleteFileAfterSend(true);
            } else {
                return redirect()->back()->with('error', 'Database export failed');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function importForm()
    {
        return view('superadmin.database.import');
    }

    public function import(Request $request)
    {
        try {
            $request->validate([
                'file' => 'required|file|mimes:sql|max:104857600' // 100MB
            ]);

            $file = $request->file('file');
            $filePath = $file->getPathname();

            // Build mysql command
            $command = sprintf(
                'mysql --user=%s --password=%s --host=%s %s < %s',
                escapeshellarg(env('DB_USERNAME')),
                escapeshellarg(env('DB_PASSWORD')),
                escapeshellarg(env('DB_HOST')),
                escapeshellarg(env('DB_DATABASE')),
                escapeshellarg($filePath)
            );

            exec($command . ' 2>&1', $output, $return_var);

            if ($return_var === 0) {
                return redirect()->route('superadmin.database.index')
                    ->with('success', 'Database imported successfully');
            } else {
                return redirect()->back()->with('error', 'Database import failed');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function migrateRefresh()
    {
        try {
            Artisan::call('migrate:refresh', ['--seed' => true]);
            return redirect()->back()->with('success', 'Database refreshed successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}
