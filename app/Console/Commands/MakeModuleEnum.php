<?php

namespace App\Console\Commands;

use Illuminate\Console\GeneratorCommand;

class MakeModuleEnum extends GeneratorCommand
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:m-enum {name} {module}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Make module enum class';

    protected $type = 'Enum';

    protected function getStub()
    {
        return __DIR__.'/stubs/enum.stub';
    }

    protected function getDefaultNamespace($rootNamespace)
    {
        $module = $this->argument('module');
        return $rootNamespace.'\\Modules\\'.$module.'\\Enums';
    }

    protected function replaceClass($stub, $name)
    {
        $class = str_replace($this->getNamespace($name).'\\', '', $name);
        $stub = str_replace('{{ namespace }}', $this->getNamespace($name), $stub);

        // Do string replacement
        return str_replace('{{ class }}', $class, $stub);
    }
}
