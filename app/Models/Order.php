<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsActivity; 

class Order extends Model
{
    use LogsActivity;
    protected $table = 'tbl_donhang';
    protected $primaryKey = 'id';   // KHÓA CHÍNH LÀ id

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'hoten',
        'sdt',
        'diachi',
        'tongtien',
        'trangthai',
        'ngaydat',
        'hinhthucthanhtoan',
        'ghichu',
        'mavandon',
        'magiamgia',
        'sotiengiam'
    ];


    public function getRouteKeyName()
    {
        return 'id';   // Laravel sẽ dùng cột id khi binding
    }

    // Quan hệ: đơn hàng thuộc về khách hàng (user)
    public function customer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Quan hệ: đơn hàng có nhiều sản phẩm qua bảng pivot
    public function products()
    {
        return $this->belongsToMany(
            Product::class,
            'tbl_chitietdonhang',
            'donhang_id',   // FK tới tbl_donhang.id
            'product_id'    // FK tới tbl_sanpham.id_sanpham
        )->withPivot('soluong','giaban');
    }

    // Quan hệ: đơn hàng có nhiều chi tiết
    public function details()
    {
        return $this->hasMany(OrderDetail::class,'donhang_id','id');
    }
    
}
