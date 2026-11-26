<?php
namespace App\Modules\ActionLog\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ActionLog extends Model
{
    protected $table = 'action_log';

    protected $fillable = [
        'model_type',
        'model_id',
        'model_name',
        'user_id',
        'action',
        'description',
        'properties',
    ];

    protected function casts(): array
    {
        return [
            'properties' => 'array',
        ];
    }

    /*=============================================
    =            Scopes            =
    =============================================*/

    /*=============================================
    =            Methods            =
    =============================================*/

     /**
     * Ghi log vào db
     *
     * Thông thường khi log model thì properties có dạng:
     *  [
     *      'changes' => (array) Mảng các attributes thay đổi,
     *      'relations' => [
     *          // Mảng các relations loại many-to-many
     *          'rel_1' => [
     *              'attached' => (array) Mảng các id liên quan được thêm,
     *              'detached' => (array) Mảng các id liên quan đã xoá,
     *              'updated' => (array) Mảng các record liên quan được cập nhật
     *          ],
     *          ...
     *      ]
     *  ]
     *
     * @param string $action
     * @param string|null $description Ghi chú về action, có thể sử dụng Markdown
     * @param array|null $properties
     *
     * @return void
     */
    public static function logAction(array $data)
    {
        $item = new static();
        $item->model_id = Arr::get($data, 'model_id');
        $item->model_type = Arr::get($data, 'model_type');
        $item->model_name = Arr::get($data, 'model_name');
        $item->user_id = auth()->id();
        $item->action = Arr::get($data, 'action');
        $item->description = Arr::get($data, 'description');
        $item->properties = Arr::get($data, 'properties');

        $item->save();
    }

    public static function getLogs(array $args = []): LengthAwarePaginator
    {
        $type = Arr::get($args, 'type');
        $model_id = Arr::get($args, 'model_id');
        $pageSize = Arr::get($args, 'pageSize', 15);
        $user_id = Arr::get($args, 'filter.user');

        $table = (new static)->getTable();

        /** @var \Illuminate\Pagination\LengthAwarePaginator  */
        $list = static::query()
            ->select($table.'.*', 'users.name as user_name')
            ->join('users', 'users.id', '=', $table.'.user_id')
            ->when($type, function ($query, $type) {
                $query->where('model_type', $type);
            })
            ->when($model_id, function ($query, $id) {
                $query->where('model_id', $id);
            })
            ->when($user_id, function ($query, $user_id) {
                $query->where('user_id', $user_id);
            })
            ->orderBy($table.'.created_at', 'desc')
            ->paginate($pageSize);

        /**
         * lấy danh sách các model types có trong list kết quả và tạo new model cho từng loại model này
         * để dùng khi transform kết quả vì trong đó có gọi đến các hàm non-static của loại model đó
         * ở đây không tạo new model theo model id trong vòng lặp
         * vì chỉ cần model function chứ không cần data của model đó
         * do đó chỉ cần 1 model trống là được, không cần phải tốn thêm db query
         * */
        $models = $list
            ->pluck('model_type')
            ->unique()
            ->mapWithKeys(function ($type) {
                $className = Relation::getMorphedModel($type);
                $model = $className ? new $className : null;
                return [$type => $model];
            });

        $list->through(function (ActionLog $item) use ($models) {

            /** lấy model được log để sử dụng các hàm của loại model đó */
            $loggedModel = $models->get($item->model_type);

            return [
                'id' => $item->id,
                'model_type' => $item->model_type,
                'model_id' => $item->model_id,
                'model_name' => $item->model_name,
                'user_id' => $item->user_id,
                'user_name' => $item->user_name,
                'action' => $item->action,
                'description' => Str::markdown($item->transformLogItemDescription($loggedModel)),
                'properties' => $item->transformLogItemProperties($loggedModel),
                'created_at' => (new Carbon($item->created_at))->formatDateTime(),
            ];
        });

        return $list;
    }

    public function transformLogItem()
    {

    }

    /** Lấy bản dịch các attribute của model */
    private function getAttributesTranslation($model): array
    {
        $table_name = $model->getTable();
        return trans_attributes($table_name);
    }

