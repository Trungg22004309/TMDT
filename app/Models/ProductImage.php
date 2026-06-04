<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    protected $table = 'tbl_hinhanhmota';
    protected $primaryKey = 'id_hinhanhmota';
    public $timestamps = false;

    protected $fillable = ['id_sanpham','hinhanhmota'];

    public function product()
    {
        return $this->belongsTo(Product::class,'id_sanpham');
    }
}
