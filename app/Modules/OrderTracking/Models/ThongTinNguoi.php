<?php

namespace App\Modules\OrderTracking\Models;

use App\Modules\Auth\Models\User;
use App\Modules\Core\Models\Traits\HasUserstamps;
use App\Modules\OrderTracking\Enums\LoaiKhachHang;
use App\Modules\OrderTracking\Enums\NguonThongTin;
use App\Modules\OrderTracking\Enums\ThongTinNguoiEnums;
use App\Modules\OrderTracking\Factories\ThongTinNguoiFactory;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property LoaiKhachHang $loai_khach_hang
 */
class ThongTinNguoi extends Model
{
    use HasFactory;
    use HasUserstamps;

    protected $table = 'thong_tin_nguois';

    protected $fillable = [
        'type',
        'user_id',
        'loai_khach_hang',
        'nguoi_nhan',
        'nguoi_gui',
        'ten',
        'so_dien_thoai',
        'dia_chi',
        'state',
        'post_code',
        'quoc_gia',
        'dia_diem_id',
        'created_at',
        'nguon_khach_hang',
    ];

    protected static function newFactory(): Factory
    {
        return ThongTinNguoiFactory::new();
    }

    protected function casts(): array
    {
        return [
            'type' => ThongTinNguoiEnums::class,
            'loai_khach_hang' => LoaiKhachHang::class,
            'nguoi_nhan' => 'boolean',
            'nguoi_gui' => 'boolean',
            'nguon_khach_hang' => NguonThongTin::class,
        ];
    }

    /*=============================================
    =            Attributes
    =============================================*/
    protected function phone(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (strpos($this->so_dien_thoai, '-') !== false) {
                    $phones = explode('-', $this->so_dien_thoai);
                } else {
                    $phones = [$this->so_dien_thoai];
                }
                $maskedPhones = [];
                // dd($phones);
                foreach ($phones as $phone) {
                    $cleanedPhone = preg_replace('/\D/', '', $phone);
                    $length = strlen($cleanedPhone);
                    $times = $length - 4;
                    if ($times >= 0) {
                        $maskedPhone = str_repeat('x', $times) . substr($cleanedPhone, -4);
                        $maskedPhones[] = $maskedPhone;
                    }
                }
                return implode(' - ', $maskedPhones);
            },
        );
    }

    public function canDeletedIn24h(): Attribute
    {
        return Attribute::make(
            get: function () {
                return $this->checkOrderTime();
            }
        );
    }

    /*=============================================
    =            Relationships
    =============================================*/
    public function nguoiBanHang(): HasMany
    {
        return $this->hasMany(DonHang::class, 'nguoi_ban_hang_id', 'id');
    }

    public function nguoiGui(): HasMany
    {
        return $this->hasMany(DonHang::class, 'nguoi_gui_id', 'id');
    }

    public function nguoiNhan(): HasMany
    {
        return $this->hasMany(DonHang::class, 'nguoi_nhan_id', 'id');
    }

    public function diaDiem(): BelongsTo
    {
        return $this->belongsTo(DiaDiem::class, 'dia_diem_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    /*=============================================
    =            Scopes
    =============================================*/

    /*=============================================
    =            Methods
    =============================================*/

    public function checkOrderTime()
    {
        $ngay = $this->created_at;
        return Carbon::parse($ngay)->diffInHours(now()) <= 24;
    }

    public function toFromDataAdmin()
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'ten' => $this->ten,
            'so_dien_thoai' => $this->so_dien_thoai,
            'dia_chi' => $this->dia_chi,
        ];
    }

    public function toFromDataKhachHang()
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'ten' => $this->ten,
            'so_dien_thoai' => $this->so_dien_thoai,
            'phone' => $this->phone,
            'loai_khach_hang' => $this->loai_khach_hang,
            'nguon_khach_hang' => $this->nguon_khach_hang,
            'nguoi_gui' => $this->nguoi_gui,
            'nguoi_nhan' => $this->nguoi_nhan,
            'dia_chi' => $this->dia_chi,
            'post_code' => $this->post_code,
            'state' => $this->state,
            'dia_diem_id' => $this->dia_diem_id,
            'image' => $this->image,
        ];
    }

    public function capNhatLoaiKhachHang(): void
    {
        if (in_array($this->loai_khach_hang, [
            LoaiKhachHang::vip,
            LoaiKhachHang::cu,
        ], true)) {
            return;
        }

        $soDonHang = $this->nguoiGui()
            ->limit(2)
            ->count();

        if ($soDonHang >= 2) {
            $this->update([
                'loai_khach_hang' => LoaiKhachHang::cu,
            ]);
        }
    }
}
