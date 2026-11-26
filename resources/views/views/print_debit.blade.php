<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shipping Bill</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=mulish:400,600,700,900&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('/assets/css/style.css') }}">
    <!-- Scripts -->
    {{-- Barcode --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.0/dist/JsBarcode.all.min.js"></script>
    <!-- Scripts -->
    @vite([ 'resources/js/frontend/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <style>
        @page {
            size: A4 landscape;
            
        }
        @media print {
            @page {
                size: A4 landscape;
                margin: 0;
            }
            body {
                margin: 0; /* Đặt lại margin */
                font-size: 13px;
            }
            .page-break {
                page-break-after: always;
            }
            .bill-container{
                max-width: 98%;
            }
            .table {
                font-size: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="prin_bill">
            <div class="bill-container container border border-black page-break">
                <!-- Header with logo & barcode -->
                <section class="header_bill row align-items-center">
                    <div class="logo_debit col-4 text-center p-0">
                        <img src="/uploads/fav-ad-icon.png">
                    </div>
                    <div class="col-4 p-0 border-black border-start border-end ">
                        <div class="logo_title border-bottom border-black ps-2">
                            <strong>CÔNG TY TNHH AD EXPRESS</strong>
                        </div>
                        <div class="address border-bottom border-black ps-2">
                            <span>Địa chỉ: 568/14 Lê Trọng Tấn, Phường Tây Thạnh, Quận Tân Phú, Thành phố Hồ Chí Minh</span>
                        </div>
                        <div class="telephone border-bottom border-black ps-2">
                            <span>TEL: 0368.027.668 - 0345.333.345</span>
                        </div>
                        <div class="email border-bottom border-black ps-2">
                            <span>Email: adexpress.sgn@gmail.com</span>
                        </div>
                        <div class="web border-bottom border-black ps-2">
                            <span>WEB: https://adexpress.vn</span>
                        </div>
                        <div class="ps-2">
                            <strong>Prepared by VIET ANH</strong>
                        </div>
                    </div>
                    <div class="col-4 p-0 border-black">
                        <div class="logo_title border-bottom border-black ps-2">
                            <strong>THÔNG TIN THANH TOÁN</strong>
                        </div>
                        <div class="address border-bottom border-black ps-2">
                            <span>Tên ngân hàng: Ngân hàng Quân Đội (MBBank)</span>
                        </div>
                        <div class="web border-bottom border-black ps-2">
                            <span>Chi nhánh: Tân Bình</span>
                        </div>
                        <div class="telephone border-bottom border-black ps-2">
                            <span>Số tài khoản: 399 299 999</span>
                        </div>
                        <div class="email border-bottom border-black ps-2">
                            <span>Tên đơn vị thụ hưởng: DOAN VIET ANH</span>
                        </div>
                        <div class="ps-2">
                            <strong></strong>
                        </div>
                    </div>
                </section>
                <section class="header_bill row align-items-center">
                    <div class="col-4 text-start">
                        <div class="logo_title ps-2">
                            <strong>Bill To</strong>
                        </div>
                        <div class="ps-2">
                            <span>Customer: {{ $nguoiNhan['ten'] }}</span>
                        </div>
                        <div class="ps-2">
                            <span>Tel/Fax No: {{ $nguoiNhan['so_dien_thoai'] }}</span>
                        </div>
                        <div class="ps-2">
                            <span>Address: {{ $nguoiNhan['dia_chi'] }}</span>
                        </div>
                    </div>
                    
                    <div class="col-4">
                        <span></span>
                    </div>

                    <div class="col-4 p-0 ">
                        <div class="logo_title ps-2">
                            <strong>NO: {{ $ma_noi_bo }} </strong>
                        </div>
                        <div class="ps-2">
                            <span>DATE TIME: {{ $ngay_tao }}</span>
                        </div>
                        <div class="ps-2">
                            <span>CREDIT TERM: DAY</span>
                        </div>
                        <div class="ps-2">
                            <span>CURRENCY: VND</span>
                        </div>
                    </div>
                </section>
                <section class="table_content pt-1">
                    <table class="table w-100">
                        <tr>
                            <td class="border border-black fw-bold">DATE IMPORT</td>
                            <td class="border border-black fw-bold">AIR WAY BILL</td>
                            <td class="border border-black fw-bold">COUNTRY</td>
                            <td class="border border-black fw-bold">CONTACT NAME</td>
                            <td class="border border-black fw-bold">SERVICE</td>
                            <td class="border border-black fw-bold">BRAND</td>
                            <td class="border border-black fw-bold">DESCRIPTION OF GOODS</td>
                            <td class="border border-black fw-bold">Q'TY PACKAGES</td>
                            <td class="border border-black fw-bold">CHARGEABLE WEIGHT</td>
                            <td class="border border-black fw-bold">TOTAL VALUE</td>
                            <td class="border border-black fw-bold">SUR CHANGE</td>
                            <td class="border border-black fw-bold">VAT (%)</td>
                            <td class="border border-black fw-bold">TOTAL PRICE</td>
                        </tr>
                        <tr>
                            <td class="border border-black" >{{ $ngay_tao }}</td>
                            <td class="border border-black" >{{ $ma_noi_bo }}</td>
                            <td class="border border-black" >{{ $diem_den }}</td>
                            <td class="border border-black" >{{ $nguoiNhan['ten'] }}</td>
                            <td class="border border-black" >{{ $dichVu['ten'] }}</td>
                            <td class="border border-black" >{{ $dichVu['chi_nhanh'] }}</td>
                            <td class="border border-black" >{{ $ten_mat_hang}}</td>
                            <td class="border border-black" >{{ $soKiens }}</td>
                            <td class="border border-black" >{{ $chargeableWeight }}</td>
                            <td class="border border-black" >{{ $cuocBan }}</td>
                            <td class="border border-black" >{{ $phuThu }}</td>
                            <td class="border border-black">{{ $VAT }}</td>
                            <td class="border border-black">{{ $totalPrice}}</td>
                        </tr>
                    </table>
                </section>
                
                <!-- Xác nhận -->
                <section class="row pt-2 pb-2">
                    <div class="col-10">
                        <p class="text-danger">* Giá trên chưa  bao gồm VAT (Nếu xuất VAT vui lòng liên hệ kế toán công ty).</p>
                        <div>
                            <p class="text-danger">* Ghi chú:</p>
                            <p>1/ Quý khách vui lòng kiểm tra, xác nhận và thanh toán DEBIT ngay nhận được, tránh tình trạng chậm trễ tiến độ xuất hàng trong ngày.</p>
                            <p>2/ Sau khi thanh toán tài khoản cá nhân quý khách vui lòng gửi kèm lệnh UNC hoặc ảnh chụp màn hình đã thành toán gửi về cho công ty để tiện theo dõi. Xin chân thành cám ơn Quý Khách!</p>
                        </div>
                    </div>
                </section>
            </div>
    </div>
    
    <!-- script -->
    <script>
        window.print();
    </script>
</body>
</html>
