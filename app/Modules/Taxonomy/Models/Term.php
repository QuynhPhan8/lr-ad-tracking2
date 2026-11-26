<?php
namespace App\Modules\Taxonomy\Models;

use App\Modules\Taxonomy\Factories\TermFactory;
use App\Modules\Taxonomy\Taxonomy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Term extends Model
{
    use HasFactory;

    protected $fillable = [
        'parent_id',
        'type',
        'name',
        'slug',
        'display_order',
        'color',
    ];

    protected static function newFactory(): Factory
    {
        return TermFactory::new();
    }

    public static function booted()
    {
        static::creating(function(Term $model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->name);
            }

            $model->slug = self::makeSlugUnique($model->type, $model->slug);
        });

        static::updating(function(Term $model) {
            if (! $model->isDirty('slug')) return;

            if (empty($model->slug)) {
                $model->slug = Str::slug($model->name);
            }

            $model->slug = self::makeSlugUnique($model->type, $model->slug);
        });
    }

    /*=============================================
    =            Attributes
    =============================================*/

    /*=============================================
    =            Relationships
    =============================================*/

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    /*=============================================
    =            Scopes
    =============================================*/

    public function scopeDefaultOrder(Builder $query, $taxonomy)
    {
        if ($taxonomy->hasDisplayOrder) {
            $query->orderBy('display_order');
        }
        $query->orderBy('name');
        return $query;
    }

    public function scopeOfType(Builder $query, string $type)
    {
        return $query->where('type', $type);
    }

    /*=============================================
    =            Methods
    =============================================*/
    public function toOption()
    {
        return [
            'value' => $this->id,
            'label' => $this->name,
        ];
    }

    /**
     * Tạo các terms theo danh sách
     *
     * @param string $type
     * @param array $list Mảng terms, có dạng ['term1', 'term2',...] hoặc ['term1' => '#color1', 'term2' => '#color2',...]
     * @return void
     */
    public static function createTerms($type, $list)
    {
        $taxonomy = Taxonomy::getTaxonomy($type);

        if (empty($list) || !$taxonomy) return;

        $idx = 0;
        $isList = Arr::isAssoc($list);
        foreach ($list as $key => $value) {
            $idx++;
            $data = [];

            if ($isList) {
                $data = ['name' => $key, 'type' => $type];
                if ($taxonomy->hasColor) {
                    $data['color'] = $value;
                }
                if ($taxonomy->hasDisplayOrder) {
                    $data['display_order'] = $idx;
                }
            } else {
                $data = ['name' => $value, 'type' => $type];
                if ($taxonomy->hasDisplayOrder) {
                    $data['display_order'] = $idx;
                }
            }

            Term::create($data);
        }
    }

    /*---------- Slug ---------- */
    /**
     * Tự tạo slug, không dùng package của Spatie
     * vì cần check slug theo term type
     */

    private static function checkSlugExists($type, $slug, $ignore = null)
    {
        return Term::ofType($type)
            ->where('slug', $slug)
            ->when($ignore, function ($query, $ignore) {
                $query->where('id', '<>', $ignore);
            })
            ->exists();
    }

    private static function makeSlugUnique(string $type, string $slug, ?int $ignore = null)
    {
        $i = 1;
        $originalSlug = $slug;
        while (self::checkSlugExists($type, $slug, $ignore)) {
            $slug = $originalSlug.'-'.$i;
            $i++;
        }

        return $slug;
    }
}