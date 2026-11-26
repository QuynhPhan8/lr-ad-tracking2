<?php
namespace Tests\Feature;

use App\Modules\Auth\Models\User;
use Tests\TestCase;

class FeatureTestCase extends TestCase
{
    protected $users;

    public function setUp(): void
    {
        parent::setUp();
        $this->prepareAuth();
    }

    public function prepareAuth()
    {
        /**
         * Sau mỗi test case bảng users sẽ bị truncate
         * làm cho user mới có id tăng lên dần
         * đến khi id = 16 là master admin (trong config/site.php)
         * làm cho các case test phân quyền chạy không đúng
         * --> đặt id khi tạo user để không bị thay đổi sau mỗi test case
         */
        $admin = User::factory()->create(['id' => 1]);
        $admin->assignRole('admin');

        $nhanVien = User::factory()->create(['id' => 2]);
        $nhanVien->assignRole('nhan-vien');

        $marketing = User::factory()->create(['id' => 3]);
        $marketing->assignRole('marketing');

        $user = User::factory()->create(['id' => 4]);

        $this->users = [
            'admin' => $admin,
            'nhanVien' => $nhanVien,
            'marketing' => $marketing,
            'user' => $user,
        ];
    }
}