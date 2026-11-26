<?php

namespace App\Console\Commands;

use Illuminate\Console\GeneratorCommand;
use Illuminate\Contracts\Console\PromptsForMissingInput;

class MakeModuleController extends GeneratorCommand implements PromptsForMissingInput
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:m-controller {name} {module}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Make module controller class';

    protected $type = 'Controller';

    protected function getStub()
    {
        return __DIR__.'/stubs/controller.stub';
    }

    protected function getDefaultNamespace($rootNamespace)
    {
        $module = $this->argument('module');
        return $rootNamespace.'\\Modules\\'.$module.'\\Controllers';
    }

    protected function replaceClass($stub, $name)
    {
        $class = str_replace($this->getNamespace($name).'\\', '', $name);
        $stub = str_replace('{{ namespace }}', $this->getNamespace($name), $stub);

        // Do string replacement
        return str_replace('{{ class }}', $class, $stub);
    }
}
