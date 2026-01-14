<?php

namespace App\Filament\Widgets;

use App\Models\Subscription;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseStatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Number;

class SubscriptionStatsWidget extends BaseStatsOverviewWidget
{
    protected static ?int $sort = 7;

    protected function getStats(): array
    {
        $totalUsers = User::count();
        $activeSubscriptions = User::whereNotNull('subscription_id')
            ->where(function($q) {
                $q->whereNull('subscription_expires_at')
                  ->orWhere('subscription_expires_at', '>', now());
            })
            ->count();
        $trialUsers = User::whereNotNull('trial_ends_at')
            ->where('trial_ends_at', '>', now())
            ->count();
        $expiredSubscriptions = User::whereNotNull('subscription_expires_at')
            ->where('subscription_expires_at', '<=', now())
            ->count();
        $totalSubscriptions = Subscription::where('is_active', true)->count();
        $usersWithNoSubscription = $totalUsers - $activeSubscriptions - $trialUsers - $expiredSubscriptions;

        return [
            Stat::make('Active Subscriptions', Number::format($activeSubscriptions))
                ->description($totalUsers > 0 ? Number::percentage(($activeSubscriptions / $totalUsers) * 100, precision: 1) . ' of users' : '0%')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success')
                ->chart([$activeSubscriptions]),

            Stat::make('Trial Users', Number::format($trialUsers))
                ->description($totalUsers > 0 ? Number::percentage(($trialUsers / $totalUsers) * 100, precision: 1) . ' of users' : '0%')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning')
                ->chart([$trialUsers]),

            Stat::make('Expired Subscriptions', Number::format($expiredSubscriptions))
                ->description('Users with expired subscriptions')
                ->descriptionIcon('heroicon-m-x-circle')
                ->color('danger')
                ->chart([$expiredSubscriptions]),

            Stat::make('Available Plans', Number::format($totalSubscriptions))
                ->description('Active subscription plans')
                ->descriptionIcon('heroicon-m-credit-card')
                ->color('info'),
        ];
    }
}
