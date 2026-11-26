<?php
namespace App\Modules\Taxonomy;

use App\Modules\Taxonomy\Models\TaxonomyItem;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Str;

class Taxonomy
{
    public static array $taxonomies = [];

    public static function registerTaxonomy(string $name, array $config)
    {
        return tap(new TaxonomyItem(), function ($item) use ($name, $config) {
            $item->name = $name;
            $item->singular_label = $config['singular_label'] ?? Str::snake($name, ' ');
            $item->plural_label = $config['plural_label'] ?? Str::plural($item->singular_label);
            $item->parent_label = $config['parent_label'] ?? '';
            $item->rewrite = $config['rewrite'] ?? Str::kebab($name);
            $item->hierarchical = $config['hierarchical'] ?? false;
            $item->hasColor = $config['has_color'] ?? false;
            $item->hasSlug = $config['has_slug'] ?? false;
            $item->hasDisplayOrder = $config['has_display_order'] ?? false;
            $item->permission = $config['permission'] ?? '';

            static::$taxonomies[$name] = $item;
        });
    }

    public static function getTaxonomy(string $name): ?TaxonomyItem
    {
        return static::$taxonomies[$name] ?? null;
    }

    public static function getTaxonomyOrFail(string $name)
    {
        $taxonomy = static::$taxonomies[$name] ?? null;

        if (!$taxonomy) {
            throw new ModelNotFoundException("Taxonomy [{$name}] does not exist.");
        }

        return $taxonomy;
    }
}