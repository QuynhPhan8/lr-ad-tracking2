<?php

namespace App\ViewModels\TableComponent;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TableData
{
    public $rows;

    public $filter;

    public $sort;

    public $searchValue;

    public $quickLinks = [];

    public PaginationData $pagination;

    public $footerData = [];

    public static function make(): TableData
    {
        return new self();
    }

    public function setRows($rows)
    {
        $this->rows = $rows;

        return $this;
    }

    public function setFilter(?array $filter)
    {
        $this->filter = $filter;

        return $this;
    }

    public function setSort(?string $sort)
    {
        $this->sort = $sort;

        return $this;
    }

    public function setPagination(mixed $paginator)
    {
        $this->pagination = PaginationData::from($paginator);

        return $this;
    }

    public function setList($list)
    {
        if (!$list) return $this;

        $this->setRows($list->items())
            ->setPagination($list);
        return $this;
    }

    public function setSearch($search)
    {
        $this->searchValue = $search;
        return $this;
    }

    public function setQuickLinks($quickLinks)
    {
        $this->quickLinks = $quickLinks;
        return $this;
    }

    public function setFooterData($value)
    {
        $this->footerData = $value;
        return $this;
    }
}
