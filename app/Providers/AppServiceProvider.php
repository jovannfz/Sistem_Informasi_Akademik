<?php
namespace App\Providers;

use App\Models\Mahasiswa;
use App\Models\Notification;
use App\Models\Pengajuan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        View::composer('components.header', function ($view) {
            $notifications = collect();
            $userNotifications = collect();
            $unreadNotificationCount = 0;
            $pendingPengajuans = collect();

            if (Schema::hasTable('mahasiswa')) {
                $notifications = Mahasiswa::latest('updated_at')
                    ->take(5)
                    ->get(['id', 'nama', 'nim', 'status', 'updated_at']);
            }

            if (Auth::check() && Schema::hasTable('notifications')) {
                $userNotifications = Notification::where('user_id', Auth::id())
                    ->latest()
                    ->take(8)
                    ->get();

                $unreadNotificationCount = Notification::where('user_id', Auth::id())
                    ->where('is_read', false)
                    ->count();
            }

            if (Auth::check() && Auth::user()->isAdmin() && Schema::hasTable('pengajuan')) {
                $pendingPengajuans = Pengajuan::where('status', Pengajuan::STATUS_MENUNGGU)
                    ->latest('tanggal_pengajuan')
                    ->take(5)
                    ->get(['id', 'nomor_pengajuan', 'nama_mahasiswa', 'jenis_pengajuan', 'tanggal_pengajuan']);
            }

            $view->with([
                'headerNotifications' => $notifications,
                'userNotifications' => $userNotifications,
                'unreadNotificationCount' => $unreadNotificationCount,
                'headerPendingPengajuans' => $pendingPengajuans,
            ]);
        });
    }
}
