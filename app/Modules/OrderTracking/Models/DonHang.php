<?php

namespace App\Modules\OrderTracking\Models;

use App\Modules\Core\Models\Traits\CanLogAction;
use App\Modules\Core\Models\Traits\HasUserstamps;
use App\Modules\DaiLy\Models\DaiLy;
use App\Modules\OrderTracking\Enums\NguonThongTin;
use App\Modules\OrderTracking\Factories\DonHangFactory;
use App\Modules\OrderTracking\Traits\HasMedia;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

class DonHang extends Model
{
    use HasFactory;
    use HasUserstamps;
    use SoftDeletes;
    use CanLogAction;
    use HasMedia;

    protected $table = 'don_hangs';

    protected $fillable = [
        'can_xuat_don',
        'chargeable_weight',
        'created_at',
        'cuoc_ban',
        'cuoc_ban_le',
        'cuoc_dai_ly',
        'cuoc_den_bu',
        'cuoc_lalamove',
        'da_nhan_hang',
        'da_thanh_toan',
        'da_thanh_toan_dai_ly',
        'dia_diem_den_id',
        'dich_vu_id',
        'doi_tac_id',
        'don_gia',
        'don_giam_gia',
        'don_hang_loi',
        'don_gioi_thieu',
        'don_nhap',
        'ghi_chu',
        'giam_gia',
        'gross_weight',
        'hoa_hong',
        'locked_at',
        'loi_nhuan',
        'ma_noi_dia',
        'ngay_tao',
        'nguoi_ban_hang_id',
        'nguoi_gui_id',
        'dai_ly_id',
        'nguoi_nhan_id',
        'phu_thu',
        'so_van_don_chuyen_tiep',
        'so_van_don_noi_bo',
        'ten_mat_hang',
        'thoi_gian_giao_du_kien',
        'thuong_hoa_hong',
        'tien_thu_thieu',
        'tinh_trang_hien_tai',
        'updated_at',
        'vat',
        'nguon_khach_hang',
        'document_photos',
        'vat_photos',
        'sender_photos',
        'ty_suat_loi_nhuan',
        'loi_nhuan_gop_tong',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'ngay_tao' => 'datetime',
            'don_nhap' => 'datetime',
            'locked_at' => 'datetime',
            'da_thanh_toan_dai_ly' => 'boolean',
            'da_thanh_toan' => 'boolean',
            'da_nhan_hang' => 'boolean',
            'can_xuat_don' => 'boolean',
            'don_hang_loi' => 'boolean',
            'don_giam_gia' => 'boolean',
            'don_gioi_thieu' => 'boolean',
            'nguon_khach_hang' => NguonThongTin::class,
            'sender_photos' => 'array',
            'vat_photos' => 'array',
            'document_photos' => 'array',
        ];
    }

    protected $appends = [
        'sender_photo_count',
        'document_photo_count',
        'vat_photo_count',
        'sender_photo_urls',
        'vat_photo_urls',
        'document_photo_urls',
    ];

    protected static function newFactory(): Factory
    {
        return DonHangFactory::new();
    }

    public static function boot()
    {
        parent::boot();

        // Gọi hàm này khi tạo mới một bản ghi
        static::creating(function ($donHang) {
            $donHang->da_thanh_toan_dai_ly = 0;
            $donHang->da_thanh_toan = 0;
            $donHang->da_nhan_hang = 0;
            $donHang->can_xuat_don = 0;
            $donHang->don_hang_loi = 0;
            $donHang->don_giam_gia = 0;
            $donHang->don_gioi_thieu = 0;
        });
    }

    /*=============================================
    =            Attributes
    =============================================*/
    protected function totalCuocBanPhuThu(): Attribute
    {
        return Attribute::make(
            get: function () {
                return (float) $this->cuoc_ban + $this->cuoc_ban_le + $this->phu_thu - $this->giam_gia;
            },
        );
    }

    protected function totalCuocBanVat(): Attribute
    {
        return Attribute::make(
            get: function () {
                $cuocban = (float) $this->cuoc_ban + $this->cuoc_ban_le + $this->phu_thu - $this->giam_gia;
                return (float) ($cuocban * ((100 + $this->vat) / 100));
            },
        );
    }

    protected function tinhVat(): Attribute
    {
        return Attribute::make(
            get: function () {
                $cuocban = (float) $this->cuoc_ban + $this->cuoc_ban_le + $this->phu_thu - $this->giam_gia;
                return (float) ($cuocban * ($this->vat / 100));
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

    protected function senderPhotoCount(): Attribute
    {
        return Attribute::get(
            fn () => count($this->sender_photos ?? [])
        );
    }

    protected function documentPhotoCount(): Attribute
    {
        return Attribute::get(
            fn () => count($this->document_photos ?? [])
        );
    }

    protected function vatPhotoCount(): Attribute
    {
        return Attribute::get(
            fn () => count($this->vat_photos ?? [])
        );
    }

    /*=============================================
    =            Relationships
    =============================================*/
    public function tinhTrangs(): BelongsToMany
    {
        return $this->belongsToMany(TinhTrangDon::class, 'lich_su_don_hangs', 'don_hang_id', 'tinh_trang_id')
            ->withPivot(['id', 'ghi_chu', 'local', 'thoi_gian_van_chuyen'])
            ->orderByPivot('thoi_gian_van_chuyen');
    }

    public function matHangs(): BelongsToMany
    {
        return $this->belongsToMany(MatHang::class, 'thong_tin_kien_hangs', 'don_hang_id', 'mat_hang_id')
            ->withPivot(['id', 'ghi_chu', 'so_luong', 'don_vi', 'don_gia', 'tong_cong', 'dia_diem_id']);
    }

    public function goiHangs(): HasMany
    {
        return $this->hasMany(GoiHang::class, 'don_hang_id', 'id');
    }

    public function lichSu(): HasMany
    {
        return $this->hasMany(LichSuDonHang::class, 'don_hang_id', 'id');
    }

    public function thongTinKienHang(): HasMany
    {
        return $this->hasMany(ThongTinKienHang::class, 'don_hang_id');
    }

    public function doiTacs(): BelongsTo
    {
        return $this->belongsTo(DoiTac::class, 'doi_tac_id', 'id');
    }

    public function dichVus(): BelongsTo
    {
        return $this->belongsTo(DichVu::class, 'dich_vu_id', 'id');
    }

    public function diaDiemDen(): BelongsTo
    {
        return $this->belongsTo(DiaDiem::class, 'dia_diem_den_id', 'id');
    }

    public function nguoiBanHang(): BelongsTo
    {
        return $this->belongsTo(ThongTinNguoi::class, 'nguoi_ban_hang_id', 'id');
    }

    public function nguoiGui(): BelongsTo
    {
        return $this->belongsTo(ThongTinNguoi::class, 'nguoi_gui_id', 'id');
    }

    public function nguoiNhan(): BelongsTo
    {
        return $this->belongsTo(ThongTinNguoi::class, 'nguoi_nhan_id', 'id');
    }

    public function daiLy(): BelongsTo
    {
        return $this->belongsTo(DaiLy::class, 'dai_ly_id', 'id');
    }
    /*=============================================
    =            Scopes
    =============================================*/

    /*=============================================
    =            Methods
    =============================================*/

    public function getSenderPhotoUrlsAttribute(): array
    {
        return collect($this->sender_photos ?? [])
            ->map(fn ($path) => \Illuminate\Support\Facades\Storage::disk('public')->url($path))
            ->values()
            ->all();
    }

    public function getVatPhotoUrlsAttribute(): array
    {
        return $this->getPhotoUrls($this->vat_photos);
    }

    public function getDocumentPhotoUrlsAttribute(): array
    {
        return $this->getPhotoUrls($this->document_photos);
    }

    public function tinhTrangHienTai()
    {
        $ngayHienTai = now();

        $lichSu = $this->lichSu()
            ->where('thoi_gian_van_chuyen', '<=', $ngayHienTai)
            ->orderBy('thoi_gian_van_chuyen', 'desc')
            ->first();

        if ($lichSu) {
            $tinhTrangHT = $lichSu->tinhTrangs;
        } else {
            $tinhTrangHT = null;
        }

        return $tinhTrangHT;
    }

    public function listTinhTrangNow()
    {
        $ngayHienTai = now();

        $lichSuList = $this->lichSu()
            ->with(['tinhTrangs'])
            ->where('thoi_gian_van_chuyen', '<=', $ngayHienTai)
            ->orderBy('thoi_gian_van_chuyen', 'desc')
            ->get();

        return $lichSuList->map(function ($item) {
            return [
                'thoi_gian_van_chuyen' => Carbon::parse($item->thoi_gian_van_chuyen)->formatDateTime(),
                'tinh_trang' => $item->tinhTrangs->ten,
                'local' => $item->local,
                'ghi_chu' => $item->ghi_chu,
            ];
        });
    }

    // sinh mã tự động
    public function generateAutoCode()
    {
        $prefix = 'AD'; // Tiền tố mã đơn hàng
        $dateTime = Carbon::now()->format('YmdHis'); // Định dạng thời gian: NămThángNgày_GiờPhútGiây
        return $prefix . '' . $dateTime;
    }

    public function checkOrderTime()
    {
        return $this->created_at->diffInHours(now()) <= 24;
    }

    public function draft()
    {
        return (bool) ($this->don_nhap)


        ;
    }

    public function locked()
    {
        return (bool) ($this->locked_at)
        ;
    }

    public function isLocked()
    {
        $this->update(['locked_at' => $this->freshTimestamp()]);
    }

    public function openLocked()
    {
        $this->update(['locked_at' => null]);
    }

    /*=============================================
    =            Log            =
    =============================================*/
    public function filterLogItemChanges($changes, $logItem)
    {
        $nguoi_ban_hang_id = $changes->get('nguoi_ban_hang_id');
        $nguoi_gui_id = $changes->get('nguoi_gui_id');
        $nguoi_nhan_id = $changes->get('nguoi_nhan_id');
        $doi_tac_id = $changes->get('doi_tac_id');
        $dich_vu_id = $changes->get('dich_vu_id');
        $dia_diem_den_id = $changes->get('dia_diem_den_id');

        if (! $nguoi_ban_hang_id && ! $nguoi_gui_id && ! $nguoi_nhan_id && $doi_tac_id && $dich_vu_id && $dia_diem_den_id) {
            return $changes;
        }
        if ($nguoi_ban_hang_id) {
            $nguoiBan = ThongTinNguoi::where('id', $nguoi_ban_hang_id)->first();
            $changes->put('nguoi_ban_hang_id', $nguoiBan?->ten);
        }
        if ($nguoi_gui_id) {
            $nguoiGui = ThongTinNguoi::where('id', $nguoi_gui_id)->first();
            $changes->put('nguoi_gui_id', $nguoiGui?->ten);
        }
        if ($nguoi_nhan_id) {
            $nguoiNhan = ThongTinNguoi::where('id', $nguoi_nhan_id)->first();
            $changes->put('nguoi_nhan_id', $nguoiNhan?->ten);
        }
        if ($dich_vu_id) {
            $item = DichVu::where('id', $dich_vu_id)->first();
            $changes->put('dich_vu_id', $item?->ten);
        }
        if ($doi_tac_id) {
            $item = DoiTac::where('id', $doi_tac_id)->first();
            $changes->put('doi_tac_id', $item?->ten);
        }
        if ($dia_diem_den_id) {
            $item = DiaDiem::where('id', $dia_diem_den_id)->first();
            $changes->put('dia_diem_den_id', $item?->ten);
        }

        return $changes;
    }
}
