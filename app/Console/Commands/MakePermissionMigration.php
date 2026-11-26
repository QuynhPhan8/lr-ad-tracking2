<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Str;
use InvalidArgumentException;

class MakePermissionMigration extends Command
{
    protected $signature = 'make:permission-migration {name : The name of the migration}';

    protected $description = 'Create a new permission migration file';

    protected Filesystem $files;

    public function __construct(Filesystem $files)
    {
        parent::__construct();

        $this->files = $files;
    }

    public function handle(): void
    {
        $name = trim($this->input->getArgument('name'));

        $path = database_path('permissions');

        $this->ensureMigrationDoesntAlreadyExist($name, $path);

        $this->files->ensureDirectoryExists($path);

        $this->files->put(
            $file = $this->getPath($name, $path),
            $this->getStub()
        );

        $this->info(sprintf('Permission migration [%s] created successfully.', $file));
    }

    protected function getStub(): string
    {
        return <<<EOT
<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {

    }

    public function down(): void
    {

    }
};

EOT;
    }

    protected function ensureMigrationDoesntAlreadyExist($name, $migrationPath = null): void
    {
        if (! empty($migrationPath)) {
            $migrationFiles = $this->files->glob($migrationPath . '/*.php');

            foreach ($migrationFiles as $migrationFile) {
                $this->files->requireOnce($migrationFile);
            }
        }

        if (class_exists($className = Str::studly($name))) {
            throw new InvalidArgumentException("A {$className} class already exists.");
        }
    }

    protected function getPath($name, $path): string
    {
        return $path . '/9-' . Carbon::now()->format('Y_m_d_His') . '_' . Str::snake($name) . '.php';
    }
}
