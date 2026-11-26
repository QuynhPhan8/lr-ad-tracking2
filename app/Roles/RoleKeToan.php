<?php
namespace App\Roles;

class RoleKeToan extends RoleBase
{
    public function getKey()
    {
        return 'ke-toan';
    }

    public function getName()
    {
        return __('Kế Toán');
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
        ];
    }
}