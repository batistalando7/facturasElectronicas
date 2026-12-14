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
        /* View::composer('site.layout.header', function ($view) {
            $headerNews = News::where('detach', 'destaque')
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();

            $view->with('headerNews', $headerNews);
        }); */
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

        view::composer('layouts._includes.admin.sidebar', function ($view) {
            $authUser = Auth::user();
            $condition = false;
            if ($authUser->employee) {

                $authEmployee = Employee::findOrFail($authUser->employee->id);

                if ($authEmployee->position) {

                    $positionName = strtolower($authEmployee->position->name);

                    if (str_contains($positionName, 'director geral')) {
                        // Tem permissão
                        $condition = true;
                        $view->with('condition', $condition);
                    }
                }
            }
            $view->with('condition', $condition);
        });
    }
}
