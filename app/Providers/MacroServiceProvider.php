<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Support\Stringable;

class MacroServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        $this->register_blueprint_macros();
        $this->register_eloquent_macros();
        $this->register_response_macros();
        $this->register_helpers_macros();
        $this->register_array_macros();
        $this->register_collection_macros();
        $this->register_carbon_macros();
        $this->register_string_macros();
        $this->register_cache_macros();
    }

    private function register_response_macros()
    {
        RedirectResponse::macro('bannerWithData', function ($message, $data) {
            /** @var RedirectResponse $this */
            return $this->with('flash', [
                'bannerStyle' => 'success',
                'banner' => $message,
                'data' => $data,
            ]);
        });

        RedirectResponse::macro('dangerBannerWithData', function ($message, $data) {
            /** @var RedirectResponse $this */
            return $this->with('flash', [
                'bannerStyle' => 'danger',
                'banner' => $message,
                'data' => $data,
            ]);
        });

        RedirectResponse::macro('flashSuccess', function ($message) {
            /** @var RedirectResponse $this */
            return $this->with('flash', [
                'bannerStyle' => 'success',
                'banner' => $message,
                'time' => Carbon::now(),
            ]);
        });

        RedirectResponse::macro('flashError', function ($message) {
            /** @var RedirectResponse $this */
            return $this->with('flash', [
                'bannerStyle' => 'danger',
                'banner' => $message,
                'time' => Carbon::now(),
            ]);
        });

        RedirectResponse::macro('flashStoreSuccess', function ($subject): RedirectResponse {
            /** @var RedirectResponse $this */
            return $this->with('flash', [
                'bannerStyle' => 'success',
                'banner' => __('admin.alert.create_successfully', ['name' => $subject]),
                'time' => Carbon::now(),
            ]);
        });

        RedirectResponse::macro('flashUpdateSuccess', function ($subject) {
            /** @var RedirectResponse $this */
            return $this->with('flash', [
                'bannerStyle' => 'success',
                'banner' => __('admin.alert.update_successfully', ['name' => $subject]),
                'time' => Carbon::now(),
            ]);
        });

        RedirectResponse::macro('flashDeleteSuccess', function ($subject) {
            /** @var RedirectResponse $this */
            return $this->with('flash', [
                'bannerStyle' => 'success',
                'banner' => __('admin.alert.delete_successfully', ['name' => $subject]),
                'time' => Carbon::now(),
            ]);
        });

        RedirectResponse::macro('flashRestoreSuccess', function ($subject) {
            /** @var RedirectResponse $this */
            return $this->with('flash', [
                'bannerStyle' => 'success',
                'banner' => __('admin.alert.restore_successfully', ['name' => $subject]),
                'time' => Carbon::now(),
            ]);
        });
    }

    private function register_helpers_macros()
    {
        Arr::macro('onlyOrAll', function ($array, $keys) {
            if (! empty($keys)) {
                return Arr::only($array, $keys);
            }

            return $array;
        });
    }

    private function register_blueprint_macros()
    {
        Blueprint::macro('userstamps', function () {
            /** @var Blueprint $this */
            $this->unsignedBigInteger('created_by')->nullable();
            $this->unsignedBigInteger('updated_by')->nullable();
            $this->unsignedBigInteger('deleted_by')->nullable();

            return $this;
        });

        Blueprint::macro('dropUserstamps', function () {
            /** @var Blueprint $this */
            $this->dropColumn([
                'created_by',
                'updated_by',
                'deleted_by',
            ]);
        });
    }

    private function register_eloquent_macros()
    {
        Builder::macro('whereLike', function ($columns, string $value) {
            /** @var Builder $this */
            $this->where(function (Builder $query) use ($columns, $value) {
                foreach (Arr::wrap($columns) as $column) {
                    $query->when(
                        Str::contains($column, '.'),

                        // Relational searches
                        function (Builder $query) use ($column, $value) {
                            $parts = explode('.', $column);
                            $relationColumn = array_pop($parts);
                            $relationName = implode('.', $parts);

                            return $query->orWhereHas(
                                $relationName,
                                function (Builder $query) use ($relationColumn, $value) {
                                    $query->where($relationColumn, 'LIKE', $value);
                                }
                            );
                        },

                        // Default searches
                        function (Builder $query) use ($column, $value) {
                            return $query->orWhere($column, 'LIKE', $value);
                        }
                    );
                }
            });

            return $this;
        });

        Builder::macro('whereFilterTrashed', function (?bool $value = null) {
            /** @var Builder $this */
            $this->when($value !== null, function ($query) use ($value) {
                $query->when($value,
                    fn ($query) => $query->onlyTrashed(),
                    fn ($query) => $query->withTrashed()
                );
            });

            return $this;
        });

        Builder::macro('filterBy', function (...$scopes) {
            collect($scopes)->each(function ($scope)  {
                /** @var Builder $this */
                $this->tap($scope);
            });

            return $this;
        });
    }

    private function register_array_macros()
    {
        Arr::macro('difference', function (array $a, array $b) {
            $intersect = array_intersect($a, $b);

            return array_merge(array_diff($a, $intersect), array_diff($b, $intersect));
        });

        Arr::macro('addSelectPlaceholder', function(array $array, string $label = '', mixed $value = '') {
            $label = filled($label) ? $label : __('general.option');
            return Arr::prepend($array, [
                'label' => __('general.option_placeholder', ["name" => $label ]),
                'value' => $value,
            ]);
        });

        Arr::macro('boolean', function (array $array, string $key, ?bool $default = null) {
            $result = Arr::get($array, $key);
            return $result !== null ? filter_var($result, FILTER_VALIDATE_BOOLEAN) : $default;
        });
    }

    private function register_collection_macros()
    {
        Collection::macro('toOptions', function (string $valueField = '', string $labelField = '') {
            $labelField = filled($labelField) ? $labelField : 'name';
            $valueField = filled($valueField) ? $valueField : 'id';

            /** @var Collection $this */
            return $this->map(fn ($item) => [
                'label' => $item->$labelField,
                'value' => $item->$valueField,
            ])->all();
        });

        Collection::macro('transformToOptions', function (
            bool $hasPlaceholder = false,
            string $placeholderLabel = '',
            mixed $placeholderValue = '',
            \Closure $callback = null
        ) {
            /** @var Collection $this */
            if (!is_null($callback)) {
                $this->transform($callback);
            } else {
                $this->transform(function ($item) {
                    return [
                        'label' => $item->name,
                        'value' => $item->id,
                    ];
                });
            }

            if ($hasPlaceholder) {
                $label = filled($placeholderLabel) ? $placeholderLabel : __('general.option');
                $this->prepend([
                    'label' => __('general.option_placeholder', ["name" => $label ]),
                    'value' => $placeholderValue,
                ]);
            }

            return $this;
        });

        Collection::macro('addSelectPlaceholder', function(string $label = '', mixed $value = '') {
            /** @var Collection $this */
            $label = filled($label) ? $label : __('general.option');
                $this->prepend([
                    'label' => __('general.option_placeholder', ["name" => $label ]),
                    'value' => $value,
                ]);
            return $this;
        });
    }

    private function register_carbon_macros()
    {
        Carbon::macro('formatDate', function () {
            $locale = app()->getLocale();
            $locales = config('site.available_locales');
            $dateFormat = array_key_exists($locale, $locales) ? $locales[$locale]['date_format'] : 'd-m-Y';

            /** @var Carbon $this */
            return $this->format($dateFormat);
        });

        Carbon::macro('formatDateTime', function () {
            $locale = app()->getLocale();
            $locales = config('site.available_locales');
            $dateFormat = array_key_exists($locale, $locales) ? $locales[$locale]['datetime_format'] : 'd-m-Y H:i';
            /** @var Carbon $this */
            return $this->format($dateFormat);
        });

        Carbon::macro('formatDateDMY', function () {
            /** @var Carbon $this */
            return $this->format('d-m-Y');
        });

        Carbon::macro('formatDateMDY', function () {
            /** @var Carbon $this */
            return $this->format('m-d-Y');
        });

        Carbon::macro('formatDateISO', function () {
            /** @var Carbon $this */
            return $this->format('Y-m-d');
        });

        Carbon::macro('formatDateTimeDMY', function () {
            /** @var Carbon $this */
            return $this->format('d-m-Y H:i');
        });

        Carbon::macro('formatDateTimeMDY', function () {
            /** @var Carbon $this */
            return $this->format('m-d-Y H:i');
        });

        Carbon::macro('formatDateTimeISO', function () {
            /** @var Carbon $this */
            return $this->format('Y-m-d H:i');
        });

        Carbon::macro('formatTime', function () {
            /** @var Carbon $this */
            return $this->format('H:i');
        });

        Carbon::macro('formatDateTimePicker', function () {
            /** @var Carbon $this */
            return $this->format('Y-m-d\TH:i');
        });

        Carbon::macro('secondsPerMinute', function () {
            return Carbon::SECONDS_PER_MINUTE;
        });

        Carbon::macro('secondsPerHour', function () {
            return 60 * 60;
        });

        Carbon::macro('secondsPerDay', function () {
            return 60 * 60 * 24;
        });

        Carbon::macro('secondsPerWeek', function () {
            return 60 * 60 * 24 * 7;
        });
    }

    private function register_string_macros()
    {
        Str::macro('acronym', function ($string, $delimiter = '') {
            if (empty($string)) {
                return '';
            }

            $acronym = '';
            foreach (preg_split('/[^\p{L}]+/u', $string) as $word) {
                if(!empty($word)){
                    $first_letter = mb_substr($word, 0, 1);
                    $acronym .= $first_letter . $delimiter;
                }
            }

            return $acronym;
        });

        Stringable::macro('acronym', function (string $delimiter = '') {
            /** @var Stringable $this */
            return new Stringable (Str::acronym($this->value, $delimiter));
        });
    }

    public function register_cache_macros(): void
    {
        Cache::macro('makeKey', function (string $prefix, mixed $parts = []) {
            $key = '';
            $parts = is_array($parts) ? implode('|', $parts) : $parts;
            $key = trim($parts) === '' ? '' : md5($parts);

            return $prefix.'-'.$key;
        });

        Cache::macro('makeGroupKey', function (string $prefix, mixed $parts) {
            $key = '';
            $parts = is_array($parts) ? implode('|', $parts) : $parts;
            $key = trim($parts) === '' ? $prefix : $prefix.'-'.$parts;

            return $key;
        });

        Cache::macro('rememberWithGroup', function ($group, $key, $ttl, $callback) {
            $ttl = $ttl ?? config('cache.cache_duration', 3600);

            if (! empty($group)) {
                $cachedGroup = once(fn () => Cache::get($group, []));
                if (is_array($cachedGroup) && ! in_array($key, $cachedGroup)) {
                    $cachedGroup[] = $key;
                    Cache::put($group, $cachedGroup, $ttl);
                }
            }

            $result = Cache::remember($key, $ttl, $callback);

            return $result;
        });

        Cache::macro('removeByGroup', function ($group) {
            if (empty($group)) {
                return;
            }

            $cachedGroup = Cache::get($group, []);

            if (blank($cachedGroup)) {
                return;
            }

            foreach ($cachedGroup as $key) {
                Cache::forget($key);
            }

            Cache::forget($group);
        });
    }
}
