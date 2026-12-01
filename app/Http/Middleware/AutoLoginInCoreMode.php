<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;

class AutoLoginInCoreMode
{
    /**
     * Handle an incoming request.
     * Core modundayken şifre ve yönetici girişi engelini kaldırarak
     * geliştiriciyi doğrudan süperadmin olarak içeri alır ve
     * login/register gibi ekranlara yönlenirse doğrudan dashboard'a iletir.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (config('app.site_mode', 'service') === 'core' && app()->environment('local')) {
            if (! Auth::check()) {
                $user = User::firstOrCreate(
                    ['email' => 'yigituzar43@gmail.com'],
                    [
                        'name' => 'Yiğit Uzar',
                        'password' => Hash::make('password'),
                        'role' => 'admin',
                        'is_admin' => true,
                        'phone' => '05555555555',
                        'email_verified_at' => now(),
                    ]
                );

                Auth::login($user, true);
            }

            // Core modunda geliştiriciye asla login/register bariyeri gösterilmez
            if ($request->is('login', 'register', 'forgot-password*')) {
                return redirect()->route('dashboard');
            }
        }

        return $next($request);
    }
}
