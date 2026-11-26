<?php
namespace App\Modules\Core\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;

class WithSimpleUser
{
    /**
     * Scope query with() dùng cho các relationship với bảng users, chỉ lấy id, name, photo
     *
     * @param string|array $relation
     */
    public function __construct(
        public string|array $relation,
    ) { }

    public function __invoke(Builder $query)
    {
        $relation = Arr::wrap($this->relation);
        foreach ($relation as $rel) {
            $query->with("{$rel}:id,name,profile_photo_path");
        }
    }
}