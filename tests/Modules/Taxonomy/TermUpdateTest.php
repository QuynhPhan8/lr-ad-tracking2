<?php

namespace Tests\Modules\Taxonomy;

use App\Modules\Taxonomy\Models\Term;
use App\Modules\Taxonomy\Services\TermService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use Tests\Modules\Taxonomy\TaxonomyTestCase;
use Tests\Modules\Taxonomy\TermTestHelper;
use Tests\TestCase;

class TermUpdateTest extends TaxonomyTestCase
{
    public function setUp(): void {
        parent::setUp();
        TermTestHelper::prepareTerms();
    }

    #[DataProvider('authorizeUpdatePage')]
    public function test_authorize_update_page($user, $status)
    {
        $item = Term::factory()->create(['type' => 'test-category']);
        $data = TermTestHelper::postData()->all();

        $response = $this->actingAs($this->users[$user])
            ->put(route('backend.term.update', $item->id), $data);

        $response->assertStatus($status);
    }

    #[DataProviderExternal(TermTestHelper::class, 'invalidPostData')]
    public function test_validate_update_action($invalidData, $invalidFields, $validFields): void
    {
        $item = Term::factory()->create(['type' => 'test-category']);
        $fromUrl = route('backend.term.index', 'test-category');

        $response = $this
            ->actingAs($this->users['admin'])
            ->from($fromUrl)
            ->put(route('backend.term.update', $item->id), $invalidData);

        $response
            ->assertValid($validFields)
            ->assertInvalid($invalidFields)
            ->assertRedirect($fromUrl);
    }

    public function test_update_term(): void
    {
        $item = Term::factory()->create(['type' => 'test-category']);
        $data = TermTestHelper::postData()->all();

        $response = $this->actingAs($this->users['admin'])
            ->from(route('backend.term.index', 'test-category'))
            ->put(route('backend.term.update', $item->id), $data);

        $response->assertRedirect(route('backend.term.index', $data['type']));

        $item->refresh();
        TermTestHelper::assertSameModel($data, $item);
    }

    public function test_update_term_with_not_existed_taxonomy()
    {
        $item = Term::factory()->create(['type' => 'test-abc']);
        $data = TermTestHelper::postData()->all();
        $data['type'] = 'not-existed-taxonomy';

        $response = $this->actingAs($this->users['admin'])
            ->put(route('backend.term.update', $item->id), $data);

        $response->assertNotFound();
    }

    public function test_service_update(): void
    {
        $item = Term::factory()->create(['type' => 'test-category']);
        $data = TermTestHelper::postData()->all();
        $service = new TermService();

        $item = $service->update($item, $data);
        $item->refresh();
        TermTestHelper::assertSameModel($data, $item);
    }

    public function test_service_update_with_not_existed_taxonomy(): void
    {
        $item = Term::factory()->create(['type' => 'not-existed-taxonomy']);
        $data = TermTestHelper::postData()->all();
        $data['type'] = 'not-existed-taxonomy';
        $service = new TermService();
        $this->expectException(ModelNotFoundException::class);
        $service->update($item, $data);
    }

    public static function authorizeUpdatePage()
    {
        return [
            'admin' => ['admin', 302],
            'nhanVien' => ['nhanVien', 302],
            'marketing' => ['marketing', 302],
            //'user' => ['user', 403],
        ];
    }
}
