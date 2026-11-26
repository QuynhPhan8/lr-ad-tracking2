<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Str;
use Symfony\Component\Yaml\Yaml;

class MakeTaxonomyResource extends Command
{
    /**
     * The filesystem instance.
     *
     * @var \Illuminate\Filesystem\Filesystem
     */
    protected $files;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:m-taxonomy {name : file yaml trong thu muc database/taxonomy}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Make module taxonomy files from yaml file';

    protected $options = [];

    public function __construct(Filesystem $files)
    {
        parent::__construct();
        $this->files = $files;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $yamlFile = $this->argument('name');

        if (! $this->files->exists(database_path('taxonomies/'.$yamlFile.'.yaml'))) {
            $this->error('Taxonomy setting file not found!');
            return;
        }

        $this->options = Yaml::parseFile(database_path('taxonomies/'.$yamlFile.'.yaml'));

        $this->makeMigration();
        $this->makeRoutes();
        $this->makeModel();
        $this->makeFactory();
        $this->makeService();
        $this->makeController();
        $this->makeView();
    }

    protected function alreadyExists($file)
    {
        return $this->files->exists($file);
    }

    private function createdMessage($type, $path)
    {
        if (windows_os()) {
            $path = str_replace('/', '\\', $path);
        }

        $this->components->info(sprintf('%s [%s] created successfully.', $type, $path));
    }

    protected function makeDirectory($path)
    {
        if (! $this->files->isDirectory(dirname($path))) {
            $this->files->makeDirectory(dirname($path), 0777, true, true);
        }

        return $path;
    }

    private function makeMigration()
    {
        $model = $this->options['name'];
        $hasDisplayOrder = $this->options['order'];
        $hasHierarchy = $this->options['tree'];
        $hasSlug = $this->options['slug'];
        $hasColor = $this->options['color'];
        $table = $this->options['table'];
        $tableName = $table ? $table : Str::plural(Str::snake($model));

        $path = database_path('migrations/'.date('Y_m_d_His').'_create_'.Str::snake($tableName).'_table.php');

        if ($this->alreadyExists($path)) {
            $this->error('Migration already exists!');
            return;
        }

        $stub = $this->files->get(__DIR__.'/stubs/taxonomy/migration.stub');

        $searchs = [
            '{{ tableName }}',
        ];

        $replacements = [
            $tableName,
        ];

        $pSearchs = [
            '/{{ displayOrder }}((.|\n)*?){{ \/displayOrder }}/',
            '/{{ parent }}((.|\n)*?){{ \/parent }}/',
            '/{{ slug }}((.|\n)*?){{ \/slug }}/',
            '/{{ color }}((.|\n)*?){{ \/color }}/',
        ];

        $pReplacements = [
            $hasDisplayOrder ? '$1' : '',
            $hasHierarchy ? '$1' : '',
            $hasSlug ? '$1' : '',
            $hasColor ? '$1' : '',
        ];

        // Do string replacement
        $stub = str_replace($searchs, $replacements, $stub);
        $stub = preg_replace($pSearchs, $pReplacements, $stub);

        $this->files->put($path, $stub);

        $this->createdMessage('migration', $path);
    }

    protected function makeModel()
    {
        $model = Str::studly($this->options['name']);
        $module = Str::studly($this->options['module']);
        $hasDisplayOrder = $this->options['order'];
        $hasHierarchy = $this->options['tree'];
        $hasSlug = $this->options['slug'];
        $hasColor = $this->options['color'];
        $hasFactory = $this->options['factory'];
        $table = $this->options['table'];

        $path = app_path("Modules/{$module}/Models/{$model}.php");

        if ($this->alreadyExists($path)) {
            $this->error('Model already exists!');
            return;
        }

        $this->makeDirectory($path);

        $stub = $this->files->get(__DIR__.'/stubs/taxonomy/model.stub');

        $searchs = [
            '{{ model }}',
            '{{ module }}',
            '{{ table }}',
        ];

        $replacements = [
            $model,
            $module,
            $table ? "\n\tpublic \$table = '{$table}';\n" : '',
        ];

        $pSearchs = [
            '/{{ factory }}((.|\n)*?){{ \/factory }}/',
            '/{{ displayOrder }}((.|\n)*?){{ \/displayOrder }}/',
            '/{{ parent }}((.|\n)*?){{ \/parent }}/',
            '/{{ slug }}((.|\n)*?){{ \/slug }}/',
            '/{{ color }}((.|\n)*?){{ \/color }}/',
        ];

        $pReplacements = [
            $hasFactory ? '$1' : '',
            $hasDisplayOrder ? '$1' : '',
            $hasHierarchy ? '$1' : '',
            $hasSlug ? '$1' : '',
            $hasColor ? '$1' : '',
        ];

        // Do string replacement
        $stub = str_replace($searchs, $replacements, $stub);
        $stub = preg_replace($pSearchs, $pReplacements, $stub);

        $this->files->put($path, $stub);

        $this->createdMessage('model', $path);
    }

