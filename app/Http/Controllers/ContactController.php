<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ContactController extends Controller
{
    public function index()
    {
        return view('hubungi'); // sesuaikan dengan nama blade Anda
    }

    public function send(Request $request)
    {
        // validasi form
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email',
            'pesan' => 'required|string',
        ]);

        // Ambil token reCAPTCHA
        $token = $request->input('g-recaptcha-response');
        if (!$token) {
            return back()->withErrors(['captcha' => 'Silakan centang reCAPTCHA'])->withInput();
        }

        // Verifikasi token ke Google
        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => config('services.recaptcha.secret'),
            'response' => $token,
            'remoteip' => $request->ip(),
        ]);

        $body = $response->json();

        if (!isset($body['success']) || !$body['success']) {
            return back()->withErrors(['captcha' => 'Verifikasi reCAPTCHA gagal'])->withInput();
        }

        // Lanjutkan proses, misal simpan ke DB atau kirim email
        // ...

        return back()->with('success', 'Pesan berhasil dikirim!');
    }
}
