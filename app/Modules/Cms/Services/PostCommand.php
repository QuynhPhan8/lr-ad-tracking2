<?php

namespace App\Modules\Cms\Services;

use App\Exceptions\GeneralCrudException;
use App\Exceptions\IntegrityConstraintViolationOnDeleteException;
use App\Modules\Cms\Const\PostCacheKey;
use App\Modules\Cms\Enums\PostStatus;
use App\Modules\Cms\Models\Post;
use Illuminate\Database\QueryException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PostCommand
{
    private $resourceName = 'bài viết';

    public function store(array $data)
    {
        DB::beginTransaction();

        try {
            if ($data['post_status'] === PostStatus::Publish->value && !$data['published_at']) {
                $data['published_at'] = now();
            }

            $item = Post::create($data);

            $terms = array_merge(
                Arr::get($data, 'category_ids', []),
                //tag_ids là autocomplete, có dạng {label, value}
                Arr::pluck(Arr::get($data, 'tag_ids', []), 'value'),
                Arr::wrap($item->category_id)
            );

            $item->terms()->sync($terms);

            DB::commit();
            Cache::removeByGroup(PostCacheKey::Group);
        } catch (\Throwable $ex) {
            DB::rollBack();
            Log::error($ex);
            throw new GeneralCrudException('create', __($this->resourceName), $ex);
        }

        return $item;
    }

    public function update(Post $item, array $data)
    {
        DB::beginTransaction();

        try {
            if ($data['post_status'] === PostStatus::Publish->value && !$data['published_at']) {
                $data['published_at'] = now();
            }

            $item->update($data);

            $terms = array_merge(
                Arr::get($data, 'category_ids', []),
                //tag_ids là autocomplete, có dạng {label, value}
                Arr::pluck(Arr::get($data, 'tag_ids', []), 'value'),
                Arr::wrap($item->category_id)
            );

            $item->terms()->sync($terms);

            DB::commit();
            Cache::removeByGroup(PostCacheKey::Group);
        } catch (\Throwable $ex) {
            DB::rollBack();
            Log::error($ex);
            throw new GeneralCrudException('update', __($this->resourceName), $ex);
        }

        return $item;
    }

    public function delete(Post $item)
    {
        try {
            if ($item->trashed()) {
                $item->forceDelete();
            } else {
                $item->delete();
            }
            Cache::removeByGroup(PostCacheKey::Group);
        } catch (QueryException $ex) {
            if ($ex->getCode() == '23000') {
                throw new IntegrityConstraintViolationOnDeleteException($ex);
            }
        } catch (\Throwable $ex) {
            Log::error($ex);
            throw new GeneralCrudException('delete', __($this->resourceName), $ex);
        }

        return $item;
    }

    public function restore(Post $item)
    {
        try {
            if ($item && $item->restore()) {
                // log activity
            }
            Cache::removeByGroup(PostCacheKey::Group);
        } catch (\Throwable $ex) {
            Log::error($ex);
            throw new GeneralCrudException('restore', __($this->resourceName), $ex);
        }

        return $item;
    }

    public function bulkDelete(array $ids)
    {
        try {
            $user = Auth::user();

            Post::whereIn('id', $ids)
                ->when(!$user->hasPermission('post.deleteAny'), fn ($query) =>
                    $query->where('created_by', $user->id)
                )
                ->delete();

            Cache::removeByGroup(PostCacheKey::Group);
        } catch (\Throwable $ex) {
            Log::error($ex);
            throw new GeneralCrudException('delete', __($this->resourceName), $ex);
        }
    }

    public function bulkRestore(array $ids)
    {
        try {
            $user = Auth::user();

            Post::whereIn('id', $ids)
                ->when(!$user->hasPermission('post.deleteAny'), fn ($query) =>
                    $query->where('created_by', $user->id)
                )
                ->restore();
            Cache::removeByGroup(PostCacheKey::Group);
        } catch (\Throwable $ex) {
            Log::error($ex);
            throw new GeneralCrudException('restore', __($this->resourceName), $ex);
        }
    }

    public function bulkForceDelete(array $ids)
    {
        try {
            $user = Auth::user();

            Post::whereIn('id', $ids)
                ->when(!$user->hasPermission('post.deleteAny'), fn ($query) =>
                    $query->where('created_by', $user->id)
                )
                ->forceDelete();
            Cache::removeByGroup(PostCacheKey::Group);
        } catch (\Throwable $ex) {
            Log::error($ex);
            throw new GeneralCrudException('delete', __($this->resourceName), $ex);
        }
    }
}