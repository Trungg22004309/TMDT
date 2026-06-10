<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $table = 'tbl_magiamgia';

    protected $primaryKey = 'id_magiamgia';

    public $timestamps = false;

    protected $fillable = [
        'magiamgia',
        'loaigiam',
        'mucgiam',
        'soluong',
        'ngayhethan',
        'tinhtrang'
    ];
}