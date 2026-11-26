<?php

namespace App\Modules\OrderTracking\Enums;

use App\Modules\Core\Enums\Contracts\HasLabel;
use App\Modules\Core\Enums\Traits\InteractWithEnum;

enum TinhTrangTuVan: string implements HasLabel
{
    use InteractWithEnum;

    case dangtiepcan = 'dangtiepcan';
    case chuaphanhoi = 'chuaphanhoi';
    case dangtuvan = 'dangtuvan';
    case datuvan = 'datuvan';
    case chuatuvan = 'chuatuvan';
    case dangtuongtac = 'dangtuongtac';
    case cokhanangchot = 'cokhanangchot';
    case dachot = 'dachot';

    public function getLabel(): string
    {
        return match ($this) {
            self::dangtiepcan => __('Đang tiếp cận'),
            self::chuaphanhoi => __('Khách chưa phản hồi'),
            self::dangtuvan => __('Đang tư vấn/ Báo giá dịch vụ'),
            self::datuvan => __('Đã tư vấn'),
            self::chuatuvan => __('Chưa tư vấn'),
            self::dangtuongtac => __('Vẫn đang tương tác khách'),
            self::cokhanangchot => __('Có khả năng chốt'),
            self::dachot => __('Đã chốt'),
        };
    }

    public static function options(): array
    {
        return array_map(
            fn ($case) => ['value' => $case->name, 'label' => $case->getLabel()],
            self::cases()
        );
    }
}
