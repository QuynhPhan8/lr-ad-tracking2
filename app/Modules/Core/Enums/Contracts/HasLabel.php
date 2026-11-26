<?php
namespace App\Modules\Core\Enums\Contracts;

interface HasLabel {
    public function getLabel(): string;
}