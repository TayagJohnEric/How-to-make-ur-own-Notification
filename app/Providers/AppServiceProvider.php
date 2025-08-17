<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Share notifications data with the notification component
        View::composer('components.notification', function ($view) {
            $notifications = collect();
            $unreadCount = 0;
            
            if (Auth::check()) {
                $notifications = Notification::where('user_id', Auth::id())
                    ->orderByRaw('read_at IS NULL DESC')
                    ->latest()
                    ->take(10)
                    ->get();
                
                $unreadCount = $notifications->where('read_at', null)->count();
            }
            
            $view->with(compact('notifications', 'unreadCount'));
        });
    }
}
