<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use App\Mail\ContactMail;
use App\Models\ContactMessage;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact');
    }

    public function send(Request $request)
    {
        // Rate limiting: maks 3 pesan per menit per IP
        $key = 'contact-form:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 3)) {
            $seconds = RateLimiter::availableIn($key);
            return redirect()->route('contact')
                ->with('error', "Terlalu banyak percobaan. Silakan coba lagi dalam {$seconds} detik.");
        }
        RateLimiter::hit($key, 60);

        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|min:10|max:2000',
        ]);        $data = [
            'name'    => $request->name,
            'email'   => $request->email,
            'subject' => $request->subject ?? 'Pesan dari Website',
            'message' => $request->message,
        ];

        // Simpan pesan ke database (selalu, agar tidak hilang jika email gagal)
        ContactMessage::create([
            'name'       => $data['name'],
            'email'      => $data['email'],
            'subject'    => $data['subject'],
            'message'    => $data['message'],
            'ip_address' => $request->ip(),
        ]);

        try {
            Mail::to(config('mail.contact_address', 'hello@budaakkorporaat.com'))
                ->send(new ContactMail($data));

            return redirect()->route('contact')
                ->with('success', 'Pesan berhasil dikirim! Kami akan segera menghubungi Anda.');
        } catch (\Exception $e) {
            return redirect()->route('contact')
                ->with('error', 'Pesan Anda tersimpan, namun notifikasi email gagal dikirim. Kami tetap akan menghubungi Anda.')
                ->withInput();
        }
    }
}
