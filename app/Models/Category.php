<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsActivity; 
class Category extends Model
{
    use LogsActivity;
    protected $table = 'tbl_danhmuc';
    protected $primaryKey = 'id_danhmuc';
    public $timestamps = false;

    protected $fillable = ['tendanhmuc','hadanhmuc','tinhtrang2'];

    public function products()
    {
        return $this->hasMany(Product::class,'id_danhmuc');
    }
}



