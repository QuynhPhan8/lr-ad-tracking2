<?php

namespace App\Console\Commands;

use Illuminate\Console\GeneratorCommand;

class MakeModuleRequest extends GeneratorCommand
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:m-request {name} {module}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Make module request class';

    protected $type = 'Request';

    protected function getStub()
    {
        return __DIR__.'/stubs/request.stub';
    }

    protected function getDefaultNamespace($rootNamespace)
    {
        $module = $this->argument('module');
        return $rootNamespace.'\\Modules\\'.$module.'\\Requests';
    }

    protected function replaceClass($stub, $name)
    {
        $class = str_replace($this->getNamespace($name).'\\', '', $name);
        $stub = str_replace('{{ namespace }}', $this->getNamespace($name), $stub);

        // Do string replacement
        return str_replace('{{ class }}', $class, $stub);
    }
}
