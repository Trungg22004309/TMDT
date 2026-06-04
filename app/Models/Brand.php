<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    protected $table = 'tbl_thuonghieu';
    protected $primaryKey = 'id_thuonghieu';

    protected $fillable = ['tenthuonghieu','hathuonghieu'];

    public function products()
    {
        return $this->hasMany(Product::class,'id_thuonghieu');
    }
}

