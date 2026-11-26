<?php

namespace App\Http\Controllers;

use F9Web\ApiResponseHelpers;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

abstract class Controller
{
    use ApiResponseHelpers, AuthorizesRequests;

    protected function makeEditPageTitle($resourceName, $itemName)
    {
        return __('Sửa :name', [ "name" => __($resourceName) ]).' "'.$itemName.'"';
    }

    protected function makeCreatePageTitle($resourceName)
    {
        return __('Thêm mới :name', [ "name" => __($resourceName) ]);
    }
}
