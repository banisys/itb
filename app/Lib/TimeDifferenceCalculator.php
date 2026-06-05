<?php

namespace App\Lib;

use Carbon\Carbon;
use Exception;
use JetBrains\PhpStorm\Pure;

class TimeDifferenceCalculator
{
    /**
     * @param $from
     * @param $to
     * @param int $maxUnits
     * @param array $excludeUnits
     * @return string
     * @throws Exception
     */
    public function calculateTimeDifference($from, $to, int $maxUnits = 2, array $excludeUnits = []): string
    {
        $from = Carbon::parse($from);
        $to = Carbon::parse($to);

        if ($from->greaterThan($to)) {
            throw new Exception("The 'from' date must be before the 'to' date.");
        }

        $diffInSeconds = $to->diffInSeconds($from);

        return $this->format($this->calculateMonthsWeeksDaysHoursMinutesSeconds($diffInSeconds), $maxUnits, $excludeUnits);
    }

    /**
     * @param $delta
     * @return array
     */
    #[Pure] private function calculateMonthsWeeksDaysHoursMinutesSeconds($delta): array
    {
        $months = floor($delta / 60 / 60 / 24 / 30);
        $remainder = $delta - ($months * 60 * 60 * 24 * 30);
        return [$months, ...$this->calculateWeeksDaysHoursMinutesSeconds($remainder)];
    }

    /**
     * @param $delta
     * @return array
     */
    #[Pure] private function calculateWeeksDaysHoursMinutesSeconds($delta): array
    {
        $weeks = floor($delta / 60 / 60 / 24 / 7);
        $remainder = $delta - ($weeks * 60 * 60 * 24 * 7);
        return [$weeks, ...$this->calculateDaysHoursMinutesSeconds($remainder)];
    }

    /**
     * @param $delta
     * @return array
     */
    #[Pure] private function calculateDaysHoursMinutesSeconds($delta): array
    {
        $days = floor($delta / 60 / 60 / 24);
        $remainder = $delta - ($days * 60 * 60 * 24);
        return [$days, ...$this->calculateHoursMinutesSeconds($remainder)];
    }

    /**
     * @param $delta
     * @return array
     */
    #[Pure] private function calculateHoursMinutesSeconds($delta): array
    {
        $hours = floor($delta / 60 / 60);
        $remainder = $delta - ($hours * 60 * 60);
        return [$hours, ...$this->calculateMinutesSeconds($remainder)];
    }

    /**
     * @param $delta
     * @return array
     */
    private function calculateMinutesSeconds($delta): array
    {
        $minutes = floor($delta / 60);
        $remainder = $delta - ($minutes * 60);
        return [$minutes, $remainder];
    }

    /**
     * @param $values
     * @param $maxUnits
     * @param $excludeUnits
     * @return string
     */
    private function format($values, $maxUnits, $excludeUnits): string
    {
        $units = ["ماه", "هفته", "روز", "ساعت", "دقیقه", "ثانیه"];
        $result = [];
        $count = 0;

        foreach ($values as $index => $value) {
            if ($value > 0 && !in_array($units[$index], $excludeUnits)) {
                $result[] = $value . ' ' . $units[$index];
                $count++;
            }
            if ($count >= $maxUnits) {
                break;
            }
        }

        return implode(' و ', $result) . ' پیش';
    }
}