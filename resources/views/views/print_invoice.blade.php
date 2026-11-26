<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shipping Invoice</title>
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
            size: A4 portrait;
            
        }
        @media print {
            @page {
                size: A4 portrait;
            }
            body {
                font-size: 12px;
            }
            .invoice-container {
                margin-top:2%;
                box-shadow: none;
            }
            .page-break {
                page-break-after: always;
            }
            .barcode{
                overflow: hidden;
            }
        }
    </style>
</head>
<body>
    <div class="print_invoice">
            <div class="invoice-container container page-break">
                {{-- <div class="ngay_now">
                    <span>{{$ngay_now}}</span>
                </div> --}}
                <!-- Header with logo & barcode -->
                <div class="header_title text-center">
                    <strong style="font-size: 30px">INVOICE</strong>
                </div>
                <section class="content_invoice row">
                    <div class="col-7">
                        <div class="text-start">
                            <div class="logo_title ps-2">
                                <strong>SHIPPER: </strong>
                            </div>
                            <div class="ps-2 grid-column ">
                                <span>Company Name: </span>
                                <strong>ĐẠI LÝ AD EXPRESS</strong>
                            </div>
                            <div class="ps-2 grid-column">
                                <span>Address: </span>
                                <span>568/14 Lê Trọng Tấn</span>
                            </div>
                            <div class="ps-2 grid-column">
                                <span>Town/ Area Code: </span>
                                <span>Phường Tây Thạnh, Quận Tân Phú, Thành phố Hồ Chí Minh</span>
                            </div>
                            <div class="ps-2 grid-column">
                                <span>State/ Country: </span>
                                <span>VIET NAM</span>
                            </div>
                            <div class="ps-2 grid-column">
                                <span>Contact Name: </span>
                                <span>Đoàn Việt Anh</span>
                            </div>
                            <div class="ps-2 grid-column">
                                <span>Phone/ Fax No.: </span>
                                <span>0368.027.668</span>
                            </div>
                        </div>
                        <div class="text-start mt-4">
                            <div class="logo_title ps-2">
                                <strong>CONSIGNEE: </strong>
                            </div>
                            <div class="ps-2 grid-column ">
                                <span>Company Name: </span>
                                <strong>{{ $nguoiNhan['ten'] }}</strong>
                            </div>
                            <div class="ps-2 grid-column">
                                <span>Address: </span>
                                <span>{{ $nguoiNhan['dia_chi'] }}</span>
                            </div>
                            <div class="ps-2 grid-column">
                                <span>Town/ Area Code: </span>
                                <span>{{ $nguoiNhan['post_code'] }}</span>
                            </div>
                            <div class="ps-2 grid-column">
                                <span>State/ Country: </span>
                                <span>{{ $nguoiNhan['quoc_gia'] }}</span>
                            </div>
                            <div class="ps-2 grid-column">
                                <span>Contact Name: </span>
                                <span>{{ $nguoiNhan['ten'] }}</span>
                            </div>
                            <div class="ps-2 grid-column">
                                <span>Phone/ Fax No.: </span>
                                <span>{{ $nguoiNhan['so_dien_thoai'] }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="text-start">
                            <div class="ps-2 grid-column ">
                                <strong>Date </strong>
                                <span>{{ $ngay_tao}} </span>
                            </div>
                            <div class="ps-2 grid-column">
                                <strong>Air waybill No. </strong>
                                <span>{{$ma_noi_bo}}</span>
                            </div>
                            <div class="ps-2 grid-column">
                                <strong>Service  </strong>
                                <span> {{ $dichVu }}</span>
                            </div>
                            <div class="ps-2 grid-column">
                                <strong>No. of pkgs </strong>
                                <span>{{ $soLuong }}</span>
                            </div>
                            <div class="ps-2 grid-column">
                                <strong>Weight </strong>
                                <span>{{ $grossWeight }}</span>
                            </div>
                            <div class="ps-2 grid-column">
                                <strong>Dimensions </strong>
                                <span>
                                @foreach ($goiHangs as $goi)
                                <div>{{$goi['length']}} x {{$goi['width']}} x {{$goi['height']}}</div>
                                @endforeach
                            </span>
                            </div>
                        </div>
                    </div>
                </section>
                <section class="table">
                    <div class="package mt-4" >
                        <table class="m-0">
                            <thead>
                                <tr>
                                    <th class="border border-black fw-bold text-black text-center">Full Description of Goods</th>
                                    <th class="border border-black fw-bold text-black text-center">No. of Items</th>
                                    <th class="border border-black fw-bold text-black text-center">Origins</th>
                                    <th class="border border-black fw-bold text-black text-center">Unit</th>
                                    <th class="border border-black fw-bold text-black text-center">Unit Price (in USD)</th>
                                    <th class="border border-black fw-bold text-black text-center">Subtotal (in USD)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($matHangs as $mh)
                                <tr style='height: 16%'>
                                    <td class="border border-black">{{$mh['ten_mat_hang']}}</td>
                                    <td class="border border-black">{{$mh['so_luong']}}</td>
                                    <td class="border border-black">{{$mh['dia_diem']}}</td>
                                    <td class="border border-black">{{$mh['don_vi']}}</td>
                                    <td class="border border-black">{{$mh['don_gia']}}</td>
                                    <td class="border border-black">{{$mh['tong_cong']}}</td>
                                </tr>
                                @endforeach
                                <tr class="fw-bold">
                                    <td class="border border-black text-end" colspan="5">Total</td>
                                    <td class="border border-black">{{ $tongTienMH }}</td> <!-- Giả sử bạn có biến tổng giá trị $totalAmount -->
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>
                <!-- Xác nhận -->
                <section class="row">
                    <div class="dieu_khoan col-8">
                        <span> Reason for {{ $ten_mat_hang }}</span><br>
                        <p>I declare that the information is true and correct to the best of my knowledge and that the goods are of Viet Nam origin.</p>
                        <span>I (name) Đoàn Việt Anh</span>
                        <span>quantity of goods specified in this document are goods which are submitted for clearance for export out of VIET NAM.</span>
                    </div>
                    <div class="row">
                        <div class="col-8"></div>
                        <div class="col-4">
                            <span>Signature/Title/Stamp</span><br>
                        </div>
                    </div>
                </section>
            </div>
    </div>
    
    <!-- script -->
    <script>
        $(document).ready(function() {
           
                window.print();
        });
    </script>
</body>
</html>
