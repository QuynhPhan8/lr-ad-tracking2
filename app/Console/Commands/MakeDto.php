<?php

namespace App\Console\Commands;

use Doctrine\DBAL\Schema\Column;
use Illuminate\Console\GeneratorCommand;

class MakeDto extends GeneratorCommand
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:dto {name} {--model=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Make data transfer object class';

    protected $type = 'DataTransferObject';

    protected function getStub()
    {
        return __DIR__.'/stubs/data-transfer-object.stub';
    }

    protected function getDefaultNamespace($rootNamespace)
    {
        return $rootNamespace.'\Models\DataTransfer';
    }

    protected function replaceClass($stub, $name)
    {
        $modelName = $this->option('model');
        $modelClass = 'App\\Models\\'.$modelName;
        $model = new $modelClass();
        $attributes = $this->getAttributes($model)->whereNotIn('name', ['created_at', 'updated_at', 'deleted_at']);

        $class = str_replace($this->getNamespace($name).'\\', '', $name);
        $modelClassName = str_replace($this->getNamespace($modelClass).'\\', '', $modelClass);

        $search = [
            'DummyNamespace',
            'DummyClass',
            'DummyModelNamespace',
            'DummyModel',
            '{{ properties }}',
            '{{ fromArray }}',
            '{{ fromModel }}',
            '{{ toArray }}',
            //'{{ toFillable }}',
        ];

        $replace = [
            $this->getNamespace($name),
            $class,
            $modelClass,
            $modelClassName,
            $this->renderConstruct($attributes),
            $this->renderFromArray($attributes),
            $this->renderFromModel($attributes),
            $this->renderToFillable($attributes),
            //$this->renderToFillable($attributes),
        ];

        $stub = str_replace($search, $replace, $stub);

        return $stub;
    }

    protected function renderConstruct($attributes)
    {
        $construct = $attributes->map(function ($attr) {
            $type = $attr['name'] === 'id' ? '?int' : $attr['phpType'];
            $default = $this->getDefault($attr);

            return "public readonly {$type} \${$attr['name']} = {$default}";
        });

        return $construct->join(', '.PHP_EOL."\t\t");
    }

    protected function renderFromArray($attributes)
    {
        $result = $attributes->map(function ($attr) {
            $default = $this->getDefault($attr);

            return "{$attr['name']}: \$array['{$attr['name']}'] ?? {$default}";
        });

        return $result->join(', '.PHP_EOL."\t\t\t");
    }

    protected function renderFromModel($attributes)
    {
        $result = $attributes->map(function ($attr) {
            return "{$attr['name']}: \$model?->{$attr['name']}";
        });

        return $result->join(', '.PHP_EOL."\t\t\t");
    }

    protected function renderToArray($attributes)
    {
        $result = $attributes->map(function ($attr) {
            return "'{$attr['name']}' => \$this->{$attr['name']}";
        });

        return $result->join(', '.PHP_EOL."\t\t\t");
    }

    protected function renderToFillable($attributes)
    {
        $fillable = $attributes->where('fillable', true);
        $result = $fillable->map(function ($attr) {
            return "'{$attr['name']}' => \$this->{$attr['name']}";
        });

        return $result->join(', '.PHP_EOL."\t\t\t");
    }

    protected function getAttributes($model)
    {
        $schema = $model->getConnection()->getDoctrineSchemaManager();
        $columns = $schema->listTableColumns($model->getTable());
        $attributes = collect($columns)
            ->values()
            ->map(function (Column $column) use ($model) {
                return [
                    'name' => $column->getName(),
                    'phpType' => $this->getPhpType($column),
                    'default' => $column->getDefault(),
                    'fillable' => $model->isFillable($column->getName()),
                ];
            });

        return $attributes;
    }

    protected function getPhpType(Column $column): string
    {
        $name = $column->getType()->getName();

        return match ($name) {
            'string', 'ascii_string', 'bigint', 'decimal', 'text', 'guid' => 'string',
            'integer', 'smallint' => 'int',
            'float' => 'float',
            'binary', 'blob' => 'resource',
            'boolean' => 'bool',
            'date', 'datetime', 'datetimetz', 'time' => 'DateTime',
            'array' => 'array',
            'json' => 'mixed',
            'object' => 'object',
            default => throw new \Exception("Unknown type: $name. Mappings were defined from the Doctrine DBAL documentation at: https://www.doctrine-project.org/projects/doctrine-dbal/en/latest/reference/types.html#detection-of-database-types. Double check everything."),
        };
    }

    protected function getDefault($attribute)
    {
        $default = match ($attribute['phpType']) {
            'string', => "''",
            'int' => '0',
            'float' => '0',
            'bool' => 'false',
            'DateTime' => 'null',
            'array' => '[]',
            default => 'null',
        };
        $default = $attribute['name'] === 'id' ? 'null' : $default;

        return $default;
    }
}
