<?php

namespace Tests\Modules\Taxonomy;

use App\Modules\Taxonomy\Models\Term;
use App\Modules\Taxonomy\Services\TermService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class TermQueryTest extends TaxonomyTestCase
{
    private $termService;

    public function setUp(): void
    {
        parent::setUp();

        Term::factory()->create(['id' => 1, 'name' => 'Term 1', 'type' => 'test-category']);
        Term::factory()->create(['id' => 2, 'name' => 'Term 2', 'type' => 'test-category']);
        Term::factory()->create(['id' => 3, 'name' => 'Term 3', 'type' => 'test-tag']);
        Term::factory()->create(['id' => 4, 'name' => 'A Term 4', 'type' => 'test-tag']);

        Term::factory()->create(['id' => 5, 'name' => 'Child Term 1', 'type' => 'test-category', 'parent_id' => 1]);
        Term::factory()->create(['id' => 6, 'name' => 'Child Term 2', 'type' => 'test-category', 'parent_id' => 1]);

        $this->termService = $this->app->make(TermService::class);
    }

    #[DataProvider('query_provider')]
    public function test_get_list($type, $filter, $expected): void
    {
        $request = $filter;
        $result = $this->termService->getList($type, $request);

        $this->assertEquals($expected, $result->pluck('id')->all());
    }

    public function test_get_list_as_tree()
    {
        $result = $this->termService->getList('test-category', []);
        $this->assertEquals([
            'Term 1',
            '— Child Term 1',
            '— Child Term 2',
            'Term 2',
        ], $result->pluck('name')->all());
    }

    #[DataProvider('get_as_options_input')]
    public function test_get_as_options($input, $expected)
    {
        $result = $this->termService->getAsOptions(
            $input['type'],
            $input['hasPlaceholder'],
            $input['exclude'],
        );

        $this->assertEquals($expected, $result->all());
    }

    public function test_search_as_options()
    {
        $result = $this->termService->searchAsOptions('test-tag', '4');

        $this->assertEquals([
            ['value' => 4, 'label' => 'A Term 4'],
        ], $result->all());
    }

    /*=============================================
    =            helpers            =
    =============================================*/
    public static function query_provider()
    {
        return [
            'all categories' => [
                'test-category', // type
                [], // filter
                [1, 5, 6, 2], // result
            ],
            'all tags' => [
                'test-tag', // type
                [], // filter
                [4, 3], // result
            ],
            'search tag' => [
                'test-tag', // type
                ['search' => '4'], // filter
                [4], // result
            ]
        ];
    }

    public static function get_as_options_input()
    {
        return[
            'categories' => [
                [
                    'type' => 'test-category',
                    'hasPlaceholder' => true,
                    'exclude' => null,
                ],
                [
                    ['label' => '-- Chọn Chuyên mục --', 'value' => ''],
                    ['label' => 'Term 1', 'value' => 1],
                    ['label' => '— Child Term 1', 'value' => 5],
                    ['label' => '— Child Term 2', 'value' => 6],
                    ['label' => 'Term 2', 'value' => 2],
                ]
            ],
            'tags' => [
                [
                    'type' => 'test-tag',
                    'hasPlaceholder' => true,
                    'exclude' => null,
                ],
                [
                    ['label' => '-- Chọn Tag --', 'value' => ''],
                    ['label' => 'A Term 4', 'value' => 4],
                    ['label' => 'Term 3', 'value' => 3],
                ]
            ],
            'categories with exclude' => [
                [
                    'type' => 'test-category',
                    'hasPlaceholder' => true,
                    'exclude' => 1,
                ],
                [
                    ['label' => '-- Chọn Chuyên mục --', 'value' => ''],
                    ['label' => 'Term 2', 'value' => 2],
                ]
            ],
        ];
    }
}
