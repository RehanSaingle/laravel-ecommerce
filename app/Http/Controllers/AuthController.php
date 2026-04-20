<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\WebsiteSetting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        if ($user->is_admin) {
            return redirect()->route('admin.dashboard')->with('success', 'Account created successfully!');
        }

        return redirect()->route('user.dashboard')->with('success', 'Account created successfully!');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user()->is_admin) {
                return redirect()->route('admin.dashboard')->with('success', 'Welcome back!');
            }

            return redirect()->route('user.dashboard')->with('success', 'Welcome back!');
        }

        return back()->with('error', 'Invalid email or password.')->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('index')->with('success', 'Logged out successfully.');
    }

    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $user = User::where('email', $request->email)->first();

        $token = Str::random(64);

        \DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            [
                'token' => Hash::make($token),
                'token_plain' => $token,
                'created_at' => Carbon::now(),
            ]
        );

        $resetUrl = url('/reset-password?token='.$token.'&email='.urlencode($request->email));

        $this->sendPasswordResetEmail($request->email, $resetUrl, $user->name ?? 'User');

        return back()->with('success', 'Password reset link has been sent to your email address.');
    }

    public function showResetPasswordForm(Request $request)
    {
        $token = $request->token;
        $email = $request->email;

        $resetRecord = \DB::table('password_reset_tokens')
            ->where('email', $email)
            ->first();

        if (! $resetRecord) {
            return redirect()->route('password.request')
                ->with('error', 'Invalid reset request. Please try again.');
        }

        $createdAt = Carbon::parse($resetRecord->created_at);
        if ($createdAt->addMinutes(60)->isPast()) {
            \DB::table('password_reset_tokens')->where('email', $email)->delete();

            return redirect()->route('password.request')
                ->with('error', 'Reset link has expired. Please request a new one.');
        }

        return view('auth.reset-password', compact('token', 'email'));
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|string|min:8|confirmed',
            'token' => 'required',
        ]);

        $resetRecord = \DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (! $resetRecord || ! Hash::check($request->token, $resetRecord->token)) {
            return back()->with('error', 'Invalid reset token. Please request a new reset link.');
        }

        $createdAt = Carbon::parse($resetRecord->created_at);
        if ($createdAt->addMinutes(60)->isPast()) {
            \DB::table('password_reset_tokens')->where('email', $request->email)->delete();

            return redirect()->route('password.request')
                ->with('error', 'Reset link has expired. Please request a new one.');
        }

        $user = User::where('email', $request->email)->first();
        $user->password = Hash::make($request->password);
        $user->save();

        \DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()->route('login')->with('success', 'Your password has been reset successfully. Please login with your new password.');
    }

    private function sendPasswordResetEmail($email, $resetUrl, $name)
    {
        $adminEmail = WebsiteSetting::get('contact_email', 'buyquickly6195@gmail.com');

        $subject = 'Password Reset - Luxe Essence';

        $body = "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <title>Password Reset</title>
        </head>
        <body style='font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;'>
            <div style='background: linear-gradient(135deg, #1a1a1a, #2d2d2d); padding: 30px; text-align: center; border-radius: 10px 10px 0 0;'>
                <h1 style='color: #D4AF37; margin: 0; font-size: 28px;'>Luxe Essence</h1>
                <p style='color: rgba(255,255,255,0.8); margin: 10px 0 0;'>Premium Perfumes</p>
            </div>
            <div style='background: #fff; padding: 40px 30px; border-radius: 0 0 10px 10px; border: 1px solid #e0e0e0;'>
                <h2 style='color: #1a1a1a; margin-top: 0;'>Hello {$name},</h2>
                <p>You requested a password reset for your Luxe Essence account.</p>
                <p>Click the button below to reset your password:</p>
                <div style='text-align: center; margin: 30px 0;'>
                    <a href='{$resetUrl}' style='background: linear-gradient(135deg, #D4AF37, #B8860B); color: white; padding: 15px 40px; text-decoration: none; border-radius: 8px; font-weight: bold; display: inline-block;'>Reset Password</a>
                </div>
                <p style='background: #f8f9fa; padding: 15px; border-radius: 8px; font-size: 14px; color: #666;'>
                    <strong>Security Notice:</strong><br>
                    • This link will expire in 60 minutes<br>
                    • If you didn't request this, please ignore this email<br>
                    • Never share this link with anyone
                </p>
                <p style='color: #999; font-size: 12px; margin-top: 30px;'>
                    If the button doesn't work, copy and paste this URL into your browser:<br>
                    <a href='{$resetUrl}' style='color: #D4AF37;'>{$resetUrl}</a>
                </p>
            </div>
        </body>
        </html>
        ";

        try {
            Mail::html($body, function ($message) use ($email, $name, $subject, $adminEmail) {
                $message->to($email, $name)
                    ->from($adminEmail, 'Luxe Essence')
                    ->subject($subject);
            });
        } catch (\Exception $e) {
            \Log::error('Password reset email failed: '.$e->getMessage());
        }
    }
}
