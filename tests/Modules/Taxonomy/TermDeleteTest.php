<?php

namespace Tests\Modules\Taxonomy;

use App\Modules\Taxonomy\Models\Term;
use App\Modules\Taxonomy\Services\TermService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class TermDeleteTest extends TaxonomyTestCase
{
    public function setUp(): void {
        parent::setUp();
        TermTestHelper::prepareTerms();
    }

    #[DataProvider('authorizeDeleteAction')]
    public function test_authorize_delete_action($user, $status)
    {
        $item = Term::first();

        $response = $this->actingAs($this->users[$user])
            ->put(route('backend.term.destroy', $item->id));

        $response->assertStatus($status);
    }

    public function test_delete_action()
    {
        $item = Term::first();

        $response = $this
            ->actingAs($this->users['admin'])
            ->from(route('backend.term.index', $item->type))
            ->delete(route('backend.term.destroy', $item->id));

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('backend.term.index', $item->type));

        $this->assertModelMissing($item);
        $this->assertSame(Term::count(), 3);
        $this->assertDatabaseCount('terms', 3);
    }

    public function test_delete_term_has_children()
    {
        $item = Term::first();
        $children = Term::factory()->count(2)->create(['parent_id' => $item->id]);

        $response = $this
            ->actingAs($this->users['admin'])
            ->from(route('backend.term.index', $item->type))
            ->delete(route('backend.term.destroy', $item->id));

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('backend.term.index', $item->type));

        $this->assertModelMissing($item);
        $this->assertSame(Term::count(), 5);
        $this->assertDatabaseCount('terms', 5);

        $children->fresh()->each(function($child) {
            $this->assertSame($child->parent_id, null);
        });
    }

    public function test_delete_term_has_children_and_parent()
    {
        $item = Term::factory()->create(['parent_id' => 1]);
        $children = Term::factory()->count(2)->create(['parent_id' => $item->id]);

        $response = $this
            ->actingAs($this->users['admin'])
            ->from(route('backend.term.index', $item->type))
            ->delete(route('backend.term.destroy', $item->id));

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('backend.term.index', $item->type));

        $this->assertModelMissing($item);
        $this->assertSame(Term::count(), 6);
        $this->assertDatabaseCount('terms', 6);

        $children->fresh()->each(function($child) {
            $this->assertSame($child->parent_id, 1);
        });
    }

    public function test_service_delete()
    {
        $item = Term::first();
        $service = new TermService();
        $service->delete($item);

        $this->assertModelMissing($item);
        $this->assertSame(Term::count(), 3);
        $this->assertDatabaseCount('terms', 3);
    }

    public function test_service_delete_term_has_children()
    {
        $item = Term::first();
        $children = Term::factory()->count(2)->create(['parent_id' => $item->id]);

        $service = new TermService();
        $service->delete($item);

        $this->assertModelMissing($item);
        $this->assertSame(Term::count(), 5);
        $this->assertDatabaseCount('terms', 5);

        $children->fresh()->each(function($child) {
            $this->assertSame($child->parent_id, null);
        });
    }

    public function test_service_delete_term_has_children_and_parent()
    {
        $item = Term::factory()->create(['parent_id' => 1]);
        $children = Term::factory()->count(2)->create(['parent_id' => $item->id]);

        $service = new TermService();
        $service->delete($item);

        $this->assertModelMissing($item);
        $this->assertSame(Term::count(), 6);
        $this->assertDatabaseCount('terms', 6);

        $children->fresh()->each(function($child) {
            $this->assertSame($child->parent_id, 1);
        });
    }

    public static function authorizeDeleteAction()
    {
        return [
            'admin' => ['admin', 302],
            'nhanVien' => ['nhanVien', 302],
            'marketing' => ['marketing', 302],
            //'user' => ['user', 403],
        ];
    }
}
