<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendOtpMail;

class ForgotPasswordOtpController extends Controller
{
    // FORM EMAIL
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    // KIRIM OTP
    public function sendOtp(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        // cek email di users / admins
        $exists =
            DB::table('users')->where('email', $request->email)->exists() ||
            DB::table('admins')->where('email', $request->email)->exists();

        if (!$exists) {
            return back()->withErrors(['email' => 'Email tidak terdaftar']);
        }

        $otp = rand(100000, 999999);

        DB::table('password_otps')->updateOrInsert(
            ['email' => $request->email],
            [
                'otp' => $otp,
                'expired_at' => now()->addMinutes(5),
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        Mail::to($request->email)->send(new SendOtpMail($otp));

        session(['reset_email' => $request->email]);

        return redirect()->route('password.otp.verify');
    }

    // FORM OTP
    public function showOtpForm()
    {
        return view('auth.verify-otp');
    }

    // VALIDASI OTP
    public function verifyOtp(Request $request)
    {
        $request->validate(['otp' => 'required|digits:6']);

        $data = DB::table('password_otps')
            ->where('email', session('reset_email'))
            ->first();

        if (!$data || $data->otp !== $request->otp || now()->gt($data->expired_at)) {
            return back()->withErrors(['otp' => 'OTP tidak valid atau kadaluarsa']);
        }

        session(['otp_verified' => true]);

        return redirect()->route('password.reset.form');
    }

    // FORM RESET PASSWORD
    public function showResetForm()
    {
        abort_unless(session('otp_verified'), 403);
        return view('auth.reset-password');
    }

    // SIMPAN PASSWORD BARU
    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|min:6|confirmed'
        ]);

        $email = session('reset_email');

        DB::table('users')->where('email', $email)->update([
            'password' => Hash::make($request->password)
        ]);

        DB::table('admins')->where('email', $email)->update([
            'password' => Hash::make($request->password)
        ]);

        DB::table('password_otps')->where('email', $email)->delete();

        session()->forget(['reset_email', 'otp_verified']);

        return redirect()->route('login')->with('success', 'Password berhasil direset');
    }
}
