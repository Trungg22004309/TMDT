<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;

class ForgotPasswordController extends Controller
{
    public function showForm() {
        return view('auth.forgot'); // bước 1
    }
    
    public function sendOtp(Request $request) {
        $user = User::where('email',$request->email)->first();
        if(!$user) return back()->withErrors(['Email không tồn tại']);
    
        $otp = rand(100000,999999);
        session(['otp_code'=>$otp,'reset_email'=>$user->email]);
    
        Mail::raw("Mã OTP của bạn là: $otp", function($message) use ($user){
            $message->to($user->email)->subject('Khôi phục mật khẩu');
        });
    
        // Sau khi gửi OTP, chuyển sang bước 2
        return redirect()->route('forgot.verify.form')->with('success','Mã OTP đã được gửi!');
    }
    
    public function showVerifyForm() {
        return view('auth.verify'); // bước 2
    }
    
    public function verifyOtp(Request $request) {
        if($request->otp_input == session('otp_code')){
            return redirect()->route('forgot.reset.form');
        }
        return back()->withErrors(['Mã OTP không chính xác']);
    }
    
    public function showResetForm() {
        return view('auth.reset'); // bước 3
    }
    
    public function resetPassword(Request $request) {
        $request->validate(['new_password'=>'required|min:6|confirmed']);
        $email = session('reset_email');
        User::where('email',$email)->update([
            'matkhau' => Hash::make($request->new_password)
        ]);
        session()->forget(['otp_code','reset_email']);
        return redirect()->route('login')->with('success','Đổi mật khẩu thành công');
    }
    
}
