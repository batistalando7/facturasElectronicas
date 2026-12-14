<?php

namespace App\Providers;

use App\Models\Employee;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\News;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Notifications\DatabaseNotification;

class AppServiceProvider extends ServiceProvider
{

    public function register()
    {
        //
    }

    public function boot()
    {
        Carbon::setLocale('pt_BR');
        view::composer('layouts._includes.admin.navbar', function ($view) {
            /* notifications */
            $authUser = auth()->user();
            $notifications = collect();

            if ($authUser) {
                $notifications = $authUser->unreadNotifications()
                    ->latest()
                    ->limit(5)
                    ->get();
            }

            $view->with('notifications', $notifications);
        });
    }
}
