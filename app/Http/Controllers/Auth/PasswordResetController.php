<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    public function showRequestForm(): View
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
        ]);

        $email = strtolower(trim((string) $request->email));
        $user = User::where('email', $email)->first();

        // Pada environment lokal dengan MAIL_MAILER=log, tampilkan tautan reset langsung
        // agar mudah diuji dan didemokan tanpa membuka storage/logs/laravel.log.
        if (app()->environment('local') && config('mail.default') === 'log') {
            if (! $user) {
                return back()
                    ->withInput($request->only('email'))
                    ->with('error', 'Email tersebut tidak ditemukan di database lokal.');
            }

            $token = Password::broker()->createToken($user);
            $url = route('password.reset', [
                'token' => $token,
                'email' => $user->email,
            ]);

            return back()
                ->with('success', 'Tautan reset kata sandi berhasil dibuat. Karena mode lokal menggunakan MAIL_MAILER=log, gunakan tautan di bawah ini.')
                ->with('reset_link_demo', $url);
        }

        Password::sendResetLink(['email' => $email]);

        return back()->with('success', 'Jika email terdaftar, tautan reset kata sandi telah dikirim ke email Anda.');
    }

    public function showResetForm(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    public function reset(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', PasswordRule::defaults()],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $status = Password::broker()->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password): void {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('success', 'Kata sandi berhasil diperbarui. Silakan masuk dengan kata sandi baru Anda.');
        }

        return back()
            ->withInput($request->only('email'))
            ->with('error', 'Tautan reset kata sandi tidak valid atau sudah kedaluwarsa.');
    }
}
