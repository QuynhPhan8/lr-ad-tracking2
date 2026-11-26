<?php

namespace App\Console\Commands;

use Illuminate\Console\GeneratorCommand;

class MakeModuleSubscriber extends GeneratorCommand
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:m-subscriber {name} {module}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Make module subscriber class';

    protected $type = 'Subscriber';

    protected function getStub()
    {
        return __DIR__.'/stubs/subscriber.stub';
    }

    protected function getDefaultNamespace($rootNamespace)
    {
        $module = $this->argument('module');
        return $rootNamespace.'\\Modules\\'.$module.'\\Listeners';
    }

    protected function replaceClass($stub, $name)
    {
        $class = str_replace($this->getNamespace($name).'\\', '', $name);
        $stub = str_replace('{{ namespace }}', $this->getNamespace($name), $stub);

        // Do string replacement
        return str_replace('{{ class }}', $class, $stub);
    }
}
