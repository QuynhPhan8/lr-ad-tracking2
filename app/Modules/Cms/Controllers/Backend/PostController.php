<?php

namespace App\Modules\Cms\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Modules\Cms\Components\PostTable;
use App\Modules\Cms\Enums\PostStatus;
use App\Modules\Cms\Models\Post;
use App\Modules\Cms\Requests\PostStoreRequest;
use App\Modules\Cms\Requests\PostUpdateRequest;
use App\Modules\Cms\Services\PostCommand;
use App\Modules\Taxonomy\Services\TermService;
use App\Rules\TimePeriod;
use App\ViewModels\Components\BreadcrumbItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class PostController extends Controller
{
    private $resourceName = 'bài viết';

    private $routes = [
        'index' => 'backend.post.index',
        'create' => 'backend.post.create',
        'edit' => 'backend.post.edit',
        'store' => 'backend.post.store',
        'update' => 'backend.post.update',
        'delete' => 'backend.post.destroy',
        'restore' => 'backend.post.restore',
        'bulk_delete' => 'backend.post.bulk_delete',
        'bulk_force_delete' => 'backend.post.bulk_force_delete',
        'bulk_restore' => 'backend.post.bulk_restore',
        'term_autocomplete' => 'backend.term.autocomplete',
    ];

    public function index(Request $request)
    {
        Gate::authorize('view', Post::class);

        if (Gate::denies('viewAny', Post::class)) {
            return redirect(route('backend.post.my-posts'));
        }

        return $this->table($request);
    }

    public function myPosts(Request $request)
    {
        Gate::authorize('view', Post::class);

        return $this->table($request, true);
    }

    private function table(Request $request, bool $myPosts = false)
    {
        $validated = $request->validate([
            'search' => ['string'],
            'trash' => ['boolean'],
            'sort' => ['string'],
            'filter.status' => [Rule::enum(PostStatus::class)],
            'filter.user' => ['numeric', 'integer'],
            'filter.month' => [new TimePeriod],
            'filter.category' => ['numeric', 'integer'],
            'filter.tag' => ['nullable', 'numeric', 'integer'],
        ]);

        $table = PostTable::make()
            ->request($validated)
            ->isMyPosts($myPosts);

        return Inertia::render('Backend/Cms/PostIndex', [
            'tableData' => $table->data(),
            'tableOptions' => fn () => $table->options(),
            'pageTitle' => $myPosts ? __('Bài viết của tôi') : __('Bài viết'),
            'breadcrumb' => $this->makeBreadcrumb(null, $myPosts),
            'resourceName' => __($this->resourceName),
            'routes' => $this->routes,
            'isTrash' => $request->input('trash')
        ]);
    }

    public function create(TermService $termService)
    {
        Gate::authorize('create', Post::class);
        return $this->renderFormPage(new Post(), $termService);
    }

    public function edit(Post $item, TermService $termService)
    {
        Gate::authorize('update', $item);
        return $this->renderFormPage($item, $termService);
    }

    private function renderFormPage(Post $item, TermService $termService)
    {
        $categories = $termService->getAsOptions('category');
        $listPostStatus = PostStatus::toOptions();

        $pageTitle = $item->id ?
            $item->title :
            __('Thêm mới :name', [ "name" => __($this->resourceName) ]);

        return Inertia::render('Backend/Cms/PostForm', [
            'post' => $item->toFormData(),
            'categories' => $categories,
            'listPostStatus' => $listPostStatus,
            'pageTitle' => $pageTitle,
            'formTitle' => __('Thông tin bài viết'),
            'breadcrumb' => $this->makeBreadcrumb($item),
            'routes' => $this->routes,
            'resourceName' => __($this->resourceName),
        ]);
    }

    public function store(PostStoreRequest $request, PostCommand $resourceCommand)
    {
        $item = $resourceCommand->store($request->validated());

        return redirect()->route($this->routes['edit'], $item->id)
            ->flashUpdateSuccess(__($this->resourceName));
    }

    public function update(PostUpdateRequest $request, Post $item, PostCommand $resourceCommand)
    {
        $resourceCommand->update($item, $request->validated());

        return back()->flashUpdateSuccess(__($this->resourceName));
    }

    public function destroy(Post $item, PostCommand $resourceCommand)
    {
        Gate::authorize('delete', $item);

        $item = $resourceCommand->delete($item);

        return back()->flashDeleteSuccess(__($this->resourceName));
    }

    public function restore(Post $item, PostCommand $resourceCommand)
    {
        Gate::authorize('delete', $item);

        $resourceCommand->restore($item);

        return back()->flashUpdateSuccess(__($this->resourceName));
    }

    public function bulk_delete(Request $request, PostCommand $resourceCommand)
    {
        Gate::authorize('bulk_delete', Post::class);

        $request->validate([
            'ids' => ['required', 'array'],
        ]);

        $resourceCommand->bulkDelete($request->input('ids'));

        return back()->flashDeleteSuccess(__($this->resourceName));
    }

    public function bulk_restore(Request $request, PostCommand $resourceCommand)
    {
        Gate::authorize('bulk_restore', Post::class);

        $request->validate([
            'ids' => ['required', 'array'],
        ]);

        $resourceCommand->bulkRestore($request->input('ids'));

        return back()->flashRestoreSuccess(__($this->resourceName));
    }

    public function bulk_force_delete(Request $request, PostCommand $resourceCommand)
    {
        Gate::authorize('bulk_delete', Post::class);

        $request->validate([
            'ids' => ['required', 'array'],
        ]);

        $resourceCommand->bulkForceDelete($request->input('ids'));

        return back()->flashDeleteSuccess(__($this->resourceName));
    }

    private function makeBreadcrumb(?Post $item = null, bool $myPosts = false)
    {
        return collect([new BreadcrumbItem(__('Bài viết'), route('backend.post.index'))])
            ->when($myPosts,
                fn ($collection) => $collection->push(new BreadcrumbItem(__('Bài viết của tôi'))),
                fn ($collection) => $collection->push(new BreadcrumbItem(__('Bài viết của tôi'), route('backend.post.my-posts')))
            )
            ->when($item?->id, fn ($collection) =>
                $collection->push(new BreadcrumbItem($item->title))
        );

        // return collect(['title' => __('Bài viết'), 'url' => route('backend.post.index')])
        //     ->when($myPosts, fn ($collection) => $collection->push(['title' => __('Bài viết của tôi')]))
        //     ->when($item?->id, fn ($collection) =>
        //         $collection->push(['title' => __('Bài viết của tôi'), 'url' => route('backend.post.my-posts')])
        //             ->push(['title' => $item->title, 'url' => route('backend.post.edit', $item->id)])
        //     );
    }
}