    /**
     * Format log description để hiển thị
     *
     * @param Model $loggedModel
     * @return void
     */
    private function transformLogItemDescription($loggedModel): string
    {
        $description = '';
        if (blank($this->description)) {
            $log_action = Str::ucfirst(__('general.'.$this->action)) . ' ' . __('bởi');
            $description = "{$log_action} **{$this->user_name}**. ";
        } else {
            $description = $this->description;
        }

        if ($loggedModel && method_exists($loggedModel, 'filterLogItemDescription')) {
            /**
             * Filter để chỉnh sửa description nếu cần
             * @param string $description Value sẽ được filter
             * @param object $logItem
             * */
            $description = $loggedModel->filterLogItemDescription($description, $this);
        }

        return $description;
    }

    /** Định dạng properties để hiển thị */
    private function transformLogItemProperties($loggedModel)
    {
        if (! $this->properties || ! $loggedModel) {
            return $this->properties;
        }

        if (method_exists($loggedModel, 'filterLogItemProperties')) {
            /**
             * Filter để tự định dạng log properties theo nhu cầu
             * @param object $logItem
             * */
            return $loggedModel->filterLogItemProperties($this);
        }

        $properties = $this->properties;

        /**
         * Thực hiện format và dịch properties ra ngôn ngữ hiện tại để hiển thị:
         */
        $properties[__('general.changes')] = $this->transformLogItemChanges($loggedModel);
        $properties[__('general.relations')] = $this->transformLogItemRelations($loggedModel);

        /** Xoá keys gốc trong properties sau khi dịch key */
        unset($properties['changes']);
        unset($properties['relations']);

        return $properties;
    }

    /** Định dạng phần 'changes' trong log properties để hiển thị */
    private function transformLogItemChanges($loggedModel): array
    {
        $properties = $this->properties;
        $changes = collect($properties['changes']);

        if (!$changes->count()) return $changes->all();

        $trans = $this->getAttributesTranslation($loggedModel);

        if (method_exists($loggedModel, 'filterLogItemChanges')) {
            $changes = $loggedModel->filterLogItemChanges($changes, $this);
        }

        $changes = $changes->mapWithKeys(function ($value, $key) use ($trans, $loggedModel) {
            $translatedKey = Arr::get($trans, $key, $key);

            $value = $this->tryCastLoggedAttributeValue($key, $value, $loggedModel);

            if (method_exists($loggedModel, 'filterLogAttributeValue')) {
                /**
                 * Filter để format attribute value theo nhu cầu
                 * @param mixed $value
                 * @param string $key
                 * @param object $logItem
                 *
                 * @return mixed $value đã được format
                 */
                $value = $loggedModel->filterLogAttributeValue($value, $key, $this);
            }

            return [$translatedKey => $value];
        });

        return $changes->all();
    }

    /**
     * Cast an attribute to a native PHP type.
     * tham khảo từ hàm `castAttribute` của laravel
     *
     * @see Illuminate\Database\Eloquent\Concerns\HasAttributes::castAttribute()
     *
     * @param  string  $key
     * @param  mixed  $value
     * @param  Model  $loggedModel
     * @return mixed
     */
    private function tryCastLoggedAttributeValue($key, $value, $loggedModel)
    {
        if (!$loggedModel->hasCast($key)) {
            return $value;
        }

        $castType = $loggedModel->getCastType($key);

        if (is_null($value)) {
            return $value;
        }

        switch ($castType) {
            case 'int':
            case 'integer':
                return (int) $value;
            case 'real':
            case 'float':
            case 'double':
                return $loggedModel->fromFloat($value);
            case 'decimal':
                return $loggedModel->asDecimal($value, explode(':', $loggedModel->getCasts()[$key], 2)[1]);
            case 'string':
                return (string) $value;
            case 'bool':
            case 'boolean':
                return (bool) $value;
            case 'object':
                return $loggedModel->fromJson($value, true);
            case 'array':
            case 'json':
                return $loggedModel->fromJson($value);
            case 'date':
                return $loggedModel->asDate($value)->formatDate();
            case 'datetime':
            case 'custom_datetime':
                return $loggedModel->asDateTime($value)->formatDateTime();
            case 'immutable_date':
                return $loggedModel->asDate($value)->toImmutable();
            case 'immutable_custom_datetime':
            case 'immutable_datetime':
                return $loggedModel->asDateTime($value)->toImmutable();
            case 'timestamp':
                return $loggedModel->asTimestamp($value);
        }

        if ($loggedModel->isEnumCastable($key)) {
            return $castType::tryFrom($value)?->getLabel() ?? $value;
        }

        return $value;
    }

