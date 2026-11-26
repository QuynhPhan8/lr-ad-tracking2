<?php

namespace App\ViewModels\TableComponent;

class FilterItem
{
    public string $name;

    public string $label;

    public string $type;

    public array $options;

    public string $placeholder;

    public string $optionValue;

    public string $optionLabel;

    public bool $autocomplete = false;

    public string $searchUrl = '';

    public bool $multiple = false;

    public int $colspan = 1;

    public static function make(string $type = 'text', string $name = ''): FilterItem
    {
        return new self($type, $name);
    }

    public function __construct(string $type = 'text', string $name = '')
    {
        $this->type = $type;
        $this->name = $name;
        $this->placeholder = '';
    }

    public function label($value)
    {
        $this->label = $value;
        return $this;
    }

    public function placeholderAsLabel()
    {
        $this->placeholder = __('general.option_placeholder', ["name" => $this->label ]);

        return $this;
    }

    public function options($value)
    {
        $this->options = collect($value)->all();

        return $this;
    }

    public function placeholder($value)
    {
        $this->placeholder = $value;

        return $this;
    }

    public function optionValue($value)
    {
        $this->optionValue = $value;

        return $this;
    }

    public function optionLabel($value)
    {
        $this->optionLabel = $value;

        return $this;
    }

    public function autocomplete($value = true)
    {
        $this->autocomplete = $value;

        return $this;
    }

    public function searchUrl($value)
    {
        $this->searchUrl = $value;

        return $this;
    }

    public function multiple($value = true)
    {
        $this->multiple = $value;

        return $this;
    }

    public function colspan(int $value)
    {
        $this->colspan = $value;

        return $this;
    }
}
