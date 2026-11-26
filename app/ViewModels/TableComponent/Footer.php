<?php
namespace App\ViewModels\TableComponent;

class Footer
{
    public array $rows;
    public int $labelColspan = 1;
    public string $labelClass;
    public bool $labelSticky = false;
    public string $labelAlign = '';
    public string $cellClass = '';
    public string $rowClass = '';

    public static function make(): self
    {
        return new self;
    }

    public function rows(array $rows): self
    {
        $this->rows = $rows;
        return $this;
    }

    public function labelColspan(int $value): self
    {
        $this->labelColspan = $value;
        return $this;
    }

    public function labelClass(string $value): self
    {
        $this->labelClass = $value;
        return $this;
    }

    public function labelSticky(): self
    {
        $this->labelSticky = true;
        return $this;
    }

    public function labelAlign(string $value): self
    {
        $this->labelAlign = $value;
        return $this;
    }

    public function rowClass(string $value): self
    {
        $this->rowClass = $value;
        return $this;
    }

    public function cellClass(string $value): self
    {
        $this->cellClass = $value;
        return $this;
    }
}