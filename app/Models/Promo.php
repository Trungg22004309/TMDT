<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promo extends Model
{
    protected $table = 'tbl_magiamgia';
    protected $primaryKey = 'id_magiamgia';
    public $timestamps = false;

    protected $fillable = [
        'magiamgia',   // mã giảm giá
        'loaigiam',    // phan_tram hoặc tien_mat
        'mucgiam',     // giá trị giảm
        'soluong',     // số lượng mã còn lại
        'ngayhethan',  // ngày hết hạn
        'tinhtrang'    // 1 = kích hoạt, 0 = vô hiệu
    ];

    // Accessors để dùng code/type/value cho tiện
    public function getCodeAttribute() {
        return $this->magiamgia;
    }
    public function getTypeAttribute() {
        return $this->loaigiam;
    }
    public function getValueAttribute() {
        return $this->mucgiam;
    }
}
