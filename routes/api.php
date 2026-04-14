<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\HocSinhController;

// Tạo một đường link mở: tên_miền/api/hocsinh
Route::get('/hocsinh', [HocSinhController::class, 'index']);
// Đường link cũ (Lấy danh sách)
Route::get('/hocsinh', [HocSinhController::class, 'index']);

// ĐƯỜNG LINK MỚI: Dùng phương thức DELETE để xóa theo ID
Route::delete('/hocsinh/{id}', [HocSinhController::class, 'destroy']);