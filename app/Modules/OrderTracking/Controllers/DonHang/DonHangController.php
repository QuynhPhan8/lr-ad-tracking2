<?php

namespace App\Modules\OrderTracking\Controllers\DonHang;

use App\Http\Controllers\Controller;
use App\Modules\Auth\Models\User;
use App\Modules\DaiLy\Models\DaiLy;
use App\Modules\DaiLy\Services\DaiLyQuery;
use App\Modules\OrderTracking\Components\DonHangTable;
use App\Modules\OrderTracking\Enums\LoaiKhachHang;
use App\Modules\OrderTracking\Enums\NguonThongTin;
use App\Modules\OrderTracking\Enums\TypePackage;
use App\Modules\OrderTracking\Enums\UnitGood;
use App\Modules\OrderTracking\Models\DonHang;
use App\Modules\OrderTracking\Models\ThongTinNguoi;
use App\Modules\OrderTracking\Requests\DonHang\DonHangStoreRequest;
use App\Modules\OrderTracking\Requests\DonHang\DonHangUpdateRequest;
use App\Modules\OrderTracking\Services\DiaDiemService;
use App\Modules\OrderTracking\Services\DichVuService;
use App\Modules\OrderTracking\Services\DoiTacService;
use App\Modules\OrderTracking\Services\DonHang\DonHangCommand;
use App\Modules\OrderTracking\Services\DonHang\DonHangQuery;
use App\Modules\OrderTracking\Services\MatHangService;
use App\Modules\OrderTracking\Services\ThongTinNguoi\ThongTinNguoiQuery;
use App\Modules\OrderTracking\Services\TinhTrangDonService;
use App\Modules\TableView\Models\TableView;
use App\Rules\TimePeriod;
use App\ViewModels\Components\BreadcrumbItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class DonHangController extends Controller
{
    private $resourceName = 'đơn hàng';

    private $routes = [
        'index' => 'backend.donhang.index',
        'create' => 'backend.donhang.create',
        'createDHDL' => 'backend.donhang.createDHDL',
        'find' => 'backend.donhang.find',
        'edit' => 'backend.donhang.edit',
        'editDHDL' => 'backend.donhang.editDHDL',
        'view_lock' => 'backend.donhang.view_lock',
        'store' => 'backend.donhang.store',
        'update' => 'backend.donhang.update',
        'restore' => 'backend.donhang.restore',
        'delete' => 'backend.donhang.delete',
    ];

    public function __construct(
        private DonHangQuery $donHangQuery,
        private DonHangCommand $donHangCommand,
        private TinhTrangDonService $tinhTrangDonService,
        private MatHangService $matHangService,
        private DoiTacService $doiTacService,
        private DichVuService $dichVuService,
        private DiaDiemService $diaDiemService,
        private ThongTinNguoiQuery $thongTinNguoiQuery,
        private DaiLyQuery $daiLyQuery,
    ) {}

    public function index(Request $request)
    {
        Gate::authorize('view', DonHang::class);

        $validated = $request->validate([
            'search' => ['string'],
            'trash' => ['boolean'],
            'sort' => ['string'],
            'filter.daThanhToanDaiLy' => ['string'],
            'filter.khachChuaThanhToan' => ['string'],
            'filter.khachChuaNhanHang' => ['string'],
            'filter.canxuatdon' => ['string'],
            'filter.cuocdaily' => ['string'],
            'filter.loinhuan' => ['string'],
            'filter.phuthu' => ['string'],
            'filter.nguoiban' => ['numeric', 'integer'],
            'filter.nguoigui' => ['numeric', 'integer'],
            'filter.nguoinhan' => ['numeric', 'integer'],
            'filter.month' => [new TimePeriod()],
            'filter.dichvu' => ['numeric', 'integer'],
            'filter.diadiem' => ['numeric', 'integer'],
            'filter.doitac' => ['numeric', 'integer'],
            'filter.tinhtrang' => ['numeric', 'integer'],
            'filter.loaikhachhang' => ['string'],
            'filter.loaidichvu' => ['string'],
            'filter.ngay' => ['date'],
            'filter.ngaybatdau' => ['date'],
            'filter.ngayketthuc' => ['date'],
            'filter.nguon' => ['string'],
        ]);

        $validated['draft'] = false;

        $table = DonHangTable::make()
            ->request($validated);

        $role = Auth::user()->getRolesKey();

        return Inertia::render('Backend/Order/DonHang/DonHangIndex', [
            'tableData' => $table->data(),
            'tableOptions' => fn () => $table->options()
                ->views($this->views()),
            'pageTitle' => __('Quản lý :name', ['name' => __($this->resourceName)]),
            'tableTitle' => __('Danh sách :name', ['name' => __($this->resourceName)]),
            'resourceName' => __($this->resourceName),
            'breadcrumb' => $this->makeBreadcrumb(),
            'routes' => $this->routes,
            'role' => $role,
            'doiTac' => $this->doiTacService->getAsOptions(),
            'tinhTrangDon' => $this->tinhTrangDonService->getAsOptions(),
        ]);
    }

    public function indexDraft(Request $request)
    {
        Gate::authorize('view', DonHang::class);

        $validated = $request->validate([
            'search' => ['string'],
            'trash' => ['boolean'],
            'sort' => ['string'],
            'filter.daThanhToanDaiLy' => ['string'],
            'filter.khachChuaThanhToan' => ['string'],
            'filter.khachChuaNhanHang' => ['string'],
            'filter.canxuatdon' => ['string'],
            'filter.nguoiban' => ['numeric', 'integer'],
            'filter.nguoigui' => ['numeric', 'integer'],
            'filter.nguoinhan' => ['numeric', 'integer'],
            'filter.month' => [new TimePeriod()],
            'filter.dichvu' => ['numeric', 'integer'],
            'filter.diadiem' => ['numeric', 'integer'],
            'filter.doitac' => ['numeric', 'integer'],
            'filter.tinhtrang' => ['numeric', 'integer'],
            'filter.loaikhachhang' => ['string'],
            'filter.loaidichvu' => ['string'],
            'filter.ngay' => ['date'],
            'filter.ngaybatdau' => ['date'],
            'filter.ngayketthuc' => ['date'],
        ]);

        $validated['draft'] = true;

        $table = DonHangTable::make()
            ->request($validated);

        $role = Auth::user()->getRolesKey();

        return Inertia::render('Backend/Order/DonHang/DonHangDraftIndex', [
            'tableData' => $table->data(),
            'tableOptions' => fn () => $table->options(),
            'pageTitle' => __('Quản lý :name', ['name' => __($this->resourceName)]),
            'tableTitle' => __('Danh sách :name', ['name' => 'đơn hàng nháp']),
            'resourceName' => 'đơn hàng nháp',
            'breadcrumb' => $this->makeBreadcrumb(),
            'routes' => $this->routes,
            'role' => $role,
            'doiTac' => $this->doiTacService->getAsOptions(),
            'tinhTrangDon' => $this->tinhTrangDonService->getAsOptions(),
        ]);
    }

    public function find(int $id)
    {
        $item = $this->donHangQuery->findById($id);
        return response()->json($item);
    }

    public function create()
    {
        Gate::authorize('create', DonHang::class);
        return $this->renderFormPage(new DonHang());

    }

    public function createDHDL()
    {
        Gate::authorize('createDHDL', DonHang::class);
        return $this->renderFormDHDLPage(new DonHang());

    }

    public function edit(DonHang $item)
    {
        // Gate::authorize('update', $item);
        return $this->renderFormPage($item);
    }

    public function editDHDL(DonHang $item)
    {
        // Gate::authorize('update', $item);
        return $this->renderFormDHDLPage($item);
    }

    public function viewLock(DonHang $item)
    {
        $role = Auth::user()->getRolesKey();

        $data = collect([
            'breadcrumb' => $this->makeBreadcrumb($item),
            'pageTitle' => __('Đơn hàng'),
            'formTitle' => __('Thông tin đơn hàng'),
            'donHang' => $this->makeFormDataView($item),
            'role' => $role,
        ]);

        return Inertia::render('Backend/Order/DonHang/DonHangEditView', $data);
    }

    public function lock(Request $request, DonHang $item)
    {
        if (! $item->locked_at) {
            $item->isLocked();
        }

        if ($request->input('index')) {
            return $this->respondWithSuccess([
                'message' => __('Khóa đơn hàng thành công'),
            ]);
        }
        return redirect()->route($this->routes['view_lock'], $item->id)
            ->flashSuccess('Khóa đơn hàng thành công');

    }

    public function openLock(Request $request, DonHang $item)
    {
        $item->openLocked();

        if ($request->input('index')) {
            return $this->respondWithSuccess([
                'message' => __('Mở đơn hàng thành công'),
            ]);
        }
        return redirect()->route($this->routes['edit'], $item->id)
            ->flashSuccess('Mở khóa thành công');

    }

    private function renderFormPage(DonHang $item)
    {
        $tinhTrangIds = $this->tinhTrangDonService->getAsOptions();
        $matHangIds = $this->matHangService->getAsOptions();
        $diaDiemIds = $this->diaDiemService->getAsOptions();
        $adminIds = $this->thongTinNguoiQuery->getAsOptions('admin');
        $nguoiGuiIds = $this->thongTinNguoiQuery->getAsOptions('khachHang', 'nguoiGui');
        $nguoiNhanIds = $this->thongTinNguoiQuery->getAsOptions('khachHang', 'nguoiNhan');
        $doiTacIds = $this->doiTacService->getAsOptions();
        $dichVuIds = $this->dichVuService->getAsOptions();
        $loaiKH = LoaiKhachHang::options();
        $donVi = UnitGood::options();
        $type = TypePackage::options();
        $kh = new ThongTinNguoi();
        $khachHang = $kh->toFromDataKhachHang();
        $nguonKhachHang = NguonThongTin::options();

        $role = Auth::user()->getRolesKey();

        $pageTitle = $item->id
            ? __('Chỉnh sửa :name', ['name' => __($this->resourceName)])
            : __('Thêm mới :name', ['name' => __($this->resourceName)]);

        $view = $item->id ? 'Backend/Order/DonHang/DonHangEdit' : 'Backend/Order/DonHang/DonHangCreate';

        $data = collect([
            'donHang' => $this->makeFormData($item),
            'tinhTrangIds' => $tinhTrangIds,
            'matHangIds' => $matHangIds,
            'diaDiemIds' => $diaDiemIds,
            'doiTacIds' => $doiTacIds,
            'dichVuIds' => $dichVuIds,
            'adminIds' => $adminIds,
            'nguoiGuiIds' => $nguoiGuiIds,
            'nguoiNhanIds' => $nguoiNhanIds,
            'donViMatHang' => $donVi,
            'typeGoiHang' => $type,
            'nguonKhachHang' => $nguonKhachHang,
            'role' => $role,
            'pageTitle' => $pageTitle,
            'formTitle' => __('Thông tin đơn hàng'),
            'trashedMessage' => __('Đơn hàng này đã bị xoá'),
            'breadcrumb' => $this->makeBreadcrumb($item),
            'routes' => $this->routes,
            'resourceName' => __($this->resourceName),
        ])
            ->when(! $item->id, function ($data) use ($khachHang, $loaiKH) {
                return $data->merge([
                    'khachHangNew' => $khachHang,
                    'loaiKH' => $loaiKH,
                ]);
            });
        return Inertia::render($view, $data);
    }

    private function renderFormDHDLPage(DonHang $item)
    {
        /** @var User */
        $user = Auth::user();
        $daiLy = DaiLy::where('user_id', '=', $user->id)->first();
        $nguoiBan = ThongTinNguoi::where('id', '=', $daiLy->nguoi_gioi_thieu_id)->first();

        $tinhTrangIds = $this->tinhTrangDonService->getAsOptions();
        $matHangIds = $this->matHangService->getAsOptions();
        $diaDiemIds = $this->diaDiemService->getAsOptions();
        $nguoiNhanIds = $this->thongTinNguoiQuery->getAsOptions('khachHang', null, $user->id);
        $doiTacIds = $this->doiTacService->getAsOptions();
        $dichVuIds = $this->dichVuService->getAsOptions();
        $loaiKH = LoaiKhachHang::options();
        $donVi = UnitGood::options();
        $type = TypePackage::options();
        $kh = new ThongTinNguoi();
        $khachHang = $kh->toFromDataKhachHang();
        $nguonKhachHang = NguonThongTin::options();

        $role = Auth::user()->getRolesKey();

        $pageTitle = $item->id
            ? __('Chỉnh sửa :name', ['name' => __($this->resourceName)])
            : __('Thêm mới :name', ['name' => __($this->resourceName)]);

        $view = 'Backend/Order/DonHang/DonHangDaiLyForm';

        $data = collect([
            'donHang' => $this->makeFormData($item),
            'daiLy' => $daiLy,
            'nguoiBan' => $nguoiBan,
            'tinhTrangIds' => $tinhTrangIds,
            'matHangIds' => $matHangIds,
            'diaDiemIds' => $diaDiemIds,
            'doiTacIds' => $doiTacIds,
            'dichVuIds' => $dichVuIds,
            'nguoiNhanIds' => $nguoiNhanIds,
            'donViMatHang' => $donVi,
            'typeGoiHang' => $type,
            'nguonKhachHang' => $nguonKhachHang,
            'role' => $role,
            'pageTitle' => $pageTitle,
            'formTitle' => __('Thông tin đơn hàng'),
            'trashedMessage' => __('Đơn hàng này đã bị xoá'),
            'breadcrumb' => $this->makeBreadcrumb($item),
            'routes' => $this->routes,
            'resourceName' => __($this->resourceName),
        ])
            ->when(! $item->id, function ($data) use ($khachHang, $loaiKH) {
                return $data->merge([
                    'khachHangNew' => $khachHang,
                    'loaiKH' => $loaiKH,
                ]);
            });
        return Inertia::render($view, $data);
    }

    public function store(DonHangStoreRequest $request, string $status)
    {
        $item = $this->donHangCommand->store($request->validated());

        if ($status === 'draft') {
            $item->don_nhap = now();
            $item->save();
        }

        if (Auth::user()->hasRole('dai-ly')) {
            return redirect()->route($this->routes['editDHDL'], $item->id)
                ->flashUpdateSuccess(__($this->resourceName));
        }
        return redirect()->route($this->routes['edit'], $item->id)
            ->flashUpdateSuccess(__($this->resourceName));
    }

    public function update(DonHangUpdateRequest $request, DonHang $item)
    {
        $this->donHangCommand->update($item, $request->validated());

        return redirect()->back()
            ->flashUpdateSuccess(__($this->resourceName));
    }

    public function updateDraft(Request $request, DonHang $item)
    {
        $item->don_nhap = null;
        $item->save();

        return redirect()->route($this->routes['edit'], $item->id)
            ->flashSuccess('tạo đơn hàng thành công');
    }

    public function delete(DonHang $item)
    {
        // Gate::authorize('delete', $item);
        // if (Gate::denies('delete', $item)) {
        //     return redirect()->route($this->routes['index'])
        //     ->flashError('Bạn chỉ có thể xóa đơn hàng trong vòng 24 giờ.');
        // }

        $item = $this->donHangCommand->delete($item);

        return redirect()->route($this->routes['index'], $item->id)
            ->flashDeleteSuccess(__($this->resourceName));
    }

    public function restore(DonHang $item)
    {
        // Gate::authorize('delete', $item);
        $this->donHangCommand->restore($item);

        return redirect()->back()
            ->flashUpdateSuccess(__('Khôi phục đơn hàng thành công'));
    }

    public function tinhHoaHong(Request $request)
    {
        $DIM = $request->input('weight');
        $cuocBan = $request->input('cuocBan');
        $donGiamGia = $request->input('donGiamGia');
        $donLo = $request->input('donLoi');
        $donGioiThieu = $request->input('donGioiThieu');
        $dichVuId = $request->input('dichVuId');

        $dichVu = $this->dichVuService->findById($dichVuId);

        if (!$dichVu) {
            return response()->json([
                'message' => 'Không tìm thấy dịch vụ',
            ], 404);
        }

        $phanTrams = $dichVu->phanTrams;

       if ($donGiamGia) {
            $maDieuKien = 'don_giam_gia';
        } elseif ($donLo) {
            $maDieuKien = 'don_hang_lo';
        } elseif ($donGioiThieu) {
            $maDieuKien = 'giam_doc_gioi_thieu';
        } else {
            $maDieuKien = null;
        }

        if ($maDieuKien) {
            $hoaHong = $phanTrams
                ->firstWhere('ma_dieu_kien', $maDieuKien)
                ->phan_tram ?? 0;
        } else {
            $phanTram = $phanTrams
                ->where('loai', 'can_nang')
                ->first(function ($item) use ($DIM) {
                    return $DIM >= $item->min
                        && ($item->max === null || $DIM < $item->max);
                });

            $hoaHong = $phanTram->phan_tram ?? 0;
        }

        $thuong = ($cuocBan * $hoaHong) / 100;

        return response()->json([
            'hoaHong' => $hoaHong,
            'thuong' => $thuong,
        ]);
    }

    public function quick_update(Request $request, DonHang $item)
    {
        $this->donHangCommand->quickUpdated($item, $request->all());

        return redirect()->back()
            ->flashUpdateSuccess(__($this->resourceName));
    }

    private function makeFormData(DonHang $item)
    {
        $nguoiBan = $item->id ? $this->thongTinNguoiQuery->getThongTin($item->nguoi_ban_hang_id) : [];
        $nguoiGui = ($item->id && $item->nguoi_gui_id) ? $this->thongTinNguoiQuery->getThongTin($item->nguoi_gui_id) : [];
        $nguoiNhan = $item->id ? $this->thongTinNguoiQuery->getThongTin($item->nguoi_nhan_id) : [];
        $daiLy = ($item->id && $item->dai_ly_id) ? $this->daiLyQuery->getThongTin($item->dai_ly_id) : [];
        $dichVu = $item->id ? $this->dichVuService->getDichVu($item->dich_vu_id) : [];
        $so_van_don_noi_bo = $item->id ? $item->so_van_don_noi_bo : $item->generateAutoCode();
        $first_tinh_trang = $this->tinhTrangDonService->getFirstTinhTrang();

        return [
            'id' => $item->id,
            'ten_mat_hang' => $item->ten_mat_hang,
            'ghi_chu' => $item->ghi_chu,
            'so_van_don_noi_bo' => $so_van_don_noi_bo,
            'so_van_don_chuyen_tiep' => $item->so_van_don_chuyen_tiep,
            'ma_noi_dia' => $item->ma_noi_dia,
            'da_thanh_toan_dai_ly' => $item->da_thanh_toan_dai_ly,
            'da_nhan_hang' => $item->da_nhan_hang,
            'da_thanh_toan' => $item->da_thanh_toan,
            'can_xuat_don' => $item->can_xuat_don,
            'don_hang_loi' => $item->don_hang_loi,
            'don_giam_gia' => $item->don_giam_gia,
            'don_gioi_thieu' => $item->don_gioi_thieu,
            'ngay_tao' => $item->id ? $item->ngay_tao : now(),
            'thoi_gian_giao_du_kien' => $item->thoi_gian_giao_du_kien,
            'dia_diem_den_id' => $item->dia_diem_den_id,
            'doi_tac_id' => $item->doi_tac_id,
            'gross_weight' => $item->gross_weight,
            'chargeable_weight' => $item->chargeable_weight ?? 0,
            'vat' => $item->vat ?? 0,
            'don_gia' => $item->don_gia ?? 0,
            'cuoc_lalamove' => $item->cuoc_lalamove ? $item->cuoc_lalamove : 0,
            'hoa_hong' => $item->hoa_hong ? $item->hoa_hong : 0,
            'thuong_hoa_hong' => $item->thuong_hoa_hong ? $item->thuong_hoa_hong : 0,
            'cuoc_ban' => $item->cuoc_ban ? $item->cuoc_ban : 0,
            'cuoc_ban_le' => $item->cuoc_ban_le ? $item->cuoc_ban_le : 0,
            'cuoc_dai_ly' => $item->cuoc_dai_ly ? $item->cuoc_dai_ly : 0,
            'phu_thu' => $item->phu_thu ? $item->phu_thu : 0,
            'giam_gia' => $item->giam_gia ? $item->giam_gia : 0,
            'loi_nhuan' => $item->loi_nhuan ? $item->loi_nhuan : 0,
            'loi_nhuan_gop_tong' => $item->loi_nhuan_gop_tong ? $item->loi_nhuan_gop_tong : 0,
            'ty_suat_loi_nhuan' => $item->ty_suat_loi_nhuan ? $item->ty_suat_loi_nhuan : 0,
            'cuoc_den_bu' => $item->cuoc_den_bu ? $item->cuoc_den_bu : 0,
            'tien_thu_thieu' => $item->tien_thu_thieu ? $item->tien_thu_thieu : 0,
            'tinh_trang_hien_tai' => $item->id ? $item->tinh_trang_hien_tai : '',
            'tinhTrangs' => $item->id ? $this->donHangQuery->getTinhTrang($item->id) : [$first_tinh_trang],
            'matHangs' => $item->id ? $this->donHangQuery->getMatHang($item->id) : [],
            'goiHangs' => $item->id ? $this->donHangQuery->getGoiHang($item->id) : [],
            'dich_vu_id' => $item->dich_vu_id,
            'nguoi_gui_id' => $item->nguoi_gui_id,
            'dai_ly_id' => $item->dai_ly_id,
            'nguoi_ban_hang_id' => $item->nguoi_ban_hang_id,
            'nguoi_nhan_id' => $item->nguoi_nhan_id,
            'don_nhap' => $item->don_nhap,
            'locked_at' => $item->locked_at,
            'nguoiNhan' => $nguoiNhan,
            'nguoiGui' => $nguoiGui,
            'nguoiBan' => $nguoiBan,
            'daiLy' => $daiLy,
            'dichVu' => $dichVu,
            'draft' => $item?->draft(),
            'nguon_khach_hang' => $item->nguon_khach_hang,
            'sender_photos' => $item->sender_photos ?? [],
            'sender_photo_urls' => $item->sender_photo_urls ?? [],
            'document_photos' => $item->document_photos ?? [],
            'document_photo_urls' => $item->document_photo_urls ?? [],
            'vat_photos' => $item->vat_photos ?? [],
            'vat_photo_urls' => $item->vat_photo_urls ?? [],

        ];
    }

    private function makeFormDataView(DonHang $item)
    {
        $nguoiBan = $item->nguoi_ban_hang_id ? $this->thongTinNguoiQuery->getThongTin($item->nguoi_ban_hang_id) : [];
        $nguoiGui = $item->nguoi_gui_id ? $this->thongTinNguoiQuery->getThongTin($item->nguoi_gui_id) : [];
        $nguoiNhan = $item->nguoi_nhan_id ? $this->thongTinNguoiQuery->getThongTin($item->nguoi_nhan_id) : [];
        $dichVu = $this->dichVuService->getDichVu($item->dich_vu_id);
        $so_van_don_noi_bo = $item->so_van_don_noi_bo;

        return [
            'id' => $item->id,
            'ten_mat_hang' => $item->ten_mat_hang,
            'ghi_chu' => $item->ghi_chu,
            'so_van_don_noi_bo' => $so_van_don_noi_bo,
            'so_van_don_chuyen_tiep' => $item->so_van_don_chuyen_tiep,
            'ma_noi_dia' => $item->ma_noi_dia,
            'da_thanh_toan_dai_ly' => $item->da_thanh_toan_dai_ly,
            'da_nhan_hang' => $item->da_nhan_hang,
            'da_thanh_toan' => $item->da_thanh_toan,
            'can_xuat_don' => $item->can_xuat_don,
            'don_hang_loi' => $item->don_hang_loi,
            'don_giam_gia' => $item->don_giam_gia,
            'don_gioi_thieu' => $item->don_gioi_thieu,
            'ngay_tao' => Carbon::parse($item->ngay_tao)->setTimezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i'),
            'thoi_gian_giao_du_kien' => $item->thoi_gian_giao_du_kien,
            'dia_diem_den' => $item->diaDiemDen->ten,
            'doi_tac' => $item->doiTacs?->ten,
            'gross_weight' => $item->gross_weight,
            'chargeable_weight' => $item->chargeable_weight ?? 0,
            'vat' => $item->vat ?? 0,
            'don_gia' => $item->don_gia ?? 0,
            'cuoc_lalamove' => $item->cuoc_lalamove,
            'hoa_hong' => $item->hoa_hong,
            'thuong_hoa_hong' => $item->thuong_hoa_hong,
            'cuoc_ban' => $item->cuoc_ban,
            'cuoc_ban_le' => $item->cuoc_ban_le ?? 0,
            'giam_gia' => $item->giam_gia ?? 0,
            'cuoc_dai_ly' => $item->cuoc_dai_ly,
            'phu_thu' => $item->phu_thu,
            'loi_nhuan' => $item->loi_nhuan,
            'loi_nhuan_gop_tong' => $item->loi_nhuan_gop_tong,
            'ty_suat_loi_nhuan' => $item->ty_suat_loi_nhuan,
            'cuoc_den_bu' => $item->cuoc_den_bu,
            'tien_thu_thieu' => $item->tien_thu_thieu,
            'tinh_trang_hien_tai' => $item->tinh_trang_hien_tai,
            'tinhTrangs' => $this->donHangQuery->getTinhTrang($item->id),
            'matHangs' => $this->donHangQuery->getMatHang($item->id),
            'goiHangs' => $this->donHangQuery->getGoiHang($item->id),
            'nguoiNhan' => $nguoiNhan,
            'nguoiGui' => $nguoiGui,
            'nguoiBan' => $nguoiBan,
            'dichVu' => $dichVu,
            'don_nhap' => $item->don_nhap,
            'locked_at' => $item->locked_at,
            'draft' => $item?->draft(),
            'nguon_khach_hang' => $item->nguon_khach_hang,
        ];
    }

    private function makeBreadcrumb(?DonHang $item = null)
    {
        if ($item?->draft()) {
            $collect = collect([new BreadcrumbItem(__('Đơn hàng nháp'), route('backend.donhang.draft'))])
                ->when(
                    $item?->id,
                    fn ($collection) => $collection->push(new BreadcrumbItem($item->so_van_don_noi_bo))
                );
        } else {
            $collect = collect([new BreadcrumbItem(__('Đơn hàng'), route('backend.donhang.index'))])
                ->when(
                    $item?->id,
                    fn ($collection) => $collection->push(new BreadcrumbItem($item->so_van_don_noi_bo))
                );
        }
        return $collect;
    }

    private function views()
    {
        $routeIndex = 'backend.donhang.index';
        $routeView = 'backend.donhang.view';

        return [
            TableView::makeViewAll()->url(route($routeIndex)),
            TableView::makeViewTrash()->url(route($routeView, ['name' => 'trash', 'trash' => true])),
        ];
    }

    private function getThuongByDoanhThu(float $weight)
    {
        $thuong = 0;

        switch ($weight) {
            case ($weight <= 20):
                // Xử lý khi weight dưới 20
                $thuong = 7;
                break;

            case ($weight > 20 && $weight <= 70):
                $thuong = (float) 5.5;
                break;

            case ($weight > 70 && $weight <= 100):
                $thuong = 5;
                break;
            case ($weight > 100 && $weight <= 300):
                $thuong = (float) 4.5;
                break;
            case ($weight > 300 && $weight <= 500):
                $thuong = (float) 3.5;
                break;
            case ($weight > 500 && $weight <= 1000):
                $thuong = (float) 3;
                break;
            case ($weight > 1000):
                $thuong = (float) 2;
                break;

            default:
                echo 'Không xác định DIM.';
                break;
        }
        return $thuong;
    }
}
