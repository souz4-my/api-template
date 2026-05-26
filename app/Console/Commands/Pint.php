<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class Pint extends Command
{
    protected $signature = 'pint';

    protected $description = 'Format code with Pint';

    public function handle(): void
    {
        $this->line(shell_exec('./vendor/bin/pint'));
    }
}
