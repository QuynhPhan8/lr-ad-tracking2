<?php

use App\Modules\DaiLy\Controllers\DaiLyController;
use App\Modules\OrderTracking\Controllers\BangLuongController;
use App\Modules\OrderTracking\Controllers\ChiPhiDanhMucController;
use App\Modules\OrderTracking\Controllers\ChiPhiHangMucController;
use App\Modules\OrderTracking\Controllers\ChiPhiPhieuController;
use App\Modules\OrderTracking\Controllers\DiaDiemController;
use App\Modules\OrderTracking\Controllers\DichVuController;
use App\Modules\OrderTracking\Controllers\DoiTacController;
use App\Modules\OrderTracking\Controllers\DonHang\DonHangController;
use App\Modules\OrderTracking\Controllers\DonHang\DonHangTrashedController;
use App\Modules\OrderTracking\Controllers\DonHang\PrintInDonHangController;
use App\Modules\OrderTracking\Controllers\DonHang\SearchDonHangController;
use App\Modules\OrderTracking\Controllers\ExcelExport;
use App\Modules\OrderTracking\Controllers\GoiHangController;
use App\Modules\OrderTracking\Controllers\KhachHangTuVanController;
use App\Modules\OrderTracking\Controllers\LichSuDonHangController;
use App\Modules\OrderTracking\Controllers\MatHangController;
use App\Modules\OrderTracking\Controllers\Photos\DonHangPhotosController;
use App\Modules\OrderTracking\Controllers\Photos\GoiHangPhotosController;
use App\Modules\OrderTracking\Controllers\QuocGiaController;
use App\Modules\OrderTracking\Controllers\ThongTinNguoiController;
use App\Modules\OrderTracking\Controllers\TinhTrangDonController;
use Illuminate\Support\Facades\Route;

Route::prefix('diadiem')
    ->name('diadiem.')
    ->controller(DiaDiemController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/find/{id}', 'find')->name('find');
        Route::post('/store', 'store')->name('store');
        Route::put('/{item}', 'update')->name('update');
        Route::delete('/{item}', 'delete')->name('delete');
    });

Route::prefix('quocgia')
    ->name('quocgia.')
    ->controller(QuocGiaController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/find/{id}', 'find')->name('find');
        Route::post('/store', 'store')->name('store');
        Route::put('/{item}', 'update')->name('update');
        Route::delete('/{item}', 'delete')->name('delete');
    });

Route::prefix('tinhtrang')
    ->name('tinhtrang.')
    ->controller(TinhTrangDonController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/find/{id}', 'find')->name('find');
        Route::post('/store', 'store')->name('store');
        Route::put('/{item}', 'update')->name('update');
        Route::delete('/{item}', 'delete')->name('delete');
    });

Route::prefix('mathang')
    ->name('mathang.')
    ->controller(MatHangController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/find/{id}', 'find')->name('find');
        Route::post('/store', 'store')->name('store');
        Route::put('/{item}', 'update')->name('update');
        Route::delete('/{item}', 'delete')->name('delete');

        Route::post('/active-mat-hang', 'activeMatHang')->name('active-mat-hang');
        Route::delete('/deactive-mat-hang/{id}', 'deactiveMatHang')->name('deactive-mat-hang');
    });

Route::prefix('thongtinnguoi')
    ->name('thongtinnguoi.')
    ->controller(ThongTinNguoiController::class)
    ->group(function () {
        Route::get('/admin', 'indexAdmin')->name('indexAdmin');
        Route::get('/khach-hang', 'indexKhachHang')->name('indexKhachHang');
        Route::get('/khach-hang/search', 'search')->name('searchKH');
        Route::get('/khach-hang/searchByDaiLy/{daiLyId}', 'searchByDaiLyId')->name('searchKHByDL');
        Route::get('/khach-hang-dai-ly', 'indexKhachHangDaiLy')->name('indexKhachHangDaiLy');
        Route::get('/find/{id}', 'find')->name('find');
        Route::get('/find-don-hang/{id}', 'findInDonHang')->name('findInDonHang');
        Route::post('/store', 'store')->name('store');
        Route::put('/{item}', 'update')->name('update');
        Route::delete('/{item}', 'delete')->name('delete');

        Route::get('/export', [ExcelExport::class, 'exportListKhachHang'])->name('export');

    });

Route::prefix('dichvu')
    ->name('dichvu.')
    ->controller(DichVuController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/find/{id}', 'find')->name('find');
        Route::post('/store', 'store')->name('store');
        Route::put('/{item}', 'update')->name('update');
        Route::delete('/{item}', 'delete')->name('delete');
    });
Route::prefix('doitac')
    ->name('doitac.')
    ->controller(DoiTacController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/find/{id}', 'find')->name('find');
        Route::post('/store', 'store')->name('store');
        Route::put('/{item}', 'update')->name('update');
        Route::delete('/{item}', 'delete')->name('delete');
    });
Route::prefix('bangluong')
    ->name('bangluong.')
    ->controller(BangLuongController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/find/{id}', 'find')->name('find');
        Route::get('/doanhthu', 'totalDoanhThuDonHangChoNhanVien')->name('tinhDoanhThu');
        Route::get('/create', 'create')->name('create');
        Route::get('/edit/{item}', 'edit')->name('edit');
        Route::post('/store', 'store')->name('store');
        Route::put('/{item}', 'update')->name('update');
        Route::delete('/{item}', 'delete')->name('delete');

        Route::post('/print-bang-luong', [PrintInDonHangController::class, 'printBangLuong'])->name('print_bang_luong');

    });

