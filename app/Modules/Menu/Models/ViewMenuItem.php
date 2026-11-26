<?php

namespace App\Modules\Menu\Models;

class ViewMenuItem
{
    public $id;
    public $title;
    public $type;
    public $link;
    public $level;
    public $parent_id;
    public $children = [];
    public $order;
    public $menu_id;
    public $link_disabled;
    public $css_class;
    public $url;
    public $target_blank;

    public function __construct()
    {

    }

    public static function fromModel(MenuItem $item)
    {
        $viewMenuItem = new ViewMenuItem();
        $viewMenuItem->id = $item->id;
        $viewMenuItem->title = $item->title;
        $viewMenuItem->type = $item->type;
        $viewMenuItem->link = $item->link;
        $viewMenuItem->level = $item->level;
        $viewMenuItem->parent_id = $item->parent_id;
        $viewMenuItem->order = $item->order;
        $viewMenuItem->menu_id = $item->menu_id;
        $viewMenuItem->link_disabled = $item->link_disabled;
        $viewMenuItem->css_class = $item->css_class;
        $viewMenuItem->target_blank = $item->target_blank;

        return $viewMenuItem;
    }

    public function children()
    {
        return $this->children;
    }

    public function hasChildren()
    {
        return count($this->children) > 0;
    }

    public function url()
    {
        if ($this->type == 'custom') {
            return $this->link;
        }

        $typeClass = config('site.menu_types.'. $this->type);

        if (!class_exists($typeClass)) {
            return $this->link;
        }

        return $typeClass::getUrl($this->link);
    }
}