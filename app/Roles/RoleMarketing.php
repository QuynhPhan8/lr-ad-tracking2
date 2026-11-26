<?php
namespace App\Roles;

class RoleMarketing extends RoleBase
{
    public function getKey()
    {
        return 'marketing';
    }

    public function getName()
    {
        return __('Marketing');
    }

    public function permissions()
    {
        return [
            /** System */
            'system' => [
                'access_backend',
            ],

            /** Post */
            'post' => [
                'manage_terms',
                'view',
                'viewAny',
                'create',
                'update',
                'updateAny',
                'delete',
                'deleteAny',
                'bulk_delete',
                'bulk_restore',
            ],
        ];
    }
}