    protected function makeFactory()
    {
        $model = Str::studly($this->options['name']);
        $module = Str::studly($this->options['module']);
        $hasDisplayOrder = $this->options['order'];
        $hasHierarchy = $this->options['tree'];
        $hasSlug = $this->options['slug'];
        $hasColor = $this->options['color'];
        $hasFactory = $this->options['factory'];

        if (!$hasFactory) {
            return;
        }

        $path = app_path("Modules/{$module}/Factories/{$model}Factory.php");

        if ($this->alreadyExists($path)) {
            $this->error('Factory already exists!');
            return;
        }

        $this->makeDirectory($path);

        $stub = $this->files->get(__DIR__.'/stubs/taxonomy/factory.stub');

        $searchs = [
            '{{ model }}',
            '{{ module }}',
        ];

        $replacements = [
            $model,
            $module,
        ];

        $pSearchs = [
            '/{{ displayOrder }}((.|\n)*?){{ \/displayOrder }}/',
            '/{{ parent }}((.|\n)*?){{ \/parent }}/',
            '/{{ slug }}((.|\n)*?){{ \/slug }}/',
            '/{{ color }}((.|\n)*?){{ \/color }}/',
        ];

        $pReplacements = [
            $hasDisplayOrder ? '$1' : '',
            $hasHierarchy ? '$1' : '',
            $hasSlug ? '$1' : '',
            $hasColor ? '$1' : '',
        ];

        // Do string replacement
        $stub = str_replace($searchs, $replacements, $stub);
        $stub = preg_replace($pSearchs, $pReplacements, $stub);

        $this->files->put($path, $stub);

        $this->createdMessage('factory', $path);
    }

    protected function makeService()
    {
        $model = Str::studly($this->options['name']);
        $module = Str::studly($this->options['module']);
        $hasDisplayOrder = $this->options['order'];
        $hasHierarchy = $this->options['tree'];
        $hasSlug = $this->options['slug'];
        $hasColor = $this->options['color'];
        $hasPaging = $this->options['paging'];
        $hasAutocomplete = $this->options['autocomplete'];

        $path = app_path("Modules/{$module}/Services/{$model}Service.php");

        if ($this->alreadyExists($path)) {
            $this->error('Service already exists!');
            return;
        }

        $this->makeDirectory($path);

        $stub = $hasHierarchy ?
            $this->files->get(__DIR__.'/stubs/taxonomy/category-service.stub') :
            $this->files->get(__DIR__.'/stubs/taxonomy/tag-service.stub');

        $orderBy = $hasDisplayOrder ? "orderBy('display_order')" : "orderBy('name')";

        $searchs = [
            '{{ model }}',
            '{{ module }}',
            '{{ modelLabel }}',
            '{{ queryMethod }}',
            '{{ orderBy }}',
        ];

        $replacements = [
            $model,
            $module,
            Str::snake($model, ' '),
            $hasPaging ? 'paginate()->through' : 'get()->transform',
            $orderBy,
        ];

        $pSearchs = [
            '/{{ displayOrder }}((.|\n)*?){{ \/displayOrder }}/',
            '/{{ parent }}((.|\n)*?){{ \/parent }}/',
            '/{{ slug }}((.|\n)*?){{ \/slug }}/',
            '/{{ color }}((.|\n)*?){{ \/color }}/',
            '/{{ autocomplete }}((.|\n)*?){{ \/autocomplete }}/',
            '/{{ noautocomplete }}((.|\n)*?){{ \/noautocomplete }}/',
            '/{{ paging }}((.|\n)*?){{ \/paging }}/',
            '/{{ nopaging }}((.|\n)*?){{ \/nopaging }}/',
        ];

        $pReplacements = [
            $hasDisplayOrder ? '$1' : '',
            $hasHierarchy ? '$1' : '',
            $hasSlug ? '$1' : '',
            $hasColor ? '$1' : '',
            $hasAutocomplete ? '$1' : '',
            $hasAutocomplete ? '' : '$1',
            $hasPaging ? '$1' : '',
            $hasPaging ? '' : '$1',
        ];

        // Do string replacement
        $stub = str_replace($searchs, $replacements, $stub);
        $stub = preg_replace($pSearchs, $pReplacements, $stub);

        $this->files->put($path, $stub);

        $this->createdMessage('service', $path);
    }

