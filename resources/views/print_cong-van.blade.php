
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Công văn cam kết hàng xuất</title>

    <style>
        @page {
            size: A4 portrait;
            margin: 20mm 20mm 20mm 25mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 11pt;
            line-height: 1.4;
            color: #000;
            margin: 0;
        }

        .document {
            width: 100%;
        }

        .national-title {
            text-align: center;
            font-weight: bold;
            font-size: 13pt;
            line-height: 1.5;
        }

        .national-line {
            width: 45%;
            margin: 2px auto 12px;
            border-top: 1px solid #000;
        }

        .document-title {
            text-align: center;
            font-size: 16pt;
            font-weight: bold;
            margin: 22px 0 18px;
            text-transform: uppercase;
        }

        .recipient {
            margin-bottom: 12px;
        }

        .recipient p {
            margin: 3px 0;
        }

        .recipient-list {
            padding-left: 20px;
        }

        .recipient-list p {
            margin: 3px 0;
        }

        .info {
            margin-top: 12px;
        }

        .info p {
            margin: 9px 0;
            display: flex;
            align-items: flex-end;
            gap: 6px;
        }

        .info p strong {
            white-space: nowrap;
        }

        .dotted {
            flex: 1;
            border-bottom: 1px dotted #000;
            margin-bottom: 3px;
        }

        .content {
            margin-top: 12px;
            text-align: justify;
        }

        .content p {
            margin: 9px 0;
            text-indent: 0;
        }

        .goods {
            margin: 12px 0;
            font-weight: bold;
        }

        .commitment-list {
            margin: 8px 0;
            padding-left: 25px;
        }

        .commitment-list li {
            margin-bottom: 8px;
            text-align: justify;
        }

        .thanks {
            margin-top: 12px;
        }

        .date {
            text-align: right;
            margin-top: 22px;
            font-style: italic;
        }

        .signature {
            width: 48%;
            margin-left: auto;
            text-align: center;
            margin-top: 5px;
            min-height: 125px;
        }

        .signature-title {
            font-weight: bold;
            text-transform: none;
        }

        .signature-note {
            font-style: italic;
            font-size: 12pt;
        }

        @media print {
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .document {
                page-break-inside: avoid;
            }
        }
    </style>
</head>

<body>
<div class="document">

    {{-- QUỐC HIỆU --}}
    <div class="national-title">
        CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM
        <br>
        Độc lập - Tự do - Hạnh phúc
    </div>

    <div class="national-line"></div>

    {{-- TIÊU ĐỀ --}}
    <div class="document-title">
        CÔNG VĂN CAM KẾT HÀNG XUẤT
    </div>

    {{-- KÍNH GỬI --}}
    <div class="recipient">
        <p>
            <strong>Kính gửi:</strong>
            <strong>CÔNG TY TNHH AD EXPRESS</strong>
        </p>

        <div class="recipient-list">
            <p>- Công Ty Cổ Phần Dịch Vụ Hàng Hóa Tân Sơn Nhất (TCS/TECS)</p>
            <p>- Công ty Cổ phần Dịch vụ Hàng hóa Sài Gòn SCSC</p>
            <p>- Ban soi chiếu an ninh hàng không Tân Sơn Nhất</p>
            <p>- Chi cục Hải Quan cửa khẩu Tân Sơn Nhất</p>
        </div>
    </div>

    {{-- THÔNG TIN NGƯỜI CAM KẾT --}}
    <div class="info">
        <p>
            <strong>Tôi tên:</strong>
            <span class="dotted"></span>
        </p>

        <p>
            <strong>Chức danh:</strong>
            <span class="dotted"></span>
        </p>

        <p>
            <strong>Đại diện pháp luật cho Công ty:</strong>
            <span class="dotted"></span>
        </p>

        <p>
            <strong>Địa chỉ:</strong>
            <span class="dotted"></span>
        </p>

        <p>
            <strong>Mã số thuế:</strong>
            <span class="dotted"></span>
        </p>
    </div>

    {{-- NỘI DUNG CAM KẾT --}}
    <div class="content">

        <p>
            Hôm nay, tôi có gửi lô hàng theo Số vận đơn:
            <strong>
                {{ $ma_noi_bo ?: $ma_chuyen_tiep }}
            </strong>
        </p>

        <p class="goods">
            Tên hàng hóa: {{ $matHang ?? '' }}
        </p>

        <p>
            Tôi cam kết thông tin về lô hàng nêu trên là chính xác.
            Hàng hóa đã được đóng gói và ghi nhãn phù hợp với yêu cầu
            vận chuyển, đồng thời đáp ứng các điều kiện sau:
        </p>

        <ul class="commitment-list">
            <li>
                Hàng hóa không thuộc nhóm chất độc hại hoặc hàng nguy
                hiểm trong quá trình vận chuyển.
            </li>

            <li>
                Hàng hóa không thuộc danh mục hàng hóa bị cấm xuất khẩu,
                vận chuyển hoặc nhập khẩu theo quy định hiện hành của
                Việt Nam và quốc gia/vùng lãnh thổ nhận hàng.
            </li>

            <li>
                Hàng hóa không chứa chất phóng xạ, không có tính chất
                từ tính và không thuộc nhóm hàng nguy hiểm đặc biệt.
            </li>
        </ul>

        <p>
            Tôi chịu trách nhiệm về tính chính xác của thông tin đã cung
            cấp và cam kết lô hàng đáp ứng các yêu cầu liên quan đến vận chuyển.
        </p>

        <p>
            Tôi cam kết thông tin khai báo đúng sự thật và chịu trách
            nhiệm pháp lý về những nội dung khai báo trên.
        </p>

        <p>
            Rất mong sự chấp thuận của Quý Cơ Quan.
        </p>

        <p class="thanks">
            Xin chân thành cảm ơn.
        </p>

    </div>

    {{-- NGÀY THÁNG --}}
    <div class="date">
        Hồ Chí Minh, Ngày .... tháng .... năm .....
    </div>

    {{-- CHỮ KÝ --}}
    <div class="signature">
        <div class="signature-title">
            Đại diện công ty
        </div>

        <div class="signature-note">
            (Ký, ghi rõ họ tên, đóng dấu)
        </div>
    </div>

</div>

<script>
    window.addEventListener('load', function () {
        window.print();
    });
</script>
</body>
</html>
