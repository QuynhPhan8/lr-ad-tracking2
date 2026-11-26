<?php
namespace App\Modules\OrderTracking\Enums;

use App\Modules\Core\Enums\Contracts\HasLabel;
use App\Modules\Core\Enums\Traits\InteractWithEnum;

enum LoaiKhachHang: string implements HasLabel
{
    use InteractWithEnum;
    
    case cu = 'cu';
    case moi = 'moi';
    case vip = 'vip';

    public function getLabel(): string
    {
        return match ($this) {
            self::cu => __('Cũ'),
            self::moi => __('Mới'),
            self::vip => __('VIP'),
        };
    }

    public static function options(): array
    {
        return array_map(
            fn($case) => ['label' => $case->getLabel(),'value' => $case->name],
            self::cases()
        );
    }
}