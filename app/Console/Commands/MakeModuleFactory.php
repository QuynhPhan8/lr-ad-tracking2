<?php

namespace App\Console\Commands;

use Illuminate\Console\GeneratorCommand;

class MakeModuleFactory extends GeneratorCommand
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:m-factory {name} {module} {model}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Make module factory class';

    protected $type = 'Factory';

    protected function getStub()
    {
        return __DIR__.'/stubs/factory.stub';
    }

    protected function getDefaultNamespace($rootNamespace)
    {
        $module = $this->argument('module');
        return $rootNamespace.'\\Modules\\'.$module.'\\Factories';
    }

    protected function rootNamespace()
    {
        return $this->laravel->getNamespace();
    }

    protected function replaceClass($stub, $name)
    {
        $module = $this->argument('module');
        $model = $this->argument('model');

        $modelClass= $this->rootNamespace().'Modules\\'.$module.'\\Models\\'.$model;

        $class = str_replace($this->getNamespace($name).'\\', '', $name);
        $stub = str_replace('{{ factoryNamespace }}', $this->getNamespace($name), $stub);
        $stub = str_replace('{{ namespacedModel }}', $modelClass, $stub);
        $stub = str_replace('{{ model }}', $model, $stub);

        // Do string replacement
        return str_replace('{{ class }}', $class, $stub);
    }
}
