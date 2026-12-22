<?php

use Pasoonate\Calendars\ShiaCalendar;
use Pasoonate\Pasoonate;
use PHPUnit\Framework\TestCase;

class ShiaCalendarTest extends TestCase
{
    public function testYearStartsRightAfterTheMonthsOfThePreviousYear()
    {
        $calendar = new ShiaCalendar();

        for ($year = 1447; $year < 1460; $year++) {
            $days = 0;

            for ($month = 1; $month <= 12; $month++) {
                $days += $calendar->daysInMonth($year, $month);
            }

            $this->assertEquals($calendar->julianDayFirstOfYear($year) + $days, $calendar->julianDayFirstOfYear($year + 1), "Start of {$year} + 1");
        }
    }

    public function testEveryDateConvertsBothWays()
    {
        $calendar = new ShiaCalendar();

        for ($year = 1300; $year < 1500; $year++) {
            for ($month = 1; $month <= 12; $month++) {
                $daysInMonth = $calendar->daysInMonth($year, $month);

                for ($day = 1; $day <= $daysInMonth; $day++) {
                    $date = $calendar->julianDayToDate($calendar->dateToJulianDay($year, $month, $day, 12, 0, 0));

                    if ([$date->year, $date->month, $date->day] !== [$year, $month, $day]) {
                        $this->fail("{$year}/{$month}/{$day} became {$date->year}/{$date->month}/{$date->day}");
                    }
                }
            }
        }

        $this->addToAssertionCount(1);
    }

    /**
     * @dataProvider newYearProvider
     */
    public function testNewYears($gregorian, $shia)
    {
        $this->assertEquals($shia, Pasoonate::make(0, 0)->gregorian()->parse('yyyy/MM/dd', $gregorian)->shia()->format('yyyy/MM/dd'));
    }

    public function newYearProvider()
    {
        return [
            ['2019/09/01', '1441/01/01'],
            ['2024/07/07', '1446/01/01'],
            ['2025/06/27', '1447/01/01'],
            ['2026/06/15', '1447/12/29'],
            ['2026/06/16', '1448/01/01'],
        ];
    }
}
