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
    
</head>

<body class="font-sans antialiased">
    <div class="container tracuu">
        <div class="card">
            <div class="card-body">
                <div class="page-header justify-content-center">
                        <div class="page-title">
                            ĐỊNH VỊ TRỰC TUYẾN BƯU PHẨM</br>
                            AD EXPRESS TRACKING
                        </div>
                </div>
                <div class="thong-tin-don-hang" x-show="activeTab === 'sea'" >
                    <div class="row mb-3 row_thongtin">
                        <label class="col-sm-3 col-form-label row-title">Mã đơn hàng</label>
                        <div class="col-sm-9 ">
                            <span>{{ $don_hang['so_van_don_noi_bo'] }}</span>
                        </div>
                    </div>
                    <div class="row mb-3 row_thongtin">
                        <label class="col-sm-3 col-form-label row-title">Mã giao hàng nội địa</label>
                        <div class="col-sm-9">
                            <span>{{ $don_hang['ma_noi_dia'] }}</span>
                        </div>
                    </div>
                    <div class="row mb-3 row_thongtin">
                        <label class="col-sm-3 col-form-label row-title">Tên người nhận</label>
                        <div class="col-sm-9">
                            <span>{{ $don_hang['nguoi_nhan'] }}</span>
                        </div>
                    </div>
                    <div class="row mb-3 row_thongtin">
                        <label class="col-sm-3 col-form-label row-title">Tình trạng hiện tại</label>
                        <div class="col-sm-9">
                            <span>{{$don_hang['tinh_trang_hien_tai']}}</span>
                        </div>
                    </div>
                    <div class="row mb-3 row_thongtin">
                        <label class="col-sm-3 col-form-label row-title">Địa điểm đến</label>
                        <div class="col-sm-9">
                            <span>{{$don_hang['dia_diem_den']}}</span>
                        </div>
                    </div>
                    <div class="row mb-3 row_thongtin">
                        <label class="col-sm-3 col-form-label row-title">Thời gian giao hàng dự kiến</label>
                        <div class="col-sm-9">
                            <span>{{$don_hang['thoi_gian_giao_du_kien']}}</span>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="col-sm-2 col-form-label row-title">Lịch sử hành trình</label>
                    </div>
                    
                </div> 
                <div class="table-responsive-sm">
                    <table class="table" style="min-width:600px;">
                        <thead>
                            <tr>
                                <th scope="col" class="text-sm-center">Thời gian</th>
                                <th scope="col" class="text-sm-center">Tình trạng</th>
                                <th scope="col" class="text-sm-center">Local</th>
                                <th scope="col" class="text-sm-center">Ghi chú</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tinh_trangs as $item)
                                <tr>
                                    <td>
                                        <span>{{ $item['thoi_gian_van_chuyen'] }}</span>
                                    </td>
                                    <td>
                                        <span>{{ $item['tinh_trang'] }}</span>
                                    </td>
                                    <td>
                                        <span>{{ $item['local'] }}</span>
                                    </td>
                                    <td>
                                        <span>{{ $item['ghi_chu'] }}</span>
                                    </td>
                                </tr>
                           @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="timeline-mobile row d-flex justify-content-center">
                    <div class="col-md-6">
                        <div class="main-card mb-3 card">
                            <div class="card-body">
                                <div class="vertical-timeline vertical-timeline--animate vertical-timeline--one-column">
                                    @foreach($tinh_trangs as $item)
                                    <div class="vertical-timeline-item vertical-timeline-element">
                                        <div>
                                            <span class="vertical-timeline-element-icon bounce-in">
                                                <i class="badge badge-dot badge-dot-xl badge-warning"> </i>
                                            </span>
                                            <div class="row">
                                                <span class="col-6 pe-2">{{ $item['thoi_gian_van_chuyen'] }}</span>
                                                <div class="col-6 ps-4 row">
                                                    <span>{{ $item['tinh_trang'] }}</span>
                                                    <span class="text-uppercase text-primary">{{ $item['local'] }}</span>
                                                    <span>{{ $item['ghi_chu'] }}</span>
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
        </div>
    </div>

    <!-- script -->
    <script>
        
    </script>
</body>

</html>