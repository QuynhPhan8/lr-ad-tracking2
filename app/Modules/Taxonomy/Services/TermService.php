<?php
namespace App\Modules\Taxonomy\Services;

use App\Exceptions\GeneralCrudException;
use App\Exceptions\IntegrityConstraintViolationOnDeleteException;
use App\Modules\Taxonomy\Models\Term;
use App\Modules\Taxonomy\Taxonomy;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class TermService
{
    public function getList(string $type, array $request)
    {
        $taxonomy = Taxonomy::getTaxonomyOrFail($type);

        if ($taxonomy->hierarchical) {
            $query = Term::ofType($type)->defaultOrder($taxonomy);

            $list = $query->get();
            $tree = $this->buildTermsTree($list, true);

            return $tree;
        } else {
            $query = Term::ofType($type)
                ->when(Arr::get($request, 'search'), function ($query, $search) {
                    $query->where(function ($query) use ($search) {
                        $query->where('name', 'like', '%'.$search.'%');
                    });
                })
                ->defaultOrder($taxonomy);

            return $query->paginate();
        }
    }

    public function getAsOptions(string $type, bool $hasPlaceholder = false, int $exclude = null): Collection
    {
        $taxonomy = Taxonomy::getTaxonomy($type);

        if (is_null($taxonomy)) {
            return collect();
        }

        $key = "cache.terms.{$type}";

        $terms = Cache::remember($key, Carbon::secondsPerHour(), function() use ($type, $taxonomy) {
            return Term::ofType($type)->defaultOrder($taxonomy)->get();
        });

        if ($exclude) {
            $terms = $terms->where('id', '!=', $exclude);
        }

        if ($taxonomy->hierarchical) {
            $terms = $this->buildTermsTree($terms, true)->transformToOptions();
        } else {
            $terms = $terms->transformToOptions();
        }

        if ($hasPlaceholder) {
            $terms->addSelectPlaceholder($taxonomy->singular_label);
        }

        return $terms;
    }

    public function searchAsOptions($type, $search): Collection
    {
        return Term::ofType($type)
            ->where('name', 'like', '%'.$search.'%')
            ->limit(10)
            ->orderBy('name')
            ->get()
            ->transformToOptions();
    }

    public function findById(int $id)
    {
        return Term::find($id);
    }

    public function store(array $data)
    {
        if (blank($data)) {
            return null;
        }

        $taxonomy = Taxonomy::getTaxonomyOrFail($data['type']);

        $item = null;

        try {
            $item = Term::create($data);
            Cache::forget("cache.terms.{$data['type']}");
        } catch (\Throwable $ex) {
            Log::error($ex);
            throw new GeneralCrudException('create', $taxonomy->singular_label, $ex);
        }

        return $item;
    }

    public function update(Term $term, array $data)
    {
        if (blank($data)) {
            return $term;
        }

        $taxonomy = Taxonomy::getTaxonomyOrFail($term->type);

        try {
            $term->update($data);
            Cache::forget("cache.terms.{$taxonomy->name}");
        } catch (\Throwable $ex) {
            Log::error($ex);
            throw new GeneralCrudException('update', $taxonomy->singular_label, $ex);
        }

        return $term;
    }

    public function delete(Term $term): bool
    {
        DB::beginTransaction();

        $taxonomy = Taxonomy::getTaxonomyOrFail($term->type);

        try {
            $id = $term->id;
            $parentId = $term->parent_id;
            Term::where('parent_id', '=', $id)->update(['parent_id' => $parentId]);

            if ($term->delete()) {
                DB::commit();
                Cache::forget("cache.terms.{$taxonomy->name}");
                return true;
            }
        } catch (QueryException $ex) {
            DB::rollBack();
            if ($ex->getCode() == '23000') {
                throw new IntegrityConstraintViolationOnDeleteException($ex);
            }
        } catch (\Throwable $ex) {
            DB::rollBack();
            Log::error($ex);
            throw new GeneralCrudException('delete', $taxonomy->singular_label, $ex);
        }

        return false;
    }

    /**
     * Chuyển terms thành dạng tree
     *
     * @param  \Illuminate\Database\Eloquent\Collection  $terms
     * @param  bool  $isFlat Chỉ sắp xếp theo thứ tự parent - child chứ không làm thành tree nhiều cấp
     * @return \Illuminate\Support\Collection
     */
    private function buildTermsTree($terms, bool $isFlat = false)
    {
        //default prefix là '—' (em dash Alt+0151), không phải '-' (hyphen-minus)
        $makeTree = function ($elements, $parentId = 0, $level = 0, $prefix = '—') use (&$makeTree, $isFlat) {
            $branch = [];

            foreach ($elements as $element) {

                if ($element->parent_id == $parentId) {
                    $children = $makeTree($elements, $element->id, $level + 1);

                    if ($isFlat) {
                        if ($parentId > 0) {
                            $newPrefix = str_repeat($prefix.' ', $level);
                            $element->name = $newPrefix.$element->name;
                        }

                        $branch[] = $element;
                        $branch = array_merge($branch, $children);
                    } else {
                        if ($children) {
                            $element->childNodes = $children;
                        } else {
                            $element->childNodes = [];
                        }

                        $branch[] = $element;
                    }
                }
            }

            return $branch;
        };

        $tree = collect($makeTree($terms->all()));

        return $tree;
    }
}