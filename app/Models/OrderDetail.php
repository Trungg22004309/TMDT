<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
    protected $table = 'tbl_chitietdonhang';
    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'donhang_id',
        'product_id',
        'soluong',
        'giaban',
    ];

    // Quan hệ: chi tiết thuộc về đơn hàng
    public function order()
    {
        return $this->belongsTo(Order::class, 'id');
    }

    // Quan hệ: chi tiết thuộc về sản phẩm
    public function product()
    {
        return $this->belongsTo(Product::class,'product_id','id_sanpham');

    }
    
}
