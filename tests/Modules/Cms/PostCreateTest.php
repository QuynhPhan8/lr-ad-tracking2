<?php

namespace Tests\Modules\Cms;

use App\Modules\Cms\Models\Post;
use App\Modules\Cms\Policies\PostPolicy;
use App\Modules\Cms\Services\PostCommand;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use Tests\Feature\FeatureTestCase;
use Tests\Modules\Cms\Helpers\PostTestHelper;
use Tests\TestCase;

class PostCreateTest extends FeatureTestCase
{
    #[DataProvider('authorizeCreatePage')]
    public function test_authorize_create_page($user, $status)
    {
        $response = $this->actingAs($this->users[$user])
            ->get(route('backend.post.create'));

        $response->assertStatus($status);
    }

    #[DataProvider('authorizeCreateAction')]
    public function test_authorize_create_action($user, $status)
    {
        $policy = new PostPolicy();
        $result = $policy->create($this->users[$user]);

        $this->assertSame($result, $status);
    }

    #[DataProviderExternal(PostTestHelper::class, 'invalidPostData')]
    public function test_validate_create_action($invalidData, $invalidFields, $validFields)
    {
        // chuẩn bị data
        PostTestHelper::prepareTerms();
        $fromUrl = route('backend.post.index');

        // thực hiện
        $response = $this
            ->actingAs($this->users['admin'])
            ->from($fromUrl)
            ->post(route('backend.post.store'), $invalidData);

        // kết quả
        $response
            ->assertValid($validFields)
            ->assertInvalid($invalidFields)
            ->assertRedirect($fromUrl);
    }

    #[DataProviderExternal(PostTestHelper::class, 'postDataProvider')]
    public function test_create_action($hasTerms)
    {
        $terms = PostTestHelper::prepareTerms();
        $data = PostTestHelper::postData($terms, $hasTerms);

        $response = $this->actingAs($this->users['admin'])
            ->post(route('backend.post.store'), $data->all());

        $response
            ->assertSessionHasNoErrors();

        $this->assertSame(1, Post::count());
        $item = Post::latest('id')->first();

        $response->assertRedirect(route('backend.post.edit', $item->id));
        PostTestHelper::assertSameObject($data->all(), $item, $hasTerms);
    }

    #[DataProviderExternal(PostTestHelper::class, 'postDataProvider')]
    public function test_service_create($hasTerms)
    {
        $terms = PostTestHelper::prepareTerms();
        $data = PostTestHelper::postData($terms, $hasTerms);

        $service = new PostCommand();
        $item = $service->store($data->all());

        $this->assertSame(1, Post::count());
        PostTestHelper::assertSameObject($data->all(), $item, $hasTerms);
    }

    public static function authorizeCreatePage()
    {
        return [
            'admin' => ['admin', 200],
            'nhanVien' => ['nhanVien', 200],
            'marketing' => ['marketing', 200],
            //'user' => ['user', 403],
        ];
    }

    public static function authorizeCreateAction()
    {
        return [
            'admin' => ['admin', true],
            'nhanVien' => ['nhanVien', true],
            'marketing' => ['marketing', true],
            //'user' => ['user', false],
        ];
    }
}
