<?php

namespace App\Http\Controllers;

use App\Models\User; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    // Tampilkan halaman login
    public function showLogin() {
        return view('auth.login');
    }

    // Proses fungsi login
    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    // Tampilkan halaman registrasi
    public function showRegister() {
        return view('auth.register');
    }

    // Proses fungsi registrasi
    public function register(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users', 
            'password' => 'required|string|min:6|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    // Tampilkan halaman minta reset password
    public function showForgotPassword() {
        return view('auth.forgot-password');
    }

    // Proses pengiriman token reset ke EMAIL ASLI
    public function forgotPassword(Request $request) {
        // 1. Validasi apakah email ada di database
        $request->validate(['email' => 'required|email|exists:users,email']);

        // 2. Buat token unik
        $token = Str::random(64);

        // 3. Simpan/Update token ke database
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            [
                'token' => Hash::make($token),
                'created_at' => Carbon::now()
            ]
        );

        // 4. Susun Link Reset Password
        $resetLink = route('password.reset', ['token' => $token]) . '?email=' . urlencode($request->email);

        // 5. PROSES KIRIM EMAIL ASLI
        Mail::send('auth.email-reset', ['resetLink' => $resetLink], function($message) use($request){
            $message->to($request->email);
            $message->subject('Atur Ulang Password Akun Anda');
        });

        // 6. Kembalikan ke halaman dengan NOTIFIKASI SUKSES
        return back()->with([
            'status' => 'Link reset password berhasil dikirim ke email asli Anda! Silakan cek folder Inbox atau Spam.'
        ]);
    }

    // Tampilkan halaman form password baru
    public function showResetPassword($token, Request $request) {
        return view('auth.reset-password', ['token' => $token, 'email' => $request->email]);
    }

    // Proses update password baru ke database
    public function resetPassword(Request $request) {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email|exists:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        // Cek apakah token valid di database
        $tokenData = DB::table('password_reset_tokens')->where('email', $request->email)->first();

        if (!$tokenData || !Hash::check($request->token, $tokenData->token)) {
            return back()->withErrors(['email' => 'Token reset password tidak valid atau sudah kedaluwarsa.']);
        }

        // Update password user
        User::where('email', $request->email)->update([
            'password' => Hash::make($request->password)
        ]);

        // Hapus token yang sudah terpakai
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()->route('login')->with('success', 'Password berhasil diubah! Silakan login kembali.');
    }

    // Fungsi logout
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    // Proses update biodata profil (Nama disinkronkan otomatis dari database)
    public function updateProfile(Request $request) {
        $request->validate([
            'phone' => 'required|numeric',
            'gender' => 'required|in:Laki-laki,Perempuan',
            'address' => 'required|string|max:500',
        ], [
            'required' => 'Identitas ini wajib diisi terlebih dahulu sebelum ditampilkan!',
        ]);

        // Update data user yang sedang login
        $user = Auth::user();
        $user->phone = $request->phone;
        $user->gender = $request->gender;
        $user->address = $request->address;
        $user->save();

        return back()->with('success', 'Biodata profil Anda berhasil diperbarui dan disimpan!');
    }
}