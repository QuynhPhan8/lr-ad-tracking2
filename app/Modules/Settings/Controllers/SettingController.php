<?php

namespace App\Modules\Settings\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Settings\Services\SettingService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SettingController extends Controller
{
    public function __construct(
        private SettingService $settingService
    ) { }

    public function index()
    {
        $siteName = $this->settingService->get('site_name', config('app.name'));
        $siteLogo = $this->settingService->get('site_logo');
        $siteLogoMobile = $this->settingService->get('site_logo_mobile');
        $siteIcon = $this->settingService->get('site_icon');

        return Inertia::render('Admin/Settings/General', [
            'siteName' => $siteName,
            'siteLogo' => $siteLogo,
            'siteLogoMobile' => $siteLogoMobile,
            'siteIcon' => $siteIcon,
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'siteName' => ['string'],
            'siteLogo' => ['string'],
            'siteLogoMobile' => ['string'],
            'siteIcon' => ['string'],
        ]);

        $settingData = [
            'site_name' => $validated['siteName'],
            'site_logo' => $validated['siteLogo'],
            'site_logo_mobile' => $validated['siteLogoMobile'],
            'site_icon' => $validated['siteIcon'],
        ];

        $this->settingService->setMany($settingData);

        return back()->flashSuccess(__('admin.alert.update_successfully', ['name' => __('Thiết lập')]));
    }
}