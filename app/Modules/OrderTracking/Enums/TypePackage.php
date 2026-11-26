<?php
namespace App\Modules\OrderTracking\Enums;
use App\Modules\Core\Enums\Contracts\HasLabel;
use App\Modules\Core\Enums\Traits\InteractWithEnum;

enum TypePackage: string implements HasLabel
{
    use InteractWithEnum;
    
    case carton = 'carton';
    case thungxop = 'thungxop';
    case bao = 'bao';
    case ballet = 'ballet';

    public function getLabel(): string
    {
        return match ($this) {
            self::carton => __('Carton'),
            self::thungxop => __('Thùng Xốp'),
            self::bao => __('Bao'),
            self::ballet => __('Ballet'),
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