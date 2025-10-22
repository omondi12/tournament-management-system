<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

class SetupTournament extends Command
{
    protected $signature = 'tournament:setup {--fresh : Drop all tables and start fresh}';
    
    protected $description = 'Setup the tournament system (migrations, seeding, etc.)';

    public function handle()
    {
        $this->info('Setting up Tournament Management System...');
        $this->newLine();

        // Check database connection
        if (!$this->checkDatabaseConnection()) {
            return 1;
        }

        // Ask for confirmation if fresh install
        if ($this->option('fresh')) {
            if (!$this->confirm('WARNING: This will delete ALL existing data. Continue?', false)) {
                $this->info('Setup cancelled.');
                return 0;
            }
        }

        // Step 1: Clear caches
        $this->step('Clearing caches', function() {
            Artisan::call('config:clear');
            Artisan::call('cache:clear');
            Artisan::call('route:clear');
            Artisan::call('view:clear');
        });

        // Step 2: Run migrations
        if ($this->option('fresh')) {
            $this->step('Running fresh migrations', function() {
                Artisan::call('migrate:fresh', ['--force' => true]);
            });
        } else {
            $this->step('Running migrations', function() {
                Artisan::call('migrate', ['--force' => true]);
            });
        }

        // Step 3: Seed database
        if ($this->confirm('Would you like to seed the database with sample data?', true)) {
            $this->step('Seeding database', function() {
                Artisan::call('db:seed', ['--force' => true]);
            });

            $this->newLine();
            $this->info('Sample data created successfully.');
            $this->table(
                ['Type', 'Details'],
                [
                    ['Admin Account', 'admin@tournament.com'],
                    ['Password', 'password'],
                    ['Sample Teams', 'Warriors, Champions'],
                    ['Members per Team', '5 members each'],
                ]
            );
        }

        // Step 4: Display success message
        $this->newLine();
        $this->info('===============================================================');
        $this->info('Tournament System Setup Complete');
        $this->info('===============================================================');
        $this->newLine();

        $this->info('Next Steps:');
        $this->info('   1. Run: php artisan serve');
        $this->info('   2. Visit: http://localhost:8000');
        $this->info('   3. Login with: admin@tournament.com / password');
        $this->newLine();

        $this->info('Features Available:');
        $this->info('   - Dashboard with statistics');
        $this->info('   - Team management (5 members each)');
        $this->info('   - Match system with point tracking');
        $this->info('   - Auto/Manual point allocation');
        $this->info('   - Settings configuration');
        $this->newLine();

        return 0;
    }

    protected function checkDatabaseConnection()
    {
        $this->info('Checking database connection...');
        
        try {
            DB::connection()->getPdo();
            $dbName = DB::connection()->getDatabaseName();
            $this->info("Connected to database: {$dbName}");
            $this->newLine();
            return true;
        } catch (\Exception $e) {
            $this->error('Database connection failed!');
            $this->error('Error: ' . $e->getMessage());
            $this->newLine();
            $this->warn('Please check your .env file and ensure:');
            $this->warn('  1. MySQL/MariaDB is running');
            $this->warn('  2. Database credentials are correct');
            $this->warn('  3. Database exists');
            $this->newLine();
            return false;
        }
    }

    protected function step($message, $callback)
    {
        $this->info("[RUNNING] {$message}...");
        
        try {
            $callback();
            $this->info("[SUCCESS] {$message} - Done!");
        } catch (\Exception $e) {
            $this->error("[FAILED] {$message} - Failed!");
            $this->error('Error: ' . $e->getMessage());
            throw $e;
        }
        
        $this->newLine();
    }
}
