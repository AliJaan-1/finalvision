<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

class HolidayService
{
    /**
     * Get all holidays for a given year (Only Sundays for 9-18 and 10-19 shifts)
     */
    public static function getHolidaysForYear($year = null)
    {
        $year = $year ?? Carbon::now()->year;

        return Cache::remember("holidays_{$year}", 86400, function () use ($year) {
            $holidays = [];

            // Weekly Off Days (Only Sundays for 9-18 and 10-19 shifts)
            $holidays = array_merge($holidays, self::getWeeklyOffDays($year));

            return $holidays;
        });
    }

    /**
     * Check if a specific date is a holiday
     */
    public static function isHoliday($date)
    {
        $date = Carbon::parse($date);
        $holidays = self::getHolidaysForYear($date->year);

        $dateString = $date->format('Y-m-d');

        foreach ($holidays as $holiday) {
            if ($holiday['date'] === $dateString) {
                return [
                    'is_holiday' => true,
                    'title' => $holiday['title'],
                    'type' => $holiday['type']
                ];
            }
        }

        return ['is_holiday' => false];
    }

    /**
     * Get national holidays for Pakistan
     */
    private static function getNationalHolidays($year)
    {
        return [
            [
                'date' => "{$year}-02-05",
                'title' => 'Kashmir Day',
                'type' => 'national'
            ],
            [
                'date' => "{$year}-03-23",
                'title' => 'Pakistan Day',
                'type' => 'national'
            ],
            [
                'date' => "{$year}-05-01",
                'title' => 'Labour Day',
                'type' => 'national'
            ],
            [
                'date' => "{$year}-08-14",
                'title' => 'Independence Day',
                'type' => 'national'
            ],
        ];
    }

    /**
     * Get Islamic holidays (approximate dates)
     * Note: These dates may vary based on moon sighting
     */
    private static function getIslamicHolidays($year)
    {
        // Islamic calendar months and their approximate Gregorian dates
        $islamicHolidays = [
            // Ramadan start (approximate)
            ['month' => 9, 'day' => 1, 'title' => 'Ramadan Start'],
            // Eid-ul-Fitr (3 days)
            ['month' => 10, 'day' => 1, 'title' => 'Eid-ul-Fitr Day 1'],
            ['month' => 10, 'day' => 2, 'title' => 'Eid-ul-Fitr Day 2'],
            ['month' => 10, 'day' => 3, 'title' => 'Eid-ul-Fitr Day 3'],
            // Eid-ul-Adha (4 days)
            ['month' => 12, 'day' => 10, 'title' => 'Eid-ul-Adha Day 1'],
            ['month' => 12, 'day' => 11, 'title' => 'Eid-ul-Adha Day 2'],
            ['month' => 12, 'day' => 12, 'title' => 'Eid-ul-Adha Day 3'],
            ['month' => 12, 'day' => 13, 'title' => 'Eid-ul-Adha Day 4'],
            // Islamic New Year
            ['month' => 1, 'day' => 1, 'title' => 'Islamic New Year'],
            // Prophet's Birthday
            ['month' => 3, 'day' => 12, 'title' => 'Prophet Muhammad\'s Birthday'],
            // Ashura
            ['month' => 1, 'day' => 10, 'title' => 'Ashura'],
        ];

        $holidays = [];

        foreach ($islamicHolidays as $holiday) {
            // Convert Islamic date to Gregorian (approximate)
            $gregorianDate = self::islamicToGregorian($year, $holiday['month'], $holiday['day']);

            if ($gregorianDate) {
                $holidays[] = [
                    'date' => $gregorianDate->format('Y-m-d'),
                    'title' => $holiday['title'],
                    'type' => 'islamic'
                ];
            }
        }

        return $holidays;
    }

    /**
     * Get weekly off days (Only Sundays for 9-18 and 10-19 shifts)
     */
    private static function getWeeklyOffDays($year)
    {
        $holidays = [];

        $startDate = Carbon::createFromDate($year, 1, 1);
        $endDate = Carbon::createFromDate($year, 12, 31);

        while ($startDate->lte($endDate)) {
            // Only Sunday = 0 for 9-18 and 10-19 shifts
            if ($startDate->dayOfWeek === 0) {
                $holidays[] = [
                    'date' => $startDate->format('Y-m-d'),
                    'title' => 'Sunday Off',
                    'type' => 'weekly_off'
                ];
            }
            $startDate->addDay();
        }

        return $holidays;
    }

    /**
     * Convert Islamic date to Gregorian date (approximate)
     * This is a simplified conversion - for production use, consider a proper Islamic calendar library
     */
    private static function islamicToGregorian($year, $month, $day)
    {
        // This is a very simplified conversion
        // For accurate Islamic dates, you should use a proper Islamic calendar library
        // or get the dates from reliable Islamic calendar sources

        $islamicMonths = [
            1 => [1, 30],   // Muharram
            2 => [1, 29],   // Safar
            3 => [1, 30],   // Rabi-ul-awwal
            4 => [1, 29],   // Rabi-ul-thani
            5 => [1, 30],   // Jumada-ul-awwal
            6 => [1, 29],   // Jumada-ul-thani
            7 => [1, 30],   // Rajab
            8 => [1, 29],   // Sha'ban
            9 => [1, 30],   // Ramadan
            10 => [1, 29],  // Shawwal
            11 => [1, 30],  // Dhu-al-qi'dah
            12 => [1, 29],  // Dhu-al-hijjah
        ];

        // Approximate Gregorian dates for Islamic months in 2025
        $approximateDates = [
            1 => "{$year}-07-07",   // Muharram
            2 => "{$year}-08-05",   // Safar
            3 => "{$year}-09-04",   // Rabi-ul-awwal
            4 => "{$year}-10-04",   // Rabi-ul-thani
            5 => "{$year}-11-02",   // Jumada-ul-awwal
            6 => "{$year}-12-02",   // Jumada-ul-thani
            7 => "{$year}-12-31",   // Rajab
            8 => "{$year}-01-29",   // Sha'ban
            9 => "{$year}-02-27",   // Ramadan
            10 => "{$year}-03-29",  // Shawwal
            11 => "{$year}-04-27",  // Dhu-al-qi'dah
            12 => "{$year}-05-27",  // Dhu-al-hijjah
        ];

        if (isset($approximateDates[$month])) {
            $baseDate = Carbon::parse($approximateDates[$month]);
            return $baseDate->addDays($day - 1);
        }

        return null;
    }

    /**
     * Get upcoming holidays
     */
    public static function getUpcomingHolidays($days = 30)
    {
        $today = Carbon::today();
        $futureDate = $today->copy()->addDays($days);

        $holidays = self::getHolidaysForYear($today->year);

        if ($today->year !== $futureDate->year) {
            $holidays = array_merge($holidays, self::getHolidaysForYear($futureDate->year));
        }

        return collect($holidays)->filter(function ($holiday) use ($today, $futureDate) {
            $holidayDate = Carbon::parse($holiday['date']);
            return $holidayDate->gte($today) && $holidayDate->lte($futureDate);
        })->sortBy('date')->values()->all();
    }
}
