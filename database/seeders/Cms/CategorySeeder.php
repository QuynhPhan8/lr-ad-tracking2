<?php

namespace Database\Seeders\Cms;

use App\Modules\Cms\Models\Category;
use App\Modules\Cms\Models\Tag;
use Database\Seeders\Traits\DisableForeignKeys;
use Database\Seeders\Traits\TruncateTable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    use DisableForeignKeys;
    use TruncateTable;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->disableForeignKeys();
        $this->truncate('categories');
        $this->truncate('tags');

        Category::factory()->count(6)->create();
        Tag::factory()->count(26)->create();

        $this->enableForeignKeys();
    }
}
