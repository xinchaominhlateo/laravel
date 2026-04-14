<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HocSinh; // Gọi cái file Model bạn vừa tạo ở Việc 2 vào đây
use Illuminate\Http\Request;

class HocSinhController extends Controller
{
    // Hàm này dùng để lấy danh sách học sinh
    public function index()
    {
        // Lệnh này tương đương với: SELECT * FROM hocsinh
        $danhsach = HocSinh::all(); 

        // Trả về dữ liệu dưới định dạng JSON
        return response()->json($danhsach);
    }
    // Hàm xóa học sinh
    public function destroy($id)
    {
        $hocsinh = HocSinh::find($id); // Tìm học sinh theo Mã
        
        if ($hocsinh) {
            $hocsinh->delete(); // Thực hiện xóa
            return response()->json(['status' => 'success', 'message' => 'Đã xóa thành công!']);
        }

        return response()->json(['status' => 'error', 'message' => 'Không tìm thấy học sinh!'], 404);
    }
}