<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Route;

class DiagnoseAdminLogin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:diagnose';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Diagnose admin login route issues';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('=== Admin Login Route Diagnostics ===');
        $this->newLine();

        // Check APP_URL
        $this->info('1. Checking APP_URL...');
        $appUrl = config('app.url');
        if ($appUrl && $appUrl !== 'http://localhost') {
            $this->line("   ✓ APP_URL is set: {$appUrl}");
        } else {
            $this->error("   ✗ APP_URL is not set correctly: {$appUrl}");
            $this->line("   → Set APP_URL in .env to match your domain (e.g., https://yourdomain.com)");
        }
        $this->newLine();

        // Check session configuration
        $this->info('2. Checking Session Configuration...');
        $sessionDriver = config('session.driver');
        $this->line("   Session Driver: {$sessionDriver}");
        
        if ($sessionDriver === 'database') {
            try {
                \DB::table('sessions')->count();
                $this->line("   ✓ Sessions table exists and is accessible");
            } catch (\Exception $e) {
                $this->error("   ✗ Sessions table issue: " . $e->getMessage());
                $this->line("   → Run: php artisan session:table && php artisan migrate");
            }
        } elseif ($sessionDriver === 'file') {
            $sessionPath = storage_path('framework/sessions');
            if (is_writable($sessionPath)) {
                $this->line("   ✓ Session directory is writable: {$sessionPath}");
            } else {
                $this->error("   ✗ Session directory is not writable: {$sessionPath}");
                $this->line("   → Fix permissions: chmod -R 775 {$sessionPath}");
            }
        }
        $this->newLine();

        // Check secure cookie
        $this->info('3. Checking Cookie Configuration...');
        $isSecure = config('session.secure');
        $isHttps = request()->isSecure() || str_starts_with(config('app.url'), 'https://');
        
        if ($isHttps && !$isSecure) {
            $this->warn("   ⚠ Using HTTPS but SESSION_SECURE_COOKIE is false");
            $this->line("   → Set SESSION_SECURE_COOKIE=true in .env");
        } else {
            $this->line("   ✓ Cookie configuration looks good");
        }
        $this->newLine();

        // Check Filament panel
        $this->info('4. Checking Filament Panel...');
        try {
            $panelProvider = \App\Providers\Filament\AdminPanelProvider::class;
            if (class_exists($panelProvider)) {
                $this->line("   ✓ AdminPanelProvider exists");
            } else {
                $this->error("   ✗ AdminPanelProvider not found");
            }
        } catch (\Exception $e) {
            $this->error("   ✗ Error checking panel: " . $e->getMessage());
        }
        $this->newLine();

        // Check routes
        $this->info('5. Checking Routes...');
        try {
            $routes = Route::getRoutes();
            $adminRoutes = collect($routes)->filter(function ($route) {
                return str_contains($route->uri(), 'admin');
            });
            
            if ($adminRoutes->count() > 0) {
                $this->line("   ✓ Found {$adminRoutes->count()} admin route(s)");
                $this->line("   Routes:");
                foreach ($adminRoutes->take(5) as $route) {
                    $this->line("     - {$route->methods()[0]} /{$route->uri()}");
                }
            } else {
                $this->warn("   ⚠ No admin routes found (this might be normal for Filament)");
            }
        } catch (\Exception $e) {
            $this->error("   ✗ Error checking routes: " . $e->getMessage());
        }
        $this->newLine();

        // Check storage permissions
        $this->info('6. Checking Storage Permissions...');
        $storagePath = storage_path();
        $cachePath = base_path('bootstrap/cache');
        
        if (is_writable($storagePath)) {
            $this->line("   ✓ Storage is writable");
        } else {
            $this->error("   ✗ Storage is not writable: {$storagePath}");
            $this->line("   → Fix: chmod -R 775 {$storagePath}");
        }
        
        if (is_writable($cachePath)) {
            $this->line("   ✓ Bootstrap cache is writable");
        } else {
            $this->error("   ✗ Bootstrap cache is not writable: {$cachePath}");
            $this->line("   → Fix: chmod -R 775 {$cachePath}");
        }
        $this->newLine();

        // Check admin user
        $this->info('7. Checking Admin Users...');
        try {
            $adminUsers = \App\Models\User::where('is_admin', true)->orWhereHas('roles', function($q) {
                $q->where('name', 'super_admin');
            })->count();
            
            if ($adminUsers > 0) {
                $this->line("   ✓ Found {$adminUsers} admin user(s)");
            } else {
                $this->warn("   ⚠ No admin users found");
                $this->line("   → Create an admin user with is_admin=true or super_admin role");
            }
        } catch (\Exception $e) {
            $this->error("   ✗ Error checking admin users: " . $e->getMessage());
        }
        $this->newLine();

        // Summary
        $this->info('=== Summary ===');
        $this->line('Run these commands to fix common issues:');
        $this->line('');
        $this->line('  php artisan config:clear');
        $this->line('  php artisan cache:clear');
        $this->line('  php artisan route:clear');
        $this->line('  php artisan config:cache');
        $this->line('  php artisan route:cache');
        $this->line('');
        $this->line('Check VPS_ADMIN_LOGIN_FIX.md for detailed troubleshooting steps.');

        return Command::SUCCESS;
    }
}
