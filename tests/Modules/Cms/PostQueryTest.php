<?php

namespace Tests\Modules\Cms;

use App\Modules\Cms\Models\Post;
use App\Modules\Cms\Services\PostQuery;
use App\Modules\Core\Models\ValueObjects\SelectOption;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Testing\Assert;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Feature\FeatureTestCase;
use Tests\Modules\Cms\Helpers\PostTestHelper;
use Tests\TestCase;

class PostQueryTest extends FeatureTestCase
{
    // hàm setup để chuẩn bị data test
    public function setUp() : void
    {
        parent::setUp();

        PostTestHelper::prepareTerms();

        // nên gán cụ thể id thì nên khi tạo data gán id, tránh trường hợp truncate data thì id sẽ tăng dần
        $item1 = Post::factory()->create([
            'id' => 1,
            'created_by' => 1,
            'title' => 'test',
            'created_at' => '2024-07-20'
        ]);

        $item2 = Post::factory()->create([
            'id' => 2,
            'created_by' => 2,
            'title' => 'Item 2',
            'created_at' => '2024-07-20'
        ]);

        $item3 = Post::factory()->create([
            'id' => 3,
            'created_by' => 2,
            'title' => 'Item 3',
            'created_at' => '2024-07-20'
        ]);

        $item4 = Post::factory()->create([
            'id' => 4,
            'created_by' => 2,
            'title' => 'Item 4',
            'created_at' => '2024-06-20'
        ]);

        $item5 = Post::factory()->create([
            'id' => 5,
            'created_by' => 2,
            'title' => 'Item 5'
        ]);

        $item5->delete();

        $item1->terms()->sync([1, 3]);
        $item2->terms()->sync([2, 4]);
        $item3->terms()->sync([1, 3]);
        $item4->terms()->sync([2, 4]);
    }

    #[DataProvider('filters')]
    public function test_query_list($filter, $sort, $expected): void
    {
        $this->actingAs($this->users['admin']);

        $params = collect($filter);

        $request = collect()
            ->when($params->get('search'), fn ($collection, $search) => $collection->put('search', $search))
            ->when($params->get('status'), fn ($collection, $status) => $collection->put('status', $status))
            ->when($params->get('trash'), fn ($collection, $trash) => $collection->put('trash', $trash))
            ->put('filter', $params->except(['search', 'status', 'trash']))
            ->put('sort', $sort)
            ->all();

        $service = new PostQuery();
        $result = $service->getList($request);

        $this->assertSame($expected, collect($result->items())->pluck('id')->toArray());
    }

    public static function test_can_get_created_months()
    {
        $service = new PostQuery();
        $result = $service->getCreatedMonths();

        $date1 = Carbon::create(2024, 7, 1);
        $date2 = Carbon::create(2024, 6, 1);

        $expected = [
            new SelectOption(__('Tất cả các ngày')),
            new SelectOption(Str::ucfirst($date1->monthName).'-'.$date1->year, '202407'),
            new SelectOption(Str::ucfirst($date2->monthName).'-'.$date2->year, '202406'),
        ];

        Assert::assertEquals($expected, $result);
    }

    public static function filters()
    {
        $search = 'test';
        $category = 1;
        $tag = 3;

        yield 'search' => [
            [ 'search' => $search ],
            [],
            [1],
        ];

        yield 'category' => [
            [ 'category' => $category, ],
            [],
            [3, 1],
        ];

        yield 'tag' => [
            [ 'tag' => $tag, ],
            [],
            [3, 1],
        ];

        yield 'month' => [
            ['month' => '202406'],
            [],
            [4],
        ];

        yield 'trash only' => [
            ['trash' => true],
            [],
            [5],
        ];

        yield 'create by' => [
            ['user' => 1],
            [],
            [1],
        ];

        yield 'and' => [
            [ 'search' => $search, 'category' => $category, 'tag' => $tag, ],
            [],
            [1],
        ];

        yield 'sort by title asc' =>[
            [],
            ['by' => 'title', 'order' => 'asc'],
            [2, 3, 4, 1]
        ];

        yield 'sort by title desc' =>[
            [],
            ['by' => 'title', 'order' => 'desc'],
            [1, 4, 3, 2]
        ];

        yield 'sort not allow' =>[
            [],
            ['by' => 'title2'],
            [4, 3, 2, 1]
        ];
    }
}
