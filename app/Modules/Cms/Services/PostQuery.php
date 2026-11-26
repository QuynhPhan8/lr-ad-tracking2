<?php

namespace App\Modules\Cms\Services;

use App\Modules\Auth\Models\User;
use App\Modules\Cms\Const\PostCacheKey;
use App\Modules\Cms\Enums\PostStatus;
use App\Modules\Cms\Models\Post;
use App\Modules\Core\Const\TimeIntervals;
use App\Modules\Core\Models\Scopes\DistinctMonths;
use App\Modules\Core\Models\Scopes\FilterInMonth;
use App\Modules\Core\Models\Scopes\FilterSearch;
use App\Modules\Core\Models\Scopes\FilterTrashWhen;
use App\Modules\Core\Models\Scopes\FilterWhere;
use App\Modules\Core\Models\Scopes\FilterWhereHas;
use App\Modules\Core\Models\Transforms\AsMonthOption;
use App\Modules\Core\Models\ValueObjects\SelectOption;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class PostQuery
{
    public function getList(array $request, bool $myPosts = false)
    {
        /** @var User */
        $user = Auth::user();

        $query = Post::query()
            ->with(['terms'])
            ->select(
                'posts.id',
                'posts.title',
                'posts.slug',
                'posts.post_status',
                'posts.published_at',
                'posts.created_by',
                'posts.deleted_at',
                'creators.name as creator_name',
            )
            ->join('users as creators', 'posts.created_by', '=', 'creators.id')
            ->when($myPosts || $user->cannot('viewAny', Post::class), function ($query) {
                $query->where('posts.created_by', Auth::id());
            })
            ->filterBy(
                new FilterSearch('title', Arr::get($request, 'search')),
                new FilterWhere('posts.post_status', Arr::get($request, 'filter.status')),
                new FilterWhere('posts.created_by', Arr::get($request, 'filter.user')),
                new FilterInMonth('posts.published_at', Arr::get($request, 'filter.month')),
                new FilterWhereHas('terms', Arr::get($request, 'filter.category')),
                new FilterWhereHas('terms', Arr::get($request, 'filter.tag')),
                new FilterTrashWhen(Arr::boolean($request, 'trash'))
            )
            ->tap(function ($query) use ($request) {
                match(Arr::get($request, 'sort')) {
                    'id' => $query->orderBy('id', 'asc'),
                    '-id' => $query->orderBy('id', 'desc'),
                    'title' => $query->orderBy('title', 'asc'),
                    '-title' => $query->orderBy('title', 'desc'),
                    'published_at' => $query->orderBy('published_at', 'asc'),
                    '-published_at' => $query->orderBy('published_at', 'desc'),
                    default => $query->latest('id'),
                };
            });

        return $query->paginate();
    }

    public function getCreatedMonths()
    {
        $list = Post::query()
            ->tap(new DistinctMonths('created_at'))
            ->get()
            ->transform(new AsMonthOption())
            ->tap(function (Collection $collection) {
                if ($collection->doesntContain('value', 'current')) {
                    $collection->prepend(SelectOption::make(__('Tháng này'), 'current'));
                }
            })
            ->prepend(SelectOption::make(__('Tất cả các ngày')))
            ->all();

        return $list;
    }

    public function getPublishedMonths()
    {
        /** @var array */
        $list = Cache::rememberWithGroup(
            PostCacheKey::Group,
            PostCacheKey::PublishedMonths,
            TimeIntervals::Month,
            function () {
                return Post::query()
                    ->tap(new DistinctMonths('published_at'))
                    ->get()
                    ->transform(new AsMonthOption())
                    ->tap(function (Collection $collection) {
                        if ($collection->doesntContain('value', 'current')) {
                            $collection->prepend(SelectOption::make(__('Tháng này'), 'current'));
                        }
                    })
                    ->prepend(SelectOption::make(__('Tất cả các ngày')))
                    ->all();
            }
        );

        return $list;
    }

    public function getPostCount()
    {
        return Cache::rememberWithGroup(
            PostCacheKey::Group,
            PostCacheKey::PostCount,
            TimeIntervals::Day,
            fn () => Post::count()
        );
    }

    public function getRecentPosts(int $count = 5)
    {
        /** @var Collection */
        $post = Cache::rememberWithGroup(
            PostCacheKey::Group,
            PostCacheKey::RecentPosts.'_'.$count,
            TimeIntervals::Day,
            fn () => Post::query()
                ->select(
                    'posts.id',
                    'posts.title',
                    'posts.post_status',
                    'posts.created_by',
                    'creators.name as creator_name',
                )
                ->join('users as creators', 'posts.created_by', '=', 'creators.id')
                ->latest('id')
                ->limit($count)
                ->get()
        );

        return $post->transform(function ($item) {
            return [
                'id' => $item->id,
                'title' => $item->title,
                'status' => $item->post_status?->getLabel(),
                'creator' => $item->creator_name,
                'append_status' => $item->post_status != null && $item->post_status != PostStatus::Publish,
                'can_edit' => Gate::allows('update', $item)
            ];
        });
    }
}