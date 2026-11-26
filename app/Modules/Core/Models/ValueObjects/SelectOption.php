<?php
namespace App\Modules\Core\Models\ValueObjects;

class SelectOption
{
    public function __construct(
        public string $label = '',
        public string $value = '',
    ) { }

    public function toArray()
    {
        return (array) $this;
    }

    public static function make(string $label = '', string $value = '')
    {
        return new static($label, $value);
    }

    public static function makeAsArray(string $label = '', string $value = '')
    {
        return (new static($label, $value))->toArray();
    }
}