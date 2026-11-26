<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shipping Label</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=mulish:400,600,700,900&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('/assets/css/style.css') }}">
    <!-- Scripts -->
    {{-- QR code --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.qrcode/1.0/jquery.qrcode.min.js"></script>
    {{-- Barcode --}}
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.0/dist/JsBarcode.all.min.js"></script>

    <style>
        @page{
            size: A5 portrait;
        }
        @media print {
            body {
                margin: 0;   /* Bỏ lề trang */
                padding: 0;  /* Bỏ padding để nội dung chiếm hết diện tích */
            }
            .label-container {
                width: 100%;           /* Đảm bảo container chiếm toàn bộ chiều cao trang */
                page-break-inside: avoid;  /* Tránh việc chia nhỏ container giữa các trang */
            }
            .page-break {
                page-break-after: always; /* Chia trang sau mỗi lần lặp */
            }
            .user_form, .user_to, .service_details, .barcode, .footer {
                font-size: 10px;  
            }
            .barcode_label svg {
                width: 100%;           /* Barcode chiếm toàn bộ chiều rộng */
                height: 60px;          /* Điều chỉnh chiều cao của barcode */
            }
        }
    </style>
</head>
<body>
    <div class="print-section m-4"> 
        @for ($i = 1; $i <= $soLuong; $i++)
            <div id="print_label" class="page-break">
                <div class="label-container container">
                    <!-- Header with Logo and Date -->
                    <section class="header_label row text-center align-items-center border-bottom border-black">
                        <div class="logo col-6">
                            <img src="/uploads/fav-ad-icon.png">
                        </div>
                        <div class="header-date col-6">
                            <span>DATE: {{ $ngay_tao}} </span>
                        </div>
                    </section>
                    <!-- From Section -->
                    <section class="user_form mt-2">
                        <div class="user">
                            <strong>From:</strong><br>
                            <span>Tên người đại diện: Đoàn Việt Anh</span><br>
                            <span>Tên đại lý: Đại lý AD EXPRESS</span><br>
                            <span>0368.027.668</span><br>
                            <span>568/14 Lê Trọng Tấn, Phường Tây Thạnh, Quận Tân Phú, Thành phố Hồ Chí Minh</span><br>
                            <span>Thành phố Hồ Chí Minh 700000</span><br>
                            <span>VIET NAM</span><br>
                        </div>
                    </section>
            
                    <!-- To Section -->
                    <section class="user_to row align-items-center mt-4">
                        <div class="user col-8 mr-2">
                            <div class="user">
                                <strong>Ship To:</strong><br>
                                <span>Tên: {{ $nguoiNhan['ten'] }}</span><br>
                                <span>{{ $nguoiNhan['so_dien_thoai'] }}</span><br>
                                <span>{{ $nguoiNhan['dia_chi'] }}</span><br>
                                <span>{{ $nguoiNhan['state']}} {{ $nguoiNhan['post_code'] }}</span><br>
                                <span>{{ $nguoiNhan['quoc_gia'] }}</span><br>
                            </div>
                        </div>
                        <!-- QR Code -->
                        <div class="QR_code col-4 text-center" id="qrcode-{{ $i }}">
                        </div>
                    </section>
                    <!-- Service Details -->
                    <section class="service_details mt-4">
                        <div class="service row border border-bottom-0 border-black text-center">
                            <div class="title col-6 border-end border-black p-2">
                                <strong>SERVICE</strong>
                            </div>
                            <div class="content col-6 p-2">
                                <strong>{{ $dich_vu }}</strong>
                            </div>
                            
                        </div>
                        <div class="tracking row border border-bottom-0 border-black text-center">
                            <div class="title col-6 border-end border-black p-2">
                                <strong>AWB/ TRACKING#</strong>
                            </div>
                            <div class="content col-6 p-2">
                                <span>{{ $ma_noi_bo }}</span>
                            </div>
                            
                        </div>
                        <div class="hawb row border border-black text-center">
                            <div class="title col-6 border-end border-black p-2">
                                <strong>HAWB#</strong>
                            </div>
                            <div class="content col-6 p-2">
                                <span>{{ $ma_chuyen_tiep }}</span>
                            </div>
                            
                        </div>
                    </section>
            
                    <!-- Barcode -->
                    <section class="barcode">
                        <div class="barcode_label text-center">
                            <svg id="barcode"></svg>
                        </div>
                    </section>
            
                    <!-- Footer Totals and Page Info -->
                    <section class="footer">
                        <div class="reference row border border-black ">
                            <span>Reference No: </span>
                        </div>
                        <div class="total row border border-black text-center">
                            <div class="title col-6 border-end border-black p-2">
                                <strong>Total Pcs: {{ $i }}</strong>
                            </div>
                            <div class="content col-6 p-2">
                                <strong>SPX</strong>
                            </div>
                        </div>
                        <div class="class row text-center p-2">
                            <strong>{{ $i }} / {{ $soLuong }}</strong>
                        </div>
                    </section>
                </div>
            </div>
        @endfor
    </div>
    
    <!-- script -->
    <script>
        $(document).ready(function() {
                // Encode the order ID or any other data you want in the QR code
                var qrCodeUrl = "{{ route('frontend.qr-don-hang', $qrId) }}";
                var barcodeText = "{{ $ma_noi_bo }}";
                @for ($i = 1; $i <= $soLuong; $i++)
                    $('#qrcode-{{ $i }}').qrcode({
                            text: qrCodeUrl,
                            width: 130,
                            height: 130
                        });
                @endfor
                JsBarcode("#barcode", barcodeText, {
                    format: "CODE128",
                    lineColor: "#000",  
                    width: 3,           
                    height: 80,        
                    displayValue: false, 
                });
                window.print();
            });
    </script>
</body>
</html>
