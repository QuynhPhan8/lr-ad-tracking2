<?php

namespace App\Modules\OrderTracking\Models;

use App\Modules\OrderTracking\Factories\MatHangFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MatHang extends Model
{
    use HasFactory;

    protected $table = 'mat_hangs';

    protected $fillable = [
        'ten',
        'deactived_at',
    ];

    protected static function newFactory(): Factory
    {
        return MatHangFactory::new();
    }

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'deactived_at'=>'datetime',
        ];
    }

    /*=============================================
    =            Attributes
    =============================================*/
    protected function active(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->deactived_at === null,
        );
    }
    /*=============================================
    =            Relationships
    =============================================*/
    public function donHangs(): BelongsToMany
    {
        return $this->belongsToMany(DonHang::class, 'thong_tin_kien_hangs', 'mat_hang_id', 'don_hang_id')
            ->withPivot(['id','ghi_chu','so_luong','don_vi','don_gia','tong_cong','dia_diem_id']);
    }
    public function thongTinKienHang(): HasMany
    {
        return $this->hasMany(ThongTinKienHang::class, 'mat_hang_id');
    }

    /*=============================================
    =            Scopes
    =============================================*/
    public function scopeActive(Builder $query)
    {
        $query->whereNull('deactived_at');
    }

    public function scopeInactive(Builder $query)
    {
        $query->whereNotNull('deactived_at');
    }
    /*=============================================
    =            Methods
    =============================================*/
    public function activate()
    {
        $this->update(['deactived_at' => null]);
    }

    public function deactivate()
    {
        $this->update(['deactived_at' => $this->freshTimestamp()]);
    }
}
