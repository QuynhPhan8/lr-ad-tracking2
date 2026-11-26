<?php

namespace App\Roles;

class RoleAdmin extends RoleBase
{
    public function getKey()
    {
        return 'admin';
    }

    public function getName()
    {
        return __('Quản trị');
    }

    public function permissions()
    {
        return [
            /** System */
            'system' => [
                'access_admin',
                'access_backend',
                'view_log',
                'settings',
            ],

            /** User */
            'auth.users' => [
                'view',
                'create',
                'update',
                'lock',
                'update_password',
                'delete',
                'restore',
            ],

            /** Đơn hàng */
            'donhang' => [
                'manage_terms',
                'view',
                'create',
                'update',
                'delete',
                'bulk_delete',
                'bulk_restore',
            ],

            /** Địa điểm */
            'diadiem' => [
                'manage_terms',
                'view',
                'create',
                'update',
                'delete',
                'bulk_delete',
                'bulk_restore',
            ],

            /** Chi phí */
            'danhmucchiphi' => [
                'manage_terms',
                'view',
                'create',
                'update',
                'delete',
                'bulk_delete',
                'bulk_restore',
            ],
            'chiphi' => [
                'manage_terms',
                'view',
                'create',
                'update',
                'delete',
                'bulk_delete',
                'bulk_restore',
            ],
            'phieuchiphi' => [
                'manage_terms',
                'view',
                'create',
                'update',
                'delete',
                'bulk_delete',
                'bulk_restore',
            ],

            'quocgia' => [
                'manage_terms',
                'view',
                'create',
                'update',
                'delete',
                'bulk_delete',
                'bulk_restore',
            ],

            'doitac' => [
                'manage_terms',
                'view',
                'create',
                'update',
                'delete',
                'bulk_delete',
                'bulk_restore',
            ],

            /** Dịch vụ */
            'dichvu' => [
                'manage_terms',
                'view',
                'create',
                'update',
                'delete',
                'bulk_delete',
                'bulk_restore',
            ],

            /** Thông tin người */
            'thongtinnguoi' => [
                'manage_terms',
                'manage_terms_khach-hang',
                'manage_terms_khach-hang-dai-ly',
                'view_khach-hang',
                'view_khach-hang-dai-ly',
                'view_nhan-vien',
                'create',
                'update',
                'delete',
                'bulk_delete',
                'bulk_restore',
            ],

            /** Tình trạng */
            'tinhtrang' => [
                'manage_terms',
                'view',
                'create',
                'update',
                'delete',
                'bulk_delete',
                'bulk_restore',
            ],

            /** Mặt hàng */
            'mathang' => [
                'manage_terms',
                'view',
                'create',
                'update',
                'delete',
                'bulk_delete',
                'bulk_restore',
            ],

            /** Bảng lương */
            'bangluong' => [
                'manage_terms',
                'view',
                'create',
                'update',
                'delete',
                'bulk_delete',
                'bulk_restore',
            ],

            'khachhangtuvan' => [
                'manage_terms',
                'view',
                'create',
                'update',
                'delete',
                'bulk_delete',
                'bulk_restore',
            ],
        ];
    }
}
