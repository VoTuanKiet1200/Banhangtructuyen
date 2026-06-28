<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use App\Models\KetBan;
use App\Models\User;
use Illuminate\Support\Carbon;
use App\Models\TinNhan;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    public function boot()
    {
        Paginator::useBootstrapFive();
        Paginator::useBootstrapFour();


        date_default_timezone_set('Asia/Ho_Chi_Minh');
        Carbon::setLocale('vi');


        Gate::define('access-admin', function (User $user) {
            return $user->role === 'admin';
        });
    }

    public function register() {}
}
