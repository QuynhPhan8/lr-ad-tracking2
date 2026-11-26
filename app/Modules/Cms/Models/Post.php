<?php

namespace App\Modules\Cms\Models;

use App\Modules\Cms\Enums\PostStatus;
use App\Modules\Cms\Factories\PostFactory;
use App\Modules\Core\Models\Traits\HasUserstamps;
use App\Modules\Taxonomy\Models\Term;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Gate;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Post extends Model
{
    use HasFactory;
    use SoftDeletes;
    use HasSlug;
    use HasUserstamps;

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'image',
        'published_at',
        'post_status',
        'category_id',
    ];

    protected static function newFactory(): Factory
    {
        return PostFactory::new();
    }

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'post_status' => PostStatus::class
        ];
    }

    /*=============================================
    =            Attributes
    =============================================*/

    public function categoryNames(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->categories->pluck('name')->join(', '),
        );
    }

    public function categories(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->terms->where('type', 'category'),
        );
    }

    public function tags(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->terms->where('type', 'tag'),
        );
    }

    public function allows(): Attribute
    {
        return Attribute::make(
            get: fn () => [
                'update' => Gate::allows('update', $this),
                'delete' => Gate::allows('delete', $this),
            ],
        );
    }

    /*=============================================
    =            Relationships
    =============================================*/

    public function terms(): BelongsToMany
    {
        return $this->belongsToMany(Term::class, 'post_term', 'post_id', 'term_id');
    }

    /*=============================================
    =            Scopes
    =============================================*/

    public function scopeDefaultOrder($query)
    {
        return $query->orderBy('id', 'desc');
    }

    /*=============================================
    =            Methods
    =============================================*/

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug')
            ->preventOverwrite();
    }

    public function toFormData()
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'category_id' => $this->category_id,
            'excerpt' => $this->excerpt,
            'content' => $this->content,
            'image' => $this->image,
            'post_status' => $this->post_status ?? PostStatus::Draft,
            'published_at' => $this->published_at?->formatDateTimePicker(),
            'created_at' => $this->created_at?->formatDateTime(),
            'updated_at' => $this->updated_at?->formatDateTime(),
            'creator_name' => $this->creator?->name,
            'editor_name' => $this->editor?->name,
            'is_trashed' => $this->trashed(),

            'category_ids' => $this->categories->pluck('id'),
            'tag_ids' => $this->tags->values()->transformToOptions(),
        ];
    }
}