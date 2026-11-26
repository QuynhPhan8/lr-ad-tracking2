<?php

namespace App\Modules\OrderTracking\Enums;

use App\Modules\Core\Enums\Contracts\HasLabel;
use App\Modules\Core\Enums\Traits\InteractWithEnum;

enum NguonThongTin: string implements HasLabel
{
    use InteractWithEnum;

    case zalo_oa = 'zalo_oa';
    case zalo_ads = 'zalo_ads';
    case zalo_ca_nhan = 'zalo_ca_nhan';
    case fanpage = 'fanpage';
    case facebook = 'facebook';
    case facebook_ads = 'facebook_ads';
    case email = 'email';
    case hotline = 'hotline';
    case whatsapp = 'whatsapp';
    case telegram = 'telegram';
    case tiktok = 'tiktok';
    case tiktok_ads = 'tiktok_ads';
    case google_tim_kiem = 'google_tim_kiem';
    case google_ads = 'google_ads';
    case google_map = 'google_map';
    case khach_truc_tiep = 'khach_truc_tiep';
    case khach_cu_gioi_thieu = 'khach_cu_gioi_thieu';
    case khach_cu_quay_lai = 'khach_cu_quay_lai';
    case nguoi_quen_gioi_thieu = 'nguoi_quen_gioi_thieu';
    case khac = 'khac';

    public function getLabel(): string
    {
        return match ($this) {
            self::zalo_oa => 'Zalo OA',
            self::zalo_ads => 'Zalo Ads',
            self::zalo_ca_nhan => 'Zalo cá nhân / Group',
            self::fanpage => 'Website / Fanpage',
            self::facebook => 'Facebook',
            self::facebook_ads => 'Facebook Ads',
            self::email => 'Email',
            self::hotline => 'Hotline',
            self::whatsapp => 'WhatsApp',
            self::telegram => 'Telegram',
            self::tiktok => 'TikTok',
            self::tiktok_ads => 'TikTok Ads',
            self::google_tim_kiem => 'Google tìm kiếm',
            self::google_ads => 'Google Ads',
            self::google_map => 'Google Map',
            self::khach_truc_tiep => 'Khách đến trực tiếp cửa hàng',
            self::khach_cu_gioi_thieu => 'Khách cũ giới thiệu',
            self::khach_cu_quay_lai => 'Khách cũ quay lại',
            self::nguoi_quen_gioi_thieu => 'Người quen giới thiệu',
            self::khac => 'Khác',
        };
    }

    public function getIcon(): string
    {
        return match ($this) {
            self::zalo_oa => 'bi bi-chat-dots',
            self::zalo_ads => 'bi bi-megaphone',
            self::zalo_ca_nhan => 'bi bi-chat',
            self::fanpage => 'bi bi-globe',
            self::facebook => 'bi bi-facebook',
            self::facebook_ads => 'bi bi-badge-ad',
            self::email => 'bi bi-envelope',
            self::hotline => 'bi bi-telephone',
            self::whatsapp => 'bi bi-whatsapp',
            self::telegram => 'bi bi-telegram',
            self::tiktok => 'bi bi-tiktok',
            self::tiktok_ads => 'bi bi-megaphone',
            self::google_tim_kiem => 'bi bi-google',
            self::google_ads => 'bi bi-badge-ad',
            self::google_map => 'bi bi-geo-alt',
            self::khach_cu_gioi_thieu => 'bi bi-people',
            self::khach_cu_quay_lai => 'bi bi-arrow-repeat',
            self::nguoi_quen_gioi_thieu => 'bi bi-person-plus',
            self::khac => 'bi bi-three-dots',
        };
    }

    public static function options(): array
    {
        return array_map(
            fn ($case) => ['value' => $case->name, 'label' => $case->getLabel()],
            self::cases()
        );
    }
}
