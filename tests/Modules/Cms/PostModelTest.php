<?php

namespace Tests\Modules\Cms;

use App\Modules\Cms\Models\Post;
use App\Modules\Taxonomy\Models\Term;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class PostModelTest extends TestCase
{
    public function test_post_has_expected_terms(): void
    {
        $term1 = Term::create(['name' => 'Term 1', 'type' => 'category']);
        $term2 = Term::create(['name' => 'Term 2', 'type' => 'tag']);

        $item = Post::factory()->create();
        $item->terms()->sync([$term1->id, $term2->id]);

        $this->assertSame([$term1->id], $item->categories->pluck('id')->all());
        $this->assertSame([$term2->id], $item->tags->pluck('id')->all());
    }

    public function test_post_has_expected_category_names()
    {
        $term1 = Term::create(['name' => 'Term 1', 'type' => 'category']);
        $term2 = Term::create(['name' => 'Term 2', 'type' => 'category']);

        $item = Post::factory()->create();
        $item->terms()->sync([$term1->id, $term2->id]);

        $this->assertSame('Term 1, Term 2', $item->category_names);
    }
}
