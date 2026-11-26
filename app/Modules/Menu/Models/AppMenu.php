<?php
namespace App\Modules\Menu\Models;

use App\Modules\Auth\Models\User;
use Illuminate\Support\Facades\Auth;

class AppMenu
{
    public array $items = [];
    public string $name;

    public function __construct($name)
    {
        $this->name = $name;
    }

    public static function make(string $name): self
    {
        return new static($name);
    }

    public function items()
    {
        return $this->items;
    }

    public function addItem($item): self
    {
        $this->items[] = $item;

        return $this;
    }

    public function addItems(array $items): self
    {
        $this->items = array_merge($this->items, $items);

        return $this;
    }

    public function sort(): self
    {
        $this->sortItems($this->items);

        return $this;
    }

    private function sortItems(&$items)
    {
        usort($items, function($f, $s) {
            // spaceship operator https://wiki.php.net/rfc/combined-comparison-operator
            return $f->order <=> $s->order;
        });

        foreach ($items as $item) {
            if ($item->hasChildren()) {
                $this->sortItems($item->children);
            }
        }
    }

    public function setActive(): self
    {
        foreach ($this->items as $item) {
            $item->setActive();
        }

        return $this;
    }

    public function filterPermission(): self
    {
        /** @var User $user */
        $user = Auth::user();

        if ($user && $user->isMasterAdmin()) {
            return $this;
        }

        $this->items = collect($this->items)->filter(function ($item) use ($user) {
            $allow = $item->checkPermission($user);

            if ($allow && $item->hasChildren()) {
                $this->filterChildrenPermission($user, $item);
            }

            return $allow;
        })->values()->all();

        return $this;
    }

    private function filterChildrenPermission($user, $item)
    {
        $item->children = collect($item->children)->filter(function ($child) use ($user) {
            $allow = $child->checkPermission($user);

            if ($allow && $child->hasChildren()) {
                $this->filterChildrenPermission($user, $child);
            }

            return $allow;
        })->values()->all();
    }
}