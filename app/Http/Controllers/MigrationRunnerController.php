<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class MigrationRunnerController extends Controller
{
    public function index(): View
    {
        $dbConnected = true;
        $dbError = null;
        $ranMigrations = [];
        $pendingFiles = [];

        $migrationFiles = collect(glob(database_path('migrations/*.php')))
            ->map(fn ($path) => pathinfo($path, PATHINFO_FILENAME))
            ->values()
            ->all();

        try {
            DB::connection()->getPdo();
            if (Schema::hasTable('migrations')) {
                $ranMigrations = DB::table('migrations')->orderBy('id')->pluck('batch', 'migration')->all();
            }
            $pendingFiles = array_values(array_diff($migrationFiles, array_keys($ranMigrations)));
        } catch (\Throwable $e) {
            $dbConnected = false;
            $dbError = $e->getMessage();
        }

        return view('system.migrations', compact('dbConnected', 'dbError', 'migrationFiles', 'ranMigrations', 'pendingFiles'));
    }

    public function run(Request $request): RedirectResponse
    {
        if (! $this->isAuthorized($request)) {
            return back()->withErrors(['access_key' => 'Invalid migration access key.']);
        }

        try {
            Artisan::call('migrate', ['--force' => true]);
            $output = trim(Artisan::output());

            return back()->with('migration_output', $output ?: 'Migrations executed.');
        } catch (\Throwable $e) {
            return back()->withErrors(['migration_error' => $e->getMessage()]);
        }
    }

    public function seed(Request $request): RedirectResponse
    {
        if (! $this->isAuthorized($request)) {
            return back()->withErrors(['access_key' => 'Invalid migration access key.']);
        }

        try {
            Artisan::call('db:seed', ['--force' => true]);
            $output = trim(Artisan::output());

            return back()->with('migration_output', $output ?: 'Database seeded successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['migration_error' => $e->getMessage()]);
        }
    }

    private function isAuthorized(Request $request): bool
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            return true;
        }

        $expected = (string) env('MIGRATION_KEY', 'torvexsa-migrate-2026');

        return hash_equals($expected, (string) $request->input('access_key', ''));
    }
}
