<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('create-module {name}')]
#[Description('Create a new module')]
class CreateModule extends Command
{
    public function handle(): int
    {
        $name = ucfirst($this->argument('name'));

        $this->info("Creating module: {$name}");

        $modulePath = base_path("modules/{$name}");

        if (is_dir($modulePath)) {
            $this->error("Module {$name} already exists!");

            return self::FAILURE;
        }

        $directories = [
            'app/Console',
            'app/Contracts',
            'app/DTOs',
            'app/Enums',
            'app/Events',
            'app/Exceptions',

            'app/Http/Controllers',
            'app/Http/Requests',
            'app/Http/Resources',

            'app/Jobs',
            'app/Listeners',
            'app/Models',
            'app/Policies',
            'app/Services',
            'app/Providers',

            'database/factories',
            'database/migrations',
            'database/seeders',

            'routes',

            'tests/Feature',
            'tests/Unit',
        ];

        foreach ($directories as $directory) {
            $path = $modulePath . '/' . $directory;

            if (! is_dir($path)) {
                mkdir($path, 0755, true);
            }
        }

        // Create route files
        touch($modulePath . '/routes/api.php');
        touch($modulePath . '/routes/web.php');

        // Create module manifest
        file_put_contents(
            $modulePath . '/module.json',
            json_encode([
                'name' => $name,
                'description' => "{$name} module",
                'namespace' => "Modules\\{$name}",
                'providers' => [
                    "Modules\\{$name}\\Providers\\{$name}ServiceProvider",
                ],
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . PHP_EOL
        );

        $this->info("Module created successfully!");
        $this->line("Location: {$modulePath}");

        return self::SUCCESS;
    }
}
