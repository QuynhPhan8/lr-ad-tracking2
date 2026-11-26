<?php

namespace App\Console\Commands;

use App\Modules\OrderTracking\Models\DonHang;
use Illuminate\Console\Command;

class UpdateOrderProfit extends Command
{
    protected $signature = 'orders:update-profit';

    protected $description = 'Cập nhật lại lợi nhuận cho toàn bộ đơn hàng';

    public function handle()
    {
        $count = 0;

        DonHang::query()->chunkById(500, function ($items) use (&$count) {
            foreach ($items as $item) {
                // Chỉ xử lý đơn hàng có cước đại lý > 0
                if ($item->cuoc_dai_ly <= 0) {
                    continue;
                }

                $tongCuocBan = $item->cuoc_ban
                    + $item->cuoc_ban_le
                    + $item->phu_thu
                    - $item->giam_gia;

                $tongCuocBanVAT = $tongCuocBan
                    * (1 + ($item->vat ?? 0) / 100);

                // Lợi nhuận gộp
                $loiNhuanGop = $tongCuocBanVAT
                    - $item->cuoc_lalamove
                    - $item->cuoc_dai_ly
                    - $item->cuoc_den_bu;

                // Lợi nhuận sau khi trừ hoa hồng
                $loiNhuan = $loiNhuanGop
                    - ($item->thuong_hoa_hong ?? 0);

                // Tỷ suất lợi nhuận (%)
                $tySuatLoiNhuan = $tongCuocBanVAT > 0
                    ? round(($loiNhuanGop / $tongCuocBanVAT) * 100, 2)
                    : 0;

                $item->update([
                    'loi_nhuan_gop_tong' => $loiNhuanGop,
                    'loi_nhuan' => $loiNhuan,
                    'ty_suat_loi_nhuan' => $tySuatLoiNhuan,
                ]);

                $count++;
            }
        });

        $this->info("Đã cập nhật lợi nhuận cho {$count} đơn hàng.");

        return Command::SUCCESS;
    }
}