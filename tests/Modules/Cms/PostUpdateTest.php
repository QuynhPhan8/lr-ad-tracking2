<?php

namespace Tests\Modules\Cms;

use App\Modules\Cms\Models\Post;
use App\Modules\Cms\Policies\PostPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use Tests\Feature\FeatureTestCase;
use Tests\Modules\Cms\Helpers\PostTestHelper;
use Tests\TestCase;

class PostUpdateTest extends FeatureTestCase
{
    #[DataProvider('authorizeEditPage')]
    public function test_authorize_edit_page($user, $created_by, $status)
    {
        $item = Post::factory()->create([
            'created_by' => $created_by
        ]);

        $response = $this->actingAs($this->users[$user])
            ->get(route('backend.post.edit', $item->id));

        $response->assertStatus($status);
    }

    #[DataProvider('authorizeUpdateAction')]
    public function test_authorize_create_action($user, $created_by, $status)
    {
        $item = Post::factory()->create([
            'created_by' => $created_by
        ]);

        $policy = new PostPolicy();
        $result = $policy->update($this->users[$user], $item);

        $this->assertSame($result, $status);
    }

    #[DataProviderExternal(PostTestHelper::class, 'invalidPostData')]
    public function test_validate_update_action($invalidData, $invalidFields, $validFields)
    {
        $item = Post::factory()->create();
        PostTestHelper::prepareTerms();
        $fromUrl = route('backend.post.edit', $item->id);

        $response = $this
            ->actingAs($this->users['admin'])
            ->from($fromUrl)
            ->put(route('backend.post.update', $item->id), $invalidData);

        $response
            ->assertValid($validFields)
            ->assertInvalid($invalidFields)
            ->assertRedirect($fromUrl);
    }

    #[DataProviderExternal(PostTestHelper::class, 'postDataProvider')]
    public function test_update_action($hasTerms)
    {
        $item = Post::factory()->create();
        $terms = PostTestHelper::prepareTerms();
        $data = PostTestHelper::postData($terms, $hasTerms);

        $response = $this->actingAs($this->users['admin'])
            ->from(route('backend.post.edit', $item->id))
            ->put(route('backend.post.update', $item->id), $data->all());

        $response
            ->assertSessionHasNoErrors();

        $this->assertSame(1, Post::count());
        $item = Post::latest('id')->first();

        $response->assertRedirect(route('backend.post.edit', $item->id));
        PostTestHelper::assertSameObject($data->all(), $item, $hasTerms);
    }

    public static function authorizeEditPage()
    {
        return [
            'admin' => ['admin', 2, 200],
            'nhanVien - own' => ['nhanVien', 2, 200],
            'nhanVien' => ['nhanVien', 3, 403],
            'marketing' => ['marketing', 2, 200],
            //'user' => ['user', 2, 403],
        ];
    }

    public static function authorizeUpdateAction()
    {
        return [
            'admin' => ['admin', 2, true],
            'nhanVien - own' => ['nhanVien', 2, true],
            'nhanVien' => ['nhanVien', 3, false],
            'marketing' => ['marketing', 2, true],
            //'user' => ['user', 2, false],
        ];
    }
}
