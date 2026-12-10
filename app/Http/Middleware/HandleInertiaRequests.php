<?php

namespace App\Http\Middleware;

use App\Modules\Menu\Models\AppMenuCollection;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $menuItems = [];

        if (! app()->environment('testing')) {
            $menuName = $request->is(['admin', 'admin/*']) ? 'admin' : 'backend';
            $menuItems = AppMenuCollection::get($menuName)?->items();
        }

        $appLogo = settings()->get('site_logo');
        if (empty($appLogo)) {
            $appLogo = config('site.logo');
        }
        $appLogoMobile = settings()->get('site_logo_mobile');
        if (empty($appLogoMobile)) {
            $appLogoMobile = config('site.logo_mobile');
        }

        return array_merge(parent::share($request), [
            'auth' => [
                'user' => function () use ($request) {
                    if (! $user = $request->user()) {
                        return;
                    }

                    return [
                        'id' => $user->id,
                        'name' => $user->name,
                        'username' => $user->username,
                        'name' => $user->name,
                        'email' => $user->email,
                        'email_verified_at' => $user->email_verified_at,
                        'active' => $user->active,
                        'profile_photo_url' => $user->profile_photo_url,
                        'profile_photo_path' => $user->profile_photo_path,
                        'type' => $user->type,
                        'canAccessAdmin' => $user->canAccessAdmin(),
                        'isMasterAdmin' => $user->isMasterAdmin(),
                        'roles' => $user->roles->pluck('role')->toArray(),
                    ];
                },
            ],
            'jetstream' => [
                'flash' => $request->session()->get('flash', []),
            ],
            'locale' => app()->getLocale(),
            'locales' => array_values(config('site.available_locales')),
            'csrf_token' => csrf_token(),
            'backend_prefix' => config('site.backend_prefix'),
            'custom_flash' => $request->session()->get('custom_flash', []),
            'app_logo' => $appLogo,
            'app_logo_mobile' => $appLogoMobile,
            'backend_menu_position' => config('site.backend_menu_position', 'top'),
            'appMenu' => $menuItems,
        ]);
    }
}
