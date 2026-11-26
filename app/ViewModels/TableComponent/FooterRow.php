<?php
namespace App\ViewModels\TableComponent;

class FooterRow
{
    public string $name;
    public string $label;
    public string $labelClass;
    public string $classes;

    public static function make(string $name, string $label = '')
    {
        return (new self())
            ->name($name)
            ->label($label);
    }

    public function name(string $value): self
    {
        $this->name = $value;
        return $this;
    }

    public function label(string $value): self
    {
        $this->label = $value;
        return $this;
    }

    public function labelClass(string $value): self
    {
        $this->labelClass = $value;
        return $this;
    }

    public function classes(string $value): self
    {
        $this->classes = $value;
        return $this;
    }
}