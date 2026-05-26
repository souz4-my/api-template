<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class RenameProject extends Command
{
    protected $signature = 'project:rename {name : The new project name (vendor/project)}';

    protected $description = 'Rename the project in composer.json and package.json';

    public function handle(): void
    {
        $name = $this->argument('name');

        $this->renameJson(base_path('composer.json'), $name);
        $this->renameJson(base_path('package.json'), $name);

        $this->info("Project renamed to {$name}");
    }

    private function renameJson(string $path, string $name): void
    {
        $data = json_decode(file_get_contents($path), true);
        $data['name'] = $name;
        file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES).PHP_EOL);
    }
}
