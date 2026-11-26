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
     {{-- QR code --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.qrcode/1.0/jquery.qrcode.min.js"></script>
    <!-- Scripts -->
    @vite([ 'resources/js/frontend/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <style>
        @page {
            size: A4 portrait;

        }
        .bill-container{
            max-width: 1290px;
            margin-bottom: 20px;
        }
        .table {
                font-size: 17px;
                margin: 10px 0;
            }

            #qrcode{
                margin: 5px 0;
            }
        .terms-of-service p{
            margin-bottom: 10px !important;
        }
        @media print {
            @page {
                size: A4 portrait;
                margin: 5mm 0 5mm 0;
            }
            body {
                margin: 0; /* Đặt lại margin */
                font-size: 13px;
            }
            .page-break {
                page-break-after: always;
            }
            .bill-container{
                max-width: 99%;
                margin-top: 0;
                margin-bottom: 0;
            }

            .table {
                font-size: 13px;
            }
            .table tr{
                font-size: 15px;
            }
            .logo_debit img{
                height: 100px;
            }
            .img-qr{
                margin-left: 20px;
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
                        <img src="/uploads/logo-ad.png">
                    </div>
                    <div class="col-4 p-0 border-black border-start border-end ">
                        <div class="logo_title border-bottom border-black ps-2">
                            <strong>CÔNG TY TNHH AD EXPRESS</strong>
                        </div>
                        <div class="address border-bottom border-black ps-2">
                            <span>Địa chỉ: 17C Đoàn Kết, Phường Tân Sơn Nhì, Thành Phố Hồ Chí Minh, Vietnam</span>
                        </div>
                        <div class="telephone border-bottom border-black ps-2">
                            <span>TEL: 0368.027.668</span>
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
                <div class="col-4 p-0 border-black d-flex h-100 gap-2">
                    <div class="w-50 d-flex h-100 align-items-center">
                        <div class="p-2 d-flex flex-column justify-content-center w-100 small">
                            <strong>Quét mã QR</strong>
                            <span>hoặc truy cập website</span>
                            <span>để theo dõi</span>
                        </div>
                    </div>
                    <div class="w-50 d-flex h-100 img-qr justify-content-start">
                        <div class="QR_code col-4 text-center" id="qrcode">
                    </div>
                </div>
                </section>

                <section class="header_bill row align-items-stretch">
                    <div class="col-4 p-0 border-end border-black d-flex flex-column justify-content-center">
                        <div class="logo_title ps-2">
                            <strong class="fs-5 text-danger">NO: {{ $ma_noi_bo }}</strong>
                        </div>
                        <div class="ps-2">
                            <span>COUNTRY: {{ $diem_den }}</span>
                        </div>
                        <div class="ps-2">
                            <span>SERVICE: {{ $dichVu['ten_dich_vu'] }}</span>
                        </div>
                        <div class="ps-2">
                            <span>SALE NAME: {{ $nguoiBanName }}</span>
                        </div>
                    </div>
                    <div class="col-4 border-end border-black text-star p-0 d-flex flex-column justify-content-center">
                        <div class="logo_title ps-2">
                            <strong>Thông tin người gửi</strong>
                        </div>
                        <div class="ps-2">
                            <span>Name: {{ $nguoiGui['ten'] }}</span>
                        </div>
                        <div class="ps-2">
                            <span>Tel/Fax No: {{ $nguoiGui['so_dien_thoai'] }}</span>
                        </div>
                        <div class="ps-2">
                            <span>Address: {{ $nguoiGui['dia_chi'] }}</span>
                        </div>
                    </div>
                    <div class="col-4 text-star p-0 d-flex flex-column justify-content-center">
                        <div class="logo_title ps-2">
                            <strong>Thông tin người nhận</strong>
                        </div>
                        <div class="ps-2">
                            <span>Name: {{ $nguoiNhan['ten'] }}</span>
                        </div>
                        <div class="ps-2">
                            <span>Tel/Fax No: {{ $nguoiNhan['so_dien_thoai'] }}</span>
                        </div>
                        <div class="ps-2">
                            <span>Address: {{ $nguoiNhan['dia_chi'] }}</span>
                        </div>
                    </div>
                </section>

                <section class="table_content pt-1">
                    <div class="pt-2">
                        <span>DATE TIME: {{ $ngay_tao }}</span>
                    </div>
                    <div class="">
                        <span>MẶT HÀNG: {{ $ten_mat_hang }}</span>
                    </div>
                    <div class="">
                        <span>GHI CHÚ: {{ $ghi_chu }}</span>
                    </div>
                    <table class="table w-full text-center align-middle">
                        <tr>
                            <td class="border border-black fw-bold">Q'TY PACKAGES</td>
                            <td class="border border-black fw-bold">CHARGEABLE WEIGHT</td>
                            <td class="border border-black fw-bold">UNIT PRICE</td>
                            <td class="border border-black fw-bold">PRICE PER ORDER</td>
                            <td class="border border-black fw-bold">RETAIL PRICE</td>
                            <td class="border border-black fw-bold">SUR CHANGE</td>
                            <td class="border border-black fw-bold">VAT (%)</td>
                            <td class="border border-black fw-bold">TOTAL PRICE</td>
                        </tr>
                        <tr>
                            <td class="border border-black text-center " >{{ $soKiens }}</td>
                            <td class="border border-black text-center" >{{ $chargeableWeight }}</td>
                            <td class="border border-black text-center" >{{ $donGia }}</td>
                            <td class="border border-black text-center" >{{ $cuocBan }}</td>
                            <td class="border border-black text-center" >{{ $cuocBanLe }}</td>
                            <td class="border border-black text-center" >{{ $phuThu }}</td>
                            <td class="border border-black text-center">{{ $VAT }}</td>
                            <td class="border border-black text-danger text-center">{{ $totalPrice}}</td>
                        </tr>
                    </table>
                </section>

                <!-- Xác nhận -->
                <section class="row">
                    <div class="terms-of-service">
                            <h6 class="mb-2">ĐIỀU KHOẢN SỬ DỤNG DỊCH VỤ</h6>

                            <p>
                                Công Ty TNHH AD EXPRESS (gọi tắt là <strong>AD EXPRESS</strong>) là doanh nghiệp
                                cung cấp dịch vụ chuyển phát nhanh trong nước và quốc tế, bao gồm các dịch vụ
                                nhận gửi, vận chuyển và phát hàng hóa theo thời gian đã được công bố trước.
                            </p>

                            <p>
                                Vận đơn này là căn cứ pháp lý để giải quyết mọi vấn đề liên quan đến quyền và nghĩa vụ
                                của AD EXPRESS và khách hàng, bao gồm người gửi, người nhận và các bên có liên quan,
                                cũng như các vấn đề phát sinh trong quá trình cung ứng dịch vụ.
                            </p>

                            <p>
                                Việc khách hàng ký tên trên vận đơn đồng nghĩa với việc khách hàng đã đọc, hiểu và
                                đồng ý toàn bộ các điều khoản sử dụng dịch vụ của AD EXPRESS cùng các quy định pháp luật
                                có liên quan.
                            </p>

                            <p><strong>I. CÁC LOẠI HÀNG HÓA KHÔNG NHẬN GỬI</strong></p>
                            <p>AD EXPRESS không nhận vận chuyển các loại hàng hóa sau:</p>

                            <ul>
                                <li>
                                    Hàng hóa, tài liệu vi phạm quy định của pháp luật Việt Nam về hàng cấm gửi,
                                    cấm lưu thông, cấm xuất khẩu hoặc nhập khẩu.
                                </li>
                                <li>
                                    Hàng hóa có khả năng gây nguy hiểm cho con người, môi trường hoặc phương tiện vận chuyển.
                                </li>
                                <li>
                                    Hàng hóa thuộc danh mục cấm nhập khẩu tại quốc gia hoặc vùng lãnh thổ nhận hàng
                                    (áp dụng đối với dịch vụ quốc tế).
                                </li>
                            </ul>

                            <p><strong>II. QUYỀN VÀ NGHĨA VỤ CỦA KHÁCH HÀNG</strong></p>

                            <ul class="mb-0">
                                <li>
                                    Được bảo mật thông tin cá nhân và đảm bảo an toàn đối với bưu gửi theo quy định của pháp luật.
                                </li>
                                <li>
                                    Có quyền khiếu nại bằng văn bản về chất lượng dịch vụ của AD EXPRESS theo quy định
                                    của pháp luật về bưu chính.
                                </li>
                                <li>
                                    Được bồi thường thiệt hại tối đa 100% giá trị hàng hóa trong trường hợp đã mua bảo hiểm
                                    theo quy định của AD EXPRESS. Trường hợp không mua bảo hiểm, mức bồi thường được thực hiện
                                    theo giới hạn trách nhiệm của pháp luật về bưu chính.
                                </li>
                                <li>
                                    Ghi đầy đủ, chính xác thông tin trên vận đơn; kê khai trung thực nội dung,
                                    tính chất, giá trị hàng hóa.
                                </li>
                                <li>
                                    Cung cấp đầy đủ chứng từ hợp pháp chứng minh nguồn gốc hàng hóa
                                    (hóa đơn, phiếu xuất kho, tờ khai hải quan, giấy tờ liên quan…) và xuất trình
                                    khi cơ quan chức năng yêu cầu.
                                </li>
                                <li>
                                    Thực hiện đóng gói hàng hóa đúng quy cách, phù hợp với tính chất hàng hóa
                                    theo quy định của AD EXPRESS nhằm đảm bảo an toàn trong quá trình vận chuyển.
                                </li>
                                <li>
                                    Chịu hoàn toàn trách nhiệm trước pháp luật về nội dung, tính hợp pháp và
                                    tính an toàn của hàng hóa gửi.
                                </li>
                                <li>
                                    Đồng ý miễn trừ mọi trách nhiệm liên đới cho AD EXPRESS đối với các rủi ro,
                                    thiệt hại phát sinh do nội dung hoặc tính chất hàng hóa gây ra cho bên thứ ba.
                                </li>
                                <li>
                                    Có quyền yêu cầu xuất hóa đơn trong vòng 15 ngày kể từ ngày gửi hàng.
                                    Sau thời hạn này, AD EXPRESS sẽ kê khai thuế theo hình thức
                                    “Người mua không lấy hóa đơn” và không giải quyết xuất hóa đơn,
                                    trừ trường hợp có hợp đồng hoặc thỏa thuận khác.
                                </li>
                                <li>
                                    Có trách nhiệm kiểm tra hàng hóa khi nhận và không khiếu nại
                                    sau khi đã ký xác nhận nhận hàng.
                                </li>
                            </ul>

                            <p><strong>III. TRÁCH NHIỆM CỦA AD EXPRESS</strong></p>
                            <ul>
                                <li>
                                    Cung cấp dịch vụ đúng tiêu chuẩn chất lượng đã công bố công khai.
                                </li>
                                <li>
                                    Có quyền kiểm tra tính hợp pháp của hàng hóa và từ chối vận chuyển
                                    nếu phát hiện vi phạm quy định pháp luật hoặc điều khoản dịch vụ.
                                </li>
                                <li>
                                    Yêu cầu khách hàng thực hiện đóng gói đúng quy định và cung cấp đầy đủ
                                    chứng từ hợp pháp liên quan đến hàng hóa.
                                </li>
                                <li>
                                    Đảm bảo an toàn bưu gửi từ thời điểm nhận hàng đến khi phát cho người nhận hợp pháp;
                                    được quyền thu phí lưu kho nếu người nhận từ chối nhận hàng quá 07 ngày.
                                </li>
                                <li>
                                    Thực hiện bồi thường thiệt hại theo quy định của pháp luật về bưu chính,
                                    không vượt quá <strong>100 USD/đơn hàng</strong>.
                                </li>

                                <li>
                                    <strong>AD EXPRESS không chịu trách nhiệm hoàn cước hoặc bồi thường trong các trường hợp:</strong>
                                    <ul>
                                        <li>Giao hàng chậm hoặc hư hỏng do sự kiện bất khả kháng;</li>
                                        <li>Do lỗi của người gửi hoặc người nhận;</li>
                                        <li>
                                            Hàng hóa bị thu giữ, tịch thu hoặc tiêu hủy theo quyết định của cơ quan
                                            có thẩm quyền tại Việt Nam hoặc nước nhận (đối với dịch vụ quốc tế);
                                        </li>
                                        <li>Hàng hóa bị hư hỏng do đặc tính tự nhiên;</li>
                                        <li>Khiếu nại quá thời hạn theo quy định.</li>
                                    </ul>
                                </li>
                                <li>
                                    AD EXPRESS không chịu trách nhiệm đối với các thiệt hại gián tiếp,
                                    lợi nhuận bị mất hoặc các tổn thất phát sinh khác liên quan đến bưu gửi.
                                </li>
                            </ul>
                    </div>

                </section>
            </div>
    </div>

    <!-- script -->
    <script>
    $(document).ready(function () {
        var qrCodeUrl = "{{ route('frontend.qr-don-hang', $qrId) }}";
        $('#qrcode').qrcode({
            text: qrCodeUrl,
            width: 100,
            height: 100
        });
            window.print();
    });
    </script>

</body>
</html>
