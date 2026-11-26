<?php

namespace App\Roles;

class RoleDaiLy extends RoleBase
{
    public function getKey()
    {
        return 'dai-ly';
    }

    public function getName()
    {
        return __('Đại Lý');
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
                'createDHDL',
                'editDHDL',
                'create',
                'view',
                'update',
                'delete',
                'bulk_delete',
                'bulk_restore',
            ],


            /** Thông tin người */
            'thongtinnguoi' => [
                'manage_terms_khach-hang-dai-ly',
                'view_khach-hang-dai-ly',
                'create',
                'update',
                'delete',
                'bulk_delete',
                'bulk_restore',
            ],

        ];
    }
}
