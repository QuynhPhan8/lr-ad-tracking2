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
                margin-top:2%; 
                width: 98%;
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
    <div class="prin_bill">
        @foreach ($goiHangs as $goi)
            <div class="bill-container container border border-black mb-1 page-break">
                <!-- Header with logo & barcode -->
                <section class="header_bill row text-center align-items-stretch">
                    <div class="logo col-4">
                        <img src="/uploads/fav-ad-icon.png">
                    </div>
                    <div class="col-4 p-0">
                        <div class="logo_title border-bottom border-black align-content-center" style="height: 50%">
                            <strong>CÔNG TY TNHH AD EXPRESS</strong>
                        </div>
                        <div class="telephone align-content-center" style="height: 50%">
                            <strong>Telephone: +84 368 027 668</strong>
                        </div>
                    </div>
                    <div class="col-4 border-black border-start p-0 overflow-hidden">
                        <div class="barcode border-bottom border-black overflow-hidden d-flex ps-2" style="height: 50%">
                            <svg id="barcode"></svg>
                        </div>
                        <div class="ma_noi_bo align-content-center" style="height: 50%">
                            <span>Air waybill</span><br>
                            <strong>{{$ma_noi_bo}}</strong>
                        </div>
                    </div>
                </section>
                <section class="services row text-center border-bottom border-black">
                    <div class="website col-4 border-end border-black p-1">
                        <span>https://adexpress.vn/</span>
                    </div>
                    <div class="brach col-4  p-1">
                        <span>Brach: {{ $dichVu['chi_nhanh'] }}</span>
                    </div>
                    <div class="service col-4 border-start border-black">
                        <span>Service:  {{ $dichVu['ten'] }} </span>
                    </div>
                </section>
                <div class="address row border-bottom border-black text-center p-1">
                    <strong>568/14 Lê Trọng Tấn, Phường Tây Thạnh, Quận Tân Phú, Thành phố Hồ Chí Minh</strong>
                </div>
                <!-- Body - From -->
                <section class="user_form row border-bottom border-black">
                    <div class="form_title border-bottom border-black p-1">
                        <strong>1.Form (Senders): </strong>
                    </div>
                        <div class="user_info col-6 border-end border-black">
                            <div class="row">
                                <div class="col-6">
                                    {{-- <div class="p-2">
                                        <span for="">Account Number</span><br>
                                        <span>KG202733</span>
                                    </div> --}}
                                    <div class="p-2">
                                        <span for="">Contact Name</span><br>
                                        <span>Đoàn Việt Anh</span>
                                    </div>
                                    <div class="p-2">
                                        <span for="">Company Name</span><br>
                                        <span>AD EXPRESS</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-2">
                                        <span for="">Internal Reference</span><br>
                                        <span></span><br>
                                    </div>
                                    <div class="p-2">
                                        <span for="">Phone</span><br>
                                        <span>0368.027.668</span>
                                    </div>
                                    
                                </div>
                                <div style="padding-left:20px;">
                                    <span for="">Address</span><br>
                                    <span>568/14 Lê Trọng Tấn, Phường Tây Thạnh, Quận Tân Phú, Thành phố Hồ Chí Minh</span>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <div class="p-2">
                                        <span for="">City</span><br>
                                        <span>Thành phố Hồ Chí Minh</span>
                                    </div>
                                    <div class="p-2">
                                        <span for="">Country</span><br>
                                        <span>VIET NAM</span>
                                    </div>
                                </div >
                                <div class="col-6">
                                    <div class="p-2">
                                        <span for="">Country/State</span><br>
                                        <span>HCM</span>
                                    </div>
                                    <div class="p-2">
                                        <span for="">Zip/PostCode</span><br>
                                        <span>700000</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="package col-6" >
                            <div class="package_info row text-center" style="height: 60%">
                                <div class="total_package border-black border-bottom p-0 col" >
                                    <div class="border-bottom border-black" style="height: 30%">
                                        <span>Total number of Packages</span>
                                    </div>
                                    <div class="">
                                        <span>{{ $soLuong}}</span>
                                    </div>
                                </div>
                                <div class="gross border-black border border-top-0 p-0 col-3 ">
                                    <div class="border-bottom border-black" style="height: 30%">
                                        <span>Gross Weight</span>
                                    </div>
                                    <div class="">
                                        <span>{{ $grossWeight}}</span>
                                    </div>
                                </div>
                                <div class="chargeable border-black border-bottom p-0 col-3">
                                    <div class=" border-bottom border-black" style="height: 30%">
                                        <span>Chargeable Weight</span>
                                    </div>
                                    <div class="">
                                        <span>{{ $chargeableWeight}}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="info row text-center">
                                <div class="p-2 col-3 border-end  border-black">
                                    <span for="">Receiver's Signature</span><br>
                                    <span>NO</span>
                                </div>
                                <div class="p-2 col-3 border-black">
                                    <span for="">Package Tyle</span><br>
                                    <span>SPX</span>
                                </div>
                                <div class="p-2 col-3 border-end border-start border-black">
                                    <span for="">Payment Type</span><br>
                                    <span>DAY</span>
                                </div>
                                <div class="p-2 col-3">
                                    <span for="">Reason for Export</span><br>
                                    <span>Gift(no commercial value)</span>
                                </div>
                            </div>
                        </div>
                </section>
                <!-- Body - to -->
                <section class="user_to row border-bottom border-black">
                    <div class="form_title border-bottom border-black p-1">
                        <strong> 2.To (Receiver): </strong>
                    </div>
                        <div class="user_info col-6 border-end border-black">
                            <div class="row">
                                <div class="col-6">
                                    <div class="p-2">
                                        <span for="">Contact Name</span><br>
                                        <span> {{ $nguoiNhan['ten'] }}</span>
                                    </div>
                                    <div class="p-2">
                                        <span for="">Company Name</span><br>
                                        <span> {{ $nguoiNhan['ten'] }}</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-2">
                                        <span for="">Phone</span><br>
                                        <span>{{ $nguoiNhan['so_dien_thoai'] }}</span>
                                    </div>
                                </div>
                                <div style="padding-left:20px;">
                                    <span for="">Address</span><br>
                                    <span>{{ $nguoiNhan['dia_chi'] }}</span>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <div class="p-2">
                                        <span for="">City</span><br>
                                        <span>Thành phố Hồ Chí Minh</span>
                                    </div>
                                    <div class="p-2">
                                        <span for="">Country</span><br>
                                        <span>{{ $nguoiNhan['quoc_gia'] }}</span>
                                    </div>
                                </div >
                                <div class="col-6">
                                    <div class="p-2">
                                        <span for="">Country/State</span><br>
                                        <span>{{ $nguoiNhan['state']}}</span>
                                    </div>
                                    <div class="p-2">
                                        <span for="">Zip/PostCode</span><br>
                                        <span>{{ $nguoiNhan['post_code'] }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="package col-6 p-0" >
                            <table class="m-0" style="width:100%; height:100%">
                                <thead>
                                    <tr>
                                        <th class="border border-black fw-bold">Pieces</th>
                                        <th class="border border-black fw-bold">L (cm)</th>
                                        <th class="border border-black fw-bold">W (cm)</th>
                                        <th class="border border-black fw-bold">H (cm)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @for($i = 0; $i<5; $i++)
                                    <tr style='height: 16%'>
                                        <td class="border border-black">{{ $goi[$i]['so_kien'] ?? '' }}</td>
                                        <td class="border border-black">{{ $goi[$i]['length'] ?? '' }}</td>
                                        <td class="border border-black">{{ $goi[$i]['width'] ?? '' }}</td>
                                        <td class="border border-black">{{ $goi[$i]['height'] ?? '' }}</td>
                                    </tr>
                                    @endfor
                                </tbody>
                            </table>
                        </div>
                </section>
                <!-- Thông tin đơn hàng -->
                <section class="ship row border-bottom border-black">
                    <div class="form_title border-bottom border-black p-1">
                        <strong> 3.Thông tin đơn hàng (Shipment Information): </strong>
                    </div>
                    <div class="form_title border-bottom border-black p-1">
                        <strong class="ps-2"> Description of goods: {{ $ten_mat_hang}}</strong>
                    </div>
                    <div class="form_title border-black p-1">
                        <strong class="ps-2"> Value invoice: {{$tongTienMH}} $USD </strong>
                    </div>
                </section>
                <!-- Xác nhận -->
                <section class="row">
                    <div class="dieu_khoan col-6 border-end border-black">
                        <strong>Đồng Ý Điều Khoản</strong>
                        <p>Tôi/Chúng tôi đồng ý sử dụng điều khoản của AD Express trên vận đơn này áp dụng cho lô hàng này và giới hạn tổn thất hoặc thiệt hại cao nhất là $100,00 USD/ 1 lô hàng.</p>
                        <p>Tôi/Chúng tôi hiểu rằng AD Express không VẬN CHUYỂN TIỀN MẶT và xác nhận tất cả lô hàng không chứa bất kỳ chất nổ trái phép, thiết bị phá hoại nào hoặc vật liệu nguy hiểm theo IATA và điều khoản sử dụng dịch vụ của AD Express. Tôi biết rằng sự xác nhận và chữ ký gốc, cùng với các tài liệu khác, sẽ được lưu giữ trong hồ sơ cho đến khi lô hàng được giao.</p><br>
                        <span> Signature: x.................................................. </span>
                        <span>Date Created: {{$ngayNow}}</span>
                    </div>
                    <div class="dieu_khoan col-6 border-black">
                        <strong>Xác Nhận Nhận Hàng</strong><br>
                        <span>Tên nhân viên: {{ $nguoiBan }}</span>
                    </div>
                </section>
            </div>
        @endforeach
    </div>
    
    <!-- script -->
    <script>
        $(document).ready(function() {
                // Encode the order ID or any other data you want in the QR code
                var barcodeText = "{{ $ma_noi_bo }}";
                JsBarcode("#barcode", barcodeText, {
                    format: "CODE128",  // Loại barcode, ví dụ: CODE128, EAN, UPC, v.v.
                    lineColor: "#000",  
                    width: 1.6,           
                    height: 25,        
                    displayValue: false, 
                });
               window.print();
        });
    </script>
</body>
</html>
