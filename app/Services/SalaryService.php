<?php

namespace App\Services;

use App\Models\GajiPegawai;
use App\Models\KenaikanGaji;
use Carbon\Carbon;

class SalaryService
{
    /**
     * Check and apply scheduled salary increases.
     * Logic:
     * 1. Find all GajiPegawai records where tanggal_kenaikan_gaji <= today.
     * 2. Find the ACTIVE KenaikanGaji amount.
     * 3. Update salary and set next increase date (+2 years).
     */
    public static function checkAndApplyIncreases()
    {
        $activeIncrease = KenaikanGaji::where('status', 'aktif')->first();

        // If no active increase rule is set, we cannot proceed with increments.
        if (!$activeIncrease) {
            return;
        }

        $amount = (float) $activeIncrease->jumlah_kenaikan;
        $twoYearsAgo = Carbon::today()->subYears(2);

        // We check if the LAST salary increase was <= 2 years ago (meaning it's due for another one)
        // tanggal_kenaikan_gaji is now processed as "Last Increase Date / Effective Date"
        GajiPegawai::where('tanggal_kenaikan_gaji', '<=', $twoYearsAgo)
            ->chunk(100, function ($salaries) use ($amount) {
                foreach ($salaries as $salary) {
                    
                    $lastDate = Carbon::parse($salary->tanggal_kenaikan_gaji);
                    
                    // Logic: Add active increase amount
                    $salary->gaji_sekarang += $amount;
                    
                    // The NEW last increase date becomes the date it WAS due (+2 years from old date)
                    $nextLastDate = $lastDate->copy()->addYears(2);
                    
                    // Handle cases where multiple periods might have passed (e.g. script didn't run for 4 years)
                    // We increment until we are within the current 2-year window.
                    // Important: We must update the date to avoid infinite loop in next check, 
                    // but here we are in a chunk/loop.
                    // Let's loop to catch up if multiple periods missed.
                    
                    // already added one increment above.
                    
                    while ($nextLastDate->copy()->addYears(2) <= Carbon::today()) {
                         $salary->gaji_sekarang += $amount; 
                         $nextLastDate->addYears(2);
                    }

                    $salary->tanggal_kenaikan_gaji = $nextLastDate;
                    $salary->save();
                }
            });
    }
}
