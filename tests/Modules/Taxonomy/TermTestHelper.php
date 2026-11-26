<?php
namespace Tests\Modules\Taxonomy;

use App\Modules\Taxonomy\Models\Term;
use App\Modules\Taxonomy\Taxonomy;
use Illuminate\Support\Str;
use Illuminate\Testing\Assert;

class TermTestHelper
{
    public static function prepareTaxonomies()
    {
        Taxonomy::registerTaxonomy('test-tag', [
            'singular_label' => 'Tag',
            'plural_label' => 'Tags',
            'has_color' => true,
            'permission' => 'post.manage_terms',
        ]);

        Taxonomy::registerTaxonomy('test-category', [
            'singular_label' => 'Chuyên mục',
            'plural_label' => 'Chuyên mục',
            'parent_label' => 'Chuyên mục cha',
            'hierarchical' => true,
            'has_display_order' => true,
            'has_slug' => true,
            'permission' => 'post.manage_terms',
        ]);
    }

    public static function prepareTerms()
    {
        Term::factory()->create(['id' => 1, 'name' => 'Term 1', 'type' => 'test-category']);
        Term::factory()->create(['id' => 2, 'name' => 'Term 2', 'type' => 'test-category']);
        Term::factory()->create(['id' => 3, 'name' => 'Term 3', 'type' => 'test-tag']);
        Term::factory()->create(['id' => 4, 'name' => 'Term 4', 'type' => 'test-tag']);
    }

    public static function postData()
    {
        return collect([
            'type' => 'test-category',
            'name' => 'Name',
            'parent_id' => 1,
            'slug' => '',
            'display_order' => null,
            'color' => null,
        ]);
    }

    public static function assertSameModel($data, $model)
    {
        Assert::assertSame($data['type'], $model->type);
        Assert::assertSame($data['name'], $model->name);
        Assert::assertSame($data['parent_id'], $model->parent_id);
        Assert::assertSame(Str::slug($data['name']), $model->slug); // slug tạo từ name
        Assert::assertSame($data['display_order'], $model->display_order);
        Assert::assertSame($data['color'], $model->color);
    }

    public static function invalidPostData()
    {
        return [
            'empty' => [
                ['type' => 'test-category'], //data
                ['name'], // invalid
                [], // valid
            ],
        ];
    }
}