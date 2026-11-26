<?php

namespace App\Console\Commands;

use Illuminate\Console\GeneratorCommand;

class MakeVueComponent extends GeneratorCommand
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:vue-component {name}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Make vue component';

    protected $type = 'Vue Component';

    protected function getStub()
    {
        return __DIR__.'/stubs/vue-component.stub';
    }

    protected function alreadyExists($rawName)
    {
        $name = str_replace('App\\', '', $rawName);
        $path = implode(DIRECTORY_SEPARATOR, ['js', 'Components', "{$name}.vue"]);

        return file_exists($path);
    }

    /**
     * Replace the namespace for the given stub.
     *
     * @param  string  $stub
     * @param  string  $name
     * @return $this
     */
    protected function replaceNamespace(&$stub, $name)
    {
        return $this;
    }

    /**
     * Get the destination class path.
     *
     * @param  string  $name
     * @return string
     */
    protected function getPath($name)
    {
        $name = str_replace('App\\', '', $name);
        $relative = implode(DIRECTORY_SEPARATOR, ['js', 'Components', "{$name}.vue"]);

        return resource_path($relative);
    }
}
