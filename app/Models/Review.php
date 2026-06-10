<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $table = 'tbl_danhgia';
    protected $primaryKey = 'id_danhgia';
    public $timestamps = false; // vì mình dùng cột ngaydanhgia riêng
    protected $casts = [
        'ngaydanhgia' => 'datetime',
    ];

    protected $fillable = [
        'id_sanpham',
        'user_id',
        'sosao',
        'noidung',
        'ngaydanhgia',
        'trangthai'
    ];

    // Quan hệ tới sản phẩm
    public function product()
    {
        return $this->belongsTo(Product::class, 'id_sanpham', 'id_sanpham');
    }

    // Quan hệ tới user (tbl_dangky)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}

