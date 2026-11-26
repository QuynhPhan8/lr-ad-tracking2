<?php
namespace App\ViewModels\TableComponent;

class Action
{
    public string $type;

    public string $route;

    public array $routeParams;

    public string $icon;

    public string $title;

    public bool $requireConfirm;

    public string $confirmTitle;

    public string $confirmItemTitle;

    public static function make()
    {
        return new self();
    }


}