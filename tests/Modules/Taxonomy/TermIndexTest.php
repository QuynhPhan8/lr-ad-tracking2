<?php

namespace Tests\Modules\Taxonomy;

use App\Modules\Taxonomy\Models\Term;
use App\Modules\Taxonomy\Services\TermService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class TermIndexTest extends TaxonomyTestCase
{
    public function setUp(): void {
        parent::setUp();
        TermTestHelper::prepareTerms();
    }

    public function test_can_view_index_page(): void
    {
        $response = $this->actingAs($this->users['admin'])
            ->get(route('backend.term.index', 'test-category'));

        $response->assertStatus(200);
    }

    public function test_cannot_view_not_existed_taxonomy_index_page(): void
    {
        $response = $this->actingAs($this->users['admin'])
            ->get(route('backend.term.index', 'not-existed-taxonomy'));

        $response->assertNotFound();
    }

    public function test_can_find_tag(): void
    {
        $id = 3;
        $response = $this->actingAs($this->users['admin'])
            ->get(route('backend.term.find', $id));

        $item = Term::find($id);

        $response->assertStatus(200);
        $response->assertJson([
            'item' => $item->toArray(),
            'parentOptions' => [],
        ]);
    }

    public function test_can_find_category(): void
    {
        $id = 1;
        $response = $this->actingAs($this->users['admin'])
            ->get(route('backend.term.find', $id));

        $item = Term::find($id);
        $service = new TermService();
        $parentOptions = $service->getAsOptions($item->type, true, $id);

        $response->assertStatus(200);
        $response->assertJson([
            'item' => $item->toArray(),
            'parentOptions' => $parentOptions->all(),
        ]);
    }

    public function test_can_search_autocomplete(): void
    {
        $search = '2';
        $type = 'test-category';
        $response = $this->actingAs($this->users['admin'])
            ->get(route('backend.term.autocomplete', [
                'type' => $type,
                'search' => $search,
            ]),);

        $response->assertStatus(200);
        $service = new TermService();
        $items = $service->searchAsOptions($type, $search);
        $response->assertJson(['data' => $items->all()]);
    }
}
