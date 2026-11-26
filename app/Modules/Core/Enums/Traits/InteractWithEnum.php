<?php
namespace App\Modules\Core\Enums\Traits;

use App\Modules\Core\Enums\Contracts\HasColor;
use App\Modules\Core\Enums\Contracts\HasLabel;
use Illuminate\Support\Arr;

trait InteractWithEnum
{
    public static function toOptions(bool $hasPlaceholder = false, string $placeholderLabel = '', mixed $placeholderValue = ''): array
    {
        $types = collect(self::cases());
        $hasColor = $types->first() instanceof HasColor;

        $options = $types->map(function (self $item) use ($hasColor) {
            $data = [
                'label' => $item instanceof HasLabel ? $item->getLabel() : $item->name,
                'value' => $item->value,
            ];

            if ($hasColor) {
                $data['color'] = $item->getColor();
            }

            return $data;
        });

        if ($hasPlaceholder) {
            $label = filled($placeholderLabel) ? $placeholderLabel : __('general.option');
            $placeholderData = [
                'label' => __('general.option_placeholder', ["name" => $label ]),
                'value' => $placeholderValue,
            ];

            if ($hasColor) {
                $placeholderData['color'] = '';
            }

            $options->prepend($placeholderData);
        }

        return $options->all();
    }

    /**
     * Get all ENUM names
     */
    public static function names(): array
    {
        return array_column(self::cases(), 'name');
    }

    /**
     * Get all ENUM values
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get all ENUM values => getLabel || names
     */
    public static function array(): array
    {
        $types = collect(self::cases());

        $options = $types->mapWithKeys(function ($item, $key) {
            return [$item->value => $item instanceof HasLabel ? $item->getLabel() : $item->name];
        });

        return $options->all();
    }

    public function toBadge()
    {
        $color = $this->getColor();
        $style = "--badge-bg:rgb({$color['50']});--badge-color:rgb({$color['600']});--tw-ring-color:rgba({$color['600']},0.1)";
        return '<span class="badge" style="'.$style.'">'.$this->getLabel().'</span>';
    }

    public function data()
    {
        $obj = ['value' => $this->value, 'name' => $this->name];
        $obj['label'] = $this instanceof HasLabel ? $this->getLabel() : $this->name;
        if ($this instanceof HasColor) {
            $obj['color'] = $this->getColor();
        }

        return $obj;
    }
}
