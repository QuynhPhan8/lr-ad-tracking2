<?php
namespace App\Modules\OrderTracking\Enums;

use App\Modules\Core\Enums\Contracts\HasLabel;
use App\Modules\Core\Enums\Traits\InteractWithEnum;

enum UnitGood: string implements HasLabel
{
    use InteractWithEnum;
    
    case pcs = 'pcs';
    case bag = 'bag';
    case box = 'box';
    case jar = 'jar';
    case set = 'set';

    public function getLabel(): string
    {
        return match ($this) {
            self::pcs => __('Pcs'),
            self::bag => __('Bag'),
            self::box => __('Box'),
            self::jar => __('Jar'),
            self::set => __('Set'),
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