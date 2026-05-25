<?php

namespace App\Filament\Pages;

use Filament\Notifications\Notification;
use Filament\Pages\Dashboard as BaseDashboard;
use Illuminate\Support\Facades\DB;

class Dashboard extends BaseDashboard
{
    public function mount(): void
    {
        if (session()->has('gmc_critical_stock_notified')) {
            return;
        }

        $count = DB::table('vw_critical_stock')->count();
        if ($count > 0) {
            Notification::make()
                ->warning()
                ->title("{$count} productos en stock crítico")
                ->send();
        }

        session()->put('gmc_critical_stock_notified', true);
    }
}
