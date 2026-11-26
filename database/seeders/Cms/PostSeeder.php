<?php

namespace Database\Seeders\Cms;

use App\Modules\Cms\Models\Category;
use App\Modules\Cms\Models\Post;
use App\Modules\Cms\Models\Tag;
use App\Modules\Taxonomy\Models\Term;
use App\Modules\Taxonomy\Taxonomy;
use Database\Seeders\Traits\DisableForeignKeys;
use Database\Seeders\Traits\TruncateTable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class PostSeeder extends Seeder
{
    use DisableForeignKeys;
    use TruncateTable;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->disableForeignKeys();
        $this->truncate('post_term');
        $this->truncate('posts');

        Term::whereIn('type', [
            'category',
            'tag',
        ])->delete();

        Term::createTerms('category', ['Website', 'Phần mềm', 'SEO', 'Quảng cáo', 'Marketing']);
        Term::createTerms('tag', ['Nổi bật', 'Hướng dẫn', 'Thông tin', 'Thiết kế', 'SEO']);

        $categories = Term::where('type', 'category')->pluck('id')->all();
        $tags = Term::where('type', 'tag')->pluck('id')->all();

        Post::factory()
            ->count(100)
            ->create()
            ->each(function ($post) use ($categories, $tags) {
                $cats = fake()->randomElements($categories, 2);
                $selectedTags = fake()->randomElements($tags, 2);

                $post->update(['category_id' => $cats[0]]);
                $post->terms()->attach(array_merge($cats, $selectedTags));
            });

        $this->enableForeignKeys();
    }
}
