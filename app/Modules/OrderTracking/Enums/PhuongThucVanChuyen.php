<?php
namespace App\Modules\OrderTracking\Enums;

use App\Modules\Core\Enums\Contracts\HasLabel;
use App\Modules\Core\Enums\Traits\InteractWithEnum;

enum PhuongThucVanChuyen: string implements HasLabel
{
    use InteractWithEnum;

    case air = 'air';
    case sea = 'sea';
    case trucking = 'trucking';

    public function getLabel(): string
    {
        return match ($this) {
            self::air => __('AIR'),
            self::sea => __('SEA'),
            self::trucking => __('TRUCKING'),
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