<?php
namespace App\Modules\Cms;

use App\Modules\Cms\Services\PostQuery;
use App\Modules\Menu\Models\AppMenu;
use App\Modules\Menu\Models\AppMenuItem;
use App\Modules\Taxonomy\Taxonomy;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\ServiceProvider;
use TorMorten\Eventy\Facades\Eventy;

class CmsServiceProvider extends ServiceProvider
{
    // public function register(): void
    // {
    //     Eventy::addAction('register_taxonomies', function () {
    //         Taxonomy::registerTaxonomy('tag', [
    //             'singular_label' => __('Tag'),
    //             'plural_label' => __('Tags'),
    //             'permission' => 'post.manage_terms',
    //         ]);

    //         Taxonomy::registerTaxonomy('category', [
    //             'singular_label' => __('Chuyên mục'),
    //             'plural_label' => __('Chuyên mục'),
    //             'parent_label' => __('Chuyên mục cha'),
    //             'hierarchical' => true,
    //             'has_display_order' => true,
    //             'permission' => 'post.manage_terms',
    //         ]);
    //     });
    // }

    // public function boot(): void
    // {
    //     Eventy::addAction('register_backend_menu', function($menu) {

    //         /** @var AppMenu $menu */
    //         $menu->addItems([
    //             AppMenuItem::make(__('Bài viết'))
    //                 ->nolink()
    //                 ->icon('bi bi-journal-text')
    //                 ->order(10)
    //                 ->addItems([
    //                     AppMenuItem::make(__('Bài viết'), route('backend.post.index'))
    //                         ->permissions('post.viewAny'),
    //                     AppMenuItem::make(__('Bài viết của tôi'), route('backend.post.my-posts'))
    //                         ->permissions('post.view'),
    //                     AppMenuItem::make(__('Chuyên mục'), route('backend.term.index', ['type' => 'category']))
    //                         ->permissions('post.manage_terms'),
    //                     AppMenuItem::make(__('Tag'), route('backend.term.index', ['type' => 'tag']))
    //                         ->permissions('post.manage_terms'),
    //                 ])
    //         ]);

    //     }, 20, 1);
    // }
}