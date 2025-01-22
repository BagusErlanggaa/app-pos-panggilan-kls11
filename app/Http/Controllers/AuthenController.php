<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Users;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Mail;
use App\Mail\OtpMail;
use NoCaptcha\Facades\NoCaptcha;

class AuthenController extends Controller
{
    // Tampilkan halaman login
    public function showlogin()
    {
        return view('authen.login');
    }

    // Proses login dengan email, password, dan reCAPTCHA
    public function proseslogin(Request $request)
    {
        $request->validate([
            'email' => 'required|string',
            'password' => 'required|string',

        ]);

        $user = Users::where('email', $request->input('email'))->first();

        if ($user && Hash::check($request->input('password'), $user->password)) {
            Auth::login($user);

            if (Auth::user()->role == 'Admin') {
                return redirect()->intended('/admindashboard')->with('success', 'You have Successfully logged in');
            } else {
                return redirect()->intended('/cashierdashboard')->with('success', 'You have Successfully logged in');
            }
        } else {
            return redirect()->route('login')->with('error', 'Invalid login credentials');
        }
    }

    // Tampilkan halaman register
    public function showregister()
    {
        return view('authen.register');
    }

    // Proses register dengan reCAPTCHA
    public function prosesregister(Request $request)
    {
        $this->validate($request, [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:tbl_users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        Users::create([
            'name' => $request['name'],
            'email' => $request['email'],
            'password' => Hash::make($request['password']),
            'role' => 'Admin',
        ]);

        return redirect(route('login'));
    }

    // Logout
    public function logout()
    {
        Session::flush();
        Auth::logout();
        return redirect('/login');
    }

    // Redirect ke Google untuk login
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    // Callback dari Google setelah login
    public function handleGoogleCallback()
    {
        $googleUser = Socialite::driver('google')->stateless()->user();
        
        // Cek apakah user sudah ada di database
        $user = Users::where('email', $googleUser->email)->first();
    
        if (!$user) {
            // Jika user belum ada, buat user baru
            $user = Users::create([
                'name' => $googleUser->name,
                'email' => $googleUser->email,
                'google_id' => $googleUser->id,
                'password' => Hash::make(uniqid()), // Password random
                'role' => 'Cashier', // Atur role default
            ]);
        }

        // Simpan email user di session
        Session::put('email', $user->email);
    
        // Kirim OTP ke email user
        $otp = rand(100000, 999999);
        $user->otp_code = $otp;
        $user->save();
        
        // Kirim OTP via email
        Mail::to($user->email)->send(new OtpMail($otp));
        
        // Arahkan ke halaman OTP
        return redirect()->route('otp.verify');
    }
    

    // Tampilkan form verifikasi OTP
    public function showOtpForm()
    {
        $email = Session::get('email');
        if (!$email) {
            return redirect()->route('login'); // Jika session email tidak ada, arahkan ke halaman login
        }

        return view('authen.otp')->with('email', $email);
    }
    public function sendOtpEmail($user)
    {
        $otp = rand(100000, 999999); // Membuat kode OTP
        $user->otp = $otp; // Menyimpan OTP ke database
        $user->save();
    
        // Mengirimkan email dengan OTP
        Mail::to($user->email)->send(new OtpMail($otp));
    
        return response()->json(['message' => 'OTP sent successfully']);
    }
    
    // Verifikasi OTP
    public function verifyOtp(Request $request)
    {
        $user = Users::where('email', $request->email)->first();

        if ($user->otp_code == $request->otp) {
            // Tandai OTP sebagai terverifikasi
            $user->otp_code_verified = true;
            $user->save();

            // Login user setelah OTP benar
            Auth::login($user);
            return redirect()->route('cashier.index');


        }

        return back()->withErrors(['otp' => 'Invalid OTP']);
    }
}
