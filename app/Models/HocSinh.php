<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class HocSinh extends Model
{
    // Chỉ định tên bảng cũ của bạn
    protected $table = 'hocsinh'; 
    // Chỉ định khóa chính
    protected $primaryKey = 'MaHS'; 
    // Tắt timestamps (vì bảng của bạn không có cột created_at, updated_at)
    public $timestamps = false; 

    // Cho phép thêm/sửa dữ liệu vào các cột này
    protected $fillable = ['MaHS', 'HoTen', 'NgaySinh', 'GioiTinh', 'DiaChi', 'DienThoai', 'Email'];
}