<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;

//Trang tong quan gioi thieu do controller xu ly
Route::get('/',[HomeController::class,'index'])->name('home');
Route::get('/gioi-thieu',[PageController::class,'about'])->name('about');
Route::get('/danh-sach-giang-vien', [PageController::class, 'danhSachGiangVien'])->name('giangvien.mau');

/* Route trả về view: hiển thị file resources/views/welcome.blade.php
Route::get('/', function () {
    return view('welcome');
});

// Route trả về chuỗi văn bản
Route::get('/gioi-thieu', function () {
    return 'Hệ thống quản lý giảng viên - Khoa Công nghệ thông tin - Trường Cao đẳng nghề Bách khoa Hà Nội';
}) -> name('about');

// Tham số bắt buộc {ma}: mã giảng viên dạng GV + 3 chữ số, ví dụ GV001
Route::get('/giang-vien/{ma}', function ($ma) {
    return 'Thông tin giảng viên có mã: ' . $ma;
})->where('ma', 'GV[0-9]{3}')->name('giangvien.ma');
 
// Tham số tùy chọn {ten?}: phải có giá trị mặc định cho biến $ten
Route::get('/xin-chao/{ten?}', function ($ten = 'thầy cô') {
    return 'Xin chào ' . $ten . '! Chào mừng đến với Hệ thống quản lý giảng viên.';
})->where('ten', '[A-Za-z]+')->name('xinchao');
 
// Sinh đường dẫn từ tên route bằng hàm route()
Route::get('/lien-ket', function () {
    $html = '<h3>Danh sách liên kết sinh bằng hàm route()</h3>';
    $html .= '<p><a href="' . route('home') . '">Trang chủ</a>: ' . route('home') . '</p>';
    $html .= '<p><a href="' . route('about') . '">Giới thiệu</a>: ' . route('about') . '</p>';
    $html .= '<p><a href="' . route('giangvien.ma', ['ma' => 'GV001']) . '">Giảng viên GV001</a>: ' . route('giangvien.ma', ['ma' => 'GV001']) . '</p>';
    $html .= '<p><a href="' . route('xinchao', ['ten' => 'Hoa']) . '">Chào cô Hoa</a>: ' . route('xinchao', ['ten' => 'Hoa']) . '</p>';
    return $html;
})->name('links');*/