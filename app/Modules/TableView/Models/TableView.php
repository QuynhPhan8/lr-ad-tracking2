<?php
namespace App\Modules\TableView\Models;

use App\Modules\TableView\Enums\TableViewType;

class TableView
{
    public TableViewType $type;
    public string $tableName;
    public string $viewTitle;
    public string $viewName;
    public array $filters;
    public string $sort;
    public array $hiddenColumns;
    public string $url;
    public bool $active;

    public static function make(string $viewName, string $viewTitle, TableViewType $type = TableViewType::System)
    {
        $model = new self;
        $model->viewTitle = $viewTitle;
        $model->viewName = $viewName;
        $model->type = $type;
        return $model;
    }

    public static function makeViewAll()
    {
        return self::make('all', __('Tất cả'));
    }

    public static function makeViewTrash()
    {
        return self::make('trash', __('Thùng rác'));
    }

    public function tableName(string $value): self
    {
        $this->tableName = $value;
        return $this;
    }

    public function sort(string $value): self
    {
        $this->sort = $value;
        return $this;
    }

    public function filters(array $value): self
    {
        $this->filters = $value;
        return $this;
    }

    public function hiddenColumns(array $value): self
    {
        $this->hiddenColumns = $value;
        return $this;
    }

    public function url(string $value): self
    {
        $this->url = $value;

        $urlPath = rtrim(preg_replace('/\?.*/', '', $value), '/');
        $this->active = request()->url() == $urlPath;

        return $this;
    }

    public function active(bool $active = true): self
    {
        $this->active = $active;
        return $this;
    }
}