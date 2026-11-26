<?php
namespace App\ViewModels\Components;

class BreadcrumbItem
{
    public function __construct(
        public string $title,
        public ?string $url = null
    ) { }
}