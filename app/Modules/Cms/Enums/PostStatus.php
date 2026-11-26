<?php
namespace App\Modules\Cms\Enums;

use App\Modules\Core\Enums\Contracts\HasColor;
use App\Modules\Core\Enums\Contracts\HasLabel;
use App\Modules\Core\Enums\Traits\InteractWithEnum;

enum PostStatus: string implements HasLabel, HasColor
{
    use InteractWithEnum;

    case Publish = 'publish';
    case Draft = 'draft';

    public function getLabel(): string
    {
        return match ($this) {
            self::Publish => __('Đã xuất bản'),
            self::Draft => __('Nháp'),
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Publish => '#059669',
            self::Draft => '#64748b',
        };
    }
}