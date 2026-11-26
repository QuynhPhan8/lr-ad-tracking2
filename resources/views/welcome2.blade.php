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
        .container-body{
            max-width: 1140px;
            margin-left: auto;
            margin-right: auto;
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
        @media (min-width: 600px){
            .thanh_search{
                width: 60%;
            }
        }

    </style>
</head>

<body class="font-sans antialiased ">
    <div class="tracuu">
        <section x-data="result">
            <div class="container-header">
                <div class="page-header justify-content-between">
                    <img src="/uploads/logo-ad.png" alt="" style="padding-right: 20px;">
                    <div class="row mb-3 row_thongtin border-0 p-0 thanh_search">
                            <label class="col-sm-3 col-form-label row-title">Nhập mã vận đơn</label>
                            <div class="col-sm-9 d-flex justify-content-end">
                                <input type="text" class="form-control me-1 input_ma"  x-model="so_van_don_noi_bo" id="inputEmail3" placeholder="Mã Air waybill">
                                <button type="button" class="btn btn-primary btn-tracuu flex-shrink-0" @click.prevent="search" >Tra cứu</button>
                            </div>
                        </div>
                </div>
            </div>

            <div class="container-content">
                {{-- toast thông báo --}}
                <div id="toast-container" class="position-fixed top-0 end-0 p-3">
                    <div id="toast" class="toast align-items-center text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
                        <div class="d-flex">
                            <div class="toast-body"></div>
                            <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                        </div>
                    </div>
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
                                        <span x-text="donhang.dia_diem_di"></span>
                                    </div>
                                </div>
                                <div class="row row_thongtin">
                                    <label class="col-4 col-form-label row-title">To</label>
                                    <div class="col-8">
                                        <span x-text="donhang.dia_diem_den"></span>
                                    </div>
                                </div>
                                <div class="row row_thongtin">
                                    <label class="col-4 col-form-label row-title">DATE</label>
                                    <div class="col-8">
                                        <span x-text="donhang.ngay_tao"></span>
                                    </div>
                                </div>
                                <div class="row row_thongtin">
                                    <label class="col-4 col-form-label row-title">CNEE</label>
                                    <div class="col-8">
                                        <span x-text="donhang.ten_nguoi_nhan"></span>
                                    </div>
                                </div>
                                <div class="row row_thongtin">
                                    <label class="col-4 col-form-label row-title">ADDRESS</label>
                                    <div class="col-8">
                                        <span x-text="donhang.dc_nguoi_nhan"></span>
                                    </div>
                                </div>

                                <div class="row row_thongtin">
                                    <label class="col-4 col-form-label row-title">ESTIMATED DELIVERY</label>
                                    <div class="col-8">
                                        <span x-text="donhang.thoi_gian_giao_du_kien"></span>
                                    </div>
                                </div>
                                <div class="row row_thongtin">
                                    <label class="col-4 col-form-label row-title">STATUS</label>
                                    <div class="col-8">
                                        <span x-text="donhang.tinh_trang_hien_tai"></span>
                                    </div>
                                </div>
                            </section>

                            <strong style = "color:#ef7625">SERVICES</strong>
                            <section class="ps-2">
                                <div class="row row_thongtin">
                                    <label class="col-4 col-form-label row-title">Dịch vụ</label>
                                    <div class="col-8">
                                        <span x-text="donhang.dich_vu"></span>
                                    </div>
                                </div>
                            </section>

                            <strong style = "color:#ef7625">PACKAGE DETAILS</strong>
                            <section class="ps-2">
                                <div class="row row_thongtin">
                                    <label class="col-4 col-form-label row-title">Tổng số kiện</label>
                                    <div class="col-8">
                                        <span x-text="donhang.tong_so_kien"></span>
                                    </div>
                                    <div class="grid-column">
                                        <template x-for="(goi, index) in donhang.goiHangs" :key="index">
                                            <div>
                                                <strong x-text="'Kiện ' + (index + 1) + ': '"></strong>
                                                <strong x-text="goi.length + ' x ' + goi.width + ' x ' + goi.height"></strong>
                                                <strong x-show="goi.weight" x-text="' | G.W : ' + goi.weight + ' kg |'"></strong><br>
                                                <strong x-show="goi.ma_giao_noi_dia" x-text="goi.ma_giao_noi_dia" style="color: blue;"></strong>
                                            </div>
                                        </template>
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
                                            <template x-for="item in ketqua">
                                            <div class="vertical-timeline-item vertical-timeline-element">
                                                <div>
                                                    <span class="vertical-timeline-element-icon bounce-in">
                                                        <i class="badge badge-dot badge-dot-xl badge-warning"> </i>
                                                    </span>
                                                    <div class="row pb-4">
                                                        <span class="col-6 col-lg-4 text-start" x-text="item.thoi_gian_van_chuyen"></span>
                                                        <div class="col-6 col-lg-8 row">
                                                            <strong class="ps-4" x-text="item.tinh_trang"></strong>
                                                            <span class="text-uppercase text-primary ps-4" x-text="item.local ? item.local : ''"></span>
                                                            <span class="ps-4" x-text="item.ghi_chu ? item.ghi_chu : ''" style="color: blue;"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

        </section>


    </div>

    <!-- script -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
        document.addEventListener('alpine:init', () => {
        Alpine.data('result', () => ({
            activeTab: 'sea',
            ketqua: [],
            donhang:{},
            so_van_don_noi_bo:'',
            showError: false,
            errorMessage: '',

            search() {
                let that = this;
                axios({
                    method: 'get',
                    url: "{{ route('frontend.search-don-hang')}}",
                    params: {
                        so_van_don_noi_bo: that.so_van_don_noi_bo,
                    },
                    })
                   .then(function (response) {
                        const data = response.data;
                        if (data.don_hang) {
                            that.ketqua = data.tinh_trangs;
                            that.donhang = data.don_hang;
                            that.showError = false;
                            that.showToast('Tìm kiếm thành công.', 'bg-success');
                        } else {
                            that.ketqua = [];
                            that.donhang = {};
                            that.showError = true;
                            that.errorMessage = 'Không tìm thấy mã đơn hàng này.';
                            that.showToast(that.errorMessage, 'bg-danger');
                        }
                    })
                    .catch(function (error) {
                        that.showError = true;
                        that.errorMessage = 'Đã xảy ra lỗi trong quá trình tìm kiếm.';
                        that.showToast(that.errorMessage, 'bg-danger');
                    });
            },
                showToast(message, bgClass) {
                    const toastElement = document.getElementById('toast');
                    toastElement.querySelector('.toast-body').textContent = message;
                    toastElement.classList.remove('bg-success', 'bg-danger');
                    toastElement.classList.add(bgClass);
                    const toast = new bootstrap.Toast(toastElement);
                    toast.show();
                }
        }));
    });
    </script>
</body>

</html>