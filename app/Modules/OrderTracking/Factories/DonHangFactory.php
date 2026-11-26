<?php

namespace App\Modules\OrderTracking\Factories;

use App\Modules\Auth\Models\User;
use App\Modules\OrderTracking\Models\DiaDiem;
use App\Modules\OrderTracking\Models\DichVu;
use App\Modules\OrderTracking\Models\DoiTac;
use App\Modules\OrderTracking\Models\DonHang;
use App\Modules\OrderTracking\Models\KichThuocBox;
use App\Modules\OrderTracking\Models\ThongTinNguoi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Modules\OrderTracking\Models\DonHang>
 */
class DonHangFactory extends Factory
{
    protected $model = DonHang::class;

    public function definition(): array
    {
        $creator = User::query()->inRandomOrder()->value('id');
        $nguoiBanHang = ThongTinNguoi::query()->where('type', 'admin')->inRandomOrder()->value('id');
        $nguoiGui = ThongTinNguoi::query()->where('type', 'khachHang')->where('nguoi_gui', 1)->inRandomOrder()->value('id');
        $nguoiNhan = ThongTinNguoi::query()->where('type', 'khachHang')->where('nguoi_nhan', 1)->inRandomOrder()->value('id');
        $diaDiemIds = DiaDiem::pluck('id')->toArray();
        $diaDiemDen = fake()->randomElement($diaDiemIds);
        $dichVuIds = DichVu::pluck('id')->toArray();
        $dichVu = fake()->randomElement($dichVuIds);
        $doiTacIds = DoiTac::pluck('id')->toArray();
        $doiTac = fake()->randomElement($doiTacIds);

        $phu_thu_noi_bo = $this->faker->numberBetween(0, 100000);
        $phu_thu_doi_tac = $this->faker->numberBetween(0, 100000);
        $cuoc_lalamove_vn = $this->faker->numberBetween(0, 100000);
        $cuoc_lalamove_phil = $this->faker->numberBetween(0, 100000);
        $cuoc_ban = $this->faker->numberBetween(1000000, 5000000);
        $cuoc_dai_ly =0;
        $loi_nhuan = $cuoc_ban - $cuoc_dai_ly + $phu_thu_noi_bo - $phu_thu_doi_tac - $cuoc_lalamove_vn - $cuoc_lalamove_phil;
        return [
            'ngay_tao' => now(),
            'ten_mat_hang' => 'Food',
            'so_van_don_noi_bo' => $this->faker->bothify('AD########'),
            'so_van_don_chuyen_tiep' => $this->faker->bothify('HCM-####??'),
            'nguoi_ban_hang_id' => $nguoiBanHang,
            'nguoi_gui_id' => $nguoiGui,
            'nguoi_nhan_id' => $nguoiNhan,
            'gross_weight' => 0,
            'chargeable_weight' => $this->faker->numberBetween(1, 1000),
            'cuoc_ban' => $this->faker->numberBetween(10000, 500000),
            'cuoc_ban_le' => $this->faker->numberBetween(10000, 500000),
            'cuoc_dai_ly' => $this->faker->numberBetween(10000, 500000),
            'cuoc_den_bu' => $this->faker->numberBetween(10000, 500000),
            'cuoc_lalamove' => $this->faker->numberBetween(10000, 500000),
            'dia_diem_den_id' => $diaDiemDen,
            'dich_vu_id' => $dichVu,
            'doi_tac_id' => $doiTac,
            'da_nhan_hang' => $this->faker->boolean,
            'da_thanh_toan' => $this->faker->boolean,
            'da_thanh_toan_dai_ly' => $this->faker->boolean,
            'don_gia' => $this->faker->numberBetween(10000, 100000),
            'loi_nhuan' => $this->faker->numberBetween(10000, 100000),
            'created_by' => $creator,
            'updated_by' => $creator,
        ];
    }
}
