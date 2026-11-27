<?php

namespace App\Providers;

use App\Models\Alat;
use App\Models\Booking;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        View::composer('layouts.app', function ($view) {
            $view->with([
                'unitDisewaTopbar' => Booking::whereIn('status', [Booking::DISEWA, Booking::TERLAMBAT])->sum('jumlah'),
                'totalUnitTopbar' => Alat::sum('stok_total'),
            ]);
        });

        ResetPassword::toMailUsing(function ($pengguna, string $token) {
            $link = route('password.reset', ['token' => $token, 'email' => $pengguna->getEmailForPasswordReset()]);

            return (new MailMessage)
                ->subject('Reset Password Akun Safar Adventure')
                ->greeting("Halo, {$pengguna->name}")
                ->line('Kami menerima permintaan untuk mengganti password akunmu.')
                ->action('Buat Password Baru', $link)
                ->line('Link ini berlaku selama 60 menit.')
                ->line('Kalau kamu tidak meminta reset password, abaikan saja email ini.')
                ->salutation('Salam, Tim Safar Adventure');
        });
    }
}
