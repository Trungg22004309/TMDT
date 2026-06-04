@extends('layouts.app')

@section('content')
<div id="wrapper">
    <form id="form-login" method="POST" action="{{ route('register') }}">
        @csrf
        <h2 class="form-heading">Đăng ký</h2>
        <div class="form-group">
            <input type="text" name="hovaten" class="form-input" placeholder="Họ tên..." required>
        </div>
        <div class="form-group">
            <input type="email" name="email" class="form-input" placeholder="Email..." required>
        </div>
        <div class="form-group">
            <input type="tel" name="dienthoai" class="form-input" placeholder="Số điện thoại..." pattern="[0-9]{10}" required>
        </div>
        <div class="form-group">
            <input type="text" name="diachi" class="form-input" placeholder="Địa chỉ..." required>
        </div>
        <div class="form-group">
            <input type="password" name="password" class="form-input" placeholder="Mật khẩu..." required>
        </div>
        <button type="submit" class="form-submit">Đăng ký</button>
    </form>
</div>
@endsection
