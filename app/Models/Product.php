<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsActivity; 
class Product extends Model
{
    use LogsActivity;
    protected $table = 'tbl_sanpham';
    protected $primaryKey = 'id_sanpham';
    public $timestamps = false;

    protected $fillable = [
    'masanpham',
    'tensanpham',
    'giasanpham',
    'soluong',
    'hinhanh',
    'tinhtrang',
    'id_danhmuc',
    'id_thuonghieu'
];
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

