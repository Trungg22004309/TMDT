@extends('layouts.app')

@section('title','Hồ sơ cá nhân')

@section('content')

<div class="profile-page">

    @if(session('success'))
        <div class="success-box">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="error-box">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="profile-card">

        <div class="profile-header">

            <div class="profile-info">
                <div class="avatar">
                    {{ strtoupper(substr($user->tenkhachhang,0,1)) }}
                </div>

                <div class="user-meta">
                    <h3>{{ $user->tenkhachhang }}</h3>
                    <span>{{ $user->email }}</span>
                </div>
            </div>

            <h2>Hồ sơ cá nhân</h2>
            <p>Quản lý thông tin tài khoản của bạn</p>

        </div>

        <div class="profile-body">

            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-row">

                    <div class="form-group">
                        <label>Họ và tên</label>
                        <input type="text"
                               name="tenkhachhang"
                               value="{{ old('tenkhachhang',$user->tenkhachhang) }}"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email"
                               name="email"
                               value="{{ old('email',$user->email) }}"
                               required>
                    </div>

                </div>

                <div class="form-row">

                    <div class="form-group">
                        <label>Số điện thoại</label>
                        <input type="text"
                               name="dienthoai"
                               value="{{ old('dienthoai',$user->dienthoai) }}"
                               required>
                    </div>


                </div>

                <div class="form-group">
                    <label>Địa chỉ</label>
                    <textarea name="diachi" required>{{ old('diachi',$user->diachi) }}</textarea>
                </div>

                <button type="submit" class="btn-save">
                    <i class="fa fa-save"></i>
                    Cập nhật thông tin
                </button>

            </form>

        </div>

    </div>

</div>

<style>

.profile-page{
    max-width:900px;
    margin:50px auto;
    padding:0 20px;
}

.profile-card{
    background:#fff;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 8px 30px rgba(0,0,0,.08);
}

.profile-header{
    background:linear-gradient(135deg,#005A9E,#0D7ADB);
    padding:35px;
    color:#fff;
}

.profile-info{
    display:flex;
    align-items:center;
    gap:18px;
    margin-bottom:25px;
}

.avatar{
    width:75px;
    height:75px;
    border-radius:50%;
    background:#fff;
    color:#005A9E;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:34px;
    font-weight:bold;
}

.user-meta h3{
    margin:0;
    font-size:22px;
}

.user-meta span{
    opacity:.9;
    font-size:14px;
}

.profile-header h2{
    margin:0;
    font-size:28px;
}

.profile-header p{
    margin-top:8px;
    opacity:.9;
}

.profile-body{
    padding:35px;
}

.form-row{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
}

.form-group{
    margin-bottom:22px;
}

.form-group label{
    display:block;
    margin-bottom:8px;
    font-weight:600;
    color:#444;
}

.form-group input,
.form-group textarea{
    width:100%;
    padding:14px 16px;
    border:1px solid #ddd;
    border-radius:10px;
    font-size:15px;
    box-sizing:border-box;
    transition:.25s;
}

.form-group textarea{
    min-height:120px;
    resize:vertical;
}

.form-group input:focus,
.form-group textarea:focus{
    outline:none;
    border-color:#0D7ADB;
    box-shadow:0 0 0 4px rgba(13,122,219,.15);
}

.readonly-input{
    background:#f8f9fa;
    cursor:not-allowed;
}

.btn-save{
    background:linear-gradient(135deg,#005A9E,#0D7ADB);
    color:white;
    border:none;
    padding:14px 30px;
    border-radius:10px;
    cursor:pointer;
    font-size:15px;
    font-weight:600;
    transition:.25s;
}

.btn-save:hover{
    transform:translateY(-2px);
    box-shadow:0 8px 20px rgba(13,122,219,.3);
}

.success-box{
    max-width:900px;
    margin:0 auto 20px;
    background:#e8f7ed;
    color:#198754;
    border:1px solid #c9ebd3;
    padding:14px 18px;
    border-radius:10px;
}

.error-box{
    max-width:900px;
    margin:0 auto 20px;
    background:#fdeaea;
    color:#dc3545;
    border:1px solid #f6c2c7;
    padding:14px 18px;
    border-radius:10px;
}

@media(max-width:768px){

    .form-row{
        grid-template-columns:1fr;
    }

    .profile-body{
        padding:25px;
    }

    .profile-header{
        padding:25px;
    }

}

</style>

@endsection