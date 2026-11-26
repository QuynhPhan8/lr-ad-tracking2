<?php

namespace App\Roles;

class RoleNhanVien extends RoleBase
{
    public function getKey()
    {
        return 'nhan-vien';
    }

    public function getName()
    {
        return __('Nhân viên');
    }

    public function permissions()
    {
        return [
            /** System */
            'system' => [
                'access_backend',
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


            /** Thông tin người */
            'thongtinnguoi' => [
                'manage_terms_khach-hang',
                'view_khach-hang',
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
