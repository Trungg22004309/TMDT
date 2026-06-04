<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Product extends Model
{
    protected $table = 'tbl_sanpham';
    protected $primaryKey = 'id_sanpham';
    public $timestamps = false;

  public function category()
{
    return $this->belongsTo(Category::class,'id_danhmuc','id_danhmuc');
}

    public function brand() {
        return $this->belongsTo(Brand::class,'id_thuonghieu');
    }

    public function images() {
        return $this->hasMany(ProductImage::class,'id_sanpham');
    }

    public function thongso() {
        return $this->hasOne(ThongSo::class,'id_sanpham');
    }
}