Route::prefix('khachhangtuvan')
    ->name('khachhangtuvan.')
    ->controller(KhachHangTuVanController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/find/{id}', 'find')->name('find');
        Route::get('/create', 'create')->name('create');
        Route::get('/edit/{item}', 'edit')->name('edit');
        Route::post('/store', 'store')->name('store');
        Route::put('/{item}', 'update')->name('update');
        Route::delete('/{item}', 'delete')->name('delete');

        Route::put('/{item}/quick_update', 'quick_update')->name('quick_update');
    });

Route::prefix('chiphi')
    ->name('chiphi.')
    ->controller(ChiPhiHangMucController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/find/{id}', 'find')->name('find');
        Route::post('/store', 'store')->name('store');
        Route::put('/{item}', 'update')->name('update');
        Route::delete('/{item}', 'delete')->name('delete');
    });
Route::prefix('danhmucchiphi')
    ->name('danhmucchiphi.')
    ->controller(ChiPhiDanhMucController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/find/{id}', 'find')->name('find');
        Route::post('/store', 'store')->name('store');
        Route::put('/{item}', 'update')->name('update');
        Route::delete('/{item}', 'delete')->name('delete');
    });

Route::prefix('phieuchiphi')
    ->name('phieuchiphi.')
    ->controller(ChiPhiPhieuController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/find/{id}', 'find')->name('find');
        Route::get('/create', 'create')->name('create');
        Route::get('/edit/{item}', 'edit')->name('edit');
        Route::post('/store', 'store')->name('store');
        Route::put('/{item}', 'update')->name('update');
        Route::delete('/{item}', 'delete')->name('delete');

        Route::delete('/{item}/remove-chi-phi', [ChiPhiHangMucController::class, 'removeChiPhi'])->name('remove-chi-phi');
        Route::get('get-hang-muc', [ChiPhiHangMucController::class, 'getHangMuc'])->name('get-hang-muc');
    });

Route::prefix('donhang')
    ->name('donhang.')
    ->controller(DonHangController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/draft', 'indexDraft')->name('draft');
        // Route::get('/don-hang-da-xoa',  [DonHangTrashedController::class, 'index'])->name('index_trashed');
        Route::get('/view/{name?}', 'index')->name('view');
        Route::get('/create', 'create')->name('create');
        Route::get('/createDHDL', 'createDHDL')->name('createDHDL');
        Route::get('/edit/{item}', 'edit')->name('edit');
        Route::get('/editDHDL/{item}', 'editDHDL')->name('editDHDL');
        Route::get('/view-lock/{item}', 'viewLock')->name('view_lock');
        Route::get('/open-lock/{item}', 'openLock')->name('open_lock');
        Route::get('/lock/{item}', 'lock')->name('lock');
        Route::get('/find/{id}', 'find')->name('find');
        Route::post('/store/{draft}', 'store')->name('store');
        Route::put('/{item}', 'update')->name('update');
        Route::put('/{item}/update_draft', 'updateDraft')->name('update_draft');
        Route::put('/{item}/quick_update', 'quick_update')->name('quick_update');
        Route::put('/{item}/restore', 'restore')->withTrashed()->name('restore');
        Route::delete('/{item}', 'delete')->withTrashed()->name('delete');

        Route::get('/tinhHoaHong', 'tinhHoaHong')->withTrashed()->name('tinhHoaHong');

        Route::post('/print-spm', [PrintInDonHangController::class, 'printSPM'])->name('print_spm');
        Route::post('/print-cong-van', [PrintInDonHangController::class, 'printCongVan'])->name('print_cong_van');
        Route::post('/print-label', [PrintInDonHangController::class, 'printLabel'])->name('print_label');
        Route::post('/print-bill', [PrintInDonHangController::class, 'printBill'])->name('print_bill');
        Route::post('/print-debit', [PrintInDonHangController::class, 'printDebit'])->name('print_debit');
        Route::post('/print-invoice', [PrintInDonHangController::class, 'printInvoice'])->name('print_invoice');

        Route::get('/export', [ExcelExport::class, 'exportListDonHang'])
            ->middleware('admin')
            ->name('export');

        Route::post('/store-khach_hang', [ThongTinNguoiController::class, 'storeInDonHang'])->name('store-khach-hang');
        Route::delete('/{item}/remove-tinh_trang', [LichSuDonHangController::class, 'delete'])->name('remove_tinh_trang');
        Route::delete('/{item}/remove-mat_hang', [MatHangController::class, 'deleteMatHang'])->name('remove-mat_hang');
        Route::delete('/{item}/remove-goi_hang', [GoiHangController::class, 'delete'])->name('remove-goi_hang');
        Route::post('/store-mat_hang', [MatHangController::class, 'storeInDonHang'])->name('store-mat-hang');
        Route::get('/xem-hanh-trinh/{id}', [SearchDonHangController::class, 'xemHanhTrinh'])->name('xem-hanh-trinh');

        Route::post('{item}/media/{collection}', [DonHangPhotosController::class, 'store'])->name('media.store');
        Route::delete('{item}/media/{collection}', [DonHangPhotosController::class, 'destroy'])->name('media.destroy');
        Route::post('{item}/goi-hang/{goiHang}/media', [GoiHangPhotosController::class, 'store'])->name('packages.media.store');
        Route::delete('{item}/goi-hang/{goiHang}/media', [GoiHangPhotosController::class, 'destroy'])->name('packages.media.destroy');

    });

Route::prefix('daily')
    ->name('daily.')
    ->controller(DaiLyController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/find/{id}', 'find')->name('find');
        Route::post('/store', 'store')->name('store');
        Route::put('/{item}', 'update')->name('update');
        Route::delete('/{item}', 'delete')->name('delete');
    });
