<?php
namespace App\Modules\Core\Models\Traits;

use Illuminate\Support\Collection;

trait CanLogAction
{
    public array $oldAttributes = [];

    public static function bootCanLogAction()
    {
        /** Lưu lại attributes cũ trước khi save */
        static::updating(function ($model) {
            $model->oldAttributes = $model->getRawOriginal();
        });
    }

    /** Lấy danh sách attributes không đưa vô log */
    public function getDoNotLog(): array
    {
        $doNotLog = $this->doNotLog ?? [];
        $configDoNotLog = config('site.activity_log_excluded', []);
        return array_values(array_unique(array_merge($configDoNotLog, $doNotLog)));
    }

    /** Lấy attributes để ghi log, loại trừ attributes trong $doNotLog */
    public function attributesToBeLogged(): Collection
    {
        $doNotLog = $this->getDoNotLog();
        return collect($this->getAttributes())->except($doNotLog);
    }

    /** Lấy attributes đã thay đổi để ghi log, loại trừ attributes trong $doNotLog */
    public function changesToBeLogged(): Collection
    {
        $doNotLog = $this->getDoNotLog();
        return collect($this->getChanges())->except($doNotLog);
    }

    /**
     * Lấy attributes cũ trước khi save để ghi log,
     * chỉ lấy attributes có sự thay đổi,
     * loại trừ attributes trong $doNotLog.
     * */
    public function oldAttributesToBeLogged(): Collection
    {
        $changeKeys = collect($this->getChanges())->keys()->all();
        $doNotLog = $this->getDoNotLog();
        return collect($this->oldAttributes)->except($doNotLog)->only($changeKeys);
    }
}