<?php

namespace App\Console\Commands;

use Illuminate\Console\GeneratorCommand;

class MakeModulePolicy extends GeneratorCommand
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:m-policy {name} {module} {model}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Make module policy class';

    protected $type = 'Policy';

    protected function getStub()
    {
        return __DIR__.'/stubs/policy.stub';
    }

    protected function getDefaultNamespace($rootNamespace)
    {
        $module = $this->argument('module');
        return $rootNamespace.'\\Modules\\'.$module.'\\Policies';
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
        $stub = str_replace('{{ namespace }}', $this->getNamespace($name), $stub);
        $stub = str_replace('{{ namespacedModel }}', $modelClass, $stub);
        $stub = str_replace('{{ model }}', $model, $stub);

        // Do string replacement
        return str_replace('{{ class }}', $class, $stub);
    }
}
