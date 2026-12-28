<?php

namespace App\Providers;

use App\Models\LeaveNotification;
use App\Models\Setting;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('employee.*', function ($view) {
            if (auth('employee')->check()) {
                $unreadCount = LeaveNotification::where('recipient_type', 'employee')
                    ->where('recipient_id', auth('employee')->id())
                    ->whereNull('read_at')
                    ->count();

                $view->with('unreadCount', $unreadCount);
            }
        });

        View::composer('team_lead.*', function ($view) {
            if (auth('tl')->check()) {
                $tlUnreadCount = LeaveNotification::where('recipient_type', 'tl')
                    ->where('recipient_id', auth('tl')->id())
                    ->whereNull('read_at')
                    ->count();

                $view->with('tlUnreadCount', $tlUnreadCount);
            }
        });

        View::composer([
            'home',
            'admin.auth.login',
            'admin.layouts.sidebar',
            'hr.layouts.sidebar',
            'team_lead.layouts.sidebar',
            'employee.layouts.sidebar',
        ], function ($view) {
            $view->with('brandLogo', Setting::brandLogoUrl());
        });

        Paginator::useBootstrapFive();

        Relation::morphMap([
            'employee' => \App\Models\Employee::class,
            'tl'       => \App\Models\Tl::class,
            'hr'       => \App\Models\HrAdmin::class,
        ]);
    }
}
