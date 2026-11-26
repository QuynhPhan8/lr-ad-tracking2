<?php
namespace App\Modules\OrderTracking\Enums;

use App\Modules\Core\Enums\Contracts\HasLabel;
use App\Modules\Core\Enums\Traits\InteractWithEnum;

enum ThongTinNguoiEnums: string implements HasLabel
{
    use InteractWithEnum;
    
    case admin = 'admin';
    case khachHang = 'khachHang';

    public function getLabel(): string
    {
        return match ($this) {
            self::admin => __('admin'),
            self::khachHang => __('khách Hàng'),
        };
    }

    public static function options(): array
    {
        return array_map(
            fn($case) => ['value' => $case->name, 'label' => $case->getLabel()],
            self::cases()
        );
    }
}