    /** Định dạng phần 'relations' trong log properties để hiển thị */
    private function transformLogItemRelations($loggedModel): array
    {
        $relations = collect($this->properties['relations'] ?? []);

        if (!$relations->count()) return $relations->all();

        $trans = $this->getAttributesTranslation($loggedModel);

        $relations = $relations->mapWithKeys(function (array $rel, string $relationName) use ($trans, $loggedModel) {
            /**
             * @param array $rel { attached: array, detached: array, updated: array }
             * @param string $relationName
             * */

            $translatedRelationName = Arr::get($trans, $relationName, $relationName);

            /**
             * Lọc bỏ các loại relation log rỗng
             * và dịch các key 'attached', 'detached', 'updated' sang ngôn ngữ hiện tại
             * */
            $filteredRel = collect($rel)
                ->filter(fn ($type) => !is_array($type) || count($type))
                ->mapWithKeys(function ($value, $key) {
                    $key = is_numeric($key) ? $key : __('general.'.$key);
                    return [$key => $value];
                });

            /**
             * khi ghi log thay đổi relations many-many, hàm sync chỉ trả về ids thay đổi
             * nên ở đây load related models để hiển thị tên
             *
             * * trường hợp related model không có cột `name` trong db thì dùng hook 'loadLoggedRelatedModels' cho loggedModel
             *  */
            $relatedModels = $this->loadLoggedRelatedModels($relationName, $filteredRel->all(), $loggedModel);

            return [$translatedRelationName => $relatedModels];
        });

        if (method_exists($loggedModel, 'filterLogItemRelations')) {
            $relations = $loggedModel->filterLogItemRelations($relations, $this);
        }
        return $relations->all();
    }

    /**
     * @param string $relationName
     * @param array{ attached: array, detached: array, updated: array } $loggedRelation
     * @param Model $loggedModel
     *
     * @return array<int, string> [id => name]
     */
    private function loadLoggedRelatedModels(string $relationName, array $loggedRelation, $loggedModel): array
    {
        if (!method_exists($loggedModel, $relationName)) {
            return $loggedRelation;
        }

        $relatedTableName = $loggedModel->$relationName()->getRelated()->getTable();

        $loggedRelation = collect($loggedRelation);

        $trans = $this->getAttributesTranslation($loggedModel);

        $relatedModels = $loggedRelation->map(function ($ids, $type) use ($trans, $relationName, $relatedTableName, $loggedModel) {

            if (!is_array($ids)) return $ids;

            if ($relationName === 'terms') {
                /**
                 * Nếu relation là `terms` thì sau khi load models cần group lại theo term type
                 * ví dụ `terms` => ['attached' => [1, 2, 3]], trong đó 1, 2 là category, 3 là tag
                 * return `terms` => [
                 *      'attached' => [
                 *          'category' => [1 => 'cat1', 2 => 'cat2'],
                 *          'tag' => [3 => 'tag3']
                 *      ]
                 * ]
                 */
                return DB::table($relatedTableName)
                    ->whereIn('id', $ids)
                    ->get(['name', 'id', 'type'])
                    ->map(function ($item) use ($trans) {
                        $transType = Arr::get($trans, $item->type, $item->type);

                        return [
                            'id' => $item->id,
                            'name' => $item->name,
                            'type' => $transType,
                        ];
                    })
                    ->groupBy('type')
                    ->map(function ($group) {
                        return $group->pluck('name', 'id');
                    });
            }

            if (method_exists($loggedModel, 'loadLoggedRelatedModels')) {
                return $loggedModel->loadLoggedRelatedModels($ids);
            } else {
                return DB::table($relatedTableName)->whereIn('id', $ids)->pluck('name', 'id');
            }

        });

        return $relatedModels->all();
    }
}