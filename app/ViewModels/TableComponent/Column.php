<?php

namespace App\ViewModels\TableComponent;

class Column
{
    public string $type;

    public ?string $label;

    public string $name;

    public bool $sortable;

    public bool $sticky;

    public string $display;

    public string $class;

    public string $align;

    public bool $mobile;

    public bool $html;

    public bool $hidden;

    public string $width;

    public int $colspan;

    public int $rowspan;

    public bool $nowrap;

    public string $headerClass;

    public static function make(string $name, ?string $label = null): Column
    {
        return new self($name, $label);
    }

    public static function makeActions(?string $label = null): Column
    {
        return new self('actions', $label);
    }

    public function __construct(string $name = '', ?string $label = null)
    {
        $this->name = $name;
        $this->label = $label;
    }

    public function type($type)
    {
        $this->type = $type;

        return $this;
    }

    public function sortable()
    {
        $this->sortable = true;

        return $this;
    }

    public function sticky()
    {
        $this->sticky = true;

        return $this;
    }

    public function display($value)
    {
        $this->display = $value;

        return $this;
    }

    public function class($value)
    {
        $this->class = $value;

        return $this;
    }

    public function align($value)
    {
        $this->align = $value;

        return $this;
    }

    public function mobile($value = true)
    {
        $this->mobile = $value;

        return $this;
    }

    public function html()
    {
        $this->html = true;

        return $this;
    }

    public function hidden()
    {
        $this->hidden = true;

        return $this;
    }

    public function width($value)
    {
        $this->width = $value;

        return $this;
    }

    public function colspan($value)
    {
        $this->colspan = $value;

        return $this;
    }

    public function rowspan($value)
    {
        $this->rowspan = $value;

        return $this;
    }

    public function nowrap($value = true)
    {
        $this->nowrap = $value;

        return $this;
    }

    public function headerClass($value)
    {
        $this->headerClass = $value;

        return $this;
    }
}
