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
        // --- 1. ĐOẠN CODE KIỂM TRA BRUTE FORCE (ĐÃ ĐỔI SANG 403) ---
        // Tạo khóa định danh bằng chuỗi email trực tiếp và IP
        $throttleKey = strtolower($request->email) . '|' . $request->ip();

        // Nếu nhập sai quá 5 lần liên tiếp
        if (\Illuminate\Support\Facades\RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = \Illuminate\Support\Facades\RateLimiter::availableIn($throttleKey);
            
            // Ngắt luồng và đẩy sang trang 403 độc lập kèm thông báo đếm ngược thời gian
            abort(403, "HỆ THỐNG PHÁT HIỆN HÀNH VI TẤN CÔNG: Tài khoản của bạn đã bị tạm khóa do nhập sai quá 5 lần. Vui lòng quay lại sau $seconds giây.");
        }
        // --------------------------------------------------------


        // --- 2. TOÀN BỘ CODE CŨ CỦA BẠN (GIỮ NGUYÊN) ---
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            // Đăng nhập thất bại: Tích thêm 1 lần đếm sai, khóa trong 60 giây nếu quá 5 lần
            \Illuminate\Support\Facades\RateLimiter::hit($throttleKey, 60);

            return back()->withErrors([
                'email' => 'Sai email hoặc mật khẩu.'
            ]);
        }

        if ($user->trangthai == 0) {
            return back()->withErrors([
                'email' => 'Tài khoản đã bị khóa.'
            ]);
        }

        if ($user && Hash::check($request->password, $user->matkhau)) {
            // Đăng nhập thành công: Xóa bỏ lịch sử đếm sai để không bị khóa oan lần sau
            \Illuminate\Support\Facades\RateLimiter::clear($throttleKey);

            Auth::login($user);

            if ($user->phanquyen == 1) {
                // admin
                return redirect()->route('admin.dashboard');
            } else {
                // user
                return redirect()->route('home');
            }
        }

        // Đăng nhập thất bại: Tích thêm 1 lần đếm sai, khóa trong 60 giây nếu quá 5 lần
        \Illuminate\Support\Facades\RateLimiter::hit($throttleKey, 60);

        return back()->withErrors(['Sai email hoặc mật khẩu']);
    }

    // public function login(Request $request)
    // {
    //     $user = User::where('email', $request->email)->first();

    //     if (!$user) {
    //         return back()->withErrors([
    //             'email' => 'Sai email hoặc mật khẩu.'
    //         ]);
    //     }

    //     if ($user->trangthai == 0) {
    //         return back()->withErrors([
    //             'email' => 'Tài khoản đã bị khóa.'
    //         ]);
    //     }

    //     if ($user && Hash::check($request->password, $user->matkhau)) {
    //         Auth::login($user);

    //         if ($user->phanquyen == 1) {
    //             // admin
    //             return redirect()->route('admin.dashboard');
    //         } else {
    //             // user
    //             return redirect()->route('home');
    //         }
    //     }

    //     return back()->withErrors(['Sai email hoặc mật khẩu']);
    // }

    public function register(Request $request)
    {
        $request->validate([
            'tenkhachhang' => 'required|max:100',
            'email' => 'required|email|unique:tbl_dangky,email',
            'dienthoai' => 'required|max:15',
            'diachi' => 'required|max:255',

            'password' => [
                'required',
                'confirmed',
                'min:8',
                'regex:/[a-z]/',      // chữ thường
                'regex:/[A-Z]/',      // chữ hoa
                'regex:/[0-9]/',      // số
                'regex:/[@$!%*#?&]/'  // ký tự đặc biệt
            ]
        ], [
            'password.min' => 'Mật khẩu phải có ít nhất 8 ký tự.',
            'password.regex' => 'Mật khẩu phải có chữ hoa, chữ thường, số và ký tự đặc biệt.',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp.'
        ]);

        User::create([
            'tenkhachhang' => $request->tenkhachhang,
            'email' => $request->email,
            'diachi' => $request->diachi,
            'dienthoai' => $request->dienthoai,
            'matkhau' => Hash::make($request->password),
        ]);

        return redirect()->route('login')->with('success', 'Đăng ký thành công, hãy đăng nhập!');

    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
    public function profile()
    {
        $user = Auth::user();
        return view('auth.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'tenkhachhang' => 'required|max:255',
            'email' => 'required|email|unique:tbl_dangky,email,' . $user->user_id . ',user_id',
            'dienthoai' => 'required|max:20',
            'diachi' => 'required|max:255',
        ]);

        $user->update([
            'tenkhachhang' => $request->tenkhachhang,
            'email' => $request->email,
            'dienthoai' => $request->dienthoai,
            'diachi' => $request->diachi,
        ]);

        return back()->with('success', 'Cập nhật thông tin thành công!');
    }

}
