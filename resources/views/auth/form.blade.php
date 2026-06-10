<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Đăng nhập / Đăng ký</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
 /* Reset cơ bản */
* { box-sizing: border-box; margin: 0; padding: 0; }
body, html {
  height: 100%; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background: linear-gradient(135deg, #1f1c18, #4e473a);
  display: flex; justify-content: center; align-items: center; color: #fff;
}
.container {
  width: 900px; height: 550px; background: #2c2a27; border-radius: 20px;
  box-shadow: 0 20px 40px rgba(0,0,0,0.6); display: flex; position: relative;
  flex-direction: row; overflow: hidden; transition: flex-direction 0.5s ease;
}
.register-active.container { flex-direction: row-reverse; }

/* Form chung */
.form-container {
  width: 50%; padding: 50px 60px; display: flex; flex-direction: column;
  justify-content: center; background: linear-gradient(135deg, #4e473a, #3b392f);
  box-shadow: inset 0 0 20px rgba(255, 255, 255, 0.05); border-radius: 0 0 0 20px;
  transition: opacity 0.4s ease; position: relative; opacity: 1; pointer-events: all;
}
.register-active .register-form { border-radius: 0 20px 20px 0; }
.register-active .login-form { border-radius: 20px 0 0 20px; opacity: 0; pointer-events: none; position: absolute; left: -9999px; }
.register-active .register-form { opacity: 1; pointer-events: all; position: relative; left: 0; }
.login-form { opacity: 1; pointer-events: all; position: relative; left: 0; }
.register-form { opacity: 0; pointer-events: none; position: absolute; left: -9999px; }

.form-container h2 {
  font-size: 36px; font-weight: 700; margin-bottom: 25px; color: #f7c873;
  text-shadow: 0 0 5px rgba(247, 200, 115, 0.8); letter-spacing: 1.2px;
}

.input-group { position: relative; width: 100%; margin-bottom: 20px; }
.input-group input { margin-bottom: 0 !important; width: 100%; }
.toggle-password {
  position: absolute; right: 15px; top: 50%; transform: translateY(-50%);
  cursor: pointer; color: #ccc; font-size: 18px;
}
.toggle-password:hover { color: #f7c873; }

.forgot-pass { text-align: right; margin-bottom: 20px; }
.forgot-pass a { color: #f7c873; text-decoration: none; font-size: 14px; transition: 0.3s; }
.forgot-pass a:hover { text-decoration: underline; color: #fff; }

.form-container input {
  width: 100%; padding: 14px 20px; margin-bottom: 20px; border-radius: 12px;
  border: none; font-size: 16px; outline: none; transition: box-shadow 0.3s ease;
  background: #444237; color: #eee;
  box-shadow: inset 2px 2px 5px #3a3a2f, inset -2px -2px 5px #4e4c41;
}
.form-container input::placeholder { color: #ccc; }
.form-container input:focus { box-shadow: 0 0 8px 2px #f7c873; background: #504e42; }

.form-container button {
  padding: 15px 0; background: linear-gradient(90deg, #f7c873, #c99e61);
  border: none; border-radius: 15px; color: #2e1f00; font-weight: 700;
  font-size: 18px; cursor: pointer; box-shadow: 0 4px 10px rgba(247, 200, 115, 0.6);
  transition: background 0.3s ease, color 0.3s ease;
}
.form-container button:hover {
  background: linear-gradient(90deg, #c99e61, #8b6f47); color: #fff;
  box-shadow: 0 6px 14px rgba(247, 200, 115, 0.9);
}

.image-container {
  width: 50%; background: url('anh/nen.png') no-repeat center center/cover;
  display: flex; flex-direction: column; justify-content: center; align-items: center;
  padding: 40px 30px; text-align: center; background-blend-mode: multiply;
  background-color: rgba(28, 26, 21, 0.6); color: #f7c873;
  border-radius: 0 20px 20px 0; transition: border-radius 0.5s ease;
  box-shadow: inset 0 0 60px rgba(0,0,0,0.6);
}
.register-active .image-container { border-radius: 20px 0 0 20px; }
.image-container h3 {
  font-size: 28px; margin-bottom: 30px; font-weight: 600;
  text-shadow: 0 0 6px rgba(247, 200, 115, 0.9); letter-spacing: 1.1px;
}
.image-container button {
  padding: 15px 40px; border-radius: 30px; border: 2px solid #f7c873;
  background: transparent; color: #f7c873; font-size: 18px; font-weight: 600;
  cursor: pointer; box-shadow: 0 0 15px #f7c873; transition: all 0.3s ease;
}
.image-container button:hover {
  background: #f7c873; color: #2e1f00; box-shadow: 0 0 25px #c99e61;
}

@media (max-width: 768px) {
  .container { flex-direction: column; width: 100vw; height: 100vh; border-radius: 0; }
  .form-container, .image-container { width: 100%; height: 50%; border-radius: 0; }
  .register-active.container { flex-direction: column; }
}

/* Chỉnh màu SweetAlert2 cho hợp với theme tối của bạn */
.swal2-popup {
  background: #2c2a27 !important;
  color: #fff !important;
  border: 1px solid #4e473a;
}
.swal2-title { color: #f7c873 !important; }

.password-note{
    display:block;
    margin-top:8px;
    font-size:13px;
    color:#666;
    margin-bottom:8px;
}
.password-checklist{
    margin-top:10px;
    font-size:13px;
}

.password-checklist p{
    margin:4px 0;
    color:#dc3545;
}

.password-checklist p.valid{
    color:#28a745;
}
  </style>
</head>
<body>
@if ($errors->has('email'))
    <div style="color: red; font-weight: bold; margin-bottom: 10px;">
        {{ $errors->first('email') }}
    </div>
@endif
<div class="container" id="formWrapper">
  {{-- Form Đăng nhập --}}
  <div class="form-container login-form">
  <form method="POST" action="{{ route('login.post') }}">
      @csrf
      <h2>Đăng nhập</h2>
      @if($errors->any())
        <div style="color:red;text-align:center;">{{ $errors->first() }}</div>
      @endif
      <input type="email" name="email" placeholder="Email..." required>
      <div class="input-group">
        <input type="password" name="password" id="login-pass" placeholder="Mật khẩu..." required>
        <i class="fa fa-eye toggle-password" onclick="togglePassword('login-pass', this)"></i>
      </div>
      <div class="forgot-pass">
         <a href="{{ route('forgot') }}">Quên mật khẩu?</a>
    </div>
      <button type="submit">Đăng nhập</button>
    </form>
  </div>

  {{-- Form Đăng ký --}}
  <div class="form-container register-form">
    <form method="POST" action="{{ route('register.post') }}">
      @csrf
      <h2>Đăng ký</h2>
      <input type="text" name="tenkhachhang" placeholder="Họ tên..." required>
      <input type="email" name="email" placeholder="Email..." required>
      <input type="tel" name="dienthoai" placeholder="Số điện thoại..." required>
      <input type="text" name="diachi" placeholder="Địa chỉ..." required>
      <div class="input-group">
    <input type="password"
           name="password"
           id="register-pass"
           placeholder="Mật khẩu..."
           required>

    <i class="fa fa-eye toggle-password"
       onclick="togglePassword('register-pass', this)">
    </i>
</div>

<small class="password-note">
    Mật khẩu tối thiểu 8 ký tự, gồm chữ hoa, chữ thường, số và ký tự đặc biệt.
</small>

<div class="input-group mt-2">
    <input type="password"
           name="password_confirmation"
           id="confirm-pass"
           placeholder="Nhập lại mật khẩu..."
           required>

    <i class="fa fa-eye toggle-password"
       onclick="togglePassword('confirm-pass', this)">
    </i>
</div>


      <button type="submit">Đăng ký</button>
    </form>
  </div>

  <div class="image-container">
    <h3 id="toggleText">Bạn chưa có tài khoản?</h3>
    <button type="button" id="toggleBtn">Đăng ký</button>
  </div>
</div>

<script>
  const wrapper = document.querySelector('.container');
  const toggleBtn = document.getElementById('toggleBtn');
  const toggleText = document.getElementById('toggleText');

  toggleBtn.addEventListener('click', () => {
    wrapper.classList.toggle('register-active');
    if (wrapper.classList.contains('register-active')) {
      toggleText.textContent = 'Bạn đã có tài khoản?';
      toggleBtn.textContent = 'Đăng nhập';
    } else {
      toggleText.textContent = 'Bạn chưa có tài khoản?';
      toggleBtn.textContent = 'Đăng ký';
    }
  });

  function togglePassword(inputId, icon) {
    const input = document.getElementById(inputId);
    if (input.type === "password") {
      input.type = "text";
      icon.classList.replace("fa-eye","fa-eye-slash");
    } else {
      input.type = "password";
      icon.classList.replace("fa-eye-slash","fa-eye");
    }
  }
</script>

</body>
</html>
