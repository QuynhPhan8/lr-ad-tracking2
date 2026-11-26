<?php
namespace App\Modules\OrderTracking\Models;

use App\Modules\OrderTracking\Factories\DoiTacFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DoiTac extends Model
{
    use HasFactory;

    protected $table ='doi_tacs';

    protected $fillable = [
        'ten',
        'thu_tu',
    ];

    protected static function newFactory(): Factory
    {
        return DoiTacFactory::new();
    }

    protected function casts(): array
    {
        return [
            'created_at' =>'datetime',
        ];
    }

    /*=============================================
    =            Attributes
    =============================================*/

    /*=============================================
    =            Relationships
    =============================================*/
    public function donHangs(): HasMany
    {
        return $this->hasMany(DonHang::class, 'doi_tac_id', 'id');
    }
    
    /*=============================================
    =            Scopes
    =============================================*/

    /*=============================================
    =            Methods
    =============================================*/
}