<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Traits\LogsActivity;  

class User extends Authenticatable
{
    use LogsActivity;
    use HasApiTokens, Notifiable;

    protected $primaryKey = 'user_id';
    public $incrementing = true;
    protected $keyType = 'int';
    public function getAuthIdentifierName()
    {
        return 'user_id';
    }
    public function getAuthPassword()
    {
        return $this->matkhau;
    }
    protected $table = 'tbl_dangky';
    public $timestamps = false;

    protected $fillable = [
        'tenkhachhang',
        'email',
        'matkhau',
        'diachi',
        'dienthoai',
        'phanquyen',
        'trangthai'
    ];

    protected $hidden = ['matkhau','remember_token'];

    // Laravel mặc định dùng 'password', map lại sang 'matkhau'


    // Accessors để gọi name/phone/address
    public function getNameAttribute()
    {
        return $this->tenkhachhang;
    }

    public function getPhoneAttribute()
    {
        return $this->dienthoai;
    }

    public function getAddressAttribute()
    {
        return $this->diachi;
    }
}
