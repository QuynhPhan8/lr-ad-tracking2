<?php

namespace App\ViewModels\TableComponent;

use App\Modules\TableView\Models\TableView;
use App\Modules\TableView\Models\UserView;
use Illuminate\Support\Collection;
use Illuminate\Support\Traits\Conditionable;

class TableOptions implements \JsonSerializable
{
    use Conditionable;

    public $columns;

    public $filterForm;

    public $ajaxUrl;

    public $pageUrl;

    public $ajaxOnly;

    public $tableClass;

    public $headerClass;

    public $rowClass;

    public $stickyHeader;

    public $hasCheckbox;

    public $checkboxField;

    public $highlightNegativeNumber;

    public $hasActions;

    public $showColumnsToggle;

    public $filterColumns;

    public $filterName;

    public $sortName;

    public $pageName;

    public $tableResponsive;

    public $hasSearch;

    public $searchPlaceholder;

    public $searchName;

    public $tableName;

    public $viewSettings;

    public $views;

    public $footer;

    public static function make(): TableOptions
    {
        $table = new self();
        $table->setPageUrl(url()->current());
        return $table;
    }

    public function jsonSerialize(): mixed
    {
        return array_filter((array) $this, function ($val) {
            return ! is_null($val);
        });
    }

    public function setColumns(?array $columns)
    {
        $this->columns = $columns;

        return $this;
    }

    public function setFilterForm(?array $filterForm)
    {
        $this->filterForm = $filterForm;

        return $this;
    }

    public function setAjaxUrl(?string $ajaxUrl)
    {
        $this->ajaxUrl = $ajaxUrl;

        return $this;
    }

    public function setPageUrl(?string $pageUrl)
    {
        $this->pageUrl = $pageUrl;

        return $this;
    }

    public function setAjaxOnly(?array $value)
    {
        $this->ajaxOnly = $value;

        return $this;
    }

    public function setTableClass(?string $value)
    {
        $this->tableClass = $value;

        return $this;
    }

    public function setHeaderClass(?string $value)
    {
        $this->headerClass = $value;

        return $this;
    }

    public function setRowClass(?string $value)
    {
        $this->rowClass = $value;

        return $this;
    }

    public function setStickyHeader(?bool $value = true)
    {
        $this->stickyHeader = $value;

        return $this;
    }

    public function setHasCheckbox(?bool $value = true)
    {
        $this->hasCheckbox = $value;

        return $this;
    }

    public function setCheckboxField(?string $value)
    {
        $this->checkboxField = $value;

        return $this;
    }

    public function setHighlightNegativeNumber(?bool $value = true)
    {
        $this->highlightNegativeNumber = $value;

        return $this;
    }

    public function setHasActions(?bool $value = true)
    {
        $this->hasActions = $value;

        return $this;
    }

    public function noActions()
    {
        $this->hasActions = false;

        return $this;
    }

    public function setShowColumnsToggle(?bool $value = true)
    {
        $this->showColumnsToggle = $value;

        return $this;
    }

    public function setFilterColumns(?int $value)
    {
        $this->filterColumns = $value;

        return $this;
    }

    public function setFilterName(string $value)
    {
        $this->filterName = $value;

        return $this;
    }

    public function setSortName(string $value)
    {
        $this->sortName = $value;

        return $this;
    }

    public function setPageName(string $value)
    {
        $this->pageName = $value;

        return $this;
    }

    public function setTableResponsive(bool $value = true)
    {
        $this->tableResponsive = $value;

        return $this;
    }

    public function hasSearch()
    {
        $this->hasSearch = true;

        return $this;
    }

    public function noSearch()
    {
        $this->hasSearch = false;

        return $this;
    }

    public function searchPlaceholder(string $value)
    {
        $this->searchPlaceholder = $value;

        return $this;
    }

    public function searchName(string $value)
    {
        $this->searchName = $value;

        return $this;
    }

    public function tableName(string $value)
    {
        $this->tableName = $value;

        return $this;
    }

    public function viewSettings(?UserView $value)
    {
        $this->viewSettings = $value;

        return $this;
    }

    public function views(array $views = [])
    {
        $this->views = $views;

        return $this;
    }

    public function showColumnsToggle($tableName)
    {
        $this->showColumnsToggle = true;
        $this->viewSettings(UserView::getCurrentUserViewSettings($tableName));

        return $this;
    }

    public function footer(Footer $footer)
    {
        $this->footer = $footer;
        return $this;
    }
}
