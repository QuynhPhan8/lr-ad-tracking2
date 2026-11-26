<?php

namespace App\Modules\TableView\Models;

use App\Modules\Core\Const\TimeIntervals;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class UserView extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'table_name',
        'view_name',
        'view_title',
        'filters',
        'sort',
        'hidden_columns',
        'order'
    ];

    protected function casts(): array
    {
        return [
            'filters' => 'array',
            'hidden_columns' => 'array'
        ];
    }

    protected static function booted(): void
    {
        static::updated(function (UserView $model) {
            Cache::forget("user_view:{$model->user_id}_{$model->table_name}_{$model->view_name}");
        });

        static::deleted(function (UserView $model) {
            Cache::forget("user_view:{$model->user_id}_{$model->table_name}_{$model->view_name}");
        });
    }

    /*=============================================
    =            Attributes
    =============================================*/

    /*=============================================
    =            Relationships
    =============================================*/

    /*=============================================
    =            Scopes
    =============================================*/

    public function scopeOfUser(Builder $query, int $userId)
    {
        $query->where('user_id', $userId);
    }

    public function scopeOfTable(Builder $query, string $table)
    {
        $query->where('table_name', $table);
    }

    /*=============================================
    =            Methods
    =============================================*/

    /** @return self */
    public static function getViewSettings(int $userId, string $table, string $view = '')
    {
        return Cache::remember("user_view:{$userId}_{$table}_{$view}",
            TimeIntervals::Month,
            function () use ($userId, $table, $view) {
                $model = UserView::query()
                    ->ofUser($userId)
                    ->ofTable($table)
                    ->when($view,
                        fn ($query, $view) => $query->where('view_name', $view),
                        fn ($query) => $query->whereNull('view_name')
                    )
                    ->first();

                if (!$model) {
                    $model = new self;
                    $model->table_name = $table;
                    $model->user_id = $userId;
                    $model->view_name = $view;
                }

                return $model;
            }
        );
    }

    public static function getCurrentUserViewSettings(string $table, string $view = '')
    {
        return self::getViewSettings(Auth::id(), $table, $view);
    }
}