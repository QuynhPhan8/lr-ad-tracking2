<?php

namespace Tests\Modules\Taxonomy;

use App\Modules\Taxonomy\Models\Term;
use App\Modules\Taxonomy\Taxonomy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Modules\Taxonomy\TaxonomyTestCase;
use Tests\Modules\Taxonomy\TermTestHelper;
use Tests\TestCase;

class TermTest extends TaxonomyTestCase
{
    #[DataProvider('bulk_create_terms_provider')]
    public function test_bulk_create_terms($type, $data, $expected): void
    {
        $isAssoc = Arr::isAssoc($data);
        $taxonomy = Taxonomy::getTaxonomy($type);
        Term::createTerms($type, $data);

        $item = Term::where('type', $type)->first();
        $this->assertEquals($expected['count'], Term::where('type', $type)->count());
        $this->assertEquals($item->type, $type);

        if ($isAssoc) {
            $this->assertEquals($item->name, array_key_first($data));
        } else {
            $this->assertEquals($item->name, $data[0]);
        }

        if ($taxonomy->hasColor && $isAssoc) {
            $this->assertEquals($item->color, $data[$item->name]);
        }

        if ($taxonomy->hasDisplayOrder) {
            $this->assertEquals($item->display_order, 1);
        }

        if ($taxonomy->hasSlug) {
            $this->assertEquals($item->slug, Str::slug($item->name));
        }
    }

    public function test_term_has_unique_slug_on_create(): void
    {
        $type = 'test-category';
        $term1 =Term::factory()->create(['name' => 'Term 1', 'slug' => '', 'type' => $type]);
        $term2 = Term::factory()->create(['name' => 'Term 1', 'slug' => '', 'type' => $type]);
        $term3 = Term::factory()->create(['name' => 'Term 1', 'slug' => '', 'type' => $type]);

        $this->assertEquals($term1->slug, 'term-1');
        $this->assertEquals($term2->slug, 'term-1-1');
        $this->assertEquals($term3->slug, 'term-1-2');
    }

    #[DataProvider('update_term_slug_provider')]
    public function test_term_has_unique_slug_on_update($data, $expectedSlug)
    {
        $type = 'test-category';
        $term1 =Term::factory()->create(['name' => 'Term 1', 'slug' => '', 'type' => $type]);
        $term2 = Term::factory()->create(['name' => 'Term 2', 'slug' => '', 'type' => $type]);

        $this->assertEquals($term1->slug, 'term-1');
        $this->assertEquals($term2->slug, 'term-2');

        $term2->update($data);
        $term2->refresh();
        $this->assertEquals($term2->slug, $expectedSlug);
    }

    public static function bulk_create_terms_provider()
    {
        return [
            'tag' => [
                'test-tag',
                ['tag1', 'tag2', 'tag3'],
                ['count' => 3],
            ],
            'tag with color' => [
                'test-tag',
                ['tag1' => 'red', 'tag2' => 'blue', 'tag3' => 'green'],
                ['count' => 3],
            ],
            'category' => [
                'test-category',
                ['category1', 'category2', 'category3'],
                ['count' => 3],
            ]
        ];
    }

    public static function update_term_slug_provider()
    {
        return [
            'đổi tên' => [
                ['name' => 'Term 3'],
                'term-2'
            ],
            'đổi slug' => [
                ['slug' => 'term-3'],
                'term-3'
            ],
            'đổi slug đã có' => [
                ['slug' => 'term-1'],
                'term-1-1'
            ],
            'đổi tên, xoá slug' => [
                ['name' => 'Term 4','slug' => ''],
                'term-4'
            ],
            'đổi tên đã có, xoá slug' => [
                ['name' => 'Term 1','slug' => 'term-1'],
                'term-1-1'
            ]
        ];
    }
}
