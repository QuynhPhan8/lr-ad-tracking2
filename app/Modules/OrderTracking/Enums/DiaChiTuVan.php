<?php
namespace App\Modules\OrderTracking\Enums;

use App\Modules\Core\Enums\Contracts\HasLabel;
use App\Modules\Core\Enums\Traits\InteractWithEnum;

enum DiaChiTuVan: string implements HasLabel
{
    use InteractWithEnum;
    
    case hcm = 'hcm';
    case hn = 'hn';

    public function getLabel(): string
    {
        return match ($this) {
            self::hcm => __('HCM'),
            self::hn => __('HN'),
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