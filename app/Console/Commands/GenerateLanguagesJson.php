<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem as File;

class GenerateLanguagesJson extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mylang:make';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate language json (delete old file messages.json then generate new one)';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(File $file)
    {
        $file->delete(lang_path('messages.json'));
        $this->call('lang:js', [
            '-s' => 'lang',
            '--json' => 'default',
        ]);

        return 0;
    }
}
