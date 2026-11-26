<?php

namespace Tests\Modules\Cms;

use App\Modules\Cms\Models\Post;
use App\Modules\Cms\Policies\PostPolicy;
use App\Modules\Cms\Services\PostCommand;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Feature\FeatureTestCase;
use Tests\TestCase;

class PostDeleteTest extends FeatureTestCase
{
    private $policy;
    private $command;

    public function setUp(): void
    {
        parent::setUp();

        $this->policy = new PostPolicy();
        $this->command = new PostCommand();
    }

    #[DataProvider('authorizeDeleteAction')]
    public function test_authorize_delete_action($user, $created_by, $status)
    {
        $item = Post::factory()->create([
            'created_by' => $created_by
        ]);
        $result = $this->policy->delete($this->users[$user], $item);

        $this->assertSame($result, $status);
    }

    public function test_delete_action()
    {
        $item = Post::factory()->create();

        $response = $this
            ->actingAs($this->users['admin'])
            ->delete(route('backend.post.destroy', $item->id));

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('backend.post.index'));

        $item->refresh();
        $this->assertSoftDeleted($item);
        $this->assertSame(Post::count(), 0);
        $this->assertDatabaseCount('posts', 1);
    }

    public function test_restore_action()
    {
        $item = Post::factory()->create();
        $item->delete();

        $fromUrl = route('backend.post.edit', $item->id);

        $response = $this
            ->actingAs($this->users['admin'])
            ->from($fromUrl)
            ->put(route('backend.post.restore', $item->id));

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect($fromUrl);

        $item->refresh();
        $this->assertNotSoftDeleted($item);
        $this->assertSame(Post::count(), 1);
        $this->assertDatabaseCount('posts', 1);
    }

    public function test_force_delete_action()
    {
        $item = Post::factory()->create();
        $item->delete();

        $fromUrl = route('backend.post.edit', $item->id);

        $response = $this
            ->actingAs($this->users['admin'])
            ->from($fromUrl)
            ->delete(route('backend.post.destroy', $item->id));

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('backend.post.index'));

        $this->assertModelMissing($item);
        $this->assertSame(Post::count(), 0);
        $this->assertDatabaseCount('posts', 0);
    }

    public function test_bulk_delete_action()
    {
        $items = Post::factory(3)->create();

        $response = $this
            ->actingAs($this->users['admin'])
            ->from(route('backend.post.index'))
            ->post(route('backend.post.bulk_delete'), [ 'ids' => $items->pluck('id')->all() ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('backend.post.index'));

        $items->each(function($item) {
            $item->refresh();
            $this->assertSoftDeleted($item);
        });
        $this->assertSame(Post::count(), 0);
        $this->assertDatabaseCount('posts', 3);
    }

    public function test_bulk_restore_action()
    {
        $items = Post::factory(3)->trashed()->create();

        $response = $this
            ->actingAs($this->users['admin'])
            ->from(route('backend.post.index'))
            ->post(route('backend.post.bulk_restore'), [ 'ids' => $items->pluck('id')->all() ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('backend.post.index'));

        $items->each(function($item) {
            $item->refresh();
            $this->assertNotSoftDeleted($item);
        });
        $this->assertSame(Post::count(), 3);
        $this->assertDatabaseCount('posts', 3);
    }

    public function test_bulk_force_delete_action()
    {
        $items = Post::factory(3)->trashed()->create();

        $response = $this
            ->actingAs($this->users['admin'])
            ->from(route('backend.post.index'))
            ->post(route('backend.post.bulk_force_delete'), [ 'ids' => $items->pluck('id')->all() ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('backend.post.index'));

        $items->each(function($item) {
            $this->assertModelMissing($item);
        });
        $this->assertSame(Post::count(), 0);
        $this->assertDatabaseCount('posts', 0);
    }

    public function test_service_delete()
    {
        $item = Post::factory()->create();
        $this->command->delete($item);

        $this->assertSoftDeleted($item);
        $this->assertSame(Post::count(), 0);
        $this->assertDatabaseCount('posts', 1);
    }

    public function test_service_restore()
    {
        $item = Post::factory()->create();
        $item->delete();
        $this->command->restore($item);

        $item->refresh();
        $this->assertNotSoftDeleted($item);
        $this->assertSame(Post::count(), 1);
        $this->assertDatabaseCount('posts', 1);
    }

    public function test_service_force_delete()
    {
        $item = Post::factory()->create();
        $item->delete();
        $this->command->delete($item);

        $this->assertModelMissing($item);
        $this->assertSame(Post::count(), 0);
        $this->assertDatabaseCount('posts', 0);
    }

    public function test_service_bulk_delete()
    {
        $items = Post::factory(3)->create();
        $this->command->bulkDelete($items->pluck('id')->all());

        $items->each(function($item) {
            $item->refresh();
            $this->assertSoftDeleted($item);
        });
        $this->assertSame(Post::count(), 0);
        $this->assertDatabaseCount('posts', 3);
    }

    public function test_service_bulk_restore()
    {
        $items = Post::factory(3)->trashed()->create();
        $this->command->bulkRestore($items->pluck('id')->all());

        $items->each(function($item) {
            $item->refresh();
            $this->assertNotSoftDeleted($item);
        });
        $this->assertSame(Post::count(), 3);
        $this->assertDatabaseCount('posts', 3);
    }

    public function test_service_bulk_force_delete()
    {
        $items = Post::factory(3)->trashed()->create();
        $this->command->bulkForceDelete($items->pluck('id')->all());

        $items->each(function($item) {
            $this->assertModelMissing($item);
        });
        $this->assertSame(Post::count(), 0);
        $this->assertDatabaseCount('posts', 0);
    }

    public static function authorizeDeleteAction()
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
