<?php

namespace App\Console\Commands;

use Illuminate\Console\GeneratorCommand;
use Illuminate\Support\Facades\Artisan;

class MakeModuleModel extends GeneratorCommand
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:m-model {name} {module} {--full : Tạo đủ loại file?} {--f : Tạo factory?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Make module model class';

    protected $type = 'Model';

    protected function getStub()
    {
        return __DIR__.'/stubs/model.stub';
    }

    protected function getDefaultNamespace($rootNamespace)
    {
        $module = $this->argument('module');
        return $rootNamespace.'\\Modules\\'.$module.'\\Models';
    }

    protected function replaceClass($stub, $name)
    {
        $class = str_replace($this->getNamespace($name).'\\', '', $name);
        $stub = str_replace('{{ namespace }}', $this->getNamespace($name), $stub);

        // Do string replacement
        return str_replace('{{ class }}', $class, $stub);
    }

    public function handle()
    {
        $shouldMakeFactory = $this->option('f');
        $shouldMakeFull = $this->option('full');
        $module = $this->argument('module');
        $model = $this->argument('name');

        if ($shouldMakeFull) {
            $this->call("make:m-factory", [ 'name' => $model.'Factory', 'module' => $module, 'model' => $model, ]);
            $this->call('make:m-service', ['name' => $model.'Query', 'module' => $module]);
            $this->call('make:m-service', ['name' => $model.'Command', 'module' => $module]);
            $this->call('make:m-controller', ['name' => 'Backend/'.$model.'Controller', 'module' => $module]);
            $this->call('make:m-policy', ['name' => $model.'Policy', 'module' => $module, 'model' => $model]);
            $this->call('make:m-request', ['name' => $model.'StoreRequest', 'module' => $module]);
            $this->call('make:m-request', ['name' => $model.'UpdateRequest', 'module' => $module]);
        } elseif ($shouldMakeFactory) {
            $this->call("make:m-factory", [
                'name' => $model.'Factory',
                'module' => $module,
                'model' => $model,
            ]);
        }

        parent::handle();

    }
}
