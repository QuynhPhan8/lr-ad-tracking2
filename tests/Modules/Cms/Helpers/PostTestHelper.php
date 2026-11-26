<?php
namespace Tests\Modules\Cms\Helpers;

use App\Modules\Cms\Enums\PostStatus;
use App\Modules\Taxonomy\Models\Term;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Testing\Assert;

class PostTestHelper
{
    public static function prepareTerms()
    {
        $term1 = Term::factory()->create(['id' => 1, 'name' => 'Term 1', 'type' => 'category']);
        $term2 = Term::factory()->create(['id' => 2, 'name' => 'Term 2', 'type' => 'category']);
        $term3 = Term::factory()->create(['id' => 3, 'name' => 'Term 3', 'type' => 'tag']);
        $term4 = Term::factory()->create(['id' => 4, 'name' => 'Term 4', 'type' => 'tag']);

        return Term::all();
    }

    public static function postData($terms = null, $hasTerms = true)
    {
        $data = collect([
            'title' => 'title',
            'slug' => null,
            'excerpt' => 'excerpt',
            'content' => 'content',
            'image' => '/img.jpg',
            'published_at' => now(),
            'post_status' => PostStatus::Publish->value,
        ]);

        if ($hasTerms) {
            $data->put('category_id', $terms?->where('type', 'category')->first()?->id);
            $data->put('category_ids', $terms?->where('type', 'category')->pluck('id')->toArray());
            $data->put('tag_ids', $terms?->where('type', 'tag')->toOptions());
        }

        return $data;
    }

    public static function invalidPostData()
    {
        $data = self::postData();

        return [
            'empty' => [
                [], //data
                ['title'], // invalid
                [], // valid
            ],
            'post_status' => [
                $data->put('post_status', 'abc')->all(), //data
                ['post_status'], // invalid
                $data->except('post_status')->keys()->all(), // valid
            ]
        ];
    }

    public static function postDataProvider()
    {
        return [
            'has terms' => [true],
            'no terms' => [false],
        ];
    }

    public static function assertSameObject($data, $model, $hasTerms = true)
    {
        Assert::assertSame($data['title'], $model->title);
        Assert::assertSame($data['title'], $model->slug); //slug tự tạo theo title
        Assert::assertSame($data['excerpt'], $model->excerpt);
        Assert::assertSame($data['content'], $model->content);
        Assert::assertSame($data['image'], $model->image);
        Assert::assertSame($data['published_at']->formatDateTime(), $model->published_at->formatDateTime());
        Assert::assertSame($data['post_status'], $model->post_status->value);

        if ($hasTerms) {
            Assert::assertSame($data['category_id'], $model->category_id);
            Assert::assertSame($data['category_ids'], $model->categories->pluck('id')->toArray());
            Assert::assertSame(Arr::pluck($data['tag_ids'], 'value'), $model->tags->pluck('id')->toArray());
        }
    }
}