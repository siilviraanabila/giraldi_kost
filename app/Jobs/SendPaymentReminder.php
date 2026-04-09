<?php

namespace App\Jobs;

use App\Models\User;
use App\Notifications\PaymentReminderNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Carbon\Carbon;

class SendPaymentReminder implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Ambil penghuni kos yang belum membayar dan jatuh tempo dalam 3 hari
        $penghuni = User::where('role', 'penghuni_kos')
                        ->whereHas('pembayaran', function ($query) {
                            $query->where('status', 'Belum Bayar')
                                  ->whereDate('jatuh_tempo', '=', Carbon::now()->addDays(3));
                        })
                        ->get();

        foreach ($penghuni as $user) {
            $user->notify(new PaymentReminderNotification());
        }
    }
}

