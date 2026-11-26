<?php

namespace App\Modules\OrderTracking;

use App\Modules\OrderTracking\Services\PostQuery;
use App\Modules\Menu\Models\AppMenu;
use App\Modules\Menu\Models\AppMenuItem;
use App\Modules\Taxonomy\Taxonomy;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\ServiceProvider;
use TorMorten\Eventy\Facades\Eventy;

class OrderTrackingServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Eventy::addAction('register_backend_menu', function ($menu) {
            /** @var AppMenu $menu */
            $menu->addItems([
                AppMenuItem::make(__('Quản lý đơn hàng'))
                    ->nolink()
                    ->icon('bi bi-box-seam')
                    ->order(10)
                    ->addItems([
                        AppMenuItem::make(__('Đơn hàng'), route('backend.donhang.index'))
                            ->permissions('donhang.view'),
                        AppMenuItem::make(__('Địa điểm'), route('backend.diadiem.index'))
                            ->permissions('diadiem.view'),
                        AppMenuItem::make(__('Dịch vụ'), route('backend.dichvu.index'))
                            ->permissions('dichvu.view'),
                        AppMenuItem::make(__('Đối tác'), route('backend.doitac.index'))
                            ->permissions('doitac.view'),
                        AppMenuItem::make(__('Mặt hàng'), route('backend.mathang.index'))
                            ->permissions('mathang.view'),
                        AppMenuItem::make(__('Tình trạng đơn hàng'), route('backend.tinhtrang.index'))
                            ->permissions('tinhtrang.view'),
                        AppMenuItem::make(__('Quốc gia'), route('backend.quocgia.index'))
                            ->permissions('quocgia.view'),
                    ]),
                    AppMenuItem::make(__('Quản lý khách hàng'))
                    ->nolink()
                    ->icon('bi bi-person-bounding-box')
                    ->order(10)
                    ->addItems([
                        AppMenuItem::make(__('Quản lý khách hàng'), route('backend.thongtinnguoi.indexKhachHang'))
                        ->permissions('thongtinnguoi.manage_terms_khach-hang'),
                        AppMenuItem::make(__('Quản lý khách hàng đại lý'), route('backend.thongtinnguoi.indexKhachHangDaiLy'))
                        ->permissions('thongtinnguoi.manage_terms_khach-hang-dai-ly'),
                        AppMenuItem::make(__('Quản lý liên hệ'), route('backend.khachhangtuvan.index'))
                        ->permissions('khachhangtuvan.manage_terms'),
                    ]),

                    AppMenuItem::make(__('Quản lý nhân viên'))
                    ->nolink()
                    ->icon('bi bi-person-gear')
                    ->order(10)
                    ->addItems([
                        AppMenuItem::make(__('Quản lý nhân viên'), route('backend.thongtinnguoi.indexAdmin'))
                            ->permissions('thongtinnguoi.manage_terms'),
                        AppMenuItem::make(__('Bảng lương nhân viên'), route('backend.bangluong.index'))
                            ->permissions('bangluong.manage_terms'),
                    ])->permissions('thongtinnguoi.manage_terms'),

                    AppMenuItem::make(__('Quản lý chi phí'))
                    ->nolink()
                    ->icon('bi bi-cash-coin')
                    ->order(10)
                    ->addItems([
                        AppMenuItem::make(__('Hạng mục chi phí'), route('backend.chiphi.index'))
                            ->permissions('chiphi.manage_terms'),
                        AppMenuItem::make(__('Danh mục chi phí'), route('backend.danhmucchiphi.index'))
                            ->permissions('danhmucchiphi.manage_terms'),
                        AppMenuItem::make(__('Bảng phiếu chi phí'), route('backend.phieuchiphi.index'))
                            ->permissions('phieuchiphi.manage_terms'),
                    ])->permissions('danhmucchiphi.manage_terms'),

                ]);
        }, 20, 1);
    }
}
