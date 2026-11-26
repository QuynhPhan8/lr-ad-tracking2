<?php

namespace App\ViewModels\TableComponent;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;

class PaginationData
{
    public function __construct(
        public int $totalPages = 0,
        public int $current = 1,
        public int $pageSize = 15,
        public int $totalRows = 0,
        public string $pageName = 'page'
    ) {
    }

    public static function from(mixed $paginator)
    {
        if ($paginator instanceof LengthAwarePaginator) {
            return PaginationData::fromPaginator($paginator);
        }

        return is_array($paginator) ? PaginationData::fromArray($paginator) : new PaginationData();
    }

    /**
     * @param  array  $arr { totalPages, current, pageSize, totalRows, pageName }
     * @return PaginationData
     */
    public static function fromArray(array $arr)
    {
        return new self(
            totalPages: Arr::get($arr, 'totalPages'),
            current: Arr::get($arr, 'current'),
            pageSize: Arr::get($arr, 'pageSize'),
            totalRows: Arr::get($arr, 'totalRows'),
            pageName: Arr::get($arr, 'pageName'),
        );
    }

    public static function fromPaginator(LengthAwarePaginator $pager)
    {
        return new self(
            totalPages: $pager->lastPage(),
            current: $pager->currentPage(),
            pageSize: $pager->perPage(),
            totalRows: $pager->total(),
            pageName: $pager->getPageName(),
        );
    }
}
