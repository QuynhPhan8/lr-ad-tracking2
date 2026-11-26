<?php

namespace Tests\Modules\Taxonomy;

use App\Modules\Taxonomy\Taxonomy;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class TaxonomyTest extends TaxonomyTestCase
{
    public function test_tag_has_been_registered()
    {
        $taxonomy = Taxonomy::getTaxonomy('test-tag');

        $this->assertEquals('test-tag', $taxonomy->name);
        $this->assertEquals('Tag', $taxonomy->singular_label);
        $this->assertEquals('Tags', $taxonomy->plural_label);
        $this->assertEquals('', $taxonomy->parent_label);
        $this->assertEquals('test-tag', $taxonomy->rewrite);
        $this->assertEquals(false, $taxonomy->hierarchical);
        $this->assertEquals(true, $taxonomy->hasColor);
        $this->assertEquals(false, $taxonomy->hasSlug);
        $this->assertEquals(false, $taxonomy->hasDisplayOrder);
        $this->assertEquals('post.manage_terms', $taxonomy->permission);
    }

    public function test_category_has_been_registered()
    {
        $taxonomy = Taxonomy::getTaxonomy('test-category');

        $this->assertEquals('test-category', $taxonomy->name);
        $this->assertEquals('Chuyên mục', $taxonomy->singular_label);
        $this->assertEquals('Chuyên mục', $taxonomy->plural_label);
        $this->assertEquals('Chuyên mục cha', $taxonomy->parent_label);
        $this->assertEquals('test-category', $taxonomy->rewrite);
        $this->assertEquals(true, $taxonomy->hierarchical);
        $this->assertEquals(false, $taxonomy->hasColor);
        $this->assertEquals(true, $taxonomy->hasSlug);
        $this->assertEquals(true, $taxonomy->hasDisplayOrder);
        $this->assertEquals('post.manage_terms', $taxonomy->permission);
    }

    public function test_taxonomy_not_found()
    {
        $taxonomy = Taxonomy::getTaxonomy('test-taxonomy');
        $this->assertNull($taxonomy);
    }

    public function test_expect_exception_thrown_when_taxonomy_not_found()
    {
        $this->expectException(ModelNotFoundException::class);
        Taxonomy::getTaxonomyOrFail('test-taxonomy');
    }
}
