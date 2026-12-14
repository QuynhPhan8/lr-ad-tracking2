@php
    $nguoiNhan = is_array($nguoiNhan ?? null) ? $nguoiNhan : [];
    $maDonHang = $ma_noi_bo ?? '';
    $soKien = max(1, (int) ($soLuong ?? 1));
    $isDaiLy = (bool) ($isDaiLy ?? false);
    $defaultLogo = settings()->get('site_logo') ?: config('site.logo');
    $logoUrl = $isDaiLy ? ($logoUrl ?? null) : ($logoUrl ?? (filled($defaultLogo) ? asset($defaultLogo) : null));
    $logoText = $logoText ?? ($isDaiLy ? '' : 'AD EXPRESS');
    $companyName = $companyName ?? 'AD EXPRESS LOGISTICS';
    $companyAddress = $companyAddress ?? '17C Đoàn Kết, Phường Tân Sơn Nhì, Thành Phố Hồ Chí Minh - 0368.027.668 - Việt Nam';

    $ten = $nguoiNhan['ten'] ?? $nguoiNhan['name'] ?? '';
    $diaChi = $nguoiNhan['dia_chi'] ?? $nguoiNhan['address'] ?? '';
    $city = $nguoiNhan['city'] ?? '';
    $state = $nguoiNhan['state'] ?? '';
    $postCode = $nguoiNhan['post_code'] ?? '';
    $country = $nguoiNhan['quoc_gia'] ?? $nguoiNhan['country'] ?? '';

    $cityState = implode(', ', array_filter([$city, $state], fn ($value) => filled($value)));
    $postCountry = implode(' - ', array_filter([$postCode, $country], fn ($value) => filled($value)));

    $diaChiDayDu = array_filter([
        $diaChi,
        $cityState,
        $postCountry,
    ], fn ($value) => filled($value));
@endphp

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Consignee - {{ $maDonHang }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=mulish:400,600,700,900&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('/assets/css/style.css') }}">

    <style>
        * {
            box-sizing: border-box;
        }

        @page {
            size: A5 landscape;
            margin: 0;
        }

        html, body {
            margin: 0;
            padding: 0;
            color: #222;
            background: #fff;
        }

        .print-page {
            width: 210mm;
            height: 147mm;
            padding: 5mm;
            margin: 0 auto;
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .print-page + .print-page {
            page-break-before: always;
            break-before: page;
        }

        .consignee {
            width: 100%;
            height: 100%;
            border: 1px solid #777;
            overflow: hidden;
        }

        table {
            width: 100%;
            height: 100%;
            margin: 0;
            border-collapse: collapse;
            table-layout: fixed;
        }

        td {
            border: 1px solid #ccc;
            padding: 2mm 5mm;
            vertical-align: middle;
            text-align: left;
        }

        /* HEADER */
        .header {
            height: 24mm;
        }

        .logo-cell {
            width: 20%;
            text-align: center;
            border-right: 2px solid #888;
        }

        .logo {
            width: 30mm;
            height: 16mm;
            margin: 0 auto 1.5mm;
            border-right: none;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .logo img {
            max-width: 100%;
            max-height: 100%;
            width: auto;
            height: auto;
            object-fit: contain;
        }

        .logo-text {
            font-size: 12px;
            font-weight: bold;
            text-align: center;
            word-break: break-word;
        }

        .company-cell {
            padding-left: 7mm;
        }

        .company-subtitle {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 1mm;
        }

        .company-name {
            font-size: 20px;
            font-weight: 900;
            line-height: 1.2;
        }

        .company-address {
            font-size: 11px;
            margin-top: 1.5mm;
            font-weight: bold;
        }

        /* SECTION TITLE */
        .section-title {
            height: 10mm;
            font-size: 13px;
            font-weight: 900;
            padding-left: 5mm;
        }

        /* CONTENT */
        .name-row {
            height: 15mm;
        }

        .address-row {
            height: 20mm;
        }

        .order-row {
            height: 10mm;
        }

        .label {
            width: 20%;
            font-size: 15px;
            font-weight: bold;
        }

        .value {
            font-size: 14px;
            font-weight: 900;
        }

        .recipient-name {
            text-transform: uppercase;
            font-size: 16px;
            word-break: break-word;
            overflow-wrap: anywhere;
        }

        .recipient-address {
            font-size: 16px;
            font-weight: bold;
            line-height: 1.45;
            word-break: break-word;
            overflow-wrap: anywhere;
        }

        .order-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 4mm;
            font-size: 16px;
            font-weight: 900;
        }

        .package {
            text-align: right;
            white-space: nowrap;
        }

        /* FOOTER */
        .note-row {
            height: 20mm;
            vertical-align: top;
            padding: 4mm 5mm;
        }

        .note {
            font-size: 14px;
            font-weight: bold;
            line-height: 1.8;
            text-transform: uppercase;
        }

        @media print {
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .print-page {
                margin: 0;
            }
        }
    </style>
</head>

<body>
@for ($i = 1; $i <= $soKien; $i++)
    <div class="print-page">
        <div class="consignee">
            <table>
                <tbody>

                    {{-- HEADER --}}
                    <tr class="header">
                        <td class="logo-cell">
                            @if (filled($logoUrl))
                                <div class="logo">
                                    <img src="{{ $logoUrl }}" alt="{{ $logoText ?: 'Logo' }}">
                                </div>
                            @endif
                            @if (filled($logoText))
                                <div class="logo-text">{{ $logoText }}</div>
                            @endif
                        </td>

                        <td class="company-cell">
                            <div class="company-subtitle">
                                INTERNATIONAL EXPRESS DELIVERY
                            </div>

                            <div class="company-name">
                                {{ $companyName }}
                            </div>

                            <div class="company-address">
                                {{ $companyAddress }}
                            </div>
                        </td>
                    </tr>

                    {{-- TITLE --}}
                    <tr>
                        <td colspan="2" class="section-title">
                            CONSIGNEE / NGƯỜI NHẬN
                        </td>
                    </tr>

                    {{-- NAME --}}
                    <tr class="name-row">
                        <td class="label">
                            Name
                        </td>

                        <td class="value recipient-name">
                            {{ $ten }}
                        </td>
                    </tr>

                    {{-- ADDRESS --}}
                    <tr class="address-row">
                        <td class="label">
                            Address
                        </td>

                        <td class="recipient-address">
                            @foreach ($diaChiDayDu as $line)
                                {{ $line }}@if (! $loop->last)<br>@endif
                            @endforeach
                        </td>
                    </tr>

                    {{-- ORDER --}}
                    <tr class="order-row">
                        <td class="label">
                            Order
                        </td>

                        <td>
                            <div class="order-content">
                                <span>{{ $maDonHang }}</span>

                                <span class="package">
                                    {{ $i }} / {{ $soKien }} KIỆN
                                </span>
                            </div>
                        </td>
                    </tr>

                    {{-- NOTE --}}
                    <tr>
                        <td colspan="2" class="note-row">
                            <div class="note">
                                LƯU Ý: QUAY VIDEO TỪ KHI MỞ KIỆN HÀNG,
                                ĐỂ ĐƯỢC KHIẾU NẠI KHI CÓ SỰ CỐ.
                                <br>
                                XIN CẢM ƠN!
                            </div>
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>
    </div>
@endfor

<script>
    window.addEventListener('load', function () {
        window.print();
    });
</script>
</body>
</html>
