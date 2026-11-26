<?php

namespace App\Modules\OrderTracking\Controllers;

use App\Exports\DonHangExport;
use App\Exports\KhachHangExport;
use App\Http\Controllers\Controller;
use App\Modules\OrderTracking\Models\DonHang;
use App\Modules\OrderTracking\Models\ThongTinNguoi;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ExcelExport extends Controller
{
    public function exportListDonHang() 
    {
        return Excel::download(new DonHangExport(DonHang::all()), 'listDonHang.xlsx');
    }
    public function exportListKhachHang() 
    {
        $khachHang = ThongTinNguoi::where('type','khachHang')->get();
        return Excel::download(new KhachHangExport($khachHang), 'listKhachHang.xlsx');
    }
    
}