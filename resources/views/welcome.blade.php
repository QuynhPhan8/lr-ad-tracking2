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

<body class="font-sans antialiased ">
    <div class="container tracuu" style="max-width: 90% !important;">
        <div class="card">
            <div class="card-body" x-data="result">
                {{-- thông báo tìm kiếm --}}
                <div id="toast-container" class="position-fixed top-0 end-0 p-3">
                    <div id="toast" class="toast align-items-center text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
                        <div class="d-flex">
                            <div class="toast-body"></div>
                            <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                        </div>
                    </div>
                </div>

                <div class="page-header justify-content-center">
                    <img src="/uploads/logo-ad.png" alt="" style="padding-right: 20px;">
                        <div class="page-title">
                            ĐỊNH VỊ TRỰC TUYẾN BƯU PHẨM</br>
                            AD EXPRESS TRACKING
                        </div>
                </div>
                {{-- <div x-show="showError" class="alert alert-danger">
                    <p x-text="errorMessage"></p>
                </div> --}}
                {{-- <div class="nav-tab">
                    <nav class="nav nav-pills nav-fill">
                        <a class="nav-link" :class="{ 'active': activeTab === 'sea' }" @click="activeTab = 'sea'" href="#">Tìm kiếm theo Sea</a>
                        <a class="nav-link" :class="{ 'active': activeTab === 'air' }" @click="activeTab = 'air'" href="#">Tìm kiếm theo Air</a>
                    </nav>
                </div> --}}
                <div class="thong-tin-don-hang" x-show="activeTab === 'sea'" >
                    <div class="row mb-3 row_thongtin">
                        <label class="col-sm-3 col-form-label row-title">Nhập mã vận đơn</label>
                        <div class="col-sm-9 d-flex justify-content-end">
                            <input type="text" class="form-control me-1 input_ma"  x-model="so_van_don_noi_bo" id="inputEmail3" placeholder="Mã Air waybill">
                            <button type="button" class="btn btn-primary btn-tracuu flex-shrink-0" @click.prevent="search" >Tra cứu</button>
                        </div>
                    </div>
                    <strong style = "color:#ef7625">SHIPMENT OVERVIEW</strong>
                    <section class="ps-2">
                        <div class="row mb-3 row_thongtin">
                            <label class="col-sm-3 col-form-label row-title">Ngày tạo</label>
                            <div class="col-sm-9">
                                <span x-text="donhang.ngay_tao"></span>
                            </div>
                        </div>
                        <div class="row mb-3 row_thongtin">
                            <label class="col-sm-3 col-form-label row-title">Mã giao hàng nội địa</label>
                            <div class="col-sm-9">
                                <span x-text="donhang.ma_noi_dia"></span>
                            </div>
                        </div>
                        <div class="row mb-3 row_thongtin">
                            <label class="col-sm-3 col-form-label row-title">Tên người nhận</label>
                            <div class="col-sm-9">
                                <span x-text="donhang.ten_nguoi_nhan"></span>
                            </div>
                        </div>
                        <div class="row mb-3 row_thongtin">
                            <label class="col-sm-3 col-form-label row-title">From</label>
                            <div class="col-sm-9">
                                <span x-text="donhang.dia_diem_di"></span>
                            </div>
                        </div>
                        <div class="row mb-3 row_thongtin">
                            <label class="col-sm-3 col-form-label row-title">To</label>
                            <div class="col-sm-9">
                                <span x-text="donhang.dia_diem_den"></span>
                            </div>
                        </div>
                        <div class="row mb-3 row_thongtin">
                            <label class="col-sm-3 col-form-label row-title">Thời gian giao hàng dự kiến</label>
                            <div class="col-sm-9">
                                <span x-text="donhang.thoi_gian_giao_du_kien"></span>
                            </div>
                        </div>
                        <div class="row mb-3 row_thongtin">
                            <label class="col-sm-3 col-form-label row-title">Tình trạng hiện tại</label>
                            <div class="col-sm-9">
                                <span x-text="donhang.tinh_trang_hien_tai"></span>
                            </div>
                        </div>
                    </section>

                    <strong style = "color:#ef7625">SERVICES</strong>
                    <section class="ps-2">
                        <div class="row mb-3 row_thongtin">
                            <label class="col-sm-3 col-form-label row-title">Dịch vụ</label>
                            <div class="col-sm-9">
                                <span x-text="donhang.dich_vu"></span>
                            </div>
                        </div>
                    </section>

                    <strong style = "color:#ef7625">PACKAGE DETAILS</strong>
                    <section class="ps-2">
                        <div class="row mb-3 row_thongtin">
                            <label class="col-sm-3 col-form-label row-title">Total package</label>
                            <div class="col-sm-9">
                                <span x-text="donhang.tong_so_kien"></span>
                            </div>
                        </div>
                    </section>

                    <div class="mb-3">
                        <label class="col-sm-2 col-form-label row-title">Lịch sử hành trình</label>
                    </div>

                </div>
                {{-- <div class="table-responsive-sm">
                    <table class="table" x-show="activeTab === 'sea'" style="min-width:600px;">
                        <thead>
                            <tr>
                                <th scope="col" class="text-sm-center">Thời gian</th>
                                <th scope="col" class="text-sm-center">Tình trạng</th>
                                <th scope="col" class="text-sm-center">Local</th>
                                <th scope="col" class="text-sm-center">Ghi chú</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="item in ketqua">
                                <tr>
                                    <td>
                                        <span x-text="item.thoi_gian_van_chuyen"></span>
                                    </td>
                                    <td>
                                        <span x-text="item.tinh_trang"></span>
                                    </td>
                                    <td>
                                        <span x-text="item.local"></span>
                                    </td>
                                    <td>
                                        <span x-text="item.ghi_chu"></span>
                                    </td>
                                </tr>

                            </template>
                        </tbody>
                    </table>
                </div> --}}
                <div class="timeline-mobile row d-flex justify-content-center">
                    <div class="col-md-8">
                        <div class="main-card mb-3 card">
                            <div class="card-body">
                                <div class="vertical-timeline vertical-timeline--animate vertical-timeline--one-column">
                                    <template x-for="item in ketqua">
                                    <div class="vertical-timeline-item vertical-timeline-element">
                                        <div>
                                            <span class="vertical-timeline-element-icon bounce-in">
                                                <i class="badge badge-dot badge-dot-xl badge-warning"> </i>
                                            </span>
                                            <div class="row">
                                                <span class="col-6 pe-2" x-text="item.thoi_gian_van_chuyen"></span>
                                                <div class="col-6 ps-4 row">
                                                    <span x-text="item.tinh_trang"></span>
                                                    <span class="text-uppercase text-primary" x-text="item.local ? item.local : ''"></span>
                                                    <span x-text="item.ghi_chu ? item.ghi_chu : ''"></span>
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
        </div>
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