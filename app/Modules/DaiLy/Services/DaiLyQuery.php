<?php

namespace App\Modules\DaiLy\Services;

use App\Modules\DaiLy\Models\DaiLy;
use Illuminate\Support\Collection;

class DaiLyQuery
{
    public function getList()
    {
        $query = DaiLy::query()
            ->orderBy('id', 'desc');
            $list = $query->paginate();

            return $list->through(function($item) {
                return [
                    'id'=>$item->id,
                    'ten'=>$item->ten,
                    'phone'=>$item->phone,
                    'dia_chi'=>$item->dia_chi,
                ];
            });
    }

    public function getThongTin(int $id)
    {
        $query = DaiLy::find($id);
        //dd($query);
        return [
            'id' => $query->id,
            'ten_dai_ly' => $query->ten_dai_ly,
            'ten_nguoi_dai_dien' => $query->ten_nguoi_dai_dien,
            'phone' => $query->phone,
            'dia_chi' => $query->dia_chi,
        ];
    }

    public function getAsOptions( bool $hasPlaceholder = false, int $exclude = null): Collection
    {
        $query = DaiLy::query()
            ->when($exclude, function ($query, $exclude) {
                $query->where('id', '!=', $exclude);
            })
            ->orderBy('id', 'desc');
        return $query->get()
            ->map(function ($item) {
                $label = $item->ten_dai_ly . ' - ' . $item->phone;
                return [
                    'label' => $label,
                    'value' => $item->id,
                ];
            });
    }
}