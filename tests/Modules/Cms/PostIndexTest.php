<?php

namespace Tests\Modules\Cms;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Feature\FeatureTestCase;
use Tests\TestCase;

class PostIndexTest extends FeatureTestCase
{
    public function test_can_view_index()
    {
        $response = $this->actingAs($this->users['admin'])
            ->get(route('backend.post.index'));

        $response->assertStatus(200); // hàm kiểm tra kết quả
    }

    // khi muốn test nhiều bộ data cho test case
    #[DataProvider('authorizeIndex')] // đưa bộ data vào test case
    public function test_authorize_view_index($user, $status)
    {
        $response = $this->actingAs($this->users[$user])
            ->get(route('backend.post.index'));
        $response->assertStatus($status);
    }

    /*=============================================
    =            Helper            =
    =============================================*/
    public static function authorizeIndex()
    {
        return [
            'admin' => ['admin', 200],
            //'user' => ['user', 403],
            'nhanVien' => ['nhanVien', 200],
            'marketing' => ['marketing', 200],
        ];
    }
}