    protected function makeController()
    {
        $model = Str::studly($this->options['name']);
        $module = Str::studly($this->options['module']);
        $hasDisplayOrder = $this->options['order'];
        $hasHierarchy = $this->options['tree'];
        $hasSlug = $this->options['slug'];
        $hasColor = $this->options['color'];
        $hasPaging = $this->options['paging'];
        $hasAutocomplete = $this->options['autocomplete'];

        $path = app_path("Modules/{$module}/Controllers/Backend/{$model}Controller.php");

        if ($this->alreadyExists($path)) {
            $this->error('Controller already exists!');
            return;
        }

        $this->makeDirectory($path);

        $stub = $this->files->get(__DIR__.'/stubs/taxonomy/controller.stub');

        $searchs = [
            '{{ model }}',
            '{{ module }}',
            '{{ modelRouteName }}',
            '{{ resourceName }}',
            '{{ permission }}',
        ];

        $replacements = [
            $model,
            $module,
            Str::snake($model),
            Str::snake($model, ' '),
            strtolower($module).'.manage_terms',
        ];

        $pSearchs = [
            '/{{ displayOrder }}((.|\n)*?){{ \/displayOrder }}/',
            '/{{ parent }}((.|\n)*?){{ \/parent }}/',
            '/{{ slug }}((.|\n)*?){{ \/slug }}/',
            '/{{ color }}((.|\n)*?){{ \/color }}/',
            '/{{ autocomplete }}((.|\n)*?){{ \/autocomplete }}/',
            '/{{ paging }}((.|\n)*?){{ \/paging }}/',
            '/{{ nopaging }}((.|\n)*?){{ \/nopaging }}/',
        ];

        $pReplacements = [
            $hasDisplayOrder ? '$1' : '',
            $hasHierarchy ? '$1' : '',
            $hasSlug ? '$1' : '',
            $hasColor ? '$1' : '',
            $hasAutocomplete ? '$1' : '',
            $hasPaging ? '$1' : '',
            $hasPaging ? '' : '$1',
        ];

        // Do string replacement
        $stub = str_replace($searchs, $replacements, $stub);
        $stub = preg_replace($pSearchs, $pReplacements, $stub);

        $this->files->put($path, $stub);

        $this->createdMessage('controller', $path);
    }

    protected function makeView()
    {
        $model = Str::studly($this->options['name']);
        $module = Str::studly($this->options['module']);
        $hasDisplayOrder = $this->options['order'];
        $hasHierarchy = $this->options['tree'];
        $hasSlug = $this->options['slug'];
        $hasColor = $this->options['color'];
        $hasPaging = $this->options['paging'];

        $path = resource_path("js/Pages/Backend/{$module}/{$model}Index.vue");

        if ($this->alreadyExists($path)) {
            $this->error('View already exists!');
            return;
        }

        $this->makeDirectory($path);

        $stub = $this->files->get(__DIR__.'/stubs/taxonomy/view.stub');

        $pSearchs = [
            '/{{ displayOrder }}((.|\n)*?){{ \/displayOrder }}/',
            '/{{ parent }}((.|\n)*?){{ \/parent }}/',
            '/{{ slug }}((.|\n)*?){{ \/slug }}/',
            '/{{ color }}((.|\n)*?){{ \/color }}/',
            '/{{ nocolor }}((.|\n)*?){{ \/nocolor }}/',
        ];

        $pReplacements = [
            $hasDisplayOrder ? '$1' : '',
            $hasHierarchy ? '$1' : '',
            $hasSlug ? '$1' : '',
            $hasColor ? '$1' : '',
            $hasColor ? '' : '$1',
        ];

        // Do string replacement
        $stub = preg_replace($pSearchs, $pReplacements, $stub);

        $this->files->put($path, $stub);

        $this->createdMessage('View', $path);
    }

    protected function makeRoutes()
    {
        $model = Str::studly($this->options['name']);
        $module = Str::studly($this->options['module']);
        $hasAutocomplete = $this->options['autocomplete'];

        $modelKebab = Str::kebab($model);
        $path = base_path("/routes/backend/{$modelKebab}.php");

        if ($this->alreadyExists($path)) {
            $this->error('Routes already exists!');
            return;
        }

        $this->makeDirectory($path);

        $stub = $this->files->get(__DIR__.'/stubs/taxonomy/routes.stub');

        $searchs = [
            '{{ model }}',
            '{{ module }}',
            '{{ modelSnake }}',
            '{{ modelKebab }}',
        ];

        $replacements = [
            $model,
            $module,
            Str::snake($model),
            Str::kebab($model),
        ];

        $pSearchs = [
            '/{{ autocomplete }}((.|\n)*?){{ \/autocomplete }}/',
        ];

        $pReplacements = [
            $hasAutocomplete ? '$1' : '',
        ];

        // Do string replacement
        $stub = str_replace($searchs, $replacements, $stub);
        $stub = preg_replace($pSearchs, $pReplacements, $stub);

        $this->files->put($path, $stub);

        $this->createdMessage('Routes', $path);
    }

}
