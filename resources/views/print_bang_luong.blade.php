<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bang Luong</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=mulish:400,600,700,900&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('/assets/css/style.css') }}">
    <!-- Scripts -->
    <!-- Scripts -->
    @vite([ 'resources/js/frontend/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <style>
        td[colspan="5"]{
           width: 62.5%; /* Chia đều chiều rộng cho mỗi cột */
        };

        @page {
            size: A4 portrait;
        }
        @media print {
            @page {
                size: A4 portrait;
                margin: 0;
            }
            body {
                margin: 0; /* Đặt lại margin */
                font-size: 12px;
            }
            .bill-container {
                width: 96%;
                box-shadow: none;
            }
            .table {
                font-size: 12px;
            }

        }
    </style>
</head>
<body>
    <div class="print_bang-luong m-2">
            <div class="bang-luong-container container border border-black">
                <section class="header_bill row align-items-center">
                    <div class="logo_debit col-6 text-center p-0 border-end border-black">
                        <img src="/uploads/fav-ad-icon.png">
                    </div>
                    <div class="col-6 p-0 text-center d-flex flex-column justify-content-center" style="height: 150px">
                        <div class="logo_title border-bottom border-black align-content-center" style="height: 50%">
                            <strong>PHIẾU LƯƠNG NHÂN VIÊN</strong>
                        </div>
                        <div class="telephone align-content-center" style="height: 50%">
                            <strong>Từ {{ $ngay_bat_dau}} đến {{ $ngay_ket_thuc }}</strong>
                        </div>
                    </div>
                </section>
                <section class="table_luong">
                    <table class="table">
                        <tbody>
                            <tr>
                                <td colspan="5" class="fw-bold !text-left">Họ tên</td>
                                <td colspan="3">{{ $nhan_vien}}</td>
                            </tr>
                            <tr>
                                <td colspan="5" class="fw-bold">Chức vụ</td>
                                <td colspan="3">{{ $chuc_vu}}</td>
                            </tr>
                            <tr>
                                <td colspan="5" class="fw-bold">Ngày công chuẩn</td>
                                <td colspan="3">{{ $ngay_cong_chuan}}</td>
                            </tr>
                            <tr>
                                <td colspan="5" class="fw-bold">Ngày công đi làm</td>
                                <td colspan="3">{{ $ngay_di_lam}}</td>
                            </tr>
                            <tr>
                                <td colspan="5" class="fw-bold">Ngày nghỉ tính phép năm</td>
                                <td colspan="3">{{ $ngay_nghi_phep}}</td>
                            </tr>
                            <tr>
                                <td colspan="5" class="fw-bold">Ngày nghỉ không lương</td>
                                <td colspan="3">{{ $ngay_khong_tinh_luong}}</td>
                            </tr>
                            <tr>
                                <td colspan="5" class="fw-bold">Tổng ngày tính lương</td>
                                <td colspan="3">{{ $tong_ngay_tinh_luong}}</td>
                            </tr>
                            <tr>
                                <td colspan="5" class="fw-bold">Mức Lương</td>
                                <td colspan="3">{{ $muc_luong}}</td>
                            </tr>
                            <!-- Second Row: Tổng tiền lương, Lương cơ bản, 5,000,000 -->
                            <tr>
                                <td class="align-middle text-center fw-bold" colspan="2" rowspan="8">Tổng tiền lương</td>
                                <td colspan="3" class="fw-bold">Lương cơ bản theo ngày công</td>
                                <td colspan="3" >{{ $luong_can_ban}}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="fw-bold">Thưởng doanh số</td>
                                <td>{{ $tong_thuong}}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="fw-bold">Trách nhiệm</td>
                                <td>{{ $trach_nhiem}}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="fw-bold">Chuyên cần</td>
                                <td>{{ $chuyen_can}}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="fw-bold">Phụ cấp xăng xe</td>
                                <td>{{ $phu_cap_xang_xe}}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="fw-bold">Phụ cấp điện thoại</td>
                                <td>{{ $phu_cap_dien_thoai}}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="fw-bold">Phụ cấp khác</td>
                                <td>{{ $phu_cap}}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="fw-bold">Tổng thu nhập</td>
                                <td>{{ $tong_thu_nhap}}</td>
                            </tr>
                            <tr>
                                <td colspan="5" class="fw-bold">Tạm ứng</td>
                                <td>{{ $tam_ung}}</td>
                            </tr>
                            <tr>
                                <td class="align-middle text-center fw-bold" colspan="2" rowspan="6">Các khoản khấu trừ vào lương</td>
                                <td colspan="3" class="fw-bold">BHXH (8%)</td>
                                <td colspan="3">{{ $bhxh}}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="fw-bold">BHYT (1.5%)</td>
                                <td colspan="3">{{ $bhyt}}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="fw-bold">BHTN (1%)</td>
                                <td colspan="3">{{ $bhtn}}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="fw-bold">Tiền thu thiếu</td>
                                <td colspan="3">{{ $tien_thu_thieu}}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="fw-bold">Thuế TNCN</td>
                                <td colspan="3">{{ $thue_tncn}}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="fw-bold">Tổng</td>
                                <td colspan="3">{{ $tong_khau_tru}}</td>
                            </tr>
                            <tr>
                                <td colspan="5" class="fw-bold">Thực lĩnh</td>
                                <td>{{ $luong_thuc_lanh}}</td>
                            </tr>
                            <tr>
                                <td colspan="5" class="fw-bold">Ghi chú</td>
                                <td>{{ $ghi_chu}}</td>
                            </tr>
                        </tbody>
                    </table>
                </section>
            </div>
    </div>

    <!-- script -->
    <script>
        window.print();
    </script>
</body>
</html>
