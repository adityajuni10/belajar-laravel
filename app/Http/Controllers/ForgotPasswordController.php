<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class ForgotPasswordController extends Controller
{
    // 1. Tampilkan form input email
    public function formLupa()
    {
        return view('lupa-password');
    }

    // 2. Generate OTP 6 digit, simpan ke database, dan kirim ke email
    public function kirimOtp(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.exists' => 'Email tersebut tidak terdaftar di j1laravel.',
        ]);

        // Buat kode OTP 6 digit acak
        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Simpan ke tabel bawaan password_reset_tokens (di-hash agar aman)
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            [
                'token' => Hash::make($otp),
                'created_at' => now(),
            ]
        );

        // Kirim email (saat MAIL_MAILER=log, isinya otomatis masuk ke storage/logs/laravel.log)
        Mail::raw(
            "Halo,\n\nKode OTP reset password j1laravel kamu adalah: {$otp}\n\nKode ini berlaku selama 10 menit. Abaikan jika kamu tidak meminta reset password.",
            function ($message) use ($request) {
                $message->to($request->email)
                    ->subject('Kode OTP Reset Password - j1laravel');
            }
        );

        // Simpan email sementara di session agar user tidak perlu mengetik ulang di halaman berikutnya
        session(['reset_email' => $request->email]);

        return redirect()->route('password.reset.form')
            ->with('sukses', 'Kode OTP 6 digit sudah dikirim! (Di localhost, cek file storage/logs/laravel.log)');
    }

    // 3. Tampilkan form input OTP & password baru
    public function formReset()
    {
        return view('reset-password');
    }

    // 4. Verifikasi OTP dan update password
    public function prosesReset(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
            'otp' => ['required', 'digits:6'],
            'password' => ['required', 'min:8', 'confirmed'],
        ], [
            'otp.required' => 'Kode OTP wajib diisi.',
            'otp.digits' => 'Kode OTP harus berupa 6 angka.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $record = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        // Cek kecocokan OTP
        if (! $record || ! Hash::check($request->otp, $record->token)) {
            return back()->withErrors(['otp' => 'Kode OTP tidak valid.'])->withInput();
        }

        // Cek masa berlaku OTP (10 menit)
        if (Carbon::parse($record->created_at)->addMinutes(10)->isPast()) {
            return back()->withErrors(['otp' => 'Kode OTP sudah kedaluwarsa. Silakan minta kode baru.'])->withInput();
        }

        // Update password user
        User::where('email', $request->email)->update([
            'password' => Hash::make($request->password),
        ]);

        // Hapus token OTP supaya tidak bisa dipakai dua kali
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();
        session()->forget('reset_email');

        // Bersihkan lockout login agar user bisa langsung masuk dengan password baru
        AuthController::clearLoginLockout($request, $request->email);

        return redirect()->route('login')
            ->with('sukses', 'Password berhasil direset! Silakan login menggunakan password barumu.');
    }
}