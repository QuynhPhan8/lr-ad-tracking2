<?php
namespace App\Modules\Core\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

class FilterInMonth
{
    public function __construct(
        public string $column,
        public ?string $month
    ) { }

    public function __invoke(Builder $query)
    {
        if (!Carbon::canBeCreatedFromFormat($this->month, '!Ym') && !in_array($this->month, ['current'])) {
            return;
        }

        /**
         * format thêm dấu ! để chỉ lấy năm và tháng,
         * nếu không có thì php sẽ thêm ngày hiện tại của hệ thống
         * ví dụ 202406, với format 'Ym' nếu chạy trong ngày 31 thì sẽ ra 2024-07-01
         * vì php tự thêm ngày vào thành 2024-06-31 --> 2024-07-01
         * với format '!Ym' thì php không tự thêm ngày vào --> 2024-06-01
         */
        $query->when($this->month, function ($query, $month) {
            $date = $month == 'current' ? Carbon::today() : Carbon::createFromFormat('!Ym', $month);
            $fromDate = $date->startOfMonth()->format('Y-m-d');
            $toDate = $date->endOfMonth()->addDay()->format('Y-m-d');
            $query->whereBetween($this->column, [$fromDate, $toDate]);
        });
    }
}