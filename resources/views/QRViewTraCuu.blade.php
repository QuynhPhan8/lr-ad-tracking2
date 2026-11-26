@php
//$mainMenu = menu_manager()->get('primary');
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>AD EXPRESS - Tra cứu đơn hàng</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=mulish:400,600,700,900&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('/assets/css/style.css') }}">

    <link rel="shortcut icon" href="{{ asset('/uploads/fav-ad-icon.png') }}">
    <!-- Scripts -->
    @vite([ 'resources/js/frontend/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

    <style>
        .tracuu {
            height: 100vh;
        }
        .container-content{
            height: 100%;
        }
        .row-title{
            font-size: 14px;
            color:black;
        }
        .title-thong-tin{
            background: #ef7625;
            height: 40px;
            display: flex;
            align-items: center;
            padding-left: 10px;
            font-size: 15px;
        }
        .title-thong-tin strong{
            color: #fff !important;
        }
        .content-thong-tin{
            background: #fff;
            border-radius: unset !important;
            font-size: 14px;
        }
        .container-body {
            max-width: 1140px;
            margin-left: auto;
            margin-right: auto;
        }
        .title-tracking-code {
            max-width: 1140px;
            margin: 0 auto 10px auto;
            padding-left: 12px;
        }
        @media only screen and (max-width: 600px) {
            .container-header{
                margin-top: 20px;
                padding: 0 10px;
            }
            .container-content {
                padding: 10px 0;
            }
            .container-body {
                display: flex;
                flex-direction: column;
            }
            .container-body .thong-tin-don-hang {
                width: 100%;
            }
            .container-body .lich-su {
                width: 100%;
            }
            .page-title{
                font-size: 20px;
            }
            .page-header {
                border-bottom: 0;
                padding: 0;
                margin-bottom: 10px;
            }
            .page-header img{
                margin: 0 !important;
                width: 120px;
            }
            .thong-tin-don-hang{
                background: #f2f2f2;
                padding: 10px 15px;
            }
            .lich-su{
                background: #f2f2f2;
                padding: 20px 15px;
            }
        }

    </style>
</head>

<body class="font-sans antialiased ">
    <div class="tracuu">
        <div class="container-header">
                <div class="page-header">
                    <img src="/uploads/logo-ad.png" alt="" style="padding-right: 20px;">
                </div>
            </div>
        <section class="container-content">
            <div class="title-tracking-code">
                <strong style = "color:#ef7625">Tracking Code: </strong>
                <span>{{ $don_hang['ma_don_noi_bo']}}</span>
            </div>
                <section class="row mb-3 container-body">
                    <div class="thong-tin-don-hang col-5">
                        <div class="title-thong-tin">
                            <strong style = "color:#ef7625">THÔNG TIN KIỆN HÀNG</strong>
                        </div>
                        <div class="border rounded-2 p-3 content-thong-tin">
                            <strong style = "color:#ef7625">SHIPMENT OVERVIEW</strong>
                            <section class="ps-2">
                                <div class="row row_thongtin">
                                    <label class="col-4 col-form-label row-title">From</label>
                                    <div class="col-8">
                                        <span>{{$don_hang['dia_diem_di']}}</span>
                                    </div>
                                </div>
                                <div class="row row_thongtin">
                                    <label class="col-4 col-form-label row-title">To</label>
                                    <div class="col-8">
                                        <span>{{$don_hang['dia_diem_den']}}</span>
                                    </div>
                                </div>
                                <div class="row row_thongtin">
                                    <label class="col-4 col-form-label row-title">DATE</label>
                                    <div class="col-8">
                                        <span> {{$don_hang['ngay_tao']}}</span>
                                    </div>
                                </div>
                                <div class="row row_thongtin">
                                    <label class="col-4 col-form-label row-title">CNEE</label>
                                    <div class="col-8">
                                        <span>{{ $don_hang['ten_nguoi_nhan'] }}</span>
                                    </div>
                                </div>
                                <div class="row row_thongtin">
                                    <label class="col-4 col-form-label row-title">ADDRESS</label>
                                    <div class="col-8">
                                        <span>{{ $don_hang['dc_nguoi_nhan'] }}</span>
                                    </div>
                                </div>

                                <div class="row row_thongtin">
                                    <label class="col-4 col-form-label row-title">ESTIMATED DELIVERY</label>
                                    <div class="col-8">
                                        <span>{{$don_hang['thoi_gian_giao_du_kien']}}</span>
                                    </div>
                                </div>
                                <div class="row row_thongtin">
                                    <label class="col-4 col-form-label row-title">STATUS</label>
                                    <div class="col-8">
                                        <span>{{$don_hang['tinh_trang_hien_tai']}}</span>
                                    </div>
                                </div>
                            </section>

                            <strong style = "color:#ef7625">SERVICES</strong>
                            <section class="ps-2">
                                <div class="row row_thongtin">
                                    <label class="col-4 col-form-label row-title">Dịch vụ</label>
                                    <div class="col-8">
                                        <span>{{$don_hang['dich_vu']}}</span>
                                    </div>
                                </div>
                            </section>

                            <strong style = "color:#ef7625">PACKAGE DETAILS</strong>
                            <section class="ps-2">
                                <div class="row row_thongtin">
                                    <label class="col-4 col-form-label row-title">Tổng số kiện</label>
                                    <div class="col-8">
                                        <span>{{$don_hang['tong_so_kien']}}</span>
                                    </div>
                                    <div class="grid-column">
                                        @foreach ($don_hang['goiHangs'] as $index => $goi)
                                            <div>
                                                <strong>Kiện {{ $index + 1 }}: </strong>
                                                <strong>{{ $goi['length'] }} x {{ $goi['width'] }} x {{ $goi['height'] }}</strong>

                                                @if (!empty($goi['weight']))
                                                    <strong> | G.W : {{ $goi['weight'] }} kg |</strong>
                                                @endif
                                                <br>

                                                @if (!empty($goi['ma_giao_noi_dia']))
                                                    <strong style="color: blue;">{{ $goi['ma_giao_noi_dia'] }}</strong>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                            </section>
                        </div>
                    </div>

                    <div class="col-7 lich-su">
                        <div class="title-thong-tin">
                            <strong style = "color:#ef7625">LỊCH SỬ HÀNH TRÌNH</strong>
                        </div>
                        <div class="timeline-mobile row d-flex justify-content-center">
                            <div class="">
                                <div class="main-card mb-3 card content-thong-tin">
                                    <div class="card-body">
                                        <div class="vertical-timeline vertical-timeline--animate vertical-timeline--one-column">
                                            @foreach($tinh_trangs as $item)
                                                <div class="vertical-timeline-item vertical-timeline-element">
                                                    <div>
                                                        <span class="vertical-timeline-element-icon bounce-in">
                                                            <i class="badge badge-dot badge-dot-xl badge-warning"> </i>
                                                        </span>
                                                        <div class="row pb-4">
                                                          <span class="col-6 col-lg-4 pe-4 text-start">{{ $item['thoi_gian_van_chuyen'] }}</span>
                                                            <div class="col-6 col-lg-8 row">
                                                                <strong class="ps-4">{{ $item['tinh_trang'] }}</strong>
                                                                <span class="text-uppercase text-primary ps-4">{{ $item['local'] }}</span>
                                                                <span class="ps-4" style="color: blue;">{{ $item['ghi_chu'] }}</span>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
        </section>


    </div>

    <!-- script -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
    </script>
</body>

</html>