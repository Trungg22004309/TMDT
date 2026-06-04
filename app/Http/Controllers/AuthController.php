<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; // Model trỏ tới bảng tbl_dangky
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showForm()
    {
        return view('auth.form');
    }

    public function login(Request $request)
{
    $user = User::where('email', $request->email)->first();

    if ($user && Hash::check($request->password, $user->matkhau)) {
        Auth::loginUsingId($user->user_id);

        if ($user->phanquyen == 1) {
            // admin
            return redirect()->route('admin.dashboard');
        } else {
            // user
            return redirect()->route('home');
        }
    }

    return back()->withErrors(['Sai email hoặc mật khẩu']);
}

    public function register(Request $request)
    {
        $request->validate([
            'tenkhachhang' => 'required',
            'email'        => 'required|email|unique:tbl_dangky,email',
            'password'     => 'required|min:6|confirmed',
        ]);

        User::create([
            'tenkhachhang' => $request->tenkhachhang,
            'email'        => $request->email,
            'diachi'       => $request->diachi,
            'dienthoai'    => $request->dienthoai,
            'matkhau'      => Hash::make($request->password),
        ]);

        return redirect()->route('login')->with('success','Đăng ký thành công, hãy đăng nhập!');

    }
    public function logout(Request $request)
{
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('login');
}

}
