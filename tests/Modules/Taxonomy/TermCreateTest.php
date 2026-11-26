<?php

namespace Tests\Modules\Taxonomy;

use App\Modules\Taxonomy\Models\Term;
use App\Modules\Taxonomy\Services\TermService;
use App\Modules\Taxonomy\Taxonomy;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Arr;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use Tests\Feature\TermTest;
use Tests\TestCase;

class TermCreateTest extends TaxonomyTestCase
{
    public function setUp(): void {
        parent::setUp();
        TermTestHelper::prepareTerms();
    }

    #[DataProvider('authorizeCreatePage')]
    public function test_authorize_create_page($user, $status)
    {
        $data = TermTestHelper::postData()->all();
        $response = $this->actingAs($this->users[$user])
            ->post(route('backend.term.store'), $data);

        $response->assertStatus($status);
    }

    #[DataProviderExternal(TermTestHelper::class, 'invalidPostData')]
    public function test_validate_create_action($invalidData, $invalidFields, $validFields): void
    {
        $fromUrl = route('backend.term.index', 'test-category');

        $response = $this
            ->actingAs($this->users['admin'])
            ->from($fromUrl)
            ->post(route('backend.term.store'), $invalidData);

        $response
            ->assertValid($validFields)
            ->assertInvalid($invalidFields)
            ->assertRedirect($fromUrl);
    }

    public function test_cannot_create_term_with_not_existed_taxonomy(): void
    {
        $data = TermTestHelper::postData()->all();
        $data['type'] = 'not-existed-taxonomy';

        $fromUrl = route('backend.term.index', 'test-category');

        $response = $this
            ->actingAs($this->users['admin'])
            ->from($fromUrl)
            ->post(route('backend.term.store'), $data);

        $response->assertNotFound();
    }

    public function test_create_term(): void
    {
        $data = TermTestHelper::postData()->all();

        $response = $this->actingAs($this->users['admin'])
            ->post(route('backend.term.store'), $data);

        $response->assertRedirect(route('backend.term.index', $data['type']));

        $item = Term::latest('id')->first();
        TermTestHelper::assertSameModel($data, $item);
    }

    public function test_service_create(): void
    {
        $data = TermTestHelper::postData()->all();
        $service = new TermService();

        $item = $service->store($data);
        TermTestHelper::assertSameModel($data, $item);
    }

    public function test_service_create_with_not_existed_taxonomy(): void
    {
        $data = TermTestHelper::postData()->all();
        $data['type'] = 'not-existed-taxonomy';
        $service = new TermService();
        $this->expectException(ModelNotFoundException::class);
        $service->store($data);
    }

    public static function authorizeCreatePage()
    {
        return [
            'admin' => ['admin', 302],
            'nhanVien' => ['nhanVien', 302],
            'marketing' => ['marketing', 302],
            //'user' => ['user', 403],
        ];
    }
}
