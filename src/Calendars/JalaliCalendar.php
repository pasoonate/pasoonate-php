<?php

namespace Pasoonate\Calendars;

use OutOfRangeException;
use Pasoonate\Constants;
use Pasoonate\DateTime;

class JalaliCalendar extends Calendar
{
    public function __construct()
    {
        parent::__construct(Constants::JALALI);
    }

    public function julianDayToDate($julianDay)
    {
        $timestamp = $this->julianDayToTimestamp($julianDay);
        $base = $timestamp + 42531868800;
        $second = $this->mod($base, Constants::SECONDS_PER_MINUTE);
        $minute = floor($this->mod($base, Constants::HOUR_IN_SECONDS) / Constants::MINUTES_PER_HOUR);
        $hour = floor($this->mod($base, Constants::DAY_IN_SECONDS) / Constants::HOUR_IN_SECONDS);
        $days = floor($base / Constants::DAY_IN_SECONDS);
        $year = (int) floor($days / Constants::DAYS_OF_TROPICAL_JALALI_YEAR) + 1;

        while ($days < $this->daysBeforeYear($year)) {
            $year--;
        }

        while ($days >= $this->daysBeforeYear($year + 1)) {
            $year++;
        }

        $dayOfYear = $days - $this->daysBeforeYear($year);

        $month = floor($dayOfYear < 186 ? ($dayOfYear / 31) : (($dayOfYear - 6) / 30)) + 1;
        $day = $dayOfYear - ($month <= 7 ? ($month - 1) * 31 : (($month - 1) * 30) + 6) + 1;

        $datetime = new DateTime($year, $month, $day, $hour, $minute, $second);

        return $datetime;
    }

    public function dateToJulianDay($year, $month, $day, $hour, $minute, $second)
    {
        $timestamp = 0;
        $days = 0;

        $days += $this->daysBeforeYear($year);
        $days += $month <= 7 ? (($month - 1) * 31) : ((($month - 1) * 30) + 6);
        $days += $day - 1;

        $timestamp += $days * Constants::DAY_IN_SECONDS;
        $timestamp += ($hour * Constants::HOUR_IN_SECONDS) + ($minute * Constants::SECONDS_PER_MINUTE) + $second;
        $timestamp -= 42531868800;
        
        $julianDay = $this->timestampToJulianDay($timestamp);

		return $julianDay;
    }

    public function daysInMonth($year, $month)
    {
        $gregorianDaysInMonth = array(31, 31, 31, 31, 31, 31, 30, 30, 30, 30, 30, 29); //30

        if ($month < 1 || $month > 12) {
            throw new OutOfRangeException("$month Out Of Range Exception");
        }

        if ($year && $this->isLeap($year) && $month == 12) {
            return 30;
        }

        return $gregorianDaysInMonth[$month - 1];
    }

    public function isLeap($year)
    {
        return in_array($year % 33, $this->leapRemains($year));
    }

    /**
     * Number of days between the epoch and the first day of the given year.
     *
     * @param int $year
     *
     * @return int
     */
    private function daysBeforeYear($year)
    {
        $years = $year - 1;
        $cycle = (int) floor($years / 33);
        $remain = $years - ($cycle * 33);
        $leapYears = ($cycle * 8) - 1;

        foreach ($this->leapRemains($year) as $leapRemain) {
            if ($leapRemain <= $remain) {
                $leapYears++;
            }
        }

        return ($years * Constants::DAYS_OF_JALALI_YEAR) + $leapYears;
    }

    private function leapRemains($year)
    {
        return $year < 1200 ? [1,5,9,13,17,21,26,30] : [1,5,9,13,17,22,26,30];
    }
}