<?php
namespace App\Modules\Taxonomy\Models;

class TaxonomyItem
{
    public $name;
    public $singular_label;
    public $plural_label;
    public $parent_label;
    public $rewrite;
    public $hierarchical;
    public $hasColor;
    public $hasSlug;
    public $hasDisplayOrder;
    public $permission;
}