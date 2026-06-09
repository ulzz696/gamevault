<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request) {
        $input = $request->username_email;
        $password = $request->password;

        $user = User::where('email', $input)->orWhere('username', $input)->first();

        if ($user && Hash::check($password, $user->password)) {
            Auth::login($user);
            return redirect('/')->with('status', 'success')->with('msg', 'Selamat datang!');
        }
        return back()->with('status', 'error')->with('msg', 'Username/Password salah!');
    }

    public function register(Request $request) {
        if ($request->password !== $request->confirm_password) {
            return back()->with('status', 'error')->with('msg', 'Konfirmasi password tidak cocok!');
        }

        $existing = User::where('username', $request->username)->orWhere('email', $request->email)->first();
        if ($existing) {
            return back()->with('status', 'error')->with('msg', 'Username atau Email sudah terdaftar!');
        }

        $user = User::create([
            'username' => $request->username,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        return redirect('/')->with('status', 'success')->with('msg', 'Pendaftaran berhasil! Selamat datang.');
    }

    public function logout() {
        Auth::logout();
        return redirect('/');
    }

    // Fungsi untuk memproses Lupa Password
    public function forgotPassword(\Illuminate\Http\Request $request) {
        // 1. Cek apakah email ada di database
        $user = \App\Models\User::where('email', $request->email)->first();

        if(!$user) {
            return back()->with('msg', 'Email tidak terdaftar di GameVault!')->with('status', 'error');
        }

        // 2. Buat token acak rahasia (64 karakter)
        $token = \Illuminate\Support\Str::random(64);

        // 3. Simpan token ke tabel password_reset_tokens bawaan Laravel
        \Illuminate\Support\Facades\DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            ['token' => $token, 'created_at' => \Carbon\Carbon::now()]
        );

        // 4. Siapkan isi Email & Link Reset
        $action_link = url('/reset-password/' . $token . '?email=' . urlencode($request->email));
        
        $body = "
            <h3>Halo Pemburu Game! 🎮</h3>
            <p>Kami menerima permintaan untuk mereset password akun GameVault kamu.</p>
            <p>Silakan klik link di bawah ini untuk membuat password baru:</p>
            <br>
            <a href='{$action_link}' style='background: #06b6d4; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold;'>Reset Password Saya</a>
            <br><br>
            <p>Jika kamu tidak pernah meminta reset password, abaikan saja email ini ya.</p>
        ";

        // 5. Kirim Email pakai Mailtrap
        \Illuminate\Support\Facades\Mail::html($body, function($message) use ($request) {
            $message->to($request->email)
                    ->subject('Reset Password - GameVault');
        });

        // 6. Kembalikan ke halaman depan dengan pesan sukses
        return redirect('/')->with('msg', 'Link reset password telah dikirim ke emailmu! Silakan cek Kotak Masuk.')->with('status', 'success');
    }

    // Menampilkan halaman form ganti password
    public function showResetForm(Request $request, $token) {
        return view('auth.reset-password', ['token' => $token, 'email' => $request->email]);
    }

    // Memproses update password baru ke database
    public function updatePassword(Request $request) {
        // 1. Validasi input
        if ($request->password !== $request->confirm_password) {
            return back()->with('msg', 'Konfirmasi password tidak cocok!')->with('status', 'error');
        }

        // 2. Cek apakah token & email valid di tabel password_reset_tokens
        $check = \Illuminate\Support\Facades\DB::table('password_reset_tokens')
                    ->where('email', $request->email)
                    ->where('token', $request->token)
                    ->first();

        if(!$check) {
            return redirect('/')->with('msg', 'Link kadaluarsa atau tidak valid!')->with('status', 'error');
        }

        // 3. Update password user di tabel tb_users
        \App\Models\User::where('email', $request->email)->update([
            'password' => \Illuminate\Support\Facades\Hash::make($request->password)
        ]);

        // 4. Hapus token agar tidak bisa dipakai lagi
        \Illuminate\Support\Facades\DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect('/')->with('msg', 'Password berhasil diganti! Silakan login.')->with('status', 'success');
    }
}