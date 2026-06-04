<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ThongSo extends Model
{
    protected $table = 'tbl_thongso';
    protected $primaryKey = 'id_thongso'; // nếu bảng có khóa chính riêng
    public $timestamps = false;

    protected $fillable = [
        'id_sanpham',
        'gioitinh',
        'duongkinh',
        'phongcach',
        'tinhnang',
        'loaimay',
        'mausac',
        'chatlieuday',
        'dochiunuoc'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class,'id_sanpham');
    }
}
