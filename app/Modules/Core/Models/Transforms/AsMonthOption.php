<?php
namespace App\Modules\Core\Models\Transforms;

use App\Modules\Core\Models\ValueObjects\SelectOption;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class AsMonthOption
{
    public function __invoke($model)
    {
        $date = Carbon::create($model->year, $model->month, 1);

        if ($date->isCurrentMonth()) {
            return SelectOption::make(__('Tháng này'), 'current');
        }

        return new SelectOption(Str::ucfirst($date->monthName).'-'.$date->year, $date->format('Ym'));
    }
}