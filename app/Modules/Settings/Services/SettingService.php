<?php

namespace App\Modules\Settings\Services;

use App\Exceptions\GeneralException;
use App\Modules\Settings\Models\Setting;
use BackedEnum;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SettingService
{
    private $cacheKey = 'gpc.settings';

    public function all()
    {
        return once(fn () => Cache::rememberForever($this->cacheKey, function () {
            return Setting::pluck('value', 'name');
        }));
    }

     /**
     * Retrieve setting value.
     *
     * @param  string  $key
     * @param  int  $default
     * @return string
     */
    public function get(string|BackedEnum $key, $default = null)
    {
        $key = $this->normalizeKey($key);

        return $this->all()->get($key, $default);
    }

     /**
     * Retrieve setting value as a Stringable instance.
     *
     * @param  string  $key
     * @param  mixed  $default
     * @return \Illuminate\Support\Stringable
     */
    public function string($key, $default = null)
    {
        return str($this->get($key, $default));
    }

    /**
     * Retrieve setting value as a boolean value.
     *
     * Returns true when value is "1", "true", "on", and "yes". Otherwise, returns false.
     *
     * @param  string|null  $key
     * @param  bool  $default
     * @return bool
     */
    public function boolean($key = null, $default = false)
    {
        return filter_var($this->get($key, $default), FILTER_VALIDATE_BOOLEAN);
    }

    /**
     * Retrieve setting value as an integer value.
     *
     * @param  string  $key
     * @param  int  $default
     * @return int
     */
    public function integer($key, $default = 0)
    {
        return intval($this->get($key, $default));
    }

    /**
     * Retrieve setting value as a float value.
     *
     * @param  string  $key
     * @param  float  $default
     * @return float
     */
    public function float($key, $default = 0.0)
    {
        return floatval($this->get($key, $default));
    }

    /**
     * Retrieve setting value from the request as a Carbon instance.
     *
     * @param  string  $key
     * @param  string|null  $format
     * @param  string|null  $tz
     * @return \Illuminate\Support\Carbon|null
     *
     * @throws \Carbon\Exceptions\InvalidFormatException
     */
    public function date($key, $format = null, $tz = null)
    {
        if (is_null($format)) {
            return Date::parse($this->get($key), $tz);
        }

        return Date::createFromFormat($format, $this->get($key), $tz);
    }

    /**
     * Retrieve setting value from the request as an enum.
     *
     * @template TEnum
     *
     * @param  string  $key
     * @param  class-string<TEnum>  $enumClass
     * @return TEnum|null
     */
    public function enum($key, $enumClass)
    {
        if (! enum_exists($enumClass) ||
            ! method_exists($enumClass, 'tryFrom')) {
            return null;
        }

        return $enumClass::tryFrom($this->get($key));
    }

    /**
     * Retrieve setting value from the request as a array.
     *
     * @param  array|string|null  $key
     * @return array
     */
    public function array($key)
    {
        $value = $this->get($key);

        if (blank($value)) {
            return [];
        }

        // Attempt to unserialize the value, but return the original value if that fails.
        return rescue(fn () => json_decode($value, true, 512, JSON_THROW_ON_ERROR), fn () => Arr::wrap($value));
    }

    /**
     * Retrieve setting value from the request as a collection.
     *
     * @param  array|string|null  $key
     * @return \Illuminate\Support\Collection
     */
    public function collect($key)
    {
        return collect($this->array($key));
    }

    public function set(string|BackedEnum $key, $value)
    {
        if ($key instanceof BackedEnum) {
            $key = $key->value;
        }

        // We really only need to update the value if it has changed
        // to prevent the cache being reset on the key.
        if (! $this->shouldSetNewValue(key: $key, newValue: $value)) {
            return null;
        }

        $result = Setting::updateOrInsert(
            ['name' => $key],
            ['value' => $value],
        );

        $this->clearCache();

        return $result;
    }

    public function setMany(array $data)
    {
        $data = collect($data);

        $shouldBeSavedData = $data->filter(function ($value, $key) {
            return $this->shouldSetNewValue($key, $value);
        })->map(function ($value, $key) {
            return [
                'name' => $key,
                'value' => $value ?? '',
            ];
        })->all();

        try {
            $result = DB::table('settings')->upsert(
                $shouldBeSavedData,
                ['name'],
                ['value']
            );

            $this->clearCache();
        }  catch (\Throwable $ex) {
            Log::error($ex);
            throw new GeneralException(__('admin.alert.update_general_error', ['name' => strtolower(__('Thiết lập'))]));
        }

        return $result;
    }

    protected function normalizeKey(string|BackedEnum $key): string
    {
        if ($key instanceof BackedEnum) {
            $key = $key->value;
        }

        return $key;
    }

    protected function shouldSetNewValue(string $key, $newValue): bool
    {
        return $newValue !== $this->get(key: $key);
    }

    protected function clearCache()
    {
        Cache::forget($this->cacheKey);
    }
}