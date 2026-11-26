<?php
namespace App\Modules\Cms\Components;

use App\Modules\Auth\Services\UserQuery;
use App\Modules\Cms\Enums\PostStatus;
use App\Modules\Cms\Services\PostQuery;
use App\Modules\TableView\Models\TableView;
use App\Modules\Taxonomy\Services\TermService;
use App\ViewModels\TableComponent\Column;
use App\ViewModels\TableComponent\FilterItem;
use App\ViewModels\TableComponent\TableData;
use App\ViewModels\TableComponent\TableOptions;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;

class PostTable
{
    private array $request;
    private bool $isMyPosts = false;

    public function __construct(
        private TermService $termService,
        private PostQuery $postQuery,
        private UserQuery $userQuery,
    ) { }

    public static function make(): self
    {
        return app()->make(self::class);
    }

    public function request(array $request)
    {
        $this->request = $request;
        return $this;
    }

    public function isMyPosts(bool $value)
    {
        $this->isMyPosts = $value;
        return $this;
    }

    public function data()
    {
        $list = $this->postQuery->getList($this->request, $this->isMyPosts);

        $list->through(function ($item) {
            return [
                'id' => $item->id,
                'title' => $item->title,
                'slug' => $item->slug,
                'status' => $item->post_status?->getLabel(),
                'append_status' => $item->post_status != null && $item->post_status != PostStatus::Publish,
                'category_names' => $item->categoryNames,
                'published_at' => $item->published_at?->formatDateTime(),
                'creator' => $item->creator_name,
                'trashed' => $item->trashed(),

                'allows' => $item->allows,

                // 'edit_url' => route('backend.post.edit', $item->id),
                // 'delete_url' => route('backend.post.destroy', $item->id),
                // 'restore_url' => route('backend.post.restore', $item->id),
            ];
        });

        $filterTag = Arr::has($this->request, 'filter.tag') ?
            $this->termService->findById(Arr::get($this->request, 'filter.tag'))?->toOption() :
            null;
        Arr::set($this->request, 'tag', $filterTag);

        return TableData::make()
            ->setSort(Arr::get($this->request, 'sort'))
            ->setFilter(Arr::get($this->request, 'filter'))
            ->setSearch(Arr::get($this->request, 'search'))
            ->setList($list);
    }

    public function options()
    {
        return TableOptions::make()
            //->searchPlaceholder(__('Tìm theo tiêu đề'))
            ->setHasCheckbox()
            ->setColumns($this->columns())
            ->setFilterForm($this->filterForm())
            ->hasSearch()
            ->setStickyHeader()
            ->showColumnsToggle('posts')
            ->views($this->views());
    }

    private function columns()
    {
        return [
            Column::make('id', 'ID')->sortable()->width('80px')->sticky(),
            Column::make('title', __('Tiêu đề'))->sortable(),
            Column::make('category_names', __('Chuyên mục')),
            Column::make('creator', __('Tác giả')),
            Column::make('published_at', __('Xuất bản'))->nowrap()->sortable(),
        ];
    }

    private function filterForm()
    {
        $categories = $this->termService->getAsOptions('category');
        $publishedMonths = $this->postQuery->getPublishedMonths();
        $postStatus = PostStatus::toOptions();
        $tags = $this->termService->searchAsOptions('tag', '');

        return collect()
            ->unless($this->isMyPosts, function (Collection $collection) {
                $users = $this->userQuery->getAsOptions();
                $collection->push(
                    FilterItem::make('select', 'user')->label(__('Tác giả'))
                        ->options($users)
                        ->placeholderAsLabel()
                );
            })
            ->concat([
                FilterItem::make('select', 'status')->label(__('Tình trạng'))
                    ->options($postStatus)
                    ->placeholderAsLabel(),
                FilterItem::make('select', 'category')->label(__('Chuyên mục'))
                    ->options($categories)
                    ->placeholderAsLabel(),
                FilterItem::make('select2', 'tag')->label(__('Tags'))
                    ->autocomplete()
                    ->options($tags)
                    ->searchUrl(route('backend.term.autocomplete', 'tag')),
                FilterItem::make('select', 'month')->label(__('Xuất bản'))
                    ->options($publishedMonths),
            ])
            ->all();
    }

    private function views()
    {
        $routeIndex = $this->isMyPosts ? 'backend.post.my-posts' : 'backend.post.index';
        $routeView = $this->isMyPosts ? 'backend.post.my-posts.view' : 'backend.post.view';

        return [
            TableView::makeViewAll()->url(route($routeIndex)),

            TableView::makeViewTrash()->url(route($routeView, ['name' => 'trash', 'trash' => true])),

            ...Arr::map(PostStatus::toOptions(), fn($item) =>
                TableView::make($item['value'], $item['label'])
                    ->url(route($routeView, [
                        'name' => $item['value'],
                        'filter' => ['status' => $item['value']]
                    ]))
            ),
        ];
    